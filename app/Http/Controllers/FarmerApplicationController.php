<?php

namespace App\Http\Controllers;

use App\Models\FarmerApplication;
use App\Models\User;
use App\Services\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerApplicationController extends Controller
{
    /**
     * Customer mengajukan diri menjadi petani (dari halaman Edit Profil).
     * Tiap pengajuan disimpan sebagai baris baru; pengajuan lama (termasuk
     * yang rejected) tidak dihapus.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validate([
            'farm_name'        => ['required', 'string', 'max:100'],
            'farm_location'    => ['required', 'string', 'max:255'],
            'farm_description' => ['nullable', 'string', 'max:1000'],
            'address'          => ['required', 'string', 'max:255'],
            'whatsapp_number'  => ['required', 'regex:/^\+?[0-9\s\-]{9,20}$/'],
            // SVG sengaja tidak diizinkan (bisa memuat script).
            'farm_photo'       => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ], [
            'farm_name.required'       => 'Nama kebun wajib diisi.',
            'farm_name.max'            => 'Nama kebun maksimal 100 karakter.',
            'farm_location.required'   => 'Lokasi kebun wajib diisi.',
            'farm_description.max'     => 'Deskripsi kebun maksimal 1000 karakter.',
            'address.required'         => 'Alamat wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex'    => 'Nomor WhatsApp hanya boleh berisi angka, spasi, atau tanda -.',
            'farm_photo.mimes'         => 'Foto kebun harus berupa PNG, JPG, atau WEBP.',
            'farm_photo.max'           => 'Ukuran foto kebun maksimal 4 MB.',
        ]);

        // Satu pengajuan aktif per user: tunggu hasil verifikasi dulu.
        if ($user->farmerApplications()->where('status', FarmerApplication::STATUS_PENDING)->exists()) {
            return back()
                ->withErrors(['pengajuan' => 'Pengajuan Anda sebelumnya masih menunggu verifikasi admin.'])
                ->withInput();
        }

        // Normalisasi sama seperti ProfilPetaniController: angka saja, awalan 62.
        $wa = preg_replace('/\D+/', '', $data['whatsapp_number']);
        $wa = match (true) {
            str_starts_with($wa, '0') => '62' . substr($wa, 1),
            str_starts_with($wa, '8') => '62' . $wa,
            default                   => $wa,
        };

        if (strlen($wa) < 10 || strlen($wa) > 15) {
            return back()
                ->withErrors(['whatsapp_number' => 'Nomor WhatsApp tidak valid.'])
                ->withInput();
        }

        $data['whatsapp_number'] = $wa;

        if ($request->hasFile('farm_photo')) {
            $data['farm_photo'] = ImageOptimizer::storeOptimized($request->file('farm_photo'), 'farmer-applications', 1200);
        } else {
            unset($data['farm_photo']);
        }

        $user->farmerApplications()->create($data + ['status' => FarmerApplication::STATUS_PENDING]);

        return redirect()->route('user.edit')
            ->with('success', 'Pengajuan menjadi petani berhasil dikirim dan menunggu verifikasi admin.');
    }
}
