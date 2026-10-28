<?php

/**
 * Factory for ILL results objects.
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

use Psr\Container\ContainerInterface;

/**
 * Factory for ILL results objects.
 *
 * @category BOSS
 * @package  Search_Ill
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class ResultsFactory extends \VuFind\Search\Results\ResultsFactory
{
    public function __invoke(
        ContainerInterface $container,
        $requestedName,
        ?array $options = null
    ) {
        $solr = parent::__invoke($container, $requestedName, $options);
        $config = $container->get(\VuFind\Config\ConfigManagerInterface::class)
            ->getConfigObject('SearchIll');
        $solr->setSpellingProcessor(
            new \VuFind\Search\Solr\SpellingProcessor(
                $config->Spelling ?? null,
                $solr->getOptions()->getSpellingNormalizer()
            )
        );
        $solr->setHierarchicalFacetHelper(
            $container->get(\VuFind\Search\Solr\HierarchicalFacetHelper::class)
        );
        return $solr;
    }
}
