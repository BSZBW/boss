<?php

/**
 * Model for K10plus-Zentral based Solr records.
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
 * @package  RecordDriver
 * @author   Cornelius Hertfelder <cornelius.hertfelder@bsz-bw.de>
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\RecordDriver;

/**
 * Model for K10plus-Zentral based Solr records.
 *
 * @category BOSS
 * @package  RecordDriver
 * @author   Cornelius Hertfelder <cornelius.hertfelder@bsz-bw.de>
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class SolrFindexMarc extends AbstractBossSolrMarc
{

    public function getIndexName(): string
    {
        return 'K10plusZentral';
    }

    protected function getLocalHoldingsField(): string
    {
        return '980';
    }


    protected function getMappingForLocalHoldings(): array
    {
        return [
            'x' => 'isil',
            'd' => 'call_number',
            'z' => 'issue'
        ];
    }


}
