@extends('layout')

@section('content')
    <div class="container py-4">

        <h2 class="mb-4" style="color: #214f82;">📚 Daftar Kategori Buku</h2>

        {{-- Menggunakan Card untuk membungkus List Group, memberikan kesan elegan --}}
        <div class="card shadow-sm border-0">
            {{-- Header Card (Opsional, memberikan konteks) --}}
            <div class="card-header" style="background-color: #f8f9fa; border-bottom: 1px solid #e6eef5;">
                <h5 class="mb-0 text-muted">Total {{ count($categories) }} Kategori Terdaftar</h5>
            </div>

            {{-- List Group: Pengganti Body Tabel --}}
            <ul class="list-group list-group-flush">
                @forelse($categories as $c)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        
                        <div class="fw-bold fs-5" style="color: #214f82;">
                            {{ $c->nama }}
                        </div>
                        
                        <div>
                            <span class="badge rounded-pill bg-primary text-white" 
                                style="background-color: #214f82 !important; padding: 0.6em 1em;">
                                {{ $c->books_count }} Buku
                            </span>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">
                        Tidak ada kategori yang terdaftar saat ini.
                    </li>
                @endforelse
            </ul>
        </div>
        
    </div>
@endsection