@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('barang.store') }}">
    @csrf
    @include('barang.form')
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
</form>
</div></div>
@endsection
