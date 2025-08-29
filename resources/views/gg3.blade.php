@extends('layouts.app')

@section('title', 'Skills | JayThanxz')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gg3.css') }}">
@endpush

@section('content')
<section class="skills-section">
    <div class="text">
        <p>ทักษะด้านกราฟิก (Graphic Skills) เป็นความสามารถในการสร้างสรรค์และออกแบบภาพหรือกราฟิกโดยใช้เครื่องมือและเทคนิคต่าง ๆ เพื่อนำเสนอข้อมูลหรือแนวคิดในรูปแบบที่น่าสนใจและมีประสิทธิภาพ</p>
    </div>
    <div class="app-icons">
        <h2>Adobe Premiere Pro</h2>
        <div class="progress-bar">
            <div class="premierpro" style="width: 70%;"><span>70%</span></div>
        </div>
        <h2>VS Code</h2>
        <div class="progress-bar">
            <div class="Vscode" style="width: 40%;"><span>40%</span></div>
        </div>
        <h2>Adobe Photoshop</h2>
        <div class="progress-bar">
            <div class="Photoshop" style="width: 84%;"><span>84%</span></div>
        </div>
        <h2>Adobe After Effects</h2>
        <div class="progress-bar">
            <div class="Aftereffect" style="width: 65%;"><span>65%</span></div>
        </div>
    </div>
</section>
@endsection
