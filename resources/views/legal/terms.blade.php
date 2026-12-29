@extends('legal.layout')

@section('title', 'Syarat & Ketentuan')
@section('description', 'Syarat & Ketentuan DariTani: akun, katalog, pesanan melalui WhatsApp, kewajiban pembeli dan petani, pembatalan, dan penutupan akun.')

@section('content')
    <p class="text-sm font-semibold uppercase tracking-wide text-brand-400">Dokumen Legal</p>
    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Syarat &amp; Ketentuan</h1>
    <p class="mt-3 text-sm text-slate-600">
        Versi {{ $termsVersion }} &middot; Berlaku sejak {{ $effectiveDate }}
    </p>

    <div class="mt-8 space-y-8 text-[15px] leading-7 text-slate-700">
        <section>
            <h2 class="text-xl font-bold text-slate-950">1. Tentang DariTani</h2>
            <p class="mt-2">
                DariTani dikelola oleh {{ $operatorName }}. DariTani adalah katalog dan platform penghubung hasil tani yang membantu pembeli menemukan kebun/produk petani mitra dan menghubungi petani untuk pemesanan.
            </p>
            <p class="mt-2">
                Kecuali dinyatakan lain secara tertulis pada transaksi tertentu, produk dijual dan dipenuhi oleh petani mitra, bukan oleh DariTani. Konfirmasi ketersediaan, harga akhir, pembayaran, pengiriman, dan penyelesaian pesanan dilakukan antara pembeli dan petani, termasuk melalui WhatsApp.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">2. Persetujuan dan perubahan syarat</h2>
            <p class="mt-2">
                Dengan membuat akun atau menggunakan DariTani, Anda menyetujui Syarat &amp; Ketentuan ini dan
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="{{ route('privacy') }}">Kebijakan Privasi</a>.
                Jika Anda tidak menyetujui, jangan membuat akun atau menggunakan layanan.
            </p>
            <p class="mt-2">
                Kami dapat memperbarui syarat ini. Versi dan tanggal berlaku terbaru ditampilkan di halaman ini. Untuk perubahan material, kami dapat memberikan pemberitahuan tambahan dan, bila diperlukan, meminta persetujuan ulang.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">3. Akun dan keamanan</h2>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>Berikan nama, email, nomor telepon, alamat, dan informasi lain yang akurat dan terbaru.</li>
                <li>Jaga kerahasiaan password dan jangan membagikan akses akun Anda.</li>
                <li>Anda bertanggung jawab atas aktivitas yang dilakukan melalui akun Anda, kecuali aktivitas tersebut terbukti terjadi karena kelalaian kami.</li>
                <li>Segera hubungi kami bila Anda mencurigai akses tidak sah.</li>
                <li>Kami dapat membatasi, menonaktifkan, atau menutup akun yang melanggar syarat ini, menyalahgunakan layanan, atau membahayakan pengguna lain.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">4. Katalog, harga, dan ketersediaan</h2>
            <p class="mt-2">
                Informasi produk, foto, harga, stok, tanggal panen, dan deskripsi disediakan atau diperbarui oleh petani mitra. Hasil tani bersifat musiman dan stok dapat berubah. Harga dan ketersediaan yang tampil di katalog belum merupakan konfirmasi final sampai petani mengonfirmasi pesanan.
            </p>
            <p class="mt-2">
                Kami dapat memperbaiki kesalahan tampilan, menonaktifkan produk, atau menghapus konten yang menyesatkan, melanggar hukum, atau melanggar hak pihak lain.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">5. Pemesanan melalui WhatsApp</h2>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>Checkout di DariTani membuat catatan pesanan dan menyiapkan pesan WhatsApp kepada petani.</li>
                <li>Pesanan dianggap terkonfirmasi setelah petani menyetujui produk, jumlah, harga, pembayaran, dan pengiriman.</li>
                <li>Pembeli wajib memeriksa nama produk, jumlah, total, nomor HP, dan alamat pengiriman sebelum mengirim pesan.</li>
                <li>Petani dapat menolak atau mengusulkan perubahan bila stok, kualitas, jadwal panen, atau pengiriman tidak memungkinkan.</li>
                <li>Komunikasi di WhatsApp tunduk juga pada ketentuan dan kebijakan WhatsApp.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">6. Pembayaran, pengiriman, dan pembatalan</h2>
            <p class="mt-2">
                Metode dan waktu pembayaran, biaya pengiriman, jadwal pengiriman, serta titik serah terima disepakati pembeli dan petani sebelum pesanan dipenuhi. Simpan bukti pembayaran dan kesepakatan Anda.
            </p>
            <p class="mt-2">
                Pembeli dapat membatalkan pesanan yang masih berstatus menunggu melalui DariTani bila fitur tersebut tersedia. Pembatalan setelah petani mengonfirmasi, menyiapkan, atau mengirim produk harus disepakati dengan petani dan dapat menimbulkan biaya yang wajar sesuai kesepakatan serta hukum yang berlaku.
            </p>
            <p class="mt-2">
                Jika produk rusak, tidak sesuai, atau tidak terkirim, hubungi petani terlebih dahulu dengan bukti yang relevan. Anda juga dapat melapor ke
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                agar kami dapat membantu meninjau catatan pesanan dan memfasilitasi komunikasi.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">7. Kewajiban pembeli</h2>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>Memberikan data pengiriman yang benar dan dapat dihubungi.</li>
                <li>Membayar sesuai kesepakatan dengan petani.</li>
                <li>Tidak melakukan pesanan palsu, penipuan, pelecehan, spam, atau penyalahgunaan nomor kontak petani.</li>
                <li>Tidak menggunakan data petani untuk tujuan di luar transaksi atau komunikasi yang sah.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">8. Kewajiban petani mitra</h2>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>Memberikan identitas usaha, lokasi, nomor WhatsApp, produk, harga, stok, dan foto yang akurat.</li>
                <li>Memastikan produk aman, layak jual, dan sesuai deskripsi.</li>
                <li>Menanggapi pesanan secara wajar dan memenuhi pesanan yang telah dikonfirmasi.</li>
                <li>Menjaga data pembeli dan hanya menggunakannya untuk pemenuhan pesanan atau komunikasi terkait.</li>
                <li>Tidak mempublikasikan konten yang melanggar hukum, hak kekayaan intelektual, privasi, atau keselamatan pihak lain.</li>
                <li>Memahami bahwa nama, lokasi kebun, foto, produk, dan nomor WhatsApp dapat tampil publik untuk keperluan katalog dan kontak pembeli.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">9. Pengajuan petani</h2>
            <p class="mt-2">
                Pengajuan menjadi petani ditinjau oleh admin DariTani. Persetujuan tidak dijamin. Kami dapat meminta klarifikasi, menolak pengajuan, atau mencabut status mitra bila data tidak akurat, layanan disalahgunakan, atau kewajiban mitra tidak dipenuhi.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">10. Konten pengguna</h2>
            <p class="mt-2">
                Anda tetap memiliki hak atas konten yang Anda unggah. Dengan mengunggah foto, deskripsi, dan informasi katalog, Anda memberi DariTani izin non-eksklusif untuk menyimpan, menampilkan, mengubah ukuran/format, dan mempromosikan konten tersebut sebatas pengoperasian layanan.
            </p>
            <p class="mt-2">
                Anda menyatakan memiliki hak untuk mengunggah konten tersebut dan konten itu tidak melanggar hukum atau hak pihak lain.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">11. Penggunaan yang dilarang</h2>
            <p class="mt-2">Anda dilarang:</p>
            <ul class="mt-2 list-disc space-y-2 pl-6">
                <li>mengakses akun, data, atau sistem pihak lain tanpa izin;</li>
                <li>mengganggu, membebani, atau mencoba menembus keamanan layanan;</li>
                <li>mengunggah malware, konten ilegal, menyesatkan, atau merugikan;</li>
                <li>mengumpulkan data pengguna secara massal tanpa izin;</li>
                <li>menggunakan DariTani untuk penipuan, pencucian uang, atau kegiatan melanggar hukum.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">12. Penutupan akun dan data</h2>
            <p class="mt-2">
                Anda dapat meminta penutupan akun melalui fitur yang tersedia atau dengan menghubungi
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
                Penutupan dapat ditunda sampai pesanan aktif, pembayaran, pengiriman, atau sengketa selesai.
            </p>
            <p class="mt-2">
                Setelah akun ditutup, data pribadi akan dihapus atau dianonimkan sesuai
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="{{ route('privacy') }}">Kebijakan Privasi</a>,
                kecuali catatan transaksi minimum yang masih harus disimpan untuk riwayat, sengketa, pembukuan, keamanan, atau kewajiban hukum.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">13. Ketersediaan layanan dan tanggung jawab</h2>
            <p class="mt-2">
                Kami berupaya menjaga DariTani tersedia dan akurat, tetapi layanan dapat terganggu oleh pemeliharaan, jaringan, penyedia pihak ketiga, atau keadaan di luar kendali wajar kami.
            </p>
            <p class="mt-2">
                Sepanjang diizinkan hukum, DariTani tidak bertanggung jawab atas kerugian tidak langsung yang timbul dari kesepakatan pembeli-petani, kegagalan WhatsApp/pihak ketiga, atau informasi yang diberikan pengguna. Ketentuan ini tidak membatasi tanggung jawab yang tidak dapat dibatasi menurut hukum, termasuk hak konsumen yang berlaku.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">14. Hukum dan penyelesaian sengketa</h2>
            <p class="mt-2">
                Syarat ini tunduk pada hukum Republik Indonesia. Sengketa akan diupayakan diselesaikan terlebih dahulu melalui musyawarah dan bantuan mediasi pengelola. Jika tidak tercapai penyelesaian, sengketa dapat diajukan melalui forum yang berwenang sesuai hukum yang berlaku.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-bold text-slate-950">15. Kontak</h2>
            <p class="mt-2">
                Pertanyaan mengenai syarat ini dapat dikirim ke
                <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
            </p>
        </section>
    </div>
@endsection
