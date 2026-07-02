@extends('layouts.member')

@section('content')

<h2 style="margin-bottom:25px;">
    Kursus Saya
</h2>

@if($course->count()==0)

<h3>

Anda belum mengambil kursus.

</h3>

@else

<div class="course">

@foreach($course as $item)

<div class="card">

<h2>

{{ $item->course->title }}

</h2>

<p class="info">

👨‍🏫 Mentor :
{{ $item->course->mentor->name }}

</p>

<p class="info">

📅 {{ $item->course->day }}

</p>

<p class="info">

🕘
{{ substr($item->course->start_time,0,5) }}
-
{{ substr($item->course->end_time,0,5) }}

</p>

<p class="desc">

{{ $item->course->description }}

</p>

<span class="status">

✓ Terdaftar

</span>

<br><br>

<a href="#"
   class="btn-delete"
   onclick="hapus({{ $item->id }})">

Berhenti Mengambil

</a>

</div>

@endforeach

</div>

@endif

@endsection