@extends('layouts.app') 
 
@section('content') 
<div class="container"> 
    <div class="card shadow"> 
        <div class="card-header bg-primary text-white"> 
            <h5 class="mb-0">Tambah Data Penjualan</h5> 
        </div> 
 
        <div class="card-body"> 
            {{-- Tampilkan error jika ada --}} 
            @if(session('error')) 
                <div class="alert alert-danger alert-dismissible fade show"> 
                    {{ session('error') }} 
                    <button type="button" class="btn-close" data-bsdismiss="alert"></button> 
                </div> 
            @endif 
 
            @if ($errors->any()) 
                <div class="alert alert-danger"> 
                    <ul class="mb-0"> 
                        @foreach ($errors->all() as $error) 
                            <li>{{ $error }}</li> 
                        @endforeach 
                    </ul> 
                </div> 
            @endif 
 
            <form action="{{ route('penjualan.store') }}" method="POST"> 
                @csrf 
 
                <div class="mb-3"> 
                    <label class="form-label">Tanggal Penjualan <span class="text-danger">*</span></label> 
                    <input type="date"  
                           name="TanggalPenjualan" 
                           class="form-control @error('TanggalPenjualan') isinvalid @enderror" 
                           value="{{ old('TanggalPenjualan', date('Y-m-d')) }}"  
                           required> 
                    @error('TanggalPenjualan') 
                        <div class="invalid-feedback">{{ $message }}</div> 
                    @enderror 
                </div> 
 
                <div class="mb-3"> 
                    <label class="form-label">Total Harga <span class="textdanger">*</span></label> 
                    <input type="number"  
                           name="TotalHarga" 
                           class="form-control @error('TotalHarga') is-invalid @enderror" 
                           value="{{ old('TotalHarga') }}"  
                           step="0.01" 
                           min="0" 
                           placeholder="Masukkan total harga" 
                           required> 
                    @error('TotalHarga') 
                        <div class="invalid-feedback">{{ $message }}</div> 
                    @enderror 
                </div> 
 
                
 
                <div class="text-end"> 
                    <a href="{{ route('penjualan.index') }}" class="btn btnsecondary">Kembali</a> 
                    <button type="submit" class="btn btn-primary"> 
                        <i class="bi bi-save"></i> Simpan 
                    </button> 
                </div> 
            </form> 
        </div> 
    </div> 
</div> 
@endsection