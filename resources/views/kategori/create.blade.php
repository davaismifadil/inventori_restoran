@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('kategori.store') }}">
        @csrf
        @include('kategori.form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div></div>
@endsection
