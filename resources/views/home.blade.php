@extends('layout')

@section('content')
    <div class="container py-4">

        {{-- Header Halaman --}}
        <h2 class="mb-4" style="color: #214f82;">⭐ Top 10 Buku dengan Rating Terbaik</h2>

        {{-- Bungkus Tabel di dalam Card untuk estetika elegan --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                
                <div class="table-responsive">
                    <table class="table mb-0 table-hover align-middle">
                        <thead style="background-color: #e6eef5; color: #214f82;">
                            <tr class="text-uppercase small">
                                <th style="width: 5%;">#</th>
                                <th>Judul & Penulis</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center" style="width: 15%;">Rating</th>
                                <th class="text-center" style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $book)
                                <tr class="@if($loop->iteration <= 3) table-light @endif"> {{-- Sorot 3 besar --}}
                                    {{-- Kolom Peringkat --}}
                                    <td class="fw-bold fs-5 text-center" style="color: #214f82;">
                                        {{ $loop->iteration }}
                                    </td>
                                    
                                    {{-- Judul & Penulis --}}
                                    <td>
                                        <div class="fw-bold">{{ $book->judul }}</div>
                                        <div class="text-muted small">Oleh: {{ $book->author->nama ?? '-' }}</div>
                                    </td>
                                    
                                    {{-- Kategori --}}
                                    <td class="text-center">
                                        @forelse($book->categories as $cat)
                                            <span class="badge bg-secondary-subtle text-secondary me-1">{{ $cat->nama }}</span>
                                        @empty
                                            -
                                        @endforelse
                                    </td>
                                    
                                    {{-- Rata-Rata Rating (Ditekankan) --}}
                                    <td class="text-center">
                                        <div class="fw-bolder fs-4" style="color: #ffc107;"> {{-- Warna kuning emas untuk rating --}}
                                            {{ number_format($book->avg_rating, 2) ?? '-' }}
                                        </div>
                                    </td>
                                    
                                    {{-- Aksi --}}
                                    <td class="text-center">
                                         @php
                                            // Logic untuk menentukan apakah bisa memberi rating (disarankan menggunakan helper/model method)
                                            // Menggunakan logic PHP yang Anda sediakan di sini agar kode tetap berfungsi:
                                            $canRate = !\App\Models\Rating::where('book_id', $book->id)
                                                ->when(auth()->check(), fn($q) => $q->where('user_id', auth()->id()))
                                                ->when(!auth()->check(), fn($q) => $q->where('guest_ip', request()->ip()))
                                                ->where('created_at', '>', now()->subHours(24))
                                                ->exists();
                                        @endphp

                                        @if($canRate)
                                            <a href="{{ route('ratings.create', $book->id) }}" class="btn btn-sm btn-primary" style="background-color: #214f82; border-color: #214f82;">Rate</a>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary" disabled>Sudah dirating</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Tidak ada buku yang masuk peringkat saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection