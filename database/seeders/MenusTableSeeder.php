<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenusTableSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'code' => 'dashboard',
                'title' => 'Dashboard',
                'route_name' => 'dashboard',
                'component' => null,
                'icon' => 'LayoutDashboard',
                'url' => '/dashboard',
                'sort_order' => 1,
            ],
            [
                'code' => 'projects',
                'title' => 'Projects',
                'route_name' => 'projects.index',
                'component' => null,
                'icon' => 'FolderKanban',
                'url' => '/projects',
                'sort_order' => 2,
            ],
            [
                'code' => 'users',
                'title' => 'Users',
                'route_name' => 'users.index',
                'component' => null,
                'icon' => 'Users',
                'url' => '/users',
                'sort_order' => 3,
            ],
            [
                'code' => 'reports',
                'title' => 'Reports',
                'route_name' => 'reports.index',
                'component' => null,
                'icon' => 'ChartColumn',
                'url' => '/reports',
                'sort_order' => 4,
            ],
            [
                'code' => 'documents',
                'title' => 'Documents',
                'route_name' => 'documents.index',
                'component' => null,
                'icon' => 'FileText',
                'url' => '/documents',
                'sort_order' => 5,
            ],
            [
                'code' => 'settings',
                'title' => 'Settings',
                'route_name' => 'settings.index',
                'component' => null,
                'icon' => 'Settings',
                'url' => '/settings',
                'sort_order' => 6,
            ],
            [
                'parent_id' => '6',
                'code' => 'menu-access',
                'title' => 'Menu Access',
                'route_name' => 'settings.menu-access',
                'component' => null,
                'icon' => 'Settings',
                'url' => '/settings/menu-access',
                'sort_order' => 7,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['code' => $menu['code']],
                array_merge($menu, [
                    'parent_id' => null,
                    'permission_id' => null,
                    'is_visible' => true,
                    'is_active' => true,
                ])
            );
        }
    }
}