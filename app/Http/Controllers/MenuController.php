<?php

namespace App\Http\Controllers;

use App\Services\MenuService;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(
        protected MenuService $menuService
    ) {
    }

    /**
     * Display the sidebar menus.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            $this->menuService->getSidebarMenus()
        );
    }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'menus' => fn () => app(MenuService::class)->getSidebarMenus(),
        ]);
    }
}
