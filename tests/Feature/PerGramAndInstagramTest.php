<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use App\Support\StoreInfo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PerGramAndInstagramTest extends TestCase
{
    use RefreshDatabase;

    private ?string $originalStoreInfo = null;
    private bool $hadStoreInfoFile = false;

    protected function setUp(): void
    {
        parent::setUp();
        $path = StoreInfo::path();
        $this->hadStoreInfoFile = File::exists($path);
        if ($this->hadStoreInfoFile) {
            $this->originalStoreInfo = File::get($path);
        }
    }

    protected function tearDown(): void
    {
        $path = StoreInfo::path();
        if ($this->hadStoreInfoFile && $this->originalStoreInfo !== null) {
            File::put($path, $this->originalStoreInfo);
        } elseif (!$this->hadStoreInfoFile && File::exists($path)) {
            File::delete($path);
        }
        parent::tearDown();
    }

    public function test_instagram_only_displays_on_contact_page(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Buah Impor']);
        Produk::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Anggur Shine Muscat',
            'satuan' => 'gram',
            'harga' => 120,
            'stok' => 2500,
            'aktif' => true,
        ]);

        $this->get('/')->assertStatus(200)
            ->assertDontSee('@rdwbuahsegar2')
            ->assertDontSee('https://www.instagram.com/rdwbuahsegar2/')
            ->assertSee('/gram');

        $this->get('/shop')->assertStatus(200)
            ->assertDontSee('@rdwbuahsegar2')
            ->assertDontSee('https://www.instagram.com/rdwbuahsegar2/')
            ->assertSee('Anggur Shine Muscat')
            ->assertSee('/gram');

        $this->get('/contact')->assertStatus(200)
            ->assertSee('@rdwbuahsegar2')
            ->assertSee('https://www.instagram.com/rdwbuahsegar2/');
    }

    public function test_admin_can_create_update_gram_product_and_update_instagram_info(): void
    {
        $admin = User::create([
            'name' => 'Pak Ridwan',
            'email' => 'admin-test@tokobuahpakridwan.com',
            'password' => 'password',
            'role' => 'admin',
            'aktif' => true,
        ]);
        $kategori = Kategori::create(['nama_kategori' => 'Buah Lokal']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertDontSee('@rdwbuahsegar2');

        $this->actingAs($admin)
            ->post('/admin/products', [
                'nama_produk' => 'Kurma Ajwa Premium',
                'id_kategori' => $kategori->id_kategori,
                'satuan' => 'gram',
                'harga' => 250,
                'stok' => 1500,
                'aktif' => '1',
            ])
            ->assertRedirect('/admin/products');

        $produk = Produk::where('nama_produk', 'Kurma Ajwa Premium')->firstOrFail();
        $this->assertSame('gram', $produk->satuan);
        $this->assertEquals(1500.0, $produk->stok);

        $this->actingAs($admin)
            ->put("/admin/products/{$produk->id_produk}", [
                'nama_produk' => 'Kurma Ajwa Premium',
                'id_kategori' => $kategori->id_kategori,
                'satuan' => 'gram',
                'harga' => 300,
                'stok' => 2000,
                'aktif' => '1',
            ])
            ->assertRedirect('/admin/products');

        $produk->refresh();
        $this->assertEquals(300.0, $produk->harga);
        $this->assertEquals(2000.0, $produk->stok);

        $this->actingAs($admin)
            ->put('/admin/store-info', [
                'judul_halaman' => 'Hubungi Toko Buah Pak Ridwan',
                'deskripsi_singkat' => 'Deskripsi toko.',
                'alamat' => 'Jl. Umban Sari, Pekanbaru',
                'email' => 'admin@tokobuahpakridwan.com',
                'telepon' => '+62 812-3456-7890',
                'catatan_telepon' => 'Layanan Cepat',
                'instagram' => '@rdwbuahsegar2',
                'jam_operasional' => 'Senin - Minggu: 07.30 - 21.30 WIB',
            ])
            ->assertSessionHas('success');

        $this->assertSame('@rdwbuahsegar2', StoreInfo::all()['instagram']);
    }

    public function test_customer_can_order_product_per_gram(): void
    {
        $customerUser = User::create([
            'name' => 'Syafiqah',
            'email' => 'customer-test@example.com',
            'password' => 'password',
            'role' => 'customer',
            'aktif' => true,
        ]);
        Pelanggan::create([
            'user_id' => $customerUser->id,
            'nama_pelanggan' => 'Syafiqah',
            'no_hp' => '081234567890',
            'alamat' => 'Pekanbaru',
        ]);
        $kategori = Kategori::create(['nama_kategori' => 'Buah Berry']);
        $produk = Produk::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Blueberry Segar',
            'satuan' => 'gram',
            'harga' => 400,
            'stok' => 1000,
            'aktif' => true,
        ]);

        $this->actingAs($customerUser)
            ->get("/shop/{$produk->id_produk}")
            ->assertStatus(200)
            ->assertSee('250 gram')
            ->assertDontSee('@rdwbuahsegar2');

        $this->actingAs($customerUser)
            ->post('/cart/add', [
                'id_produk' => $produk->id_produk,
                'jumlah' => 250,
            ])
            ->assertRedirect('/cart');

        $this->actingAs($customerUser)
            ->get('/cart')
            ->assertStatus(200)
            ->assertSee('250')
            ->assertSee('Rp 100.000');

        $this->actingAs($customerUser)
            ->post('/checkout', [
                'metode_ambil' => 'ambil',
                'metode_bayar' => 'cod',
                'no_hp' => '081234567890',
            ])
            ->assertRedirect();

        $produk->refresh();
        $this->assertEquals(750.0, $produk->stok);
    }

    public function test_kasir_can_sell_gram_product_via_pos(): void
    {
        $kasir = User::create([
            'name' => 'Siti Kasir',
            'email' => 'kasir-test@tokobuahpakridwan.com',
            'password' => 'password',
            'role' => 'kasir',
            'aktif' => true,
        ]);
        $kategori = Kategori::create(['nama_kategori' => 'Buah Impor']);
        $produk = Produk::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Ceri Merah',
            'satuan' => 'gram',
            'harga' => 200,
            'stok' => 1000,
            'aktif' => true,
        ]);

        $this->actingAs($kasir)
            ->get('/kasir/pos')
            ->assertStatus(200)
            ->assertDontSee('@rdwbuahsegar2')
            ->assertSee('/gram');

        $response = $this->actingAs($kasir)
            ->post('/kasir/pos', [
                'items' => [
                    [
                        'id_produk' => $produk->id_produk,
                        'jumlah' => 300,
                    ],
                ],
                'metode_bayar' => 'tunai',
                'nominal_bayar' => 60000,
                'nama_pembeli' => 'Budi',
            ]);

        $response->assertRedirect();
        $produk->refresh();
        $this->assertEquals(700.0, $produk->stok);

        $this->actingAs($kasir)
            ->get($response->headers->get('Location'))
            ->assertStatus(200)
            ->assertSee('300 gram')
            ->assertDontSee('@rdwbuahsegar2');
    }
}
