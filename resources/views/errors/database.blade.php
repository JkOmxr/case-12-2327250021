@extends('errors.layout')
@section('kode')<i class="bi bi-database-x"></i>@endsection
@section('judul', 'Database tidak dapat diakses')
@section('pesan', 'Aplikasi gagal terhubung ke server MySQL, jadi data belum bisa ditampilkan atau disimpan. Gangguan ini sudah dicatat. Pastikan layanan MySQL berjalan lalu muat ulang halaman.')
@section('aksi')<a href="javascript:location.reload()" class="btn btn-outline-light">Muat ulang</a>@endsection
