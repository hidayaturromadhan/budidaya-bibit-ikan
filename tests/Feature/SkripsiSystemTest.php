<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\FishSeed;
use App\Models\FishSeedSize;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class SkripsiSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected User $otherCustomer;
    protected FishSeed $fishSeed;
    protected FishSeedSize $seedSize;
    protected Stock $stock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->customer = User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'user@user.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $this->otherCustomer = User::create([
            'name' => 'Pelanggan Lain',
            'email' => 'lain@user.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $this->fishSeed = FishSeed::create([
            'name' => 'Ikan Lele Sangkuriang',
            'description' => 'Bibit lele unggulan sehat dan cepat besar.',
            'category' => 'Ikan Lele',
            'is_active' => true,
        ]);

        $this->seedSize = FishSeedSize::create([
            'fish_seed_id' => $this->fishSeed->id,
            'size_label' => '2-3 cm',
            'price' => 150,
        ]);

        $this->stock = Stock::create([
            'fish_seed_size_id' => $this->seedSize->id,
            'quantity' => 5000,
        ]);
    }

    // =========================================================================
    // KELOMPOK 1: PENGUJIAN FUNGSIONAL (BLACK BOX TESTING)
    // =========================================================================

    public function test_01_halaman_beranda_dan_katalog_produk_tampil(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Ikan Lele Sangkuriang');
        $this->get('/katalog')->assertStatus(200)->assertSee('Ikan Lele Sangkuriang');
        $this->get('/katalog/' . $this->fishSeed->id)->assertStatus(200)->assertSee('2-3 cm');
    }

    public function test_02_pencarian_dan_filter_kategori_katalog(): void
    {
        FishSeed::create([
            'name' => 'Ikan Gurame Soang',
            'category' => 'Ikan Gurame',
            'is_active' => true,
        ]);

        $this->get('/katalog?search=Lele')
            ->assertStatus(200)
            ->assertSee('Ikan Lele Sangkuriang')
            ->assertDontSee('Ikan Gurame Soang');

        $this->get('/katalog?category=' . urlencode('Ikan Gurame'))
            ->assertStatus(200)
            ->assertSee('Ikan Gurame Soang')
            ->assertDontSee('Ikan Lele Sangkuriang');
    }

    public function test_03_kelola_keranjang_dan_validasi_stok(): void
    {
        // Tambah ke keranjang valid
        $this->actingAs($this->customer)
            ->post('/cart/add', [
                'fish_seed_size_id' => $this->seedSize->id,
                'quantity' => 500,
            ])
            ->assertRedirect();

        $this->actingAs($this->customer)
            ->get('/cart')
            ->assertStatus(200)
            ->assertSee('Ikan Lele Sangkuriang');

        // Tambah melebihi stok ditolak
        $this->actingAs($this->customer)
            ->post('/cart/add', [
                'fish_seed_size_id' => $this->seedSize->id,
                'quantity' => 99999,
            ])
            ->assertSessionHas('error');

        // Update qty keranjang
        $this->actingAs($this->customer)
            ->put('/cart/update/' . $this->seedSize->id, ['quantity' => 1000])
            ->assertRedirect(route('cart.index'));

        $this->assertEquals(1000, session('cart')[$this->seedSize->id]['quantity']);

        // Hapus item keranjang
        $this->actingAs($this->customer)
            ->delete('/cart/remove/' . $this->seedSize->id)
            ->assertRedirect(route('cart.index'));

        $this->assertEmpty(session('cart'));
    }

    public function test_04_api_wilayah_dan_cek_ongkir_dummy(): void
    {
        $this->get('/api/provinces')->assertStatus(200)->assertJsonStructure([['province_id', 'province']]);
        $this->get('/api/cities/14')->assertStatus(200);

        $this->postJson('/api/check-ongkir', [
            'destination' => '14.03',
            'weight' => 1000,
            'courier' => 'tiki',
        ])->assertStatus(200)->assertJsonFragment(['service' => 'TIKI REG']);
    }

    public function test_05_checkout_membuat_order_address_dan_payment(): void
    {
        $this->actingAs($this->customer)->post('/cart/add', [
            'fish_seed_size_id' => $this->seedSize->id,
            'quantity' => 500,
        ]);

        $response = $this->actingAs($this->customer)->post('/checkout', [
            'recipient_name' => 'Faldiansyah Kesuma',
            'phone' => '081234567890',
            'full_address' => 'Jl. Bathin Alam, Bengkalis, Riau',
            'postal_code' => '28711',
            'expedition_name' => 'tiki',
            'shipping_service' => 'TIKI REG',
            'shipping_cost' => 17000,
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(92000, (int) $order->total_amount); // (500 * 150) + 17000
        $this->assertEquals('TIKI', $order->expedition_name);

        $this->assertDatabaseHas('addresses', [
            'user_id' => $this->customer->id,
            'recipient_name' => 'Faldiansyah Kesuma',
        ]);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status' => 'menunggu',
        ]);

        $response->assertRedirect(route('checkout.payment', $order->id));
    }

    public function test_06_admin_kelola_bibit_ukuran_stok_pesanan_dan_laporan(): void
    {
        // Admin dashboard & chart API
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/dashboard/chart-data')->assertStatus(200)
            ->assertJsonStructure(['stats' => ['totalOrders', 'totalRevenue', 'activeCustomers'], 'chart' => ['labels', 'data']]);

        // Tambah bibit ikan
        $this->actingAs($this->admin)->post('/admin/fish-seeds', [
            'name' => 'Ikan Patin Siam',
            'category' => 'Ikan Patin',
            'description' => 'Bibit patin siam sehat',
            'is_active' => 1,
        ])->assertRedirect(route('admin.fish-seeds.index'));
        $this->assertDatabaseHas('fish_seeds', ['name' => 'Ikan Patin Siam']);

        // Tambah ukuran
        $patin = FishSeed::where('name', 'Ikan Patin Siam')->first();
        $this->actingAs($this->admin)->post('/admin/fish-seed-sizes', [
            'fish_seed_id' => $patin->id,
            'size_label' => '3-5 cm',
            'price' => 450,
        ])->assertRedirect(route('admin.fish-seed-sizes.index'));
        $this->assertDatabaseHas('fish_seed_sizes', ['fish_seed_id' => $patin->id, 'size_label' => '3-5 cm']);

        // Update stok masuk + mutasi
        $this->actingAs($this->admin)->post('/admin/stocks', [
            'fish_seed_size_id' => $this->seedSize->id,
            'type' => 'in',
            'quantity' => 1000,
            'note' => 'Panen Kolam A',
        ])->assertRedirect(route('admin.stocks.index'));

        $this->stock->refresh();
        $this->assertEquals(6000, $this->stock->quantity);
        $this->assertDatabaseHas('stock_movements', ['note' => 'Panen Kolam A', 'type' => 'in', 'quantity' => 1000]);

        // Admin kelola pesanan & update resi
        $address = Address::create([
            'user_id' => $this->customer->id,
            'recipient_name' => 'Budi',
            'phone' => '08123456',
            'full_address' => 'Bengkalis',
        ]);
        $order = Order::create([
            'user_id' => $this->customer->id,
            'status' => 'diproses',
            'total_amount' => 92000,
            'shipping_cost' => 17000,
            'shipping_address_id' => $address->id,
            'expedition_name' => 'TIKI',
            'shipping_service' => 'TIKI REG',
        ]);
        Payment::create(['order_id' => $order->id, 'method' => 'Midtrans', 'status' => 'berhasil']);

        $this->actingAs($this->admin)->put('/admin/orders/' . $order->id, [
            'status' => 'dikirim',
            'tracking_number' => 'TIKI-88990011',
        ])->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertEquals('dikirim', $order->status);
        $this->assertEquals('TIKI-88990011', $order->tracking_number);

        // Admin lihat laporan
        $this->actingAs($this->admin)->get('/admin/reports')->assertStatus(200)->assertSee('Laporan Penjualan');
    }

    // =========================================================================
    // KELOMPOK 2: PENGUJIAN AUTENTIKASI SSO GOOGLE & LOGIN
    // =========================================================================

    public function test_07_redirect_sso_google_mengarah_ke_oauth_google(): void
    {
        $response = $this->get('/auth/google');
        $response->assertStatus(302);
        $this->assertStringContainsString('accounts.google.com', $response->headers->get('Location'));
    }

    public function test_08_callback_sso_google_membuat_akun_pelanggan_baru(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google-uid-999001');
        $abstractUser->shouldReceive('getName')->andReturn('Faldiansyah SSO');
        $abstractUser->shouldReceive('getEmail')->andReturn('faldi.sso@gmail.com');

        Socialite::shouldReceive('driver->user')->once()->andReturn($abstractUser);

        $response = $this->get('/auth/google/callback');
        $response->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'faldi.sso@gmail.com',
            'google_id' => 'google-uid-999001',
            'role' => 'customer',
            'password' => null,
        ]);
    }

    public function test_09_callback_sso_google_menautkan_akun_yang_sudah_ada(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google-uid-existing');
        $abstractUser->shouldReceive('getName')->andReturn('Pelanggan Uji');
        $abstractUser->shouldReceive('getEmail')->andReturn('user@user.com');

        Socialite::shouldReceive('driver->user')->once()->andReturn($abstractUser);

        $this->get('/auth/google/callback')->assertRedirect('/');

        $this->customer->refresh();
        $this->assertEquals('google-uid-existing', $this->customer->google_id);
        $this->assertAuthenticatedAs($this->customer);
    }

    public function test_10_callback_sso_google_gagal_ditangani_dengan_aman(): void
    {
        Socialite::shouldReceive('driver->user')->once()->andThrow(new \Exception('Invalid OAuth State'));

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_11_login_manual_berhasil_sesuai_peran(): void
    {
        // Login valid admin
        $this->post('/login', ['email' => 'admin@admin.com', 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($this->admin);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Login valid customer
        $this->post('/login', ['email' => 'user@user.com', 'password' => 'password'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($this->customer);
        $this->post('/logout');
    }

    public function test_11b_rate_limiting_brute_force_login(): void
    {
        // Rate limiting brute force (5 kali gagal -> ke-6 diblokir HTTP 429)
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', ['email' => 'admin@admin.com', 'password' => 'salah-' . $i])
                ->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => 'admin@admin.com', 'password' => 'salah-6'])
            ->assertStatus(429);
    }

    // =========================================================================
    // KELOMPOK 3: PENGUJIAN KONTROL AKSES (RBAC) & KEAMANAN APLIKASI WEB
    // =========================================================================

    public function test_12_pembatasan_akses_berbasis_peran_dan_akses_tanpa_login(): void
    {
        // Guest dialihkan ke /login
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/cart')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');

        // Pelanggan dilarang mengakses panel Admin (HTTP 403)
        $this->actingAs($this->customer)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($this->customer)->get('/admin/fish-seeds')->assertStatus(403);
        $this->actingAs($this->customer)->get('/admin/stocks')->assertStatus(403);
        $this->actingAs($this->customer)->get('/admin/orders')->assertStatus(403);
        $this->actingAs($this->customer)->get('/admin/reports')->assertStatus(403);

        // Admin dilarang mengakses dashboard khusus pelanggan (HTTP 403)
        $this->actingAs($this->admin)->get('/dashboard')->assertStatus(403);
    }

    public function test_13_proteksi_anti_idor_kepemilikan_pesanan(): void
    {
        $addressB = Address::create([
            'user_id' => $this->otherCustomer->id,
            'recipient_name' => 'Pelanggan Lain',
            'phone' => '0899999',
            'full_address' => 'Pekanbaru',
        ]);
        $orderB = Order::create([
            'user_id' => $this->otherCustomer->id,
            'status' => 'pending',
            'total_amount' => 50000,
            'shipping_cost' => 10000,
            'shipping_address_id' => $addressB->id,
        ]);
        Payment::create(['order_id' => $orderB->id, 'method' => 'Midtrans', 'status' => 'menunggu']);

        // Customer A mencoba buka halaman pembayaran Order milik Customer B -> ditolak 403
        $this->actingAs($this->customer)->get('/payment/' . $orderB->id)->assertStatus(403);

        // Dashboard Customer A tidak menampilkan pesanan milik Customer B
        $this->actingAs($this->customer)->get('/dashboard')
            ->assertStatus(200)
            ->assertDontSee('#0000' . $orderB->id);
    }

    public function test_14_proteksi_sql_injection_xss_dan_enkripsi_password(): void
    {
        // SQL Injection payload pada pencarian katalog tidak mengeksekusi SQL mentah
        $this->get("/katalog?search=' OR '1'='1")
            ->assertStatus(200)
            ->assertDontSee('Ikan Lele Sangkuriang');

        // XSS payload di-escape sebagai teks biasa (htmlspecialchars) oleh Blade
        $xss = '<script>alert("XSS")</script>';
        $response = $this->get('/katalog?search=' . urlencode($xss));
        $response->assertStatus(200);
        $response->assertDontSee($xss, false);

        // Password tersimpan ter-hash Bcrypt bukan plaintext
        $this->assertNotEquals('password', $this->admin->password);
        $this->assertTrue(Hash::check('password', $this->admin->password));
    }

    // =========================================================================
    // KELOMPOK 4: PENGUJIAN INTEGRASI PAYMENT GATEWAY (MIDTRANS)
    // =========================================================================

    private function createPendingOrder(int $qty = 500): array
    {
        $address = Address::create([
            'user_id' => $this->customer->id,
            'recipient_name' => 'Pembeli Midtrans',
            'phone' => '0812345',
            'full_address' => 'Bengkalis',
        ]);
        $order = Order::create([
            'user_id' => $this->customer->id,
            'status' => 'pending',
            'total_amount' => ($qty * 150) + 17000,
            'shipping_cost' => 17000,
            'shipping_address_id' => $address->id,
            'expedition_name' => 'TIKI',
            'shipping_service' => 'TIKI REG',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'fish_seed_size_id' => $this->seedSize->id,
            'quantity' => $qty,
            'price' => 150,
        ]);
        $payment = Payment::create([
            'order_id' => $order->id,
            'method' => 'Midtrans',
            'status' => 'menunggu',
        ]);

        return [$order, $payment];
    }

    private function signMidtrans(string $orderId, string $statusCode, string $grossAmount): string
    {
        $serverKey = config('midtrans.server_key') ?: 'test-server-key';
        config(['midtrans.server_key' => $serverKey]);
        return hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
    }

    public function test_15_webhook_midtrans_settlement_idempotency_dan_signature_palsu(): void
    {
        [$order, $payment] = $this->createPendingOrder(500);
        $midtransOrderId = $order->id . '-1796000001';
        $gross = '92000.00';

        // 1. Signature palsu ditolak 403
        $this->postJson('/api/midtrans/webhook', [
            'order_id' => $midtransOrderId,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => 'signature-palsu-12345',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        $this->assertEquals('menunggu', $payment->fresh()->status);

        // 2. Signature valid dengan status settlement -> lunas, order diproses, stok berkurang
        $sig = $this->signMidtrans($midtransOrderId, '200', $gross);
        $this->postJson('/api/midtrans/webhook', [
            'order_id' => $midtransOrderId,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-mid-001',
        ])->assertStatus(200)->assertJson(['message' => 'Webhook processed']);

        $this->assertEquals('berhasil', $payment->fresh()->status);
        $this->assertEquals('diproses', $order->fresh()->status);
        $this->assertEquals(4500, $this->stock->fresh()->quantity); // 5000 - 500
        $this->assertDatabaseHas('stock_movements', [
            'fish_seed_size_id' => $this->seedSize->id,
            'type' => 'out',
            'quantity' => 500,
        ]);

        // 3. Idempotency: webhook ganda diabaikan dan stok tidak berkurang dua kali
        $this->postJson('/api/midtrans/webhook', [
            'order_id' => $midtransOrderId,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-mid-001',
        ])->assertStatus(200)->assertJson(['message' => 'Payment already processed']);

        $this->assertEquals(4500, $this->stock->fresh()->quantity);
    }

    public function test_16_webhook_midtrans_pending_expire_dan_cancel(): void
    {
        // Pending
        [$order1, $payment1] = $this->createPendingOrder(500);
        $id1 = $order1->id . '-1796000002';
        $sig1 = $this->signMidtrans($id1, '201', '92000.00');
        $this->postJson('/api/midtrans/webhook', [
            'order_id' => $id1,
            'status_code' => '201',
            'gross_amount' => '92000.00',
            'signature_key' => $sig1,
            'transaction_status' => 'pending',
        ])->assertStatus(200);
        $this->assertEquals('menunggu', $payment1->fresh()->status);

        // Expire -> kedaluwarsa & order dibatalkan
        $sigExp = $this->signMidtrans($id1, '202', '92000.00');
        $this->postJson('/api/midtrans/webhook', [
            'order_id' => $id1,
            'status_code' => '202',
            'gross_amount' => '92000.00',
            'signature_key' => $sigExp,
            'transaction_status' => 'expire',
        ])->assertStatus(200);
        $this->assertEquals('kedaluwarsa', $payment1->fresh()->status);
        $this->assertEquals('dibatalkan', $order1->fresh()->status);

        // Cancel -> gagal & order dibatalkan
        [$order2, $payment2] = $this->createPendingOrder(500);
        $id2 = $order2->id . '-1796000003';
        $sigCan = $this->signMidtrans($id2, '202', '92000.00');
        $this->postJson('/api/midtrans/webhook', [
            'order_id' => $id2,
            'status_code' => '202',
            'gross_amount' => '92000.00',
            'signature_key' => $sigCan,
            'transaction_status' => 'cancel',
        ])->assertStatus(200);
        $this->assertEquals('gagal', $payment2->fresh()->status);
        $this->assertEquals('dibatalkan', $order2->fresh()->status);
    }
}
