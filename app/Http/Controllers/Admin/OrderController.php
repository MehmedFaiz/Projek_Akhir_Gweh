<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaundryOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kelola Pesanan (admin): melihat semua pesanan pelanggan,
 * mencari/memfilter, lalu memperbarui status dan berat aktual.
 */
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        if (! is_string($status) || ! isset(LaundryOrder::STATUSES[$status])) {
            $status = null;
        }

        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        $orders = LaundryOrder::with('service')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah pesanan per status, untuk tombol filter.
        $counts = LaundryOrder::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'statuses' => LaundryOrder::STATUSES,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function show(LaundryOrder $order): View
    {
        $order->load(['service', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => LaundryOrder::STATUSES,
        ]);
    }

    public function update(Request $request, LaundryOrder $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(LaundryOrder::STATUSES))],
            'weight_kg' => ['nullable', 'numeric', 'min:0.1', 'max:500'],
        ]);

        $order->status = $data['status'];

        // Berat aktual setelah penimbangan. Total dihitung ulang memakai harga/kg
        // yang tersimpan di pesanan (harga saat pesanan dibuat), bukan harga layanan terbaru.
        if (isset($data['weight_kg'])) {
            $order->weight_kg = (float) $data['weight_kg'];
            $order->total_price = (int) round((float) $data['weight_kg'] * $order->price_per_kg);
        }

        $order->save();

        return back()->with('success', "Pesanan {$order->order_code} berhasil diperbarui.");
    }
}
