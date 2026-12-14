<?php

namespace Tests\Feature;

use App\Models\LaundryOrder;
use App\Models\LaundryService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminKelolaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function service(array $attributes = []): LaundryService
    {
        return LaundryService::create($attributes + [
            'name' => 'Cuci Reguler',
            'description' => 'Pencucian reguler.',
            'price_per_kg' => 7000,
            'estimated_days' => 3,
            'is_active' => true,
        ]);
    }

    private function order(LaundryService $service, array $attributes = []): LaundryOrder
    {
        $customer = User::factory()->create();

        return LaundryOrder::create($attributes + [
            'order_code' => 'FK-261214-'.strtoupper(substr(md5(uniqid()), 0, 5)),
            'user_id' => $customer->id,
            'laundry_service_id' => $service->id,
            'customer_name' => 'Budi',
            'customer_phone' => '08123456789',
            'pickup_address' => 'Jl. Melati 1',
            'weight_kg' => 2,
            'price_per_kg' => $service->price_per_kg,
            'total_price' => 2 * $service->price_per_kg,
            'status' => 'pending',
        ]);
    }

    public function test_pelanggan_tidak_bisa_membuka_halaman_admin(): void
    {
        $customer = User::factory()->create();
        $order = $this->order($this->service());

        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.services.index'))->assertForbidden();
        $this->actingAs($customer)->patch(route('admin.orders.update', $order), ['status' => 'completed'])->assertForbidden();
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.orders.index'))->assertRedirect(route('login'));
    }

    public function test_admin_melihat_semua_pesanan_dan_bisa_filter_serta_cari(): void
    {
        $service = $this->service();
        $pending = $this->order($service, ['customer_name' => 'Siti Pending']);
        $ready = $this->order($service, ['customer_name' => 'Andi Siap', 'status' => 'ready']);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($pending->order_code)
            ->assertSee($ready->order_code);

        $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'ready']))
            ->assertOk()
            ->assertSee($ready->order_code)
            ->assertDontSee($pending->order_code);

        $this->actingAs($admin)->get(route('admin.orders.index', ['q' => 'Siti']))
            ->assertOk()
            ->assertSee($pending->order_code)
            ->assertDontSee($ready->order_code);

        // Nilai status yang tidak dikenal diabaikan, bukan error.
        $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'ngawur']))->assertOk();
    }

    public function test_admin_melihat_detail_pesanan(): void
    {
        $order = $this->order($this->service());

        $this->actingAs($this->admin())->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Jl. Melati 1');
    }

    public function test_admin_mengubah_status_dan_berat_aktual_menghitung_ulang_total(): void
    {
        $service = $this->service(['price_per_kg' => 7000]);
        $order = $this->order($service);

        // Harga layanan naik setelah pesanan dibuat: pesanan lama tetap pakai harga lama.
        $service->update(['price_per_kg' => 10000]);

        $this->actingAs($this->admin())
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.update', $order), ['status' => 'processing', 'weight_kg' => '3.5'])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('processing', $order->status);
        $this->assertEquals(3.5, (float) $order->weight_kg);
        $this->assertSame(24500, $order->total_price);
    }

    public function test_ubah_status_saja_tidak_mengubah_berat(): void
    {
        $order = $this->order($this->service());

        $this->actingAs($this->admin())->patch(route('admin.orders.update', $order), ['status' => 'ready'])
            ->assertSessionHasNoErrors();

        $order->refresh();
        $this->assertSame('ready', $order->status);
        $this->assertSame(14000, $order->total_price);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $order = $this->order($this->service());

        $this->actingAs($this->admin())->patch(route('admin.orders.update', $order), ['status' => 'hilang'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_pelanggan_melihat_status_yang_diubah_admin(): void
    {
        $order = $this->order($this->service());
        $this->actingAs($this->admin())->patch(route('admin.orders.update', $order), ['status' => 'ready']);

        $this->actingAs($order->user)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Siap diambil');
    }

    public function test_admin_menambah_layanan(): void
    {
        $this->actingAs($this->admin())->post(route('admin.services.store'), [
            'name' => 'Cuci Selimut',
            'description' => 'Khusus selimut dan bed cover.',
            'price_per_kg' => 15000,
            'estimated_days' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('laundry_services', ['name' => 'Cuci Selimut', 'price_per_kg' => 15000, 'is_active' => true]);
    }

    public function test_validasi_layanan(): void
    {
        $this->service(['name' => 'Cuci Reguler']);

        $this->actingAs($this->admin())->post(route('admin.services.store'), [
            'name' => 'Cuci Reguler',
            'price_per_kg' => 0,
            'estimated_days' => 99,
        ])->assertSessionHasErrors(['name', 'price_per_kg', 'estimated_days']);
    }

    public function test_admin_mengubah_layanan_tanpa_bentrok_dengan_namanya_sendiri(): void
    {
        $service = $this->service();

        $this->actingAs($this->admin())->put(route('admin.services.update', $service), [
            'name' => 'Cuci Reguler',
            'description' => 'Deskripsi baru',
            'price_per_kg' => 8000,
            'estimated_days' => 2,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertSame(8000, $service->fresh()->price_per_kg);
    }

    public function test_layanan_nonaktif_tidak_muncul_di_form_pemesanan(): void
    {
        $service = $this->service(['name' => 'Cuci Kilat']);
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.services.toggle', $service));
        $this->assertFalse($service->fresh()->is_active);

        // Opsi layanan di form pemesanan berformat "Nama — Rp.../kg".
        $this->actingAs(User::factory()->create())->get(route('orders.create'))
            ->assertOk()
            ->assertDontSee('Cuci Kilat —');

        $this->actingAs($admin)->patch(route('admin.services.toggle', $service));
        $this->assertTrue($service->fresh()->is_active);
    }

    public function test_layanan_yang_sudah_dipakai_tidak_bisa_dihapus(): void
    {
        $used = $this->service(['name' => 'Dipakai']);
        $this->order($used);
        $unused = $this->service(['name' => 'Belum Dipakai']);
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('admin.services.destroy', $used))->assertSessionHas('error');
        $this->assertDatabaseHas('laundry_services', ['id' => $used->id]);

        $this->actingAs($admin)->delete(route('admin.services.destroy', $unused))->assertSessionHas('success');
        $this->assertDatabaseMissing('laundry_services', ['id' => $unused->id]);
    }

    public function test_halaman_kelola_layanan_dan_dashboard_admin_tampil(): void
    {
        $this->service();
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Kelola Pesanan');
        $this->actingAs($admin)->get(route('admin.services.index'))->assertOk()->assertSee('Cuci Reguler');
        $this->actingAs($admin)->get(route('admin.services.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.services.edit', LaundryService::first()))->assertOk();
    }
}
