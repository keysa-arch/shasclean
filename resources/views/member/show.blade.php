@extends('adminlte::page')

@section('title', 'Detail Member')

@section('content_header')
    <h1>Detail Member</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                {{-- KOLOM KANAN: DATA --}}
                <div class="col-md-8">
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th style="width: 200px">Nama Customer</th>
                            <td>{{ $member->customer->cust }}</td>
                        </tr>
                        <tr>
                            <th>No Telepon</th>
                            <td>{{ $member->customer->telp }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $member->customer->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Terdaftar Sebagai Member</th>
                            <td>{{ $member->created_at->format('d F Y') }}</td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <a href="{{ route('member.edit', $member->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('member.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
