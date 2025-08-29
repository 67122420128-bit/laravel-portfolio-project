@extends('layouts.app')

@section('title', 'Favorite Movies | JayThanxz')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gg6.css') }}">
@endpush

@section('content')
<section class="movies">
    <div class="movies_pic">
        <div class="movie-item">
            <h2>Avengers: Endgame</h2>
            <img src="https://upload.wikimedia.org/wikipedia/th/0/0d/Avengers_Endgame_poster.jpg" alt="Avengers Endgame Poster">
        </div>
        <div class="movie-item">
            <h2>Avengers: Infinity War</h2>
            <img src="https://m.media-amazon.com/images/M/MV5BMjMxNjY2MDU1OV5BMl5BanBnXkFtZTgwNzY1MTUwNTM@._V1_.jpg" alt="Avengers Infinity War Poster">
        </div>
        <div class="movie-item">
            <h2>Captain America: Civil War</h2>
            <img src="https://m.media-amazon.com/images/M/MV5BMjQ0MTgyNjAxMV5BMl5BanBnXkFtZTgwNjUzMDkyODE@._V1_FMjpg_UX1000_.jpg" alt="Captain America Civil War Poster">
        </div>
    </div>
</section>
@endsection
