<?php

namespace Boss\Module\Config;

$config = [
    'controllers' => [
        'factories' => [

        ],
        'aliases' => [

        ]
    ],
    'router' => [
        'routes' => [

        ]
    ],
    'service_manager' => [
        'factories' => [

        ],
        'aliases' => [

        ]
    ],
    'vufind' => [
        'plugin_managers' => [
            'recorddriver' => [
                'factories' => [
                    'Boss\RecordDriver\SolrGviMarc' => 'VuFind\RecordDriver\SolrDefaultFactory',
                    'Boss\RecordDriver\SolrFindexMarc' => 'VuFind\RecordDriver\SolrDefaultFactory',
                    'Boss\RecordDriver\Search2GviMarc' => 'VuFind\RecordDriver\Search2DefaultFactory',
                    'Boss\RecordDriver\Search2FindexMarc' => 'VuFind\RecordDriver\Search2DefaultFactory'
                ],
                'aliases' => [
                    'SolrGviMarcDE101' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE576' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE600' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE601' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE602' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE603' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE604' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE605' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcDE627' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrGviMarcATOBV' => 'Boss\RecordDriver\SolrGviMarc',
                    'SolrMarc' => 'Boss\RecordDriver\SolrFindexMarc',
                    'Search2GviMarcDE101' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE576' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE600' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE601' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE602' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE603' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE604' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE605' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcDE627' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2GviMarcATOBV' => 'Boss\RecordDriver\Search2GviMarc',
                    'Search2Marc' => 'Boss\RecordDriver\Search2FindexMarc'
                ],
            ],
        ]
    ]
];

return $config;
