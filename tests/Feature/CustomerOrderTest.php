<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomerUser(): User
    {
        Customer::create([
            'id_customer' => 'C001',
            'nama_customer' => 'Budi Santoso',
        ]);

        return User::create([
            'nama_lengkap' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'id_customer' => 'C001',
        ]);
    }

    private function createTestBarang(): array
    {
        $b1 = Barang::create([
            'id_barang' => 'B001',
            'nama_barang' => 'Telur Ayam',
            'stok_barang' => 100,
            'satuan' => 'kg',
            'harga_satuan' => 25000,
        ]);

        $b2 = Barang::create([
            'id_barang' => 'B002',
            'nama_barang' => 'Beras Pandan Wangi',
            'stok_barang' => 50,
            'satuan' => 'karung',
            'harga_satuan' => 120000,
        ]);

        return [$b1, $b2];
    }

    public function test_customer_can_view_order_creation_page()
    {
        $user = $this->createCustomerUser();

        $response = $this->actingAs($user)
            ->get(route('customer.pesanan.create'));

        $response->assertStatus(200);
        $response->assertSee('Buat Pesanan Baru');
    }

    public function test_customer_can_create_order_with_multiple_items()
    {
        Storage::fake('public');
        $user = $this->createCustomerUser();
        $this->createTestBarang();

        $bukti = UploadedFile::fake()->image('bukti.jpg');

        $payload = [
            'items' => [
                ['id_barang' => 'B001', 'banyaknya' => 2],
                ['id_barang' => 'B002', 'banyaknya' => 1],
            ],
            'catatan' => 'Tolong dibungkus rapi',
            'bukti_pembayaran' => $bukti,
        ];

        $response = $this->actingAs($user)
            ->post(route('customer.pesanan.store'), $payload);

        $pesanan = Pesanan::first();
        $this->assertNotNull($pesanan);
        $response->assertRedirect(route('customer.pesanan.show', $pesanan->id_pesanan));

        // Assert header
        $this->assertEquals($user->id_user, $pesanan->id_user);
        $this->assertEquals('Menunggu Konfirmasi', $pesanan->status);
        $this->assertEquals('Tolong dibungkus rapi', $pesanan->catatan);
        $this->assertEquals(170000, $pesanan->total); // (25000*2) + (120000*1)

        // Assert details
        $details = DetailPesanan::where('id_pesanan', $pesanan->id_pesanan)->get();
        $this->assertCount(2, $details);

        $detail1 = $details->where('id_barang', 'B001')->first();
        $this->assertEquals(25000, $detail1->harga_satuan);
        $this->assertEquals(2, $detail1->banyaknya);
        $this->assertEquals(50000, $detail1->jumlah);

        $detail2 = $details->where('id_barang', 'B002')->first();
        $this->assertEquals(120000, $detail2->harga_satuan);
        $this->assertEquals(1, $detail2->banyaknya);
        $this->assertEquals(120000, $detail2->jumlah);
    }

    public function test_stock_is_decremented_on_order_creation()
    {
        Storage::fake('public');
        $user = $this->createCustomerUser();
        $this->createTestBarang();

        $bukti = UploadedFile::fake()->image('bukti.jpg');

        $this->actingAs($user)
            ->post(route('customer.pesanan.store'), [
                'items' => [
                    ['id_barang' => 'B001', 'banyaknya' => 10],
                    ['id_barang' => 'B002', 'banyaknya' => 3],
                ],
                'bukti_pembayaran' => $bukti,
            ]);

        // Stok harus berkurang
        $this->assertEquals(90, Barang::find('B001')->stok_barang);  // 100 - 10
        $this->assertEquals(47, Barang::find('B002')->stok_barang);  // 50 - 3
    }

    public function test_order_rejected_when_stock_insufficient()
    {
        Storage::fake('public');
        $user = $this->createCustomerUser();
        $this->createTestBarang();

        $bukti = UploadedFile::fake()->image('bukti.jpg');

        $response = $this->actingAs($user)
            ->post(route('customer.pesanan.store'), [
                'items' => [
                    ['id_barang' => 'B001', 'banyaknya' => 999],
                ],
                'bukti_pembayaran' => $bukti,
            ]);

        // Order should not be created
        $this->assertNull(Pesanan::first());

        // Stock should remain unchanged
        $this->assertEquals(100, Barang::find('B001')->stok_barang);

        // Should redirect back with error
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_customer_can_create_order_without_payment_proof()
    {
        Storage::fake('public');
        $user = $this->createCustomerUser();
        $this->createTestBarang();

        $payload = [
            'items' => [
                ['id_barang' => 'B001', 'banyaknya' => 2],
            ],
            'catatan' => 'Tolong segera diproses',
        ];

        $response = $this->actingAs($user)
            ->post(route('customer.pesanan.store'), $payload);

        $pesanan = Pesanan::first();
        $this->assertNotNull($pesanan);
        $response->assertRedirect(route('customer.pesanan.show', $pesanan->id_pesanan));

        $this->assertEquals($user->id_user, $pesanan->id_user);
        $this->assertEquals('Menunggu Pembayaran', $pesanan->status);
        $this->assertNull($pesanan->bukti_pembayaran);
        $this->assertEquals(50000, $pesanan->total);

        // Stock is still decremented
        $this->assertEquals(98, Barang::find('B001')->stok_barang);
    }

    public function test_customer_can_upload_payment_proof_later()
    {
        Storage::fake('public');
        $user = $this->createCustomerUser();
        $this->createTestBarang();

        // Create pesanan first
        $pesanan = Pesanan::create([
            'id_user' => $user->id_user,
            'id_customer' => $user->id_customer,
            'status' => 'Menunggu Pembayaran',
            'bukti_pembayaran' => null,
            'total' => 50000,
            'tanggal_pesanan' => now(),
        ]);

        $bukti = UploadedFile::fake()->image('bukti_transfer.jpg');

        $response = $this->actingAs($user)
            ->post(route('customer.pesanan.uploadBukti', $pesanan->id_pesanan), [
                'bukti_pembayaran' => $bukti,
            ]);

        $response->assertRedirect(route('customer.pesanan.show', $pesanan->id_pesanan));
        
        $pesanan->refresh();
        $this->assertEquals('Menunggu Konfirmasi', $pesanan->status);
        $this->assertNotNull($pesanan->bukti_pembayaran);
    }

    public function test_expired_orders_are_cancelled_and_stock_restored()
    {
        $user = $this->createCustomerUser();
        $this->createTestBarang();

        // Create order directly in DB
        $pesanan = Pesanan::create([
            'id_user' => $user->id_user,
            'id_customer' => $user->id_customer,
            'status' => 'Menunggu Pembayaran',
            'bukti_pembayaran' => null,
            'total' => 50000,
            'tanggal_pesanan' => now()->subMinutes(31)->format('Y-m-d H:i:s'),
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_barang' => 'B001',
            'harga_satuan' => 25000,
            'banyaknya' => 2,
            'jumlah' => 50000,
        ]);

        // Stock was decremented during store, let's simulate that:
        $barang = Barang::find('B001');
        $barang->decrement('stok_barang', 2); // was 100, now 98
        $this->assertEquals(98, $barang->stok_barang);

        // Run cancelExpiredOrders
        Pesanan::cancelExpiredOrders();

        $pesanan->refresh();
        $this->assertEquals('Dibatalkan', $pesanan->status);

        // Stock must be restored to 100
        $this->assertEquals(100, Barang::find('B001')->stok_barang);
    }
}
