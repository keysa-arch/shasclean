@extends('adminlte::page')

@section('title', 'Data Member')

@section('content_header')
    <h1>Data Member</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Member</h3>
        <div class="card-tools">
            <a href="{{ route('member.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Member
            </a>
        </div>
    </div>

    <div class="card-body pb-0">
        <form action="{{ route('member.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama member"
                       value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        {{-- FLASH MESSAGE (SATU SAJA) --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th style="width:10px">No</th>
                    <th>Nama Customer</th>
                    <th>Kode Member</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $key => $member)
                   <tr>
    <td>{{ $members->firstItem() + $key }}</td>

    <!-- Nama Customer -->
    <td>{{ $member->customer->cust }}</td>

    <!-- Kode Member (INI YANG KURANG) -->
    <td>
        <small class="text-muted d-block">
        <i class="fas fa-id-card mr-1"></i>
        {{ $member->kode_member }}
        </small>
    </td>

    <!-- Tanggal -->
    <td>{{ $member->created_at->format('d-m-Y') }}</td>

    <td>
        <a href="{{ route('member.show', $member->id) }}"
           class="btn btn-info btn-sm">
            <i class="fas fa-eye"></i>
        </a>

        <a href="{{ route('member.edit', $member->id) }}"
           class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i>
        </a>

        <form action="{{ route('member.destroy', $member->id) }}"
              method="POST"
              style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </td>
</tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Data tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer clearfix">
        {!! $members->appends(request()->query())->links('pagination::bootstrap-4') !!}
    </div>
</div>

@stop
