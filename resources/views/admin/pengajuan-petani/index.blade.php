{{-- Tampilan sementara agar endpoint bisa dites; tim frontend boleh menimpa file ini. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Petani - Admin DariTani</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="max-w-5xl mx-auto px-4 py-6">
        <h1 class="text-lg font-semibold mb-4">Pengajuan Jadi Petani</h1>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="space-y-3">
            @forelse ($applications as $application)
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium">{{ $application->farm_name }} <span class="text-xs text-gray-500">({{ $application->user->name_user }})</span></p>
                            <p class="text-xs text-gray-500">{{ $application->farm_location }} · WA {{ $application->whatsapp_number }}</p>
                        </div>
                        <span class="text-xs font-semibold uppercase">{{ $application->status }}</span>
                    </div>

                    @if ($application->status === 'rejected')
                        <p class="mt-2 text-sm text-red-700">Alasan: {{ $application->rejection_reason }}</p>
                    @endif

                    @if ($application->isPending())
                        <form action="{{ route('admin.pengajuan-petani.approve', $application) }}" method="POST" class="mt-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm text-green-700 font-medium px-3 py-1.5 rounded-lg hover:bg-green-50">Setujui</button>
                        </form>

                        <form action="{{ route('admin.pengajuan-petani.reject', $application) }}" method="POST" class="mt-1 flex gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="rejection_reason" required maxlength="500" placeholder="Alasan penolakan"
                                   class="flex-1 rounded-lg border border-gray-200 px-3 py-1.5 text-sm">
                            <button type="submit" class="text-sm text-red-600 font-medium px-3 py-1.5 rounded-lg hover:bg-red-50">Tolak</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada pengajuan.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $applications->links() }}</div>
    </div>
</body>
</html>
