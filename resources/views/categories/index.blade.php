@extends('layout')

@section('content')
<h3>Daftar Kategori</h3>

<table class="table table-striped bg-white">
  <thead class="table-dark">
    <tr>
      <th>Nama Kategori</th>
      <th>Jumlah Buku</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $c)
    <tr>
      <td>{{ $c->nama }}</td>
      <td>{{ $c->books_count }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
