@extends('layouts.app')

@section('title', 'About Me | JayThanxz')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gg2.css') }}">
@endpush

@section('content')
<section class="Aboutme">
    <div class="Aboutme_pic">
        <img src="{{ asset('images/profile-about.jpg') }}" alt="Supakorn Pakosuntang">
    </div>
    <div class="text">
        <h1>Supakorn Pakosuntang</h1>
        <p>สวัสดีครับ ผมชื่อ ศุภกร ปะโกสันตัง กำลังศึกษาอยู่ชั้นปีที่ 2 สาขาวิทยาการคอมพิวเตอร์ ผมมีความชื่นชอบในการ ตัดต่อรูปภาพ วิดีโอ และเขียนโค้ด เป็นพิเศษ สนุกกับการเรียนรู้สิ่งใหม่ ๆ ทางด้านเทคโนโลยีและพัฒนาทักษะด้านไอทีอยู่เสมอครับ!</p>
    </div>
</section>
@endsection
