<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsMarketplaceData;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase, BuildsMarketplaceData;

    public function test_beranda_customer_menampilkan_semua_aktif_dan_daftar_kategori(): void
    {
        $customer = $this->buatCustomer();
        Category::create(['name_category' => 'Sayuran']);
        Category::create(['name_category' => 'Buah-buahan']);

        $res = $this->actingAs($customer)->get(route('user.index'));

        $res->assertStatus(200);
        $res->assertSee('Semua');
        $res->assertSee('Sayuran');
        $res->assertSee('Buah-buahan');
        $res->assertSee('Produk DariTani');
    }

    public function test_admin_dapat_menambah_kategori_dan_muncul_di_beranda_customer(): void
    {
        Storage::fake('public');
        $admin = $this->makeUser('admin@example.test', 'admin');
        $customer = $this->buatCustomer();

        $icon = UploadedFile::fake()->image('rempah.png', 64, 64);

        $res = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name_category' => 'Rempah Segar',
            'description'   => 'Aneka rempah dapur',
            'icon_category' => $icon,
        ]);

        $res->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('category', [
            'name_category' => 'Rempah Segar',
            'description'   => 'Aneka rempah dapur',
        ]);

        $category = Category::where('name_category', 'Rempah Segar')->firstOrFail();
        $this->assertNotNull($category->icon_category);
        Storage::disk('public')->assertExists($category->icon_category);

        $home = $this->actingAs($customer)->get(route('user.index'));
        $home->assertStatus(200);
        $home->assertSee('Rempah Segar');
    }

    public function test_admin_tidak_dapat_menambah_kategori_dengan_nama_duplikat(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        Category::create(['name_category' => 'Sayuran']);

        $res = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name_category' => 'Sayuran',
        ]);

        $res->assertSessionHasErrors('name_category');
    }

    public function test_admin_dapat_mengubah_kategori(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $category = Category::create(['name_category' => 'Sayur Lama', 'description' => 'Lama']);

        $res = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name_category' => 'Sayur Baru',
            'description'   => 'Deskripsi baru',
        ]);

        $res->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('category', [
            'id_category'   => $category->id_category,
            'name_category' => 'Sayur Baru',
            'description'   => 'Deskripsi baru',
        ]);
    }

    public function test_admin_dapat_menghapus_kategori_yang_belum_dipakai(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $category = Category::create(['name_category' => 'Kategori Kosong']);

        $res = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

        $res->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('category', ['id_category' => $category->id_category]);
    }

    public function test_admin_tidak_dapat_menghapus_kategori_yang_masih_digunakan_produk(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $category = Category::create(['name_category' => 'Buah']);
        $this->buatKebunDenganProduk(category: $category);

        $res = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

        $res->assertSessionHasErrors('kategori');
        $this->assertDatabaseHas('category', ['id_category' => $category->id_category]);
    }

    public function test_non_admin_tidak_dapat_mengakses_manajemen_kategori(): void
    {
        $customer = $this->buatCustomer();

        $this->actingAs($customer)
            ->get(route('admin.categories.index'))
            ->assertStatus(403);
    }

    public function test_filter_kategori_menampilkan_judul_dinamis_dan_abaikan_produk_tidak_tersedia(): void
    {
        $customer = $this->buatCustomer();
        $catSayur = Category::create(['name_category' => 'Sayuran']);

        $kebunAktif = $this->buatKebunDenganProduk(nameFarm: 'Kebun Aktif', category: $catSayur);
        $kebunHabis = $this->buatKebunDenganProduk(nameFarm: 'Kebun Habis', category: $catSayur);

        Product::where('id_farm', $kebunHabis->id_farm)->update(['stock_qty' => 0]);

        $res = $this->actingAs($customer)->get(route('user.index', ['kategori' => $catSayur->id_category]));

        $res->assertStatus(200);
        $res->assertSee('Produk DariTani – Sayuran');
        $res->assertSee('Kebun Aktif');
        $res->assertDontSee('Kebun Habis');
    }

    public function test_filter_kategori_kosong_menampilkan_pesan_empty_state_prd(): void
    {
        $customer = $this->buatCustomer();
        $catKosong = Category::create(['name_category' => 'Biji-bijian']);

        $res = $this->actingAs($customer)->get(route('user.index', ['kategori' => $catKosong->id_category]));

        $res->assertStatus(200);
        $res->assertSee('Belum ada produk pada kategori ini.');
    }

    public function test_product_get_by_category_hanya_mengembalikan_produk_tersedia(): void
    {
        $catSayur = Category::create(['name_category' => 'Sayuran']);
        $catBuah  = Category::create(['name_category' => 'Buah']);

        $kebunSayur = $this->buatKebunDenganProduk(nameProduct: 'Bayam Segar', category: $catSayur);
        $kebunHabis = $this->buatKebunDenganProduk(nameProduct: 'Kangkung Habis', category: $catSayur);
        $this->buatKebunDenganProduk(nameProduct: 'Jeruk Manis', category: $catBuah);

        Product::where('id_farm', $kebunHabis->id_farm)->update(['is_available' => false]);

        $hasil = Product::getByCategory($catSayur->id_category);

        $this->assertCount(1, $hasil);
        $this->assertSame('Bayam Segar', $hasil->first()->product_name);
        $this->assertSame($kebunSayur->id_farm, $hasil->first()->id_farm);
    }

    public function test_login_admin_diarahkan_ke_manajemen_kategori(): void
    {
        $this->makeUser('admin@example.test', 'admin');

        $this->post(route('login.submit'), [
            'email_user' => 'admin@example.test',
            'password'   => 'password123',
        ])->assertRedirect(route('admin.categories.index'));
    }

    public function test_admin_yang_sudah_login_membuka_login_diarahkan_ke_manajemen_kategori(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.categories.index'));
    }

    public function test_admin_tidak_dapat_mengunggah_ikon_svg(): void
    {
        Storage::fake('public');
        $admin = $this->makeUser('admin@example.test', 'admin');

        $res = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name_category' => 'Uji SVG',
            'icon_category' => UploadedFile::fake()->create('x.svg', 1, 'image/svg+xml'),
        ]);

        $res->assertSessionHasErrors('icon_category');
    }
}
