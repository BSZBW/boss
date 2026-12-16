<?php

namespace Boss\Module\Config;

$config = [
    'controllers' => [
        'factories' => [
            'Boss\Controller\CoverController' => 'VuFind\Controller\CoverControllerFactory'
        ],
        'aliases' => [
            'VuFind\Controller\CoverController' => 'Boss\Controller\CoverController'
        ]
    ],
    'ils_driver' => [
        'factories' => [
            'Bsz\ILS\Driver\Folio' => 'VuFind\ILS\Driver\FolioFactory'
        ],
        'aliases' => [
            'VuFind\ILS\Driver\Folio' => 'Bsz\ILS\Driver\Folio'
        ]

    ],
    'router' => [
        'routes' => [

        ]
    ],
    'service_manager' => [
        'factories' => [
            'Boss\Config\Client' => 'Boss\Config\ClientFactory',
            'Boss\RecordDriver\PluginManager' => 'VuFind\ServiceManager\AbstractPluginManagerFactory',
            'Boss\Session\Storage' => 'Boss\Session\StorageFactory',
        ],
        'aliases' => [
            'VuFind\RecordDriver\PluginManager' => 'Boss\RecordDriver\PluginManager'
        ],
        'initializers' => [
            'Boss\ServiceManager\ServiceInitializer'
        ]
    ],
    'vufind' => [
        'plugin_managers' => [
            'ajaxhandler' => [
                'factories' => [
                    'Boss\AjaxHandler\DedupCheckbox' => 'Boss\AjaxHandler\DedupCheckboxFactory',
                    'Boss\AjaxHandler\GetHanId' => 'Boss\AjaxHandler\GetHanIdFactory'
                ],
                'aliases' => [
                    'dedupCheckbox' => 'Boss\AjaxHandler\DedupCheckbox',
                    'hanApi' => 'Boss\AjaxHandler\GetHanId'
                ]
            ],
            'auth' => [
                'factories' => [
                    'Boss\Auth\Koha' => 'Boss\Auth\KohaFactory'
                ],
                'aliases' => [
                    'koha' => 'Boss\Auth\Koha',
                ]
            ],
            'recorddriver' => [
                'factories' => [
                    'Boss\RecordDriver\SolrGviMarc' => 'VuFind\RecordDriver\SolrDefaultFactory',
                    'Boss\RecordDriver\SolrFindexMarc' => 'VuFind\RecordDriver\SolrDefaultFactory',
                    'Boss\RecordDriver\Search2GviMarc' => 'VuFind\RecordDriver\Search2DefaultFactory',
                    'Boss\RecordDriver\Search2FindexMarc' => 'VuFind\RecordDriver\Search2DefaultFactory',
                    'Boss\RecordDriver\IllFindexMarc' => 'Boss\RecordDriver\IllDefaultFactory',
                    'Boss\RecordDriver\IllGviMarc' => 'Boss\RecordDriver\IllDefaultFactory'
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
                    'Search2Marc' => 'Boss\RecordDriver\Search2FindexMarc',
                    'IllGviMarcDE101' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE576' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE600' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE601' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE602' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE603' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE604' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE605' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcDE627' => 'Boss\RecordDriver\IllGviMarc',
                    'IllGviMarcATOBV' => 'Boss\RecordDriver\IllGviMarc',
                    'IllMarc' => 'Boss\RecordDriver\IllFindexMarc'
                ],
            ],
            'search_backend' => [
                'factories' => [
                    'Ill' => 'Boss\Search\Factory\IllBackendFactory'
                ]
            ],
            'search_options' => [
                'factories' => [
                    'Boss\Search\Ill\Options' => 'VuFind\Search\Options\OptionsFactory'
                ],
                'aliases' => [
                    'Ill' => 'Boss\Search\Ill\Options'
                ]
            ],
            'search_params' => [
                'factories' => [
                    'Boss\Search\Ill\Params' => 'VuFind\Search\Solr\ParamsFactory'
                ],
                'aliases' => [
                    'Ill' => 'Boss\Search\Ill\Params'
                ]
            ],
            'search_results' => [
                'factories' => [
                    'Boss\Search\Ill\Results' => 'Boss\Search\Ill\ResultsFactory'
                ],
                'aliases' => [
                    'Ill' => 'Boss\Search\Ill\Results'
                ]
            ]
        ]
    ]
];

return $config;
