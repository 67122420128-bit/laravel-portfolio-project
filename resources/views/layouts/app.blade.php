<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    {{-- CSS หลักสำหรับทุกหน้า --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    {{-- CSS เฉพาะของแต่ละหน้าจะถูกแทรกตรงนี้ --}}
    @stack('styles')

    <title>@yield('title', 'JayThanxz Portfolio')</title>
</head>
<body>
    <header>
        <a href="{{ url('/') }}" class="logo">JayThanxz</a>
        <nav>
            {{-- โค้ดนี้จะเช็ค URL ปัจจุบันและใส่คลาส 'active' ให้ลิงก์อัตโนมัติ --}}
            <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/about') }}" class="{{ Request::is('about') ? 'active' : '' }}">About Me</a>
            <a href="{{ url('/skills') }}" class="{{ Request::is('skills') ? 'active' : '' }}">Skills</a>
            <a href="{{ url('/education') }}" class="{{ Request::is('education') ? 'active' : '' }}">Education</a>
            <a href="{{ url('/foods')}}" class="{{ Request::is('food') ? 'active' : ''}}">Foods</a> 
            <a href="{{ url('/movies') }}" class="{{ Request::is('movies') ? 'active' : '' }}">Movies</a>
        </nav>
    </header>

    <main>
        {{-- เนื้อหาจากหน้าลูกจะถูกแทรกตรงนี้ --}}
        @yield('content')
    </main>

</body>
</html>
