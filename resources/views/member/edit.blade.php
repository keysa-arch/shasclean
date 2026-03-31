@extends('adminlte::page')

@section('title', 'Edit Member')

@section('content_header')
    <h1>Edit Member</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('member.update', $member->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="cust">Nama Customer</label>
                    <input type="text"
                           id="cust"
                           class="form-control"
                           value="{{ $member->customer->cust }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="telp">No Telepon</label>
                    <input type="text"
                           id="telp"
                           class="form-control"
                           value="{{ $member->customer->telp }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text"
                           id="alamat"
                           class="form-control"
                           value="{{ $member->customer->alamat }}"
                           readonly>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>
                <a href="{{ route('member.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
@stop
