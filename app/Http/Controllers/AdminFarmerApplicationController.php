<?php

namespace App\Http\Controllers;

use App\Models\FarmerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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

        // Update bersyarat: hanya berhasil kalau status masih pending,
        // sehingga aman dari klik ganda / dua admin sekaligus.
        $updated = FarmerApplication::where('id_application', $farmerApplication->id_application)
            ->where('status', FarmerApplication::STATUS_PENDING)
            ->update([
                'status'           => FarmerApplication::STATUS_REJECTED,
                'rejection_reason' => $data['rejection_reason'],
                'reviewed_by'      => $admin->id_admin,
                'reviewed_at'      => now(),
            ]);

        if ($updated === 0) {
            return back()->withErrors([
                'pengajuan' => 'Pengajuan ini sudah diproses sebelumnya.',
            ]);
        }

        return redirect()->route('admin.pengajuan-petani.index')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}
