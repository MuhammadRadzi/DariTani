<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\FarmerApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsMarketplaceData;
use Tests\TestCase;

class FarmerApplicationTest extends TestCase
{
    use RefreshDatabase, BuildsMarketplaceData;

    private function payload(array $override = []): array
    {
        return array_merge([
            'farm_name'        => 'Kebun Malino Asri',
            'farm_location'    => 'Malino, Gowa',
            'farm_description' => 'Sayur organik dataran tinggi.',
            'address'          => 'Jl. Poros Malino No. 5',
            'whatsapp_number'  => '0812-3456-7890',
        ], $override);
    }

    private function buatAdmin(string $email = 'admin@example.test'): User
    {
        $user = $this->makeUser($email, 'admin');
        Admin::create(['id_user' => $user->id_user, 'permission_level' => 'staff']);

        return $user;
    }

    private function buatPengajuan(User $user, array $override = []): FarmerApplication
    {
        return FarmerApplication::create(array_merge([
            'id_user'         => $user->id_user,
            'whatsapp_number' => '6281234567890',
            'address'         => 'Jl. Uji',
            'farm_name'       => 'Kebun Uji',
            'farm_location'   => 'Malino',
        ], $override));
    }

    // ---------- Customer: ajukan ----------

    public function test_customer_dapat_mengajukan_jadi_petani_dengan_status_pending(): void
    {
        Storage::fake('public');
        $customer = $this->buatCustomer();

        $res = $this->actingAs($customer)->post(route('user.ajukan-petani'), $this->payload([
            'farm_photo' => UploadedFile::fake()->image('kebun.jpg', 200, 200),
        ]));

        $res->assertRedirect(route('user.edit'));
        $res->assertSessionHas('success');

        $app = FarmerApplication::where('id_user', $customer->id_user)->firstOrFail();
        $this->assertSame('pending', $app->status);
        $this->assertSame('6281234567890', $app->whatsapp_number);
        $this->assertNotNull($app->farm_photo);
        Storage::disk('public')->assertExists($app->farm_photo);
        $this->assertStringStartsWith('farmer-applications/', $app->farm_photo);
    }

    public function test_pengajuan_menolak_input_tidak_valid(): void
    {
        Storage::fake('public');
        $customer = $this->buatCustomer();

        $res = $this->actingAs($customer)->post(route('user.ajukan-petani'), $this->payload([
            'farm_name'       => str_repeat('a', 101),
            'whatsapp_number' => 'abc',
            'farm_photo'      => UploadedFile::fake()->create('kebun.svg', 10, 'image/svg+xml'),
        ]));

        $res->assertSessionHasErrors(['farm_name', 'whatsapp_number', 'farm_photo']);
        $this->assertSame(0, FarmerApplication::count());
    }

    public function test_pengajuan_menolak_nomor_wa_yang_terlalu_pendek(): void
    {
        $customer = $this->buatCustomer();

        $res = $this->actingAs($customer)->post(route('user.ajukan-petani'), $this->payload([
            'whatsapp_number' => '08123456',
        ]));

        $res->assertSessionHasErrors('whatsapp_number');
        $this->assertSame(0, FarmerApplication::count());
    }

    public function test_tidak_bisa_mengajukan_lagi_selama_masih_pending(): void
    {
        $customer = $this->buatCustomer();
        $this->buatPengajuan($customer);

        $res = $this->actingAs($customer)->post(route('user.ajukan-petani'), $this->payload());

        $res->assertSessionHasErrors('pengajuan');
        $this->assertSame(1, FarmerApplication::count());
    }

    public function test_pengajuan_rejected_tidak_dihapus_dan_boleh_diajukan_ulang(): void
    {
        $customer = $this->buatCustomer();
        $lama = $this->buatPengajuan($customer, ['status' => 'rejected', 'rejection_reason' => 'Foto kurang jelas']);

        $res = $this->actingAs($customer)->post(route('user.ajukan-petani'), $this->payload());

        $res->assertRedirect(route('user.edit'));
        $this->assertSame(2, FarmerApplication::where('id_user', $customer->id_user)->count());
        $this->assertDatabaseHas('farmer_applications', ['id_application' => $lama->id_application, 'status' => 'rejected']);
    }

