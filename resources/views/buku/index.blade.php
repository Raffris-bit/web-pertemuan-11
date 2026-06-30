@extends('layouts.app')
 
@section('title', 'Daftar Buku')
 
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-book"></i>
        Daftar Buku
    </h1>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Buku
    </a>
</div>
 
{{-- Statistik Cards --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Buku</h6>
                        <h2 class="mb-0">{{ $totalBuku }}</h2>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-book-fill" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Buku Tersedia</h6>
                        <h2 class="mb-0">{{ $bukuTersedia }}</h2>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Buku Habis</h6>
                        <h2 class="mb-0">{{ $bukuHabis }}</h2>
                    </div>
                    <div class="text-danger">
                        <i class="bi bi-x-circle-fill" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 
{{-- Search & Advanced Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('buku.search') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Keyword</label>
                    <input type="search" name="keyword" value="{{ $keyword ?? '' }}" class="form-control" placeholder="Cari judul, pengarang, penerbit">
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua</option>
                        <option value="Programming" {{ (isset($kategori) && $kategori == 'Programming') ? 'selected' : '' }}>Programming</option>
                        <option value="Database" {{ (isset($kategori) && $kategori == 'Database') ? 'selected' : '' }}>Database</option>
                        <option value="Web Design" {{ (isset($kategori) && $kategori == 'Web Design') ? 'selected' : '' }}>Web Design</option>
                        <option value="Networking" {{ (isset($kategori) && $kategori == 'Networking') ? 'selected' : '' }}>Networking</option>
                        <option value="Data Science" {{ (isset($kategori) && $kategori == 'Data Science') ? 'selected' : '' }}>Data Science</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua</option>
                        @if(isset($tahunList))
                            @foreach($tahunList as $th)
                                <option value="{{ $th }}" {{ (isset($tahun) && $tahun == $th) ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Ketersediaan</label>
                    <select name="ketersediaan" class="form-select">
                        <option value="">Semua</option>
                        <option value="tersedia" {{ (isset($ketersediaan) && $ketersediaan == 'tersedia') ? 'selected' : '' }}>Tersedia</option>
                        <option value="habis" {{ (isset($ketersediaan) && $ketersediaan == 'habis') ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                <div class="col-md-2 text-end">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>
 
{{-- Daftar Buku --}}
@forelse ($bukus as $buku)
    <x-buku-card :buku="$buku" />
@empty
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Tidak ada data buku
        @isset($kategori)
            dengan kategori <strong>{{ $kategori }}</strong>
        @endisset
    </div>
@endforelse
 
@if ($bukus->count() > 0)
    <div class="text-center mt-4">
        <p class="text-muted">
            Menampilkan {{ $bukus->count() }} buku
            @isset($kategori)
                dari kategori <strong>{{ $kategori }}</strong>
            @endisset
        </p>
    </div>
@endif
@endsection