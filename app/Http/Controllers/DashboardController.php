<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use App\Models\LaundryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $orders = LaundryOrder::where('user_id', $userId);

        $stats = [
            'total'     => (clone $orders)->count(),
            'aktif'     => (clone $orders)->whereIn('status', ['pending', 'processing', 'ready'])->count(),
            'selesai'   => (clone $orders)->where('status', 'completed')->count(),
            'pengeluaran' => (int) (clone $orders)->where('status', '!=', 'cancelled')->sum('total_price'),
        ];

        $recentOrders = LaundryOrder::with('service')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $services = LaundryService::where('is_active', true)
            ->orderBy('price_per_kg')
            ->take(3)
            ->get();

        return view('dashboard', compact('stats', 'recentOrders', 'services'));
    }
}
