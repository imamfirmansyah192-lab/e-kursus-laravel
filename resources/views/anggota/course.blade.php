@extends('layouts.member')

@section('content')

<h2 style="margin-bottom:25px;">
    Daftar Kursus
</h2>

<form action="/member/course" method="GET" class="search-box">

    <input
        type="text"
        name="search"
        placeholder="🔍 Cari kursus..."
        value="{{ request('search') }}"
    >

    <button type="submit" class="btn-search">
        Cari
    </button>

</form>

@if(session('success'))

<div style="background:#dcfce7;padding:15px;border-radius:12px;margin-bottom:20px;color:#166534;">

{{ session('success') }}

</div>

@endif

@if(session('error'))

<div style="background:#fee2e2;padding:15px;border-radius:12px;margin-bottom:20px;color:#991b1b;">

{{ session('error') }}

</div>

@endif

<div class="course">

@foreach($course as $item)

<div class="card">

<h2>{{ $item->title }}</h2>

<p class="info">

👨‍🏫 Mentor :
{{ $item->mentor->name }}

</p>

<p class="info">

📅 {{ $item->day }}

</p>

<p class="info">

🕘
{{ substr($item->start_time,0,5) }}
-
{{ substr($item->end_time,0,5) }}

</p>

<p class="desc">

{{ $item->description }}

</p>

<form action="/member/course/{{ $item->id }}" method="POST">

@csrf

<button class="btn">

Ambil Kursus

</button>

</form>

</div>

@endforeach

</div>

@endsection