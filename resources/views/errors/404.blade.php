@extends('errors.layout')
@section('kode', '404')
@section('ikon', 'warning')
@section('judul', 'Halaman tidak ditemukan')
@section('pesan', 'Alamat yang kamu buka tidak ada atau datanya sudah dihapus. Periksa kembali tautannya.')
@section('aksi')<a href="javascript:history.back()" class="btn btn-outline-light">Kembali</a>@endsection
