@extends('errors.layout')
@section('kode', '419')
@section('ikon', 'warning')
@section('judul', 'Sesi sudah berakhir')
@section('pesan', 'Halaman terlalu lama dibiarkan terbuka sehingga sesi keamanan berakhir. Muat ulang halaman lalu kirim formulir lagi.')
@section('aksi')<a href="javascript:history.back()" class="btn btn-outline-light">Kembali ke formulir</a>@endsection
