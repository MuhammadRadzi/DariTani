@extends('errors.layout')

@section('title', 'Terjadi kesalahan')
@section('code', '500')
@section('heading', 'Ada gangguan di sisi kami')
@section('message', 'DariTani sedang mengalami kesalahan dan belum bisa menampilkan halaman ini. Coba muat ulang beberapa saat lagi.')

@section('actions')
    <a class="primary" href="{{ route('home') }}">Ke beranda</a>
@endsection
