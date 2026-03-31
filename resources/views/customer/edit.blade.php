@extends('adminlte::page')

@section('title', 'Edit Customer')

@section('content_header')
    <h1>Edit Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('customer.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="cust">Nama Customer</label>
                    <input type="text" name="cust" class="form-control" id="cust" value="{{ $customer->cust }}" required>
                </div>

                <div class="form-group">
                    <label for="telp">No Telepon</label>
                    <input type="text" name="telp" class="form-control" id="telp" value="{{ $customer->telp }}" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="alamat" name="alamat" class="form-control" id="alamat" value="{{ $customer->alamat }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop