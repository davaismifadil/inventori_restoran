@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('kategori.update', $kategori) }}">
        @csrf @method('PUT')
        @include('kategori.form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div></div>
@endsection
