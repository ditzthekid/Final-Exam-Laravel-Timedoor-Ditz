@extends('layout')

@section('content')
  <div class="container">
    <h3>Top 20 Authors</h3>

    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link @if($tab == 'popularity') active @endif"
          href="{{ route('authors.index', ['tab' => 'popularity']) }}">By Popularity</a></li>
      <li class="nav-item"><a class="nav-link @if($tab == 'rating') active @endif"
          href="{{ route('authors.index', ['tab' => 'rating']) }}">By Average Rating</a></li>
      <li class="nav-item"><a class="nav-link @if($tab == 'trending') active @endif"
          href="{{ route('authors.index', ['tab' => 'trending']) }}">Trending</a></li>
    </ul>

    <table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Author</th>
          <th>Total Ratings</th>
          <th>Best Book</th>
          <th>Worst Book</th>
          @if($tab == 'trending')
          <th>Trending Score</th> @endif
        </tr>
      </thead>
      <tbody>
        @foreach($authors as $author)
          <tr>
            <td>{{ $author->nama }}</td>
            <td>{{ $author->total_ratings }}</td>
            <td>{{ $author->best_book->judul ?? '-' }}</td>
            <td>{{ $author->worst_book->judul ?? '-' }}</td>
            @if($tab == 'trending')
              <td>{{ number_format($author->trending_score, 2) }}</td>
            @endif
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection