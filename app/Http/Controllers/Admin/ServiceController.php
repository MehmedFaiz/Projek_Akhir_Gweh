<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaundryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kelola Layanan (admin): tambah, ubah, aktif/nonaktifkan, dan hapus layanan laundry.
 * Layanan nonaktif tidak muncul di form pemesanan pelanggan.
 */
class ServiceController extends Controller
{
    public function index(): View
    {
        $services = LaundryService::withCount('orders')
            ->orderByDesc('is_active')
            ->orderBy('price_per_kg')
            ->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.create', ['service' => new LaundryService(['estimated_days' => 3, 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = LaundryService::create($this->validated($request));

        return redirect()->route('admin.services.index')
            ->with('success', "Layanan {$service->name} berhasil ditambahkan.");
    }

    public function edit(LaundryService $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, LaundryService $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return redirect()->route('admin.services.index')
            ->with('success', "Layanan {$service->name} berhasil diperbarui.");
    }

    public function toggle(LaundryService $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);

        $state = $service->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Layanan {$service->name} {$state}.");
    }

    public function destroy(LaundryService $service): RedirectResponse
    {
        // Layanan yang sudah dipakai pesanan tidak boleh dihapus (foreign key restrictOnDelete),
        // supaya riwayat pesanan pelanggan tetap utuh.
        if ($service->orders()->exists()) {
            return back()->with('error', "Layanan {$service->name} sudah dipakai di pesanan, jadi tidak bisa dihapus. Nonaktifkan saja agar tidak muncul di form pemesanan.");
        }

        $service->delete();

        return back()->with('success', "Layanan {$service->name} berhasil dihapus.");
    }

    private function validated(Request $request, ?LaundryService $service = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('laundry_services', 'name')->ignore($service?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'price_per_kg' => ['required', 'integer', 'min:1', 'max:10000000'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
