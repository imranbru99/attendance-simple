@extends('layouts.app')

@section('title', 'Attend')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Attend</h1>
        <p>Attend marks a person present or not on a date, with a late flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Attendance</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Attendance Simple record.</li><li><strong>Date</strong> — stored on each Attendance Simple record.</li><li><strong>Present</strong> — stored on each Attendance Simple record.</li><li><strong>Late</strong> — stored on each Attendance Simple record.</li></ul>
    </div>
</section>
@endsection
