@extends('errors.layout')

@section('title', 'Halaman tidak ditemukan')
@section('code', '404')
@section('heading', 'Halaman tidak ditemukan')
@section('message', 'Alamat yang kamu buka mungkin sudah berubah, terhapus, atau salah ketik. Kembali ke beranda untuk melihat katalog hasil tani Malino.')

@section('actions')
    <a class="primary" href="{{ route('home') }}">Ke beranda</a>
    <a class="secondary" href="{{ route('home') }}#katalog">Lihat katalog</a>
@endsection
