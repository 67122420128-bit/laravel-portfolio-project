@extends('layouts.app')

@section('title', 'Home | JayThanxz')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gg1.css') }}">
@endpush

@section('content')
<section class="home">
    <div class="home-img">
        <img src="{{ asset('images/supakorn.jpg') }}" alt="Supakorn's Photo">
    </div>
    <div class="home-content">
        <h1>Hi, I'm <span>Supakorn</span></h1>
        <h3 class="typing-text">I'm a <span></span></h3>
        <p>My name is Supakorn Pakosuntang. I am an aspiring programmer passionate about helping people learn to code.</p>
        <div class="social-icons">
            <a href="https://www.facebook.com/profile.php?id=100018567701264"><i class="fa-brands fa-facebook"></i></a> 
            <a href="https://discord.gg/dEB763uu"><i class="fa-brands fa-discord"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.instagram.com/jaythanxz_/"><i class="fa-brands fa-instagram"></i></a>
        </div>
    </div>    
</section>
@endsection
