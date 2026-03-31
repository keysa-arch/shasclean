@extends('adminlte::page')

@section('title', 'Tambah Customer')

@section('content_header')
    <h1>Tambah Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
             <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                <div class="form-group">
                    <label for="cust">Nama Customer</label>
                    <input type="text" name="cust" class="form-control @error('cust') is-invalid @enderror" id="cust" required value="{{ old('cust') }}">
                    @error('cust')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="telp">No Telepon</label>
                    <input type="text" name="telp" class="form-control @error('telp') is-invalid @enderror" id="telp" required value="{{ old('telp') }}">
                    @error('telp')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" id="alamat" value="{{ old('alamat') }}">
                    @error('alamat')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop