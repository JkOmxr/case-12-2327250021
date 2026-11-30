@extends('errors.layout')
@section('kode', '500')
@section('judul', 'Aplikasi sedang bermasalah')
@section('pesan', 'Terjadi kesalahan di server dan sudah dicatat untuk diperiksa admin. Coba lagi beberapa saat lagi.')
@section('aksi')<a href="javascript:location.reload()" class="btn btn-outline-light">Coba lagi</a>@endsection
