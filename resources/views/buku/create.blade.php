@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="page-header">
        <div>
            <div class="crumb"><a href="/buku">Data Buku</a> / Tambah</div>
            <h1 class="page-title">Tambah Buku</h1>
            <p class="page-sub">Isi data buku yang ingin ditambahkan ke koleksi.</p>
        </div>
    </div>

    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" data-validate>
        @csrf
        @include('buku._form', ['buku' => null, 'submitLabel' => 'Simpan Buku'])
    </form>
@endsection