@extends('layouts.app')

@section('title', 'Education | JayThanxz')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gg4.css') }}">
@endpush

@section('content')
<section class="education-section">
    <div class="education-item">
        <img src="{{ asset('images/school_primary.jpg') }}" alt="โรงเรียนบ้านกาเกาะ">
        <h2>โรงเรียนบ้านกาเกาะ - แหลมราษฎร์นุเคราะห์</h2>
        <p>ชั้นประถมศึกษาปีที่ 1-6</p>
    </div>
    <div class="education-item">
        <img src="{{ asset('images/school_secondary.jpg') }}" alt="โรงเรียนจอมพระประชาสรรค์">
        <h2>โรงเรียนจอมพระประชาสรรค์</h2>
        <p>ชั้นมัธยมศึกษาปีที่ 1-6</p>
    </div>
</section>
@endsection
