<?php

return [
    /**
     * Workspace-specific terms package configurations.
     *
     * Each workspace can have a different set of available term options.
     * Options are referenced by their 'code' field from the respective type tables.
     *
     * The seeder will:
     * 1. Load these configurations
     * 2. Find matching term types by code
     * 3. Sync them to the workspace's package via pivot tables
     * 4. Set the first option in each array as the default
     */
    'workspace_defaults' => [

        // ===== DACH Region (Germany, Austria, Switzerland) =====

        'deutschland' => [
            'payment_terms' => ['NET_30', 'NET_14', 'NET_60', 'PREPAYMENT', 'NET_7', 'COD', 'NET_45', 'EOM'],
            'delivery_terms' => ['FCA', 'DAP', 'DDP', 'EXW', 'CPT', 'CIP'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'OVERNIGHT', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'DPAG', 'UPS', 'FEDEX', 'GLS', 'HERMES'],
        ],

        'osterreich' => [
            'payment_terms' => ['NET_30', 'NET_14', 'NET_60', 'PREPAYMENT', 'COD'],
            'delivery_terms' => ['FCA', 'DAP', 'DDP', 'CPT'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'DPAG', 'UPS', 'GLS'],
        ],

        // ===== Western Europe =====

        'frankreich' => [
            'payment_terms' => ['NET_30', 'NET_45', 'NET_60', 'PREPAYMENT', 'EOM'],
            'delivery_terms' => ['FCA', 'DAP', 'DDP', 'EXW'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'UPS', 'FEDEX', 'TNT'],
        ],

        'belgien' => [
            'payment_terms' => ['NET_30', 'NET_60', 'PREPAYMENT', 'EOM'],
            'delivery_terms' => ['FCA', 'DAP', 'DDP'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'UPS', 'FEDEX'],
        ],

        'luxemburg' => [
            'payment_terms' => ['NET_30', 'NET_60', 'PREPAYMENT'],
            'delivery_terms' => ['FCA', 'DAP', 'DDP'],
            'shipping_methods' => ['EXPRESS', 'STANDARD'],
            'shipping_descriptions' => ['DHL', 'UPS'],
        ],

        // ===== Central Europe =====

        'tschechien' => [
            'payment_terms' => ['NET_30', 'NET_14', 'PREPAYMENT', 'NET_60', 'COD'],
            'delivery_terms' => ['FCA', 'DAP', 'CPT', 'EXW'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'GLS', 'UPS'],
        ],

        'slowakei' => [
            'payment_terms' => ['NET_30', 'NET_14', 'PREPAYMENT', 'COD'],
            'delivery_terms' => ['FCA', 'DAP', 'CPT'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'GLS', 'UPS'],
        ],

        'polen' => [
            'payment_terms' => ['NET_30', 'NET_14', 'PREPAYMENT', 'COD', 'NET_60'],
            'delivery_terms' => ['FCA', 'DAP', 'CPT', 'EXW'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'GLS', 'UPS'],
        ],

        // ===== Southern Europe =====

        'italien' => [
            'payment_terms' => ['NET_60', 'NET_30', 'NET_90', 'PREPAYMENT', 'EOM'],
            'delivery_terms' => ['FCA', 'DAP', 'DDP', 'FOB'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT', 'SEA'],
            'shipping_descriptions' => ['DHL', 'UPS', 'FEDEX', 'TNT'],
        ],

        // ===== Eastern Europe =====

        'rumanien' => [
            'payment_terms' => ['NET_30', 'PREPAYMENT', 'NET_60', 'COD'],
            'delivery_terms' => ['FCA', 'DAP', 'EXW', 'CPT'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'UPS', 'GLS'],
        ],

        'bulgarien' => [
            'payment_terms' => ['NET_30', 'PREPAYMENT', 'COD', 'NET_60'],
            'delivery_terms' => ['FCA', 'DAP', 'EXW'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'UPS'],
        ],

        'serbien' => [
            'payment_terms' => ['NET_30', 'PREPAYMENT', 'COD'],
            'delivery_terms' => ['FCA', 'DAP', 'EXW'],
            'shipping_methods' => ['EXPRESS', 'STANDARD', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'UPS'],
        ],

        // ===== Caucasus / Eastern Neighbors =====

        'georgien' => [
            'payment_terms' => ['PREPAYMENT', 'NET_30', 'COD'],
            'delivery_terms' => ['FCA', 'EXW', 'DAP'],
            'shipping_methods' => ['AIR', 'SEA', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'FEDEX'],
        ],

        'russland' => [
            'payment_terms' => ['PREPAYMENT', 'NET_30', 'NET_60'],
            'delivery_terms' => ['FCA', 'DAP', 'EXW', 'FOB'],
            'shipping_methods' => ['AIR', 'SEA', 'FREIGHT'],
            'shipping_descriptions' => ['DHL', 'FEDEX', 'TNT'],
        ],
    ],
];
