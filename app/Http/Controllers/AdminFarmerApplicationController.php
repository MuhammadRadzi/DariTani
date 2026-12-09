<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\Farmer;
use App\Models\FarmerApplication;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AdminFarmerApplicationController extends Controller
{
    /** Daftar pengajuan; yang masih pending ditampilkan paling atas. */
    public function index(): View
    {
        abort_unless(Auth::user()->admin, 403);

        $applications = FarmerApplication::with('user')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('id_application')
            ->paginate(15);

        return view('admin.pengajuan-petani.index', compact('applications'));
    }

    /**
     * Setujui pengajuan: ubah role user menjadi farmer, buat baris farmer & farm
     * dari data pengajuan, tandai approved, lalu kirim notifikasi.
     * Semua perubahan database berjalan dalam satu transaksi.
     */
    public function approve(FarmerApplication $farmerApplication): RedirectResponse
    {
        $admin = Auth::user()->admin;
        abort_unless($admin, 403);

        $applicant = $farmerApplication->user;

        if (! $applicant || $applicant->role !== 'customer') {
            return back()->withErrors([
                'pengajuan' => 'Pengaju bukan akun customer, pengajuan tidak dapat disetujui.',
            ]);
        }

        // Salin foto ke folder kebun (farms/) sebelum transaksi; file asli
        // baru dihapus setelah transaksi sukses.
        $oldPhoto = $farmerApplication->farm_photo;
        $newPhoto = null;
        $disk = Storage::disk('public');

        if ($oldPhoto && $disk->exists($oldPhoto)) {
            $newPhoto = 'farms/' . basename($oldPhoto);
            $disk->copy($oldPhoto, $newPhoto);
        }

        try {
            $approved = DB::transaction(function () use ($farmerApplication, $applicant, $admin, $newPhoto) {
                // "Klaim" pengajuan: hanya berhasil kalau masih pending.
                $rows = FarmerApplication::where('id_application', $farmerApplication->id_application)
                    ->where('status', FarmerApplication::STATUS_PENDING)
                    ->update([
                        'status'           => FarmerApplication::STATUS_APPROVED,
                        'rejection_reason' => null,
                        'reviewed_by'      => $admin->id_admin,
                        'reviewed_at'      => now(),
                        'farm_photo'       => $newPhoto,
                    ]);

                if ($rows === 0) {
                    return false;
                }

                $farmer = Farmer::updateOrCreate(
                    ['id_user' => $applicant->id_user],
                    [
                        'farm_name'       => $farmerApplication->farm_name,
                        'location'        => $farmerApplication->farm_location,
                        'address'         => $farmerApplication->address,
                        'whatsapp_number' => $farmerApplication->whatsapp_number,
                    ],
                );

                Farm::create([
                    'id_farmer'        => $farmer->id_farmer,
                    'name_farm'        => $farmerApplication->farm_name,
                    'location'         => $farmerApplication->farm_location,
                    'description_farm' => $farmerApplication->farm_description,
                    'photo_farm'       => $newPhoto,
                ]);

                $applicant->forceFill(['role' => 'farmer'])->save();

                Notification::create([
                    'id_user' => $applicant->id_user,
                    'message' => 'Selamat! Pengajuan Anda menjadi petani untuk kebun "'
                        . $farmerApplication->farm_name . '" telah disetujui. '
                        . 'Buka menu Kebun Saya untuk mulai menambahkan produk.',
                ]);

                return true;
            });
        } catch (Throwable $e) {
            if ($newPhoto) {
                $disk->delete($newPhoto);
            }

            throw $e;
        }

        if (! $approved) {
            if ($newPhoto) {
                $disk->delete($newPhoto);
            }

            return back()->withErrors([
                'pengajuan' => 'Pengajuan ini sudah diproses sebelumnya.',
            ]);
        }

        if ($newPhoto && $oldPhoto !== $newPhoto) {
            $disk->delete($oldPhoto);
        }

        return redirect()->route('admin.pengajuan-petani.index')
            ->with('success', 'Pengajuan disetujui. Akun tersebut kini menjadi petani.');
    }

    public function reject(Request $request, FarmerApplication $farmerApplication): RedirectResponse
    {
        $admin = Auth::user()->admin;
        abort_unless($admin, 403);

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.max'      => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $updated = DB::transaction(function () use ($farmerApplication, $admin, $data) {
            // Update bersyarat: hanya berhasil kalau status masih pending,
            // sehingga aman dari klik ganda / dua admin sekaligus.
            $rows = FarmerApplication::where('id_application', $farmerApplication->id_application)
                ->where('status', FarmerApplication::STATUS_PENDING)
                ->update([
                    'status'           => FarmerApplication::STATUS_REJECTED,
                    'rejection_reason' => $data['rejection_reason'],
                    'reviewed_by'      => $admin->id_admin,
                    'reviewed_at'      => now(),
                ]);

            if ($rows === 0) {
                return false;
            }

            Notification::create([
                'id_user' => $farmerApplication->id_user,
                'message' => 'Pengajuan Anda menjadi petani ditolak. Alasan: ' . $data['rejection_reason']
                    . ' Anda dapat memperbaiki data dan mengajukan kembali dari halaman Edit Profil.',
            ]);

            return true;
        });

        if (! $updated) {
            return back()->withErrors([
                'pengajuan' => 'Pengajuan ini sudah diproses sebelumnya.',
            ]);
        }

        return redirect()->route('admin.pengajuan-petani.index')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}
