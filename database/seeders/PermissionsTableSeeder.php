<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard',
            'projects',
            'users',
            'reports',
            'documents',
            'settings',
        ];

        $actions = [
            'view' => 'View',
            'create' => 'Create',
            'update' => 'Update',
            'delete' => 'Delete',
        ];

        $sortOrder = 1;

        foreach ($modules as $module) {
            foreach ($actions as $action => $label) {

                Permission::updateOrCreate(
                    [
                        'code' => "{$module}.{$action}",
                    ],
                    [
                        'module' => $module,
                        'action' => $action,
                        'description' => "{$label} " . ucfirst($module),
                        'sort_order' => $sortOrder++,
                        'is_active' => true,
                    ]
                );

            }
        }
    }
}