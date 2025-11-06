@extends('layout')

@section('content')
   <div class="container">
      <h3 class="mb-3">Top 10 Books by Rating</h3>

      <table class="table table-striped table-hover bg-white">
         <thead class="table-dark">
            <tr>
               <th>Judul</th>
               <th>Penulis</th>
               <th>Kategori</th>
               <th>Rata-Rata Rating</th>
               <th>Aksi</th>
            </tr>
         </thead>
         <tbody>
            @forelse($books as $book)
               <tr>
                  <td>{{ $book->judul }}</td>
                  <td>{{ $book->author->nama ?? '-' }}</td>
                  <td>
                     @forelse($book->categories as $cat)
                        <span class="badge bg-secondary text-white">{{ $cat->nama }}</span>
                     @empty
                        -
                     @endforelse
                  </td>
                  <td>{{ number_format($book->avg_rating, 2) ?? '-' }}/10</td>
                  <td>
                     @php
                        // Cek apakah user sudah memberi rating dalam 24 jam
                        $canRate = !\App\Models\Rating::where('book_id', $book->id)
                           ->when(auth()->check(), fn($q) => $q->where('user_id', auth()->id()))
                           ->when(!auth()->check(), fn($q) => $q->where('guest_ip', request()->ip()))
                           ->where('created_at', '>', now()->subHours(24))
                           ->exists();
                     @endphp

                     @if($canRate)
                        <a href="{{ route('ratings.create', $book->id) }}" class="btn btn-sm btn-success">Rate</a>
                     @else
                        <button class="btn btn-sm btn-secondary" disabled>Sudah dirating</button>
                     @endif
                  </td>
               </tr>
            @empty
               <tr>
                  <td colspan="5" class="text-center">Tidak ada buku</td>
               </tr>
            @endforelse
         </tbody>
      </table>
   </div>
@endsection