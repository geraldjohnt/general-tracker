<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Http\JsonResponse;

class RolesController extends Controller
{
    /**
     * Display a listing of active roles.
     */
    public function getRoles(): JsonResponse
    {
        $roles = Role::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'description',
                'is_active',
            ]);

        return response()->json($roles);
    }
}
