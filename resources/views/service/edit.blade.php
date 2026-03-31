@extends('adminlte::page')

@section('title', 'Edit Service')

@section('content_header')
    <h1>Edit Service</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('service.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_service">Nama Layanan</label>
                    <input type="text" name="nama_service" class="form-control" id="nama_service" value="{{ $service->nama_service }}" required>
                </div>

                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="text" name="harga" class="form-control" id="harga" value="{{ $service->harga }}" required>
                </div>

                <div class="form-group">
                    <label for="satuan">Satuan</label>
                    <input type="satuan" name="satuan" class="form-control" id="satuan" value="{{ $service->satuan }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop