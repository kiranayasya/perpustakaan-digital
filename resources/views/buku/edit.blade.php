@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <div class="page-header">
        <div>
            <div class="crumb"><a href="/buku">Data Buku</a> / Edit</div>
            <h1 class="page-title">Edit Buku</h1>
            <p class="page-sub">Ubah data buku <strong>{{ $buku->judul }}</strong>.</p>
        </div>
    </div>

    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" data-validate>
        @csrf
        @method('PUT')
        @include('buku._form', ['buku' => $buku, 'submitLabel' => 'Simpan Perubahan'])
    </form>
@endsection