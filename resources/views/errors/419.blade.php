@extends('errors.layout')

@section('title', 'Sesi kedaluwarsa')
@section('code', '419')
@section('heading', 'Sesi kamu sudah kedaluwarsa')
@section('message', 'Demi keamanan, formulir tadi tidak bisa diproses lagi. Kembali ke beranda, lalu ulangi dari halaman terbaru.')

@section('actions')
    <a class="primary" href="{{ route('home') }}">Ke beranda</a>
    <a class="secondary" href="{{ route('login') }}">Masuk lagi</a>
@endsection
