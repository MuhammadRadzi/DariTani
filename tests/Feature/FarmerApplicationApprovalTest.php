<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Farm;
use App\Models\Farmer;
use App\Models\FarmerApplication;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsMarketplaceData;
use Tests\TestCase;

class FarmerApplicationApprovalTest extends TestCase
{
    use RefreshDatabase, BuildsMarketplaceData;

    private function buatAdmin(string $email = 'admin@example.test'): User
    {
        $user = $this->makeUser($email, 'admin');
        Admin::create(['id_user' => $user->id_user, 'permission_level' => 'staff']);

        return $user;
    }

    private function buatPengajuan(User $user, array $override = []): FarmerApplication
    {
        return FarmerApplication::create(array_merge([
            'id_user'          => $user->id_user,
            'whatsapp_number'  => '6281234567890',
            'address'          => 'Jl. Poros Malino No. 5',
            'farm_name'        => 'Kebun Malino Asri',
            'farm_location'    => 'Malino, Gowa',
            'farm_description' => 'Sayur organik dataran tinggi.',
        ], $override));
    }

    public function test_admin_menyetujui_pengajuan_dan_user_menjadi_petani(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('farmer-applications/kebun.jpg', 'isi-foto');

        $adminUser = $this->buatAdmin();
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer, ['farm_photo' => 'farmer-applications/kebun.jpg']);

        $res = $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.approve', $app));

        $res->assertRedirect(route('admin.pengajuan-petani.index'));
        $res->assertSessionHas('success');

        $app->refresh();
        $this->assertSame('approved', $app->status);
        $this->assertSame($adminUser->admin->id_admin, $app->reviewed_by);
        $this->assertNotNull($app->reviewed_at);

        $this->assertSame('farmer', $customer->fresh()->role);

        $farmer = Farmer::where('id_user', $customer->id_user)->firstOrFail();
        $this->assertSame('6281234567890', $farmer->whatsapp_number);
        $this->assertSame('Jl. Poros Malino No. 5', $farmer->address);

        $farm = Farm::where('id_farmer', $farmer->id_farmer)->firstOrFail();
        $this->assertSame('Kebun Malino Asri', $farm->name_farm);
        $this->assertSame('Malino, Gowa', $farm->location);
        $this->assertSame('Sayur organik dataran tinggi.', $farm->description_farm);
        $this->assertSame('farms/kebun.jpg', $farm->photo_farm);

        Storage::disk('public')->assertExists('farms/kebun.jpg');
        Storage::disk('public')->assertMissing('farmer-applications/kebun.jpg');

        $this->assertDatabaseHas('notification', ['id_user' => $customer->id_user]);
        $this->assertStringContainsString('disetujui', Notification::where('id_user', $customer->id_user)->first()->message);
    }

    public function test_pengajuan_tanpa_foto_tetap_bisa_disetujui(): void
    {
        $adminUser = $this->buatAdmin();
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer);

        $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.approve', $app))
            ->assertRedirect(route('admin.pengajuan-petani.index'));

        $farm = Farm::firstOrFail();
        $this->assertNull($farm->photo_farm);
        $this->assertSame('farmer', $customer->fresh()->role);
    }

    public function test_pengajuan_yang_sudah_diproses_tidak_bisa_disetujui_lagi(): void
    {
        $adminUser = $this->buatAdmin();
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer);

        $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.approve', $app));
        $res = $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.approve', $app));

        $res->assertSessionHasErrors('pengajuan');
        $this->assertSame(1, Farm::count());
        $this->assertSame(1, Farmer::count());
        $this->assertSame(1, Notification::where('id_user', $customer->id_user)->count());
    }

    public function test_pengajuan_yang_sudah_ditolak_tidak_bisa_disetujui(): void
    {
        $adminUser = $this->buatAdmin();
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer, ['status' => 'rejected', 'rejection_reason' => 'x']);

        $res = $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.approve', $app));

        $res->assertSessionHasErrors('pengajuan');
        $this->assertSame('rejected', $app->fresh()->status);
        $this->assertSame('customer', $customer->fresh()->role);
        $this->assertSame(0, Farm::count());
    }

    public function test_pengaju_yang_bukan_customer_tidak_bisa_disetujui(): void
    {
        $adminUser = $this->buatAdmin();
        $bukanCustomer = $this->makeUser('petani@example.test', 'farmer');
        $app = $this->buatPengajuan($bukanCustomer);

        $res = $this->actingAs($adminUser)->patch(route('admin.pengajuan-petani.approve', $app));

        $res->assertSessionHasErrors('pengajuan');
        $this->assertSame('pending', $app->fresh()->status);
        $this->assertSame(0, Farm::count());
    }

    public function test_hanya_admin_yang_boleh_menyetujui(): void
    {
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer);

        $this->actingAs($customer)->patch(route('admin.pengajuan-petani.approve', $app))->assertStatus(403);

        $adminTanpaProfil = $this->makeUser('admin2@example.test', 'admin'); // tidak ada baris di tabel admin
        $this->actingAs($adminTanpaProfil)->patch(route('admin.pengajuan-petani.approve', $app))->assertStatus(403);

        $this->assertSame('pending', $app->fresh()->status);
        $this->assertSame('customer', $customer->fresh()->role);
    }

    public function test_penolakan_mengirim_notifikasi_berisi_alasan(): void
    {
        $adminUser = $this->buatAdmin();
        $customer = $this->buatCustomer();
        $app = $this->buatPengajuan($customer);

        $this->actingAs($adminUser)->patch(
            route('admin.pengajuan-petani.reject', $app),
            ['rejection_reason' => 'Foto kebun tidak jelas.'],
        );

        $notif = Notification::where('id_user', $customer->id_user)->firstOrFail();
        $this->assertStringContainsString('ditolak', $notif->message);
        $this->assertStringContainsString('Foto kebun tidak jelas.', $notif->message);
        $this->assertSame('customer', $customer->fresh()->role);
    }
}
