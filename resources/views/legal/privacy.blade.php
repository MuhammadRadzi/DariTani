@extends('legal.layout')

@section('title', 'Kebijakan Privasi')
@section('description', 'Kebijakan Privasi DariTani: data yang dikumpulkan, tujuan pemrosesan, pembagian data, cookie, retensi, dan hak pengguna.')

@section('content')
    <p class="text-sm font-semibold uppercase tracking-wide text-brand-400">Dokumen Legal</p>
    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Kebijakan Privasi</h1>
    <p class="mt-3 text-sm text-slate-600">
        Versi {{ $privacyVersion }} &middot; Berlaku sejak {{ $effectiveDate }}
    </p>

    <div class="mt-8 space-y-8 text-[15px] leading-7 text-slate-700">
        <section>
            <h2 class="text-xl font-bold text-slate-950">1. Pengelola layanan</h2>
            <p class="mt-2">
                DariTani dikelola oleh {{ $operatorName }}. Kebijakan ini menjelaskan data pribadi yang kami proses saat Anda menggunakan katalog, akun, keranjang, checkout, pengajuan petani, dan fitur terkait DariTani.
            </p>
            <p class="mt-2">
                Pertanyaan atau permintaan terkait data pribadi dapat dikirim ke
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">2. Data yang kami kumpulkan</h2>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li><strong>Data akun:</strong> nama, alamat email, hash password, peran akun, status akun, metode login, waktu pembuatan akun, serta versi dan waktu persetujuan dokumen legal.</li>
                <li><strong>Data pembeli:</strong> nomor telepon, alamat pengiriman, keranjang, bookmark kebun, riwayat pesanan, alamat pengiriman per pesanan, catatan pesanan, status, dan total transaksi.</li>
                <li><strong>Data pengajuan petani:</strong> nomor WhatsApp, alamat, nama kebun, lokasi kebun, deskripsi kebun, foto kebun, status pengajuan, alasan penolakan, serta waktu dan admin peninjau.</li>
                <li><strong>Data petani dan kebun:</strong> nama usaha tani, lokasi, alamat, nomor WhatsApp, nama dan deskripsi kebun, foto kebun, produk, foto produk, harga, stok, dan informasi katalog lain yang Anda masukkan.</li>
                <li><strong>Data teknis dan keamanan:</strong> alamat IP, user agent, ID dan payload sesi, waktu aktivitas terakhir, data cache, log aplikasi, dan catatan pembatasan percobaan login/register.</li>
                <li><strong>Komunikasi:</strong> notifikasi dalam aplikasi dan isi pesan yang Anda kirim kepada kami atau, melalui tautan WhatsApp, kepada petani.</li>
            </ul>
            <p class="mt-2">Password tidak disimpan dalam bentuk teks asli. DariTani menyimpan hash password untuk verifikasi login.</p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">3. Tujuan dan dasar pemrosesan</h2>
            <p class="mt-2">Kami memproses data pribadi untuk:</p>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>membuat dan mengamankan akun;</li>
                <li>menampilkan katalog kebun dan produk;</li>
                <li>memproses keranjang, pesanan, pengiriman, dan komunikasi pembeli-petani;</li>
                <li>meninjau pengajuan petani dan mengelola kemitraan;</li>
                <li>mencegah penyalahgunaan, penipuan, dan akses tidak sah;</li>
                <li>memberikan dukungan, menangani keluhan, dan memenuhi kewajiban hukum;</li>
                <li>memelihara, mengamankan, dan meningkatkan layanan.</li>
            </ul>
            <p class="mt-2">
                Pemrosesan dilakukan berdasarkan persetujuan Anda, kebutuhan pelaksanaan perjanjian/layanan yang Anda minta, kewajiban hukum, dan/atau kepentingan sah yang seimbang dengan hak Anda, sesuai konteksnya.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">4. Data yang tampil publik</h2>
            <p class="mt-2">
                Untuk petani mitra, nama petani, nama kebun, lokasi kebun, deskripsi, foto kebun, produk, dan nomor WhatsApp dapat ditampilkan pada katalog publik atau dipakai pada tombol kontak agar pembeli dapat menghubungi petani secara langsung.
            </p>
            <p class="mt-2">
                Jangan memasukkan alamat rumah yang sangat rinci, dokumen identitas, atau informasi sensitif lain ke kolom publik. Jika Anda adalah petani dan ingin mengubah data publik atau nomor kontak, perbarui profil Anda atau hubungi kami.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">5. Pembagian data dan WhatsApp</h2>
            <p class="mt-2">
                Saat checkout, DariTani menyiapkan pesan WhatsApp kepada petani yang berisi nomor pesanan, produk, jumlah, harga, total, nama pembeli, nomor HP, dan alamat pengiriman. Pesan tersebut dikirim melalui WhatsApp setelah Anda melanjutkan proses checkout.
            </p>
            <p class="mt-2">
                Petani menerima data yang diperlukan untuk mengonfirmasi dan memenuhi pesanan. Setelah pesan terkirim, salinan percakapan berada dalam kendali Anda, petani, dan WhatsApp sesuai kebijakan masing-masing. Penghapusan akun DariTani tidak menarik kembali pesan WhatsApp yang sudah terkirim.
            </p>
            <p class="mt-2">
                Kami juga dapat membagikan data seperlunya kepada penyedia hosting, database, penyimpanan, email, keamanan, dan dukungan teknis yang membantu mengoperasikan DariTani, serta kepada pihak berwenang bila diwajibkan oleh hukum.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">6. Layanan pihak ketiga dan cookie</h2>
            <p class="mt-2">
                DariTani menggunakan cookie esensial untuk sesi login dan perlindungan CSRF. Kami tidak menggunakan cookie iklan atau pelacakan analitik pada versi layanan ini.
            </p>
            <p class="mt-2">
                Beberapa aset tampilan dapat dimuat dari penyedia font dan ikon, termasuk Bunny Fonts, cdnjs, dan jsDelivr. Permintaan aset tersebut dapat mengungkap alamat IP, user agent, dan halaman asal kepada penyedia terkait. Tautan WhatsApp mengarahkan Anda ke layanan WhatsApp yang tunduk pada kebijakan privasi WhatsApp.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">7. Penyimpanan dan retensi</h2>
            <p class="mt-2">
                Kami menyimpan data pribadi hanya selama diperlukan untuk tujuan pengumpulannya, pelaksanaan transaksi, keamanan, penyelesaian sengketa, pembukuan, dan kewajiban hukum. Data yang tidak lagi diperlukan akan dihapus atau dianonimkan.
            </p>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>Data profil aktif disimpan selama akun aktif.</li>
                <li>Catatan pesanan dapat disimpan lebih lama daripada profil aktif untuk riwayat transaksi, sengketa, pembukuan, dan kewajiban hukum.</li>
                <li>Pengajuan petani, termasuk yang ditolak, dapat disimpan untuk audit keputusan dan pencegahan penyalahgunaan.</li>
                <li>Sesi, cache, dan log disimpan selama diperlukan untuk operasi dan keamanan, lalu kedaluwarsa atau dihapus berkala.</li>
                <li>Data yang dihapus dari sistem aktif dapat tetap berada dalam backup sampai backup tersebut kedaluwarsa. Jika backup dipulihkan, penghapusan atau anonimisasi yang relevan akan diterapkan kembali.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">8. Hak Anda</h2>
            <p class="mt-2">
                Sesuai peraturan perundang-undangan, Anda dapat meminta informasi pemrosesan, akses atau salinan data, perbaikan data yang tidak akurat, pembatasan atau penghentian pemrosesan, penarikan persetujuan, serta penghapusan atau pemusnahan data pribadi.
            </p>
            <p class="mt-2">
                Kirim permintaan ke
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                dari email akun Anda bila memungkinkan. Kami dapat meminta verifikasi identitas seperlunya untuk mencegah pengungkapan atau penghapusan data oleh pihak yang tidak berhak.
            </p>
            <p class="mt-2">
                Sebagian data transaksi mungkin tetap harus disimpan atau dianonimkan, bukan langsung dimusnahkan, bila masih diperlukan untuk menyelesaikan pesanan, sengketa, pembukuan, keamanan, atau kewajiban hukum. Kami akan menjelaskan batas tersebut pada tanggapan atas permintaan Anda.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">9. Keamanan</h2>
            <p class="mt-2">
                Kami menerapkan langkah teknis dan organisasional yang wajar, termasuk hash password, pembatasan percobaan login/register, pemisahan akses berdasarkan peran, dan pembatasan akses administratif. Tidak ada sistem yang sepenuhnya bebas risiko; gunakan password unik dan jangan membagikan kredensial Anda.
            </p>
            <p class="mt-2">
                Jika terjadi kegagalan pelindungan data pribadi, kami akan melakukan pemberitahuan dan penanganan sesuai ketentuan peraturan perundang-undangan.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">10. Anak dan data sensitif</h2>
            <p class="mt-2">
                DariTani ditujukan untuk pengguna yang cakap melakukan transaksi atau yang menggunakan layanan dengan pendampingan/persetujuan wali sesuai hukum. Jangan mengirimkan data kesehatan, biometrik, keuangan sensitif, dokumen identitas, atau data sensitif lain kecuali kami secara khusus memintanya untuk tujuan yang dijelaskan.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">11. Perubahan kebijakan</h2>
            <p class="mt-2">
                Kami dapat memperbarui kebijakan ini. Versi dan tanggal berlaku terbaru akan ditampilkan di halaman ini. Untuk perubahan material, kami dapat memberikan pemberitahuan tambahan dan, bila diperlukan, meminta persetujuan ulang.
            </p>
        </section>
    </div>
@endsection
