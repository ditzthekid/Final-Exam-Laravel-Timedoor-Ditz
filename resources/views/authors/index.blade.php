@extends('layout')

@section('content')
    <div class="container py-4">

        {{-- Header Halaman --}}
        <h2 class="mb-4" style="color: #214f82;">🏆 Top 20 Penulis</h2>

        {{-- Tab Navigasi (Desain Pill/Rounded yang lebih modern) --}}
        <ul class="nav nav-pills mb-4 gap-2" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link @if($tab == 'popularity') active @endif"
                   style="color: @if($tab != 'popularity') #214f82; @endif; background-color: @if($tab == 'popularity') #214f82; @else #e6eef5; @endif;"
                   href="{{ route('authors.index', ['tab' => 'popularity']) }}">
                   Berdasarkan Popularitas
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link @if($tab == 'rating') active @endif"
                   style="color: @if($tab != 'rating') #214f82; @endif; background-color: @if($tab == 'rating') #214f82; @else #e6eef5; @endif;"
                   href="{{ route('authors.index', ['tab' => 'rating']) }}">
                   Berdasarkan Rata-rata Rating
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link @if($tab == 'trending') active @endif"
                   style="color: @if($tab != 'trending') #214f82; @endif; background-color: @if($tab == 'trending') #214f82; @else #e6eef5; @endif;"
                   href="{{ route('authors.index', ['tab' => 'trending']) }}">
                   Sedang Trending
                </a>
            </li>
        </ul>

        {{-- Tabel Data Penulis (Minimalis, Border Halus) --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 table-borderless table-hover align-middle">
                        <thead style="background-color: #f8f9fa;"> {{-- Header lebih terang dari sebelumnya --}}
                            <tr class="text-muted small text-uppercase">
                                <th style="width: 5%;">#</th>
                                <th>Penulis</th>
                                <th class="text-center">Total Rating</th>
                                <th class="d-none d-md-table-cell">Buku Terbaik</th>
                                <th class="d-none d-lg-table-cell">Buku Terburuk</th>
                                @if($tab == 'trending')
                                    <th class="text-center">Skor Trending</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($authors as $author)
                                <tr class="border-bottom"> {{-- Garis pemisah antar baris --}}
                                    <td class="text-muted small">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-bold" style="color: #214f82;">{{ $author->nama }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $author->total_ratings }}</span>
                                    </td>
                                    <td class="d-none d-md-table-cell text-muted">
                                        {{ $author->best_book->judul ?? '-' }}
                                    </td>
                                    <td class="d-none d-lg-table-cell text-muted">
                                        {{ $author->worst_book->judul ?? '-' }}
                                    </td>
                                    @if($tab == 'trending')
                                        <td class="text-center">
                                            <span class="badge bg-danger fs-6">{{ number_format($author->trending_score, 2) }}</span>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection