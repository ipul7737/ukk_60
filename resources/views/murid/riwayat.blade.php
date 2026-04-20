@extends('layouts.murid')

@section('content')
<div class="container py-4">

    {{-- Judul --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Riwayat Peminjaman</h3>
        <a href="{{ route('murid.dashboard') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-arrow-left-square-fill">  kembali</i>
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card utama --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-semibold mb-3">Daftar Riwayat Peminjaman</h5>

            @if(isset($loans) && $loans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Tenggat waktu</th>
                                <th>Denda</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loans as $index => $loan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $loan->book->judul ?? '-' }}</td>
                                    <td>{{ $loan->book->penulis ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($loan->tanggal_kembali)
                                            {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">Belum dikembalikan</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</td>
                                    <td>
                                        @php
                                                $denda= 0;
                                                if(!$loan->tanggal_kembali && $loan->due_date && now()->greaterThan($loan->due_date)){
                                                    $days = now()->diffInDays($loan->due_date);
                                                    $denda = $days * 1000;
                                                    }
                                                    @endphp
                                        <span class="text-danger fw-semibold">
                                            Rp {{ number_format($denda) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($loan->status == 'kembali')
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @elseif($loan->status == 'dipinjam' && \Carbon\Carbon::now()->greaterThan($loan->due_date))
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Dipinjam</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    Belum ada riwayat peminjaman.
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
