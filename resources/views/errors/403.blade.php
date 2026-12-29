@extends('errors.layout')

@section('title', 'Akses ditolak')
@section('code', '403')
@section('heading', 'Kamu tidak punya akses ke halaman ini')
@section('message', 'Halaman ini hanya tersedia untuk peran pengguna tertentu. Masuk dengan akun yang sesuai atau kembali ke beranda.')

@section('actions')
    <a class="primary" href="{{ route('home') }}">Ke beranda</a>
    <a class="secondary" href="{{ route('login') }}">Masuk</a>
@endsection
