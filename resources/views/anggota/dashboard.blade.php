@extends('layouts.member')

@section('content')

<div class="cards">

    <div class="info-card">

        <h2>{{ $mentor }}</h2>

        <p>Mentor Aktif</p>

    </div>

    <div class="info-card">

        <h2>{{ $totalCourse }}</h2>

        <p>Total Kursus</p>

    </div>

</div>

<h2 style="margin-bottom:25px;color:#1e293b;">
    Kursus Terbaru
</h2>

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

</div>

@endforeach

</div>

@endsection