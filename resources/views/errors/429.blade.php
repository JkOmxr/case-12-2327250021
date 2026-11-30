@extends('errors.layout')
@section('kode', '429')
@section('ikon', 'warning')
@section('judul', 'Terlalu banyak percobaan')
@section('pesan', 'Demi keamanan akun, percobaan dibatasi. Tunggu sekitar satu menit lalu coba lagi.')
@section('aksi')<a href="{{ url('/login') }}" class="btn btn-outline-light">Ke halaman masuk</a>@endsection
