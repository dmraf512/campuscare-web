<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'users' => User::count(),
            'mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'lokasi' => Lokasi::count(),
        ];

        $recentUsers = User::latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'role', 'created_at']);

        $recentLocations = Lokasi::latest()
            ->take(5)
            ->get(['id', 'nama', 'jenis', 'keterangan']);

        return view('dashboard.admin', compact(
            'statistics',
            'recentUsers',
            'recentLocations'
        ));
    }
}