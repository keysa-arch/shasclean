@extends('adminlte::page')

@section('title', 'Tambah Member')

@section('content_header')
    <h1>Tambah Member</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">
        <form action="{{ route('member.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Customer</label>
                <select name="customer_id" class="form-control" required>
                    <option value="">-- Pilih Customer --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">
                            {{ $customer->cust }}
                        </option>
                    @endforeach
                </select>
                @error('customer_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('member.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@stop
