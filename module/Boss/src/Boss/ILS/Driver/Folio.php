<?php

/**
 * BOSS implementation of VuFind's FOLIO ILS driver.
 *
 * PHP version 8
 *
 * Copyright (C) Bibliotheksservice-Zentrum Baden-Württemberg 2026.
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License version 2,
 * as published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, see
 * <https://www.gnu.org/licenses/>.
 *
 * @category BOSS
 * @package  ILS_Driver
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\ILS\Driver;

/**
 * BOSS implementation of VuFind's FOLIO ILS driver.
 *
 * @category BOSS
 * @package  ILS_Driver
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class Folio extends \VuFind\ILS\Driver\Folio
{
    /**
     * Gets a list of additional BOSS-specific details for
     * all available locations.
     * The implementation is based on the implementation of the
     * getLocations() helper method in class \VuFind\ILS\Driver\Folio.
     *
     * @return array
     */
    protected function getLocationDetails(): array
    {
        $cacheKey = 'locationDetails';
        $detailsMap = $this->getCachedData($cacheKey);
        if (null == $detailsMap) {
            $detailsMap = [];
            foreach (
                $this->getPagedResults(
                    'locations',
                    '/locations'
                ) as $location
            ) {
                $details = [
                    'description' => $location->details->BOSS ?? '',
                    'description_en' => $location->details->BOSSENG ?? '',
                    'mapongo' => $location->details->MAPONGO ?? '',
                ];
                $detailsMap[$location->id] = $details;
            }
            $this->putCachedData($cacheKey, $detailsMap);
        }
        return $detailsMap;
    }

    /**
     * Gets additional BOSS-specific details for a given location.
     * The implementation is based on the implementation of the
     * getLocationData() helper method in class \VuFind\ILS\Driver\Folio.
     *
     * @param string $locationId Location identifier from FOLIO
     *
     * @return array
     */
    protected function getLocationDetailData($locationId): array
    {
        $detailsMap = $this->getLocationDetails();
        $details = [];
        if (array_key_exists($locationId, $detailsMap)) {
            return $detailsMap[$locationId];
        } else {
            // if key is not found in cache, the location could have
            // been added before the cache expired so check again
            $locationResponse = $this->makeRequest(
                'GET',
                '/locations/' . $locationId
            );
            if ($locationResponse->isSuccess()) {
                $location = json_decode($locationResponse->getBody());
                $details['description'] = $location->details->BOSS ?? '';
                $details['description_en'] = $location->details->BOSSENG ?? '';
                $details['mapongo'] = $location->details->MAPONGO ?? '';
            }
        }
        return $details;
    }

    /**
     * Extends the helper method from the base FOLIO driver by adding
     * BOSS-specific additional location details to the item.
     *
     * @param string         $locationId
     * @param array          $holdingDetails
     * @param \stdClass|null $currentLoan
     *
     * @return array
     */
    protected function getItemFieldsFromNonItemData(
        string $locationId,
        array $holdingDetails,
        ?\stdClass $currentLoan = null,
    ): array {
        $retVal = parent::getItemFieldsFromNonItemData(
            $locationId,
            $holdingDetails,
            $currentLoan
        );

        $retVal['location_details'] = $this->getLocationDetailData($locationId);
        return $retVal;
    }

    public function getHolding(
        $bibId,
        array $patron = null,
        array $options = []
    ): array {
        $retVal = parent::getHolding(
            $bibId,
            $patron,
            $options
        );

        $newItems = [];
        foreach ($retVal['holdings'] as $item) {
            $item['is_intellectual_item'] = 'Intellectual item'
                == ($item['status'] ?? '');
            $newItems[] = $item;
        }
        $retVal['holdings'] = $newItems;
        return $retVal;
    }

    protected function formatHoldingItem(
        string $bibId,
        array $holdingDetails,
        $item,
        $number,
        string $dueDateValue,
        $boundWithRecords,
        $currentLoan
    ): array {
        $retVal = parent::formatHoldingItem(
            $bibId,
            $holdingDetails,
            $item,
            $number,
            $dueDateValue,
            $boundWithRecords,
            $currentLoan
        );
        $retVal['item_hrid'] = $item->hrid ?? '';
        return $retVal;
    }


    protected function getInstanceByBibId($bibId): object
    {
        $bibId = preg_replace('/\(.*\)/', '', $bibId);
        return parent::getInstanceByBibId($bibId);
    }

    public function getStatuses($idList): array
    {
        $ids = [];
        foreach ($idList as $id) {
            $ids[] = preg_replace('/\(.*\)/', '', $id);
        }
        return parent::getStatuses($ids);
    }

    public function patronLogin($username, $password): array
    {
        $retVal = parent::patronLogin($username, $password);
        $profile = $this->getUserById($retVal['id']);
        return $retVal + [
                'externalSystemId' => $profile->externalSystemId ?? null
            ];
    }

    public function getMyHolds($patron): array
    {
        $holds = parent::getMyHolds($patron);
        foreach ($holds as &$hold) {
            $response = $this->makeRequest(
                'GET',
                '/circulation/requests/' . $hold['reqnum']
            );
            if ($response->isSuccess()) {
                $request = json_decode($response->getBody());
                if ($request->pickupServicePoint) {
                    $hold = $hold + [
                            'pickupServicePoint' => $request->pickupServicePoint
                        ];
                }
            }
        }
        return $holds;
    }

    public function getMyProfile($patron): array
    {
        $retVal = parent::getMyProfile($patron);
        $profile = $this->getUserById($patron['id']);
        $fullName = trim(
            ($retVal['firstname'] ?? '') . ' ' . ($retVal['lastname'] ?? '')
        );
        $zipAndCity = trim(
            ($retVal['zip'] ?? '') . ' ' . ($retVal['city'] ?? '')
        );
        return $retVal + [
                'fullname' => $fullName ?? null,
                'zip_and_city' => $zipAndCity ?? null,
                'barcode' => $profile->barcode ?? null,
                'email' => $profile->personal->email ?? null,
            ];
    }

    public function getMyTransactions($patron, $params = []): array
    {
        $retVal = parent::getMyTransactions($patron, $params);
        foreach ($retVal['records'] as &$trans) {
            $response = $this->makeRequest(
                'GET',
                '/inventory/items/' . $trans['item_id']
            );
            if ($response->isSuccess()) {
                $item = json_decode($response->getBody());
                $trans += [
                    'callnum' => $item->callNumber ?? null
                ];
            }

            $currentLoan = $this->getCurrentLoan($trans['item_id']);
            if ($currentLoan == null || $currentLoan->userId != $patron['id']) {
                continue;
            }
            $query = [
                'limit' => '1',
                'query' => '(items="' . $currentLoan->id
                    . '" and action=="Patron info added")'
                    . 'sortBy date/sort.descending'
            ];
            $logResponse = $this->makeRequest(
                'GET',
                '/audit-data/circulation/logs',
                $query
            );
            if ($logResponse->isSuccess()) {
                $log = json_decode($logResponse->getBody());
                if (!empty($log->logRecords)) {
                    $trans += [
                        'patronInfo' => $log->logRecords[0]->description ?? null
                    ];
                }
            }
        }
        return $retVal;
    }
}
