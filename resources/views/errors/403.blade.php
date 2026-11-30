@extends('errors.layout')
@section('kode', '403')
@section('ikon', 'warning')
@section('judul', 'Akses ditolak')
@section('pesan', $exception->getMessage() ?: 'Akun kamu tidak punya izin membuka halaman ini.')
@section('aksi')<a href="javascript:history.back()" class="btn btn-outline-light">Kembali</a>@endsection
