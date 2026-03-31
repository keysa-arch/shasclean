@extends('adminlte::page')

@section('title', 'Data Transaksi')

@section('content_header')
    <h1>Transaksi ShasClean</h1>
@stop

@section('content')
<div class="card">
    {{-- Header --}}
    <div class="card-header">
        <h3 class="card-title">Daftar Transaksi</h3>
        <div class="card-tools">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    {{-- Search + Alert --}}
    <div class="card-body pb-0">
        <form method="GET" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control"
        placeholder="Cari nama customer / service..."
        value="{{ request('search') }}">

    <select name="tipe" class="form-control">
        <option value="">Semua</option>
        <option value="member" {{ request('tipe')=='member'?'selected':'' }}>
            Member
        </option>
        <option value="nonmember" {{ request('tipe')=='nonmember'?'selected':'' }}>
            Non Member
        </option>
    </select>

    <button class="btn btn-primary">Cari</button>
</form>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
    </div>

    {{-- Tabel --}}
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th style="width:10px">No</th>
                    <th>Customer</th>
                    <th>Tipe Pelanggan</th>
                    <th>Service</th>
                    <th>Berat (Kg)</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th style="width:140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $key => $transaksi)
                <tr>
                    <td>{{ $transaksis->firstItem() + $key }}</td>

                    {{-- CUSTOMER + STATUS MEMBER --}}
                    <td>{{ $transaksi->customer->cust }}
                       @if($transaksi->customer->member)
                       <small class="text-muted d-block">
                           <i class="fas fa-id-card mr-1"></i>
                           {{ $transaksi->customer->member->kode_member }}
                        </small>
                        @endif
                        <br>
                    </td>
                    <td>
                    @if($transaksi->customer->member)
                    <span class="badge bg-success">Member</span><br>
                    @else
                    <span class="badge bg-secondary">Non Member</span>
                    @endif
                    </td>
                    <td>{{ $transaksi->service->nama_service }}</td>
                    <td>{{ $transaksi->berat }}</td>
                    <td>Rp {{ number_format($transaksi->total_bayar,0,',','.') }}</td>

                    {{-- STATUS TRANSAKSI --}}
                    <td>
                        <span class="badge badge-{{ 
                            $transaksi->status == 'selesai' ? 'success' : 
                            ($transaksi->status == 'diambil' ? 'primary' : 'warning') 
                        }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </td>

                    <td>{{ $transaksi->tanggal }}</td>

                    {{-- AKSI --}}
                    <td>
                        <a href="{{ route('transaksi.show', $transaksi->id) }}"
                           class="btn btn-danger btn-sm" target="_blank" title="Cetak">
                            <i class="fas fa-print"></i>
                        </a>

                        <a href="{{ route('transaksi.edit', $transaksi->id) }}"
                           class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}"
                              method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus transaksi ini?')"
                                title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Data transaksi tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="card-footer clearfix">
        {!! $transaksis->appends(request()->query())->links('pagination::bootstrap-4') !!}
    </div>
</div>
@stop
