<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            // Statistik Menu
            'totalMenus' => Menu::count(),

            'availableMenus' => Menu::where(
                'is_available', true
            )->count(),

            'unavailableMenus' => Menu::where(
                'is_available', false
            )->count(),

            // Statistik Kategori
            'totalCategories' => Category::count(),

            // Statistik Pengguna
            'totalUsers' => User::count(),

            'totalAdmins' => User::where(
                'role', 'admin'
            )->count(),

            'totalCashiers' => User::where(
                'role', 'kasir'
            )->count(),

        ]);
    }
}
