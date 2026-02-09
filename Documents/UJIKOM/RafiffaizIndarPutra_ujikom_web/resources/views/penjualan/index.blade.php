@extends('layouts.app') 
 
@section('content') 
<div class="container"> 
    <div class="card shadow"> 
        <div class="card-header d-flex justify-content-between"> 
            <h5>Data Penjualan</h5> 
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary"> 
                + Tambah Penjualan 
            </a> 
        </div> 
 
        <div class="card-body"> 
            @if(session('success')) 
                <div class="alert alert-success"> 
                    {{ session('success') }} 
                </div> 
            @endif 
 
            <table class="table table-bordered"> 
                <thead> 
                    <tr> 
                        <th>No</th> 
                        <th>Tanggal</th> 
                        <th>Total Harga</th> 
                        
                    </tr> 
                </thead> 
                <tbody> 
                    @forelse ($penjualan as $p) 
                        <tr> 
                            <td>{{ $loop->iteration }}</td> 
                            <td>{{ $p->TanggalPenjualan }}</td> 
                            <td>Rp {{ number_format($p->TotalHarga, 0, ',', '.') }}</td> 
                           
                            <td> 
                                <a href="{{ route('penjualan.show', $p>PenjualanID) }}" 
                                   class="btn btn-info btn-sm">Detail</a> 
                            </td> 
                        </tr> 
                    @empty 
                        <tr> 
                            <td colspan="5" class="text-center">Data belum 
ada</td> 
                        </tr> 
                    @endforelse 
                </tbody> 
            </table> 
        </div> 
    </div> 
</div> 
@endsection