<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\Petugas;
use App\Models\Nota;
use App\Models\DetailNota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LabaRugiTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::create([
            'nama_lengkap' => 'Admin Test',
            'username' => 'admintest',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_laba_rugi_report_with_correct_calculations()
    {
        $admin = $this->createAdminUser();

        // Create Customer & Petugas
        $customer = Customer::create([
            'id_customer' => 'C001',
            'nama_customer' => 'Customer Budi',
        ]);

        $petugas = Petugas::create([
            'id_petugas' => 'P001',
            'nama_petugas' => 'Petugas Andi',
        ]);

        // Create Products (Ayam-1 and Ayam-2) matching dynamic supplier purchase prices
        $barang1 = Barang::create([
            'id_barang' => 'Ayam-1',
            'nama_barang' => 'Ayam Batch 1',
            'stok_barang' => 10,
            'satuan' => 'ekor',
            'harga_beli' => 5000,
            'harga_satuan' => 6000,
        ]);

        $barang2 = Barang::create([
            'id_barang' => 'Ayam-2',
            'nama_barang' => 'Ayam Batch 2',
            'stok_barang' => 10,
            'satuan' => 'ekor',
            'harga_beli' => 5500,
            'harga_satuan' => 6000,
        ]);

        // Create Nota 1 (Ayam-1: 2 units sold)
        $nota1 = Nota::create([
            'id_nota' => 1,
            'tanggal_nota' => '2026-06-10',
            'total' => 12000,
            'id_customer' => 'C001',
            'id_petugas' => 'P001',
        ]);

        DetailNota::create([
            'id_nota' => 1,
            'id_barang' => 'Ayam-1',
            'banyaknya' => 2,
            'jumlah' => 12000,
        ]);

        // Create Nota 2 (Ayam-1: 3 units sold, Ayam-2: 1 unit sold)
        $nota2 = Nota::create([
            'id_nota' => 2,
            'tanggal_nota' => '2026-06-15',
            'total' => 24000,
            'id_customer' => 'C001',
            'id_petugas' => 'P001',
        ]);

        DetailNota::create([
            'id_nota' => 2,
            'id_barang' => 'Ayam-1',
            'banyaknya' => 3,
            'jumlah' => 18000,
        ]);

        DetailNota::create([
            'id_nota' => 2,
            'id_barang' => 'Ayam-2',
            'banyaknya' => 1,
            'jumlah' => 6000,
        ]);

        // Request report page
        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.laba-rugi'));

        $response->assertStatus(200);

        // Omset: 36,000 (12,000 + 18,000 + 6,000)
        // Cost: 30,500 (5 * 5,000 + 1 * 5,500)
        // Laba: 5,500
        $response->assertSee('Rp 36.000');
        $response->assertSee('Rp 30.500');
        $response->assertSee('Rp 5.500');

        $response->assertSee('Ayam-1');
        $response->assertSee('Ayam-2');
        $response->assertSee('Ayam Batch 1');
        $response->assertSee('Ayam Batch 2');
    }

    public function test_laba_rugi_report_date_filtering()
    {
        $admin = $this->createAdminUser();

        Customer::create(['id_customer' => 'C001', 'nama_customer' => 'Customer Budi']);
        Petugas::create(['id_petugas' => 'P001', 'nama_petugas' => 'Petugas Andi']);

        $barang = Barang::create([
            'id_barang' => 'Ayam-1',
            'nama_barang' => 'Ayam Batch 1',
            'stok_barang' => 10,
            'satuan' => 'ekor',
            'harga_beli' => 5000,
            'harga_satuan' => 6000,
        ]);

        // Nota 1 (in range: 2026-06-10)
        Nota::create([
            'id_nota' => 1,
            'tanggal_nota' => '2026-06-10',
            'total' => 12000,
            'id_customer' => 'C001',
            'id_petugas' => 'P001',
        ]);
        DetailNota::create(['id_nota' => 1, 'id_barang' => 'Ayam-1', 'banyaknya' => 2, 'jumlah' => 12000]);

        // Nota 2 (out of range: 2026-06-20)
        Nota::create([
            'id_nota' => 2,
            'tanggal_nota' => '2026-06-20',
            'total' => 18000,
            'id_customer' => 'C001',
            'id_petugas' => 'P001',
        ]);
        DetailNota::create(['id_nota' => 2, 'id_barang' => 'Ayam-1', 'banyaknya' => 3, 'jumlah' => 18000]);

        // Request report page with filter 2026-06-01 to 2026-06-12
        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.laba-rugi', [
                'start_date' => '2026-06-01',
                'end_date' => '2026-06-12'
            ]));

        $response->assertStatus(200);

        // Sales in range: 12,000 (Nota 1 only)
        // Cost in range: 10,000 (2 sold * 5,000)
        // Laba in range: 2,000
        $response->assertSee('Rp 12.000');
        $response->assertSee('Rp 10.000');
        $response->assertSee('Rp 2.000');
        
        // Ensure out of range sales are not shown in totals
        $response->assertDontSee('Rp 30.000'); // total sum of both
    }

    public function test_admin_can_create_product_dynamically_from_faktur_detail()
    {
        $admin = $this->createAdminUser();

        // Create Supplier and Petugas
        \App\Models\Supplier::create([
            'id_supplier' => 'S001',
            'nama_supplier' => 'Supplier Induk',
        ]);

        Petugas::create([
            'id_petugas' => 'P001',
            'nama_petugas' => 'Petugas Andi',
        ]);

        // Create Faktur
        $faktur = \App\Models\Faktur::create([
            'id_faktur' => 10,
            'no_faktur' => 'FAK-123',
            'tanggal_faktur' => '2026-06-16',
            'total' => 0,
            'id_supplier' => 'S001',
            'id_petugas' => 'P001',
        ]);

        \Illuminate\Support\Facades\Storage::fake('public');
        $file = \Illuminate\Http\UploadedFile::fake()->image('ayam.jpg');

        $payload = [
            'id_barang' => 'NEW_PRODUCT',
            'new_id_barang' => 'Ayam-Negeri',
            'new_nama_barang' => 'Ayam Negeri Super',
            'new_satuan' => 'kg',
            'new_harga_jual' => 8000,
            'quantity' => 5,
            'harga_beli' => 7000,
            'new_gambar_barang' => $file,
            'new_is_hidden' => '1',
        ];

        $response = $this->actingAs($admin)
            ->post(route('admin.faktur.detail.store', $faktur->id_faktur), $payload);

        $response->assertRedirect(route('admin.faktur.detail', $faktur->id_faktur));

        // Assert that the new product was automatically created in the DB
        $barang = Barang::find('Ayam-Negeri');
        $this->assertNotNull($barang);
        $this->assertEquals('Ayam Negeri Super', $barang->nama_barang);
        $this->assertEquals('kg', $barang->satuan);
        $this->assertEquals(7000, $barang->harga_beli);
        $this->assertEquals(8000, $barang->harga_satuan);
        $this->assertEquals(5, $barang->stok_barang); // stock updated to match purchased quantity
        $this->assertTrue($barang->is_hidden);
        $this->assertEquals('storage/barang/' . $file->hashName(), $barang->gambar_barang);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists('barang/' . $file->hashName());
    }

    public function test_hidden_products_are_not_returned_in_api_or_order_form()
    {
        $admin = $this->createAdminUser();

        // Create visible product
        Barang::create([
            'id_barang' => 'B-Tampil',
            'nama_barang' => 'Barang Tampil',
            'stok_barang' => 10,
            'satuan' => 'pcs',
            'harga_beli' => 1000,
            'harga_satuan' => 1500,
            'is_hidden' => false,
        ]);

        // Create hidden product
        Barang::create([
            'id_barang' => 'B-Sembunyi',
            'nama_barang' => 'Barang Sembunyi',
            'stok_barang' => 10,
            'satuan' => 'pcs',
            'harga_beli' => 1000,
            'harga_satuan' => 1500,
            'is_hidden' => true,
        ]);

        // Check API response
        $response = $this->get('/api/produk');
        $response->assertStatus(200);
        $response->assertSee('Barang Tampil');
        $response->assertDontSee('Barang Sembunyi');

        // Create customer user
        Customer::create(['id_customer' => 'C001', 'nama_customer' => 'Budi']);
        $user = User::create([
            'nama_lengkap' => 'Budi',
            'username' => 'budi',
            'email' => 'budi@test.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'id_customer' => 'C001',
        ]);

        // Check Customer Order page
        $response = $this->actingAs($user)->get(route('customer.pesanan.create'));
        $response->assertStatus(200);
        $response->assertSee('Barang Tampil');
        $response->assertDontSee('Barang Sembunyi');
    }

    public function test_auto_batching_on_faktur_detail_store_price_change()
    {
        $admin = $this->createAdminUser();

        \App\Models\Supplier::create(['id_supplier' => 'S001', 'nama_supplier' => 'Supplier Induk']);
        Petugas::create(['id_petugas' => 'P001', 'nama_petugas' => 'Petugas Andi']);

        $faktur = \App\Models\Faktur::create([
            'id_faktur' => 10,
            'no_faktur' => 'FAK-123',
            'tanggal_faktur' => '2026-06-16',
            'total' => 0,
            'id_supplier' => 'S001',
            'id_petugas' => 'P001',
        ]);

        $barang = Barang::create([
            'id_barang' => 'BRG001',
            'nama_barang' => 'Barang A',
            'stok_barang' => 5,
            'satuan' => 'pcs',
            'harga_beli' => 5000,
            'harga_satuan' => 6000,
            'is_hidden' => false,
        ]);

        // Purchase same item at a DIFFERENT price (5500)
        $payload = [
            'id_barang' => 'BRG001',
            'quantity' => 10,
            'harga_beli' => 5500,
        ];

        $response = $this->actingAs($admin)
            ->post(route('admin.faktur.detail.store', $faktur->id_faktur), $payload);

        $response->assertRedirect(route('admin.faktur.detail', $faktur->id_faktur));

        // Assert that BRG001-1 was created
        $newBatch = Barang::find('BRG001-1');
        $this->assertNotNull($newBatch);
        $this->assertEquals(5500, $newBatch->harga_beli);
        $this->assertEquals(10, $newBatch->stok_barang);
        $this->assertFalse($newBatch->is_hidden);

        // Assert that the original BRG001 is now hidden
        $barang->refresh();
        $this->assertTrue($barang->is_hidden);
        $this->assertEquals(5, $barang->stok_barang); // old stock remains intact

        // Now purchase at the SAME price (5500) - should NOT create new batch
        $payloadSamePrice = [
            'id_barang' => 'BRG001-1',
            'quantity' => 5,
            'harga_beli' => 5500,
        ];

        $this->actingAs($admin)
            ->post(route('admin.faktur.detail.store', $faktur->id_faktur), $payloadSamePrice);

        $newBatch->refresh();
        $this->assertEquals(15, $newBatch->stok_barang); // 10 + 5
        $this->assertNull(Barang::find('BRG001-2')); // No new batch created

        // Now purchase at another different price (6000) - should create BRG001-2 and hide BRG001-1
        $payloadNewPrice = [
            'id_barang' => 'BRG001-1',
            'quantity' => 8,
            'harga_beli' => 6000,
        ];

        $this->actingAs($admin)
            ->post(route('admin.faktur.detail.store', $faktur->id_faktur), $payloadNewPrice);

        $secondBatch = Barang::find('BRG001-2');
        $this->assertNotNull($secondBatch);
        $this->assertEquals(6000, $secondBatch->harga_beli);
        $this->assertEquals(8, $secondBatch->stok_barang);
        $this->assertFalse($secondBatch->is_hidden);

        $newBatch->refresh();
        $this->assertTrue($newBatch->is_hidden); // BRG001-1 is now hidden
    }

    public function test_auto_batching_on_faktur_detail_update()
    {
        $admin = $this->createAdminUser();

        \App\Models\Supplier::create(['id_supplier' => 'S001', 'nama_supplier' => 'Supplier Induk']);
        Petugas::create(['id_petugas' => 'P001', 'nama_petugas' => 'Petugas Andi']);

        $faktur = \App\Models\Faktur::create([
            'id_faktur' => 11,
            'no_faktur' => 'FAK-124',
            'tanggal_faktur' => '2026-06-16',
            'total' => 0,
            'id_supplier' => 'S001',
            'id_petugas' => 'P001',
        ]);

        $barang = Barang::create([
            'id_barang' => 'BRG002',
            'nama_barang' => 'Barang B',
            'stok_barang' => 5,
            'satuan' => 'pcs',
            'harga_beli' => 5000,
            'harga_satuan' => 6000,
            'is_hidden' => false,
        ]);

        // Add a detail record first
        $detail = \App\Models\DetailFaktur::create([
            'id_faktur' => $faktur->id_faktur,
            'id_barang' => 'BRG002',
            'quantity' => 5,
            'jumlah' => 25000,
        ]);

        // Update detail: change quantity to 8 and price to 5500 (price changed!)
        $payload = [
            'quantity' => 8,
            'harga_beli' => 5500,
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.faktur.detail.update', [$faktur->id_faktur, 'BRG002']), $payload);

        $response->assertRedirect(route('admin.faktur.detail', $faktur->id_faktur));

        // Assert old batch stock decremented by old quantity
        $barang->refresh();
        $this->assertEquals(0, $barang->stok_barang); // 5 - 5 = 0
        $this->assertTrue($barang->is_hidden);

        // Assert new batch BRG002-1 created
        $newBatch = Barang::find('BRG002-1');
        $this->assertNotNull($newBatch);
        $this->assertEquals(5500, $newBatch->harga_beli);
        $this->assertEquals(8, $newBatch->stok_barang);
        $this->assertFalse($newBatch->is_hidden);

        // Assert detail updated to point to new batch
        $detail->refresh();
        $this->assertEquals('BRG002-1', $detail->id_barang);
        $this->assertEquals(8, $detail->quantity);
        $this->assertEquals(44000, $detail->jumlah);
    }
}

