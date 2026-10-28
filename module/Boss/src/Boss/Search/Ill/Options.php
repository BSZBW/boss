<?php

/**
 * Search Options for the Solr Index used for ILL.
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
 * @package  Search_Ill
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\Search\Ill;

use VuFind\Config\ConfigManagerInterface;

/**
 * Search Options for the Solr Index used for ILL.
 *
 * @category BOSS
 * @package  Search_Ill
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class Options extends \VuFind\Search\Solr\Options
{
    /**
     * Constructor
     *
     * @param ConfigManagerInterface $configManager Config manager
     */
    public function __construct(ConfigManagerInterface $configManager)
    {
        $this->mainIni = $this->searchIni = $this->facetsIni = 'SearchIll';
        parent::__construct($configManager);
    }

    /**
     * Return the route name for the facet list action. Returns false to cover
     * unimplemented support.
     *
     * @return string|bool
     */
    public function getFacetListAction()
    {
        return 'ill-facetlist';
    }

    /**
     * Return the route name for the versions search action or false if disabled.
     *
     * @return string|bool
     */
    public function getVersionsAction()
    {
        return $this->displayRecordVersions ? 'ill-versions' : false;
    }

    /**
     * Return the route name for the search results action.
     *
     * @return string
     */
    public function getSearchAction()
    {
        return 'ill-results';
    }

    /**
     * Return the route name of the action used for performing advanced searches.
     * Returns false if the feature is not supported.
     *
     * @return string|bool
     */
    public function getAdvancedSearchAction()
    {
        return 'ill-advanced';
    }
}
