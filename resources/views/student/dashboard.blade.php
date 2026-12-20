@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="card">
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <a href="{{ route('student.registrations.index') }}">My Event Registrations</a>
    <p class="muted">Student dashboard. Your event registrations will appear here.</p>
</div>
@endsection