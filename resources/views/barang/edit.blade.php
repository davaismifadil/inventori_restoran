@extends('layouts.app')
@section('title', 'Edit Barang')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('barang.update', $barang) }}">
    @csrf @method('PUT')
    @include('barang.form')
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
</form>
</div></div>
@endsection
