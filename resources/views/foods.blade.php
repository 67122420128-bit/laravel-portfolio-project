@extends('layouts.app')

@section('title', 'Favorite Foods | JayThanxz')

@push('styles')
    {{-- ลิงก์ไปยังไฟล์ CSS ใหม่ที่เราสร้าง --}}
    <link rel="stylesheet" href="{{ asset('css/gg7.css') }}">
@endpush

@section('content')
<section class="foods">
    <div class="foods_pic">
        <div class="food-item">
            <h2>ผัดไทย (Pad Thai)</h2>
            {{-- แก้ไข path รูปภาพโดยใช้ asset() helper --}}
            <img src="{{ asset('images/padthai.jpg') }}" alt="Pad Thai" onerror="this.onerror=null;this.src='https://placehold.co/300x450/2d2d2d/ffffff?text=Pad+Thai';">
        </div>
        <div class="food-item">
            <h2>ต้มยำกุ้ง (Tom Yum Goong)</h2>
            {{-- แก้ไข path รูปภาพโดยใช้ asset() helper --}}
            <img src="{{ asset('images/tomyumgoong.jpg') }}" alt="Tom Yum Goong" onerror="this.onerror=null;this.src='https://placehold.co/300x450/2d2d2d/ffffff?text=Tom+Yum';">
        </div>
        <div class="food-item">
            <h2>หมูกระทะ (Thai-Grilled pork)</h2>
            {{-- แก้ไข path รูปภาพโดยใช้ asset() helper --}}
            <img src="{{ asset('images/pork.jpg') }}" alt="Thai-Grilled pork" onerror="this.onerror=null;this.src='https://placehold.co/300x450/2d2d2d/ffffff?text=Moo+Kratha';">
        </div>
    </div>
</section>
@endsection
