<?php

namespace App\Services;

use App\Models\Menu;

class MenuService
{
    public function getSidebarMenus()
    {
        return Menu::query()
            ->whereNull('parent_id')
            ->where('is_visible', true)
            ->where('is_active', true)
            ->with([
                'children' => function ($query) {
                    $query->where('is_visible', true)
                        ->where('is_active', true)
                        ->orderBy('sort_order');
                }
            ])
            ->orderBy('sort_order')
            ->get([
                'id',
                'parent_id',
                'code',
                'title',
                'route_name',
                'component',
                'icon',
                'url',
                'permission_id',
                'sort_order',
            ]);
    }
}