@extends('layout')

@section('content')
    <div class="container">

        {{-- FORM FILTER (FILTER TIDAK BERUBAH) --}}
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">

                    <div class="col-md-4 col-lg-3">
                        <label for="keyword" class="form-label text-muted small">Cari (Judul/ISBN/Penulis/Penerbit)</label>
                        <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Search books..."
                            value="{{ request('keyword') }}">
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <label for="author_id" class="form-label text-muted small">Penulis</label>
                        <select name="author_id" id="author_id" class="form-select">
                            <option value="">Semua Penulis</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}" @selected(request('author_id') == $author->id)>
                                    {{ $author->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <label for="sort" class="form-label text-muted small">Urutkan Berdasarkan</label>
                        <select name="sort" id="sort" class="form-select">
                            <option value="weighted" @selected(request('sort', 'weighted') == 'weighted')>Default (Rekomendasi)</option>
                            <option value="rating" @selected(request('sort') == 'rating')>Rating Tertinggi</option>
                            <option value="votes" @selected(request('sort') == 'votes')>Total Votes</option>
                            <option value="popularity" @selected(request('sort') == 'popularity')>Popularitas Terbaru</option>
                            <option value="alphabetical" @selected(request('sort') == 'alphabetical')>Judul A-Z</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3 d-grid gap-2 order-md-last">
                        <button class="btn btn-primary" style="background-color: #214f82; border-color: #214f82;">Terapkan Filter</button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset Filter</a>
                    </div>
                    
                    <div class="col-12"><hr class="my-2"></div>

                    <div class="col-md-6 col-lg-3">
                        <label for="categories" class="form-label text-muted small">Kategori (Pilih banyak)</label>
                        <select name="categories[]" id="categories" multiple class="form-select" size="3">
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(in_array($c->id, (array) request('categories', [])))>
                                    {{ $c->nama }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted mt-1 d-block">
                            <label class="me-3"><input type="radio" name="mode" value="or" @checked(request('mode', 'or') == 'or')>
                                OR (Salah Satu)</label>
                            <label><input type="radio" name="mode" value="and" @checked(request('mode') == 'and')> AND (Semua)</label>
                        </small>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="rating_min" class="form-label text-muted small">Rating Minimum/Maksimum</label>
                        <div class="input-group">
                            <input type="number" name="rating_min" placeholder="Min" class="form-control" min="1" max="10"
                                value="{{ request('rating_min') }}">
                            <input type="number" name="rating_max" placeholder="Max" class="form-control" min="1" max="10"
                                value="{{ request('rating_max') }}">
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="availability_status" class="form-label text-muted small">Status & Lokasi</label>
                        <div class="d-flex gap-2">
                            <select name="availability_status" id="availability_status" class="form-select w-50">
                                <option value="">Semua Status</option>
                                @foreach($availabilityStatuses as $status)
                                    <option value="{{ $status }}" @selected(request('availability_status') == $status)>{{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="store_location" id="store_location" class="form-select w-50">
                                <option value="">Semua Lokasi</option>
                                @foreach($storeLocations as $location)
                                    <option value="{{ $location }}" @selected(request('store_location') == $location)>{{ $location }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3">
                        <label for="year_from" class="form-label text-muted small">Tahun Terbit</label>
                        <div class="input-group">
                            <input type="number" name="year_from" placeholder="Dari Tahun" class="form-control"
                                value="{{ request('year_from') }}">
                            <input type="number" name="year_to" placeholder="Sampai Tahun" class="form-control"
                                value="{{ request('year_to') }}">
                        </div>
                    </div>

                </form>
            </div>
        </div>

        {{-- DAFTAR BUKU --}}
        <h3 class="mt-4 mb-3" style="color: #214f82;">
            Daftar Buku <span class="badge bg-secondary-subtle text-secondary fw-normal">Total: {{ $books->total() }}</span>
        </h3>

        {{-- Tabel Buku --}}
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                {{-- REVISI HEADER: Biru Tua Solid, Teks Putih --}}
                <thead style="background-color: #214f82; color: white;">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Judul</th>
                        <th class="d-none d-lg-table-cell">Penulis</th>
                        <th>Kategori</th>
                        <th class="text-center d-none d-md-table-cell">Tahun</th>
                        <th class="text-center">Rating</th>
                        <th class="text-center d-none d-md-table-cell">Popularitas</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                        <tr>
                            <td>{{ $books->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="fw-bold">{{ $book->judul }}</span>
                                @if($book->trending_status) <span class="badge bg-danger">HOT</span> @endif
                                <div class="text-muted small d-lg-none">{{ $book->author->nama ?? '-' }}</div>
                                <div class="text-muted small d-none d-md-block">ISBN: {{ $book->isbn }}</div>
                            </td>
                            <td class="d-none d-lg-table-cell">{{ $book->author->nama ?? '-' }}</td>
                            <td>
                                @forelse($book->categories as $cat)
                                    {{-- Badge Kategori dibuat lebih menonjol --}}
                                    <span class="badge bg-primary text-white me-1">{{ $cat->nama }}</span>
                                @empty - @endforelse
                            </td>
                            <td class="text-center d-none d-md-table-cell">{{ $book->tahun_publis ?? '-' }}</td>
                            <td class="text-center">
                                <span class="fw-bold">{{ $book->avg_rating ?? '-' }}</span>
                                <div class="text-muted small">({{ $book->votes_count }})</div>
                            </td>
                            <td class="text-center d-none d-md-table-cell">{{ $book->recent_popularity_score ?? '-' }}</td>
                            <td class="text-center">
                                {{-- Memaksa teks status menjadi hitam (black) --}}
                                <span class="badge {{ $book->statusColor }}" **style="color: black !important;"**>{{ ucfirst($book->availability_status ?? '-') }}</span>
                                <div class="text-muted small">{{ $book->store_location ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                @if($book->canRate)
                                    {{-- Tombol aksi disesuaikan dengan warna primer --}}
                                    <a href="{{ route('ratings.create', $book->id) }}" class="btn btn-primary btn-sm" style="background-color: #214f82; border-color: #214f82;">Rate</a>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>Sudah dirating</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $books->appends(request()->except('page'))->links() }}
        </div>
    </div>
@endsection