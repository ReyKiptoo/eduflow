@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Our Courses</h1>
    <p>Discover amazing courses taught by expert instructors</p>
    
    @if(session('success'))
        <div style="background: rgba(40, 167, 69, 0.2); border: 2px solid #28a745; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <strong style="color: #28a745;">{{ session('success') }}</strong>
        </div>
    @endif
    
    <div style="text-align: center; margin: 20px 0;">
        <a href="/courses/create" class="button" style="background: #28a745;">Create New Course</a>
    </div>
    
    @foreach($courses as $course)
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; margin: 20px 0;">
            <h3>{{ $course->title }}</h3>
            <p>{{ $course->description }}</p>
            <p><strong>Instructor:</strong> {{ $course->instructor->name }}</p>
            <p><strong>Duration:</strong> {{ $course->duration_hours }} hours</p>
            <p><strong>Price:</strong> ${{ $course->price }}</p>
            <a href="/courses/{{ $course->slug }}" class="button" style="margin-top: 10px;">View Details</a>
        </div>
    @endforeach
    
    <a href="/" class="button">Back to Home</a>
    <a href="#" class="button">Browse All Courses</a>
@endsection