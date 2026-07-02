@extends('layouts.member')

@section('content')

<h2 style="margin-bottom:25px;">
    Daftar Kursus
</h2>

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

<form id="form-{{ $item->id }}"
      action="/member/course/{{ $item->id }}"
      method="POST">

    @csrf

    <button
        type="button"
        class="btn"
        onclick="ambilKursus({{ $item->id }})">

        Ambil Kursus

    </button>

</form>

</div>

@endforeach

</div>

@endsection