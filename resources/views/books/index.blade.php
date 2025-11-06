@extends('layout')

@section('content')
    <div class="container">
        <form method="GET" class="row g-3 mb-4 align-items-end">

            <!-- Keyword Search -->
            <div class="col-md-3">
                <label for="keyword" class="form-label">Cari (Judul/ISBN/Penulis/Penerbit)</label>
                <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Search books..."
                    value="{{ request('keyword') }}">
            </div>

            <!-- Author Filter -->
            <div class="col-md-3">
                <label for="author_id" class="form-label">Penulis</label>
                <select name="author_id" id="author_id" class="form-select">
                    <option value="">Semua Penulis</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected(request('author_id') == $author->id)>
                            {{ $author->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Category Filter -->
            <div class="col-md-3">
                <label for="categories" class="form-label">Kategori</label>
                <select name="categories[]" id="categories" multiple class="form-select" size="1">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(in_array($c->id, (array) request('categories', [])))>
                            {{ $c->nama }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    <label class="ms-2"><input type="radio" name="mode" value="or" @checked(request('mode', 'or') == 'or')>
                        OR</label>
                    <label><input type="radio" name="mode" value="and" @checked(request('mode') == 'and')> AND</label>
                </small>
            </div>

            <!-- Sort -->
            <div class="col-md-3">
                <label for="sort" class="form-label">Urutkan Berdasarkan</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="weighted" @selected(request('sort', 'weighted') == 'weighted')>Rating Bobot (Default)
                    </option>
                    <option value="rating" @selected(request('sort') == 'rating')>Rating Rata-rata</option>
                    <option value="votes" @selected(request('sort') == 'votes')>Total Votes</option>
                    <option value="popularity" @selected(request('sort') == 'popularity')>Popularitas Terbaru</option>
                    <option value="alphabetical" @selected(request('sort') == 'alphabetical')>Judul (A-Z)</option>
                </select>
            </div>

            <!-- Availability -->
            <div class="col-md-2">
                <label for="availability_status" class="form-label">Status</label>
                <select name="availability_status" id="availability_status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach($availabilityStatuses as $status)
                        <option value="{{ $status }}" @selected(request('availability_status') == $status)>{{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Store Location -->
            <div class="col-md-2">
                <label for="store_location" class="form-label">Lokasi Toko</label>
                <select name="store_location" id="store_location" class="form-select">
                    <option value="">Semua Lokasi</option>
                    @foreach($storeLocations as $location)
                        <option value="{{ $location }}" @selected(request('store_location') == $location)>{{ $location }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Year Filter -->
            <div class="col-md-3">
                <label for="year_from" class="form-label">Tahun Terbit</label>
                <div class="input-group">
                    <input type="number" name="year_from" placeholder="Dari Tahun" class="form-control"
                        value="{{ request('year_from') }}">
                    <input type="number" name="year_to" placeholder="Sampai Tahun" class="form-control"
                        value="{{ request('year_to') }}">
                </div>
            </div>

            <!-- Rating Filter -->
            <div class="col-md-3">
                <label for="rating_min" class="form-label">Rating</label>
                <div class="input-group">
                    <input type="number" name="rating_min" placeholder="Min" class="form-control" min="1" max="10"
                        value="{{ request('rating_min') }}">
                    <input type="number" name="rating_max" placeholder="Max" class="form-control" min="1" max="10"
                        value="{{ request('rating_max') }}">
                </div>
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Terapkan Filter</button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary mt-1">Reset</a>
            </div>
        </form>

        <h2>Daftar Buku (Total: {{ $books->total() }})</h2>

        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>ISBN</th>
                    <th>Tahun Terbit</th>
                    <th class="text-center">Rating</th>
                    <th class="text-center">Votes</th>
                    <th class="text-center">Popularitas</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>{{ $book->judul }} @if($book->trending_status) <span>{{ $book->trending_status }}</span> @endif</td>
                        <td>{{ $book->author->nama ?? '-' }}</td>
                        <td>
                            @forelse($book->categories as $cat)
                                <span class="badge bg-info">{{ $cat->nama }}</span>
                            @empty - @endforelse
                        </td>
                        <td>{{ $book->isbn }}</td>
                        <td>{{ $book->tahun_publis ?? '-' }}</td> <!-- Gunakan field tahun_publis untuk konsistensi filter -->
                        <td class="text-center">{{ $book->avg_rating ?? '-' }}/10</td>
                        <td class="text-center">{{ $book->votes_count }}</td>
                        <td class="text-center">{{ $book->recent_popularity_score ?? '-' }}</td>
                        <td class="text-center">{{ ucfirst($book->availability_status) ?? '-' }}</td>
                        <td class="text-center">{{ $book->store_location ?? '-' }}</td>
                        <td class="text-center">
                            @php
                                $canRate = !App\Models\Rating::where('book_id', $book->id)
                                    ->when(auth()->check(), fn($q) => $q->where('user_id', auth()->id()))
                                    ->when(!auth()->check(), fn($q) => $q->where('guest_ip', request()->ip()))
                                    ->where('created_at', '>', now()->subHours(24))
                                    ->exists();
                            @endphp
                            @if($canRate)
                                <a href="{{ route('ratings.create', $book->id) }}" class="btn btn-success btn-sm">Rate</a>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>Sudah dirating</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $books->appends(request()->except('page'))->links() }}
        </div>
    </div>
@endsection