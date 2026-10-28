<?php

/**
 * Ajax handler for getting data from the HAN-API.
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
 * @package  AjaxHandler
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\AjaxHandler;

use Boss\Config\Client;
use Laminas\Mvc\Controller\Plugin\Params;
use Laminas\View\Renderer\RendererInterface;
use VuFindHttp\HttpService;

/**
 * Ajax handler for getting data from the HAN-API.
 *
 * @category BOSS
 * @package  AjaxHandler
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class GetHanId extends \VuFind\AjaxHandler\AbstractBase
{
    protected Client $client;

    protected HttpService $httpService;

    protected RendererInterface $renderer;

    public function __construct(
        Client $client,
        HttpService $httpService,
        RendererInterface $renderer
    ) {
        $this->client = $client;
        $this->httpService = $httpService;
        $this->renderer = $renderer;
    }

    public function handleRequest(Params $params): array
    {
        $postParams = $params->fromQuery('params');
        $alternative = $params->fromQuery('alternative');
        $baseUrl = $this->client->get('HanApi')->get('url');

        if (empty($baseUrl)) {
            return $this->formatResponse('No han api url configured', 500);
        }

        $raw = $this->doRequest($baseUrl . '/hanapi/action', $postParams);
        $viewParams = $this->getItems($raw, $baseUrl, $alternative);
        $html = $this->renderer->render('ajax/hanLinks.phtml', $viewParams);
        return $this->formatResponse($html, 200);
    }

    protected function doRequest($baseUrl, $params): string
    {
        $httpClient = $this->httpService->createClient();
        $httpClient->setUri($baseUrl);
        $httpClient->setMethod('POST');
        $httpClient->setHeaders([
                'accept' => 'application/json',
                'Content-Type' => 'application/json'
            ]
        );
        $httpClient->setRawBody($params);

        return $httpClient->send()->getBody();
    }

    protected function getItems($rawData, $baseUrl, $alternative): array
    {
        $array = json_decode($rawData, true);
        $array = $array['scripts'] ?? [];
        $retVal = [];
        foreach ($array as $item) {
            if (!isset($item['fulltext'])) {
                continue;
            }
            $url = $baseUrl . $item['fulltext'];
            $title = $item['title'] ?? $url;
            $licenseInfo = $item['permission'] ?? [];
            $licenseActive = $licenseInfo['active'] ?? false;
            $license = $licenseActive
                ? ($licenseInfo['description'] ?? null)
                : null;
            $retVal[] = array_filter(
                compact('url', 'title', 'license')
            );
        }
        return ['data' => $retVal, 'alt' => $alternative];
    }
}
