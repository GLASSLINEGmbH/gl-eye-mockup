<?php

return [
    /*
    |--------------------------------------------------------------------------
    | System Permissions
    |--------------------------------------------------------------------------
    |
    | A comprehensive list of all permissions available in the system,
    | grouped by resource or domain.
    |
    */
    'permissions' => [
        'users' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
            'delete' => 'roles.permissionLabels.delete',
            'invite' => 'roles.permissionLabels.invite',
        ],
        'roles' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
            'delete' => 'roles.permissionLabels.delete',
        ],
        'catalog' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'manage-products' => 'roles.permissionLabels.manage-products',
            'manage-categories' => 'roles.permissionLabels.manage-categories',
            'manage-pricing' => 'roles.permissionLabels.manage-pricing',
            'delete-pricing' => 'roles.permissionLabels.delete-pricing',
            'translate' => 'roles.permissionLabels.translate',
        ],
        'customers' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
            'delete' => 'roles.permissionLabels.delete',
        ],
        'orders' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
        ],
        'contact-partners' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
            'delete' => 'roles.permissionLabels.delete',
        ],
        'terms-packages' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'manage' => 'roles.permissionLabels.manage',
        ],
        'reference-data' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'manage' => 'roles.permissionLabels.manage',
        ],
        'leads' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
            'delete' => 'roles.permissionLabels.delete',
        ],
        'maps' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'delete' => 'roles.permissionLabels.delete',
        ],
        'offers' => [
            'view-any' => 'roles.permissionLabels.view-any',
            'create' => 'roles.permissionLabels.create',
            'update' => 'roles.permissionLabels.update',
        ],
        'error-logs' => [
            'view-any' => 'roles.permissionLabels.view-any',
        ],
        'custom-products' => [
            'create' => 'roles.permissionLabels.create',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Roles
    |--------------------------------------------------------------------------
    |
    | Default system roles to be seeded.
    |
    */
    'roles' => [
        'super_admin' => [
            'name' => 'Super Admin',
            'description' => 'Full access to the system',
            'is_system' => true,
            'permissions' => ['*'], // Wildcard for all
        ],
        'admin' => [
            'name' => 'Admin',
            'description' => 'Administrator with restricted system access',
            'is_system' => true,
            'permissions' => [
                'users.*',
                'roles.view-any',
                'catalog.view-any',
                'catalog.manage-products',
                'catalog.manage-categories',
                'catalog.manage-pricing',
                'catalog.translate',
                'customers.*',
                'leads.*',
                'maps.*',
                'contact-partners.*',
                'orders.*',
                'offers.*',
                'terms-packages.*',
                'reference-data.*',
                'custom-products.create',
            ],
        ],
        'sales_rep' => [
            'name' => 'Sales Representative',
            'description' => 'Access to customers and orders',
            'is_system' => false,
            'permissions' => [
                'catalog.view-any',
                'customers.view-any',
                'customers.create',
                'customers.update',
                'contact-partners.view-any',
                'contact-partners.view-any',
                'leads.*',
                'maps.view-any',
                'offers.view-any',
                'offers.create',
                'offers.update',
            ],
        ],
        'sales_team_leader' => [
            'name' => 'Sales Team Leader',
            'description' => 'Team leader with full access to customers, maps, and leads',
            'is_system' => false,
            'permissions' => [
                'customers.*',
                'maps.*',
                'leads.*',
            ],
        ],
        'external_sales_rep' => [
            'name' => 'External Sales Representative',
            'description' => 'External sales rep working in the field',
            'is_system' => false,
            'permissions' => [
                // Same as sales_rep
                'catalog.view-any',
                'customers.view-any',
                'customers.create',
                'customers.update',
                'contact-partners.view-any',
                'leads.*',
                'maps.view-any',
                'offers.view-any',
                'offers.create',
                'offers.update',
            ],
        ],
        'price_manager' => [
            'name' => 'Price Manager',
            'description' => 'Can manage pricing and minimum prices',
            'is_system' => false,
            'permissions' => [
                'catalog.view-any',
                'catalog.manage-pricing',
            ],
        ],
    ],
];