    public function test_hanya_role_customer_yang_boleh_mengajukan(): void
    {
        $admin = $this->buatAdmin();
        $this->actingAs($admin)->post(route('user.ajukan-petani'), $this->payload())->assertStatus(403);

        $farmer = $this->makeUser('petani@example.test', 'farmer');
        $this->actingAs($farmer)->post(route('user.ajukan-petani'), $this->payload())
            ->assertRedirect(route('kebun-saya.index'));

        $this->assertSame(0, FarmerApplication::count());
    }

    public function test_halaman_edit_profil_menerima_pengajuan_terakhir(): void
    {
        $customer = $this->buatCustomer();
        $this->buatPengajuan($customer, ['farm_name' => 'Pengajuan Lama', 'status' => 'rejected']);
        $this->buatPengajuan($customer, ['farm_name' => 'Pengajuan Baru']);

        $res = $this->actingAs($customer)->get(route('user.edit'));

        $res->assertStatus(200);
        $res->assertViewHas('latestApplication', fn ($a) => $a->farm_name === 'Pengajuan Baru');
    }

    // ---------- Admin: daftar & tolak ----------

    public function test_admin_melihat_daftar_dengan_pending_paling_atas(): void
    {
        $admin = $this->buatAdmin();
        $c1 = $this->buatCustomer('a@example.test');
        $c2 = $this->buatCustomer('b@example.test');
        $this->buatPengajuan($c1, ['farm_name' => 'Kebun Pending']);
        $this->buatPengajuan($c2, ['farm_name' => 'Kebun Ditolak', 'status' => 'rejected', 'rejection_reason' => 'x']);

        $res = $this->actingAs($admin)->get(route('admin.pengajuan-petani.index'));

        $res->assertStatus(200);
        $res->assertSeeInOrder(['Kebun Pending', 'Kebun Ditolak']);
    }

    public function test_customer_tidak_boleh_membuka_daftar_pengajuan(): void
    {
        $customer = $this->buatCustomer();

        $this->actingAs($customer)->get(route('admin.pengajuan-petani.index'))->assertStatus(403);
    }

    public function test_admin_dapat_menolak_pengajuan_pending(): void
    {
        $adminUser = $this->buatAdmin();
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer);

        $res = $this->actingAs($adminUser)->patch(
            route('admin.pengajuan-petani.reject', $app),
            ['rejection_reason' => 'Foto kebun tidak jelas.'],
        );

        $res->assertRedirect(route('admin.pengajuan-petani.index'));
        $app->refresh();
        $this->assertSame('rejected', $app->status);
        $this->assertSame('Foto kebun tidak jelas.', $app->rejection_reason);
        $this->assertSame($adminUser->admin->id_admin, $app->reviewed_by);
        $this->assertNotNull($app->reviewed_at);
    }

    public function test_penolakan_wajib_menyertakan_alasan(): void
    {
        $adminUser = $this->buatAdmin();
        $app = $this->buatPengajuan($this->buatCustomer());

        $res = $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.reject', $app), []);

        $res->assertSessionHasErrors('rejection_reason');
        $this->assertSame('pending', $app->fresh()->status);
    }

    public function test_pengajuan_yang_sudah_diproses_tidak_bisa_ditolak_lagi(): void
    {
        $adminUser = $this->buatAdmin();
        $app = $this->buatPengajuan($this->buatCustomer(), ['status' => 'approved']);

        $res = $this->actingAs($adminUser)->patch(
            route('admin.pengajuan-petani.reject', $app),
            ['rejection_reason' => 'Terlambat'],
        );

        $res->assertSessionHasErrors('pengajuan');
        $this->assertSame('approved', $app->fresh()->status);
        $this->assertNull($app->fresh()->reviewed_by);
    }

    public function test_user_admin_tanpa_baris_admin_ditolak_403(): void
    {
        $tanpaProfil = $this->makeUser('admin2@example.test', 'admin'); // tidak ada baris di tabel admin
        $app = $this->buatPengajuan($this->buatCustomer());

        $this->actingAs($tanpaProfil)->patch(
            route('admin.pengajuan-petani.reject', $app),
            ['rejection_reason' => 'x'],
        )->assertStatus(403);

        $this->assertSame('pending', $app->fresh()->status);
    }
}
