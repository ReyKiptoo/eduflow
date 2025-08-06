@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <div style="max-width: 800px; margin: 0 auto; text-align: left;">
        <h1>{{ $course->title }}</h1>
        
        <div style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; margin: 20px 0;">
            <p style="font-size: 1.1rem; margin-bottom: 20px;">{{ $course->description }}</p>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin: 20px 0;">
                <div>
                    <strong>Instructor:</strong> 
                    @if($course->instructor_id && $course->instructor)
                        {{ $course->instructor->name }}
                    @else
                        {{ $course->instructor ?? 'Unknown' }}
                    @endif
                </div>
                <div>
                    <strong>Email:</strong> 
                    @if($course->instructor_id && $course->instructor)
                        {{ $course->instructor->email }}
                    @else
                        Not available
                    @endif
                </div>
                <div>
                    <strong>Duration:</strong> {{ $course->duration_hours }} hours
                </div>
                <div>
                    <strong>Price:</strong> ${{ $course->price }}
                </div>
                <div>
                    <strong>Published:</strong> {{ $course->created_at->format('M d, Y') }}
                </div>
                <div>
                    <strong>Total Courses:</strong> 
                    @if($course->instructor_id && $course->instructor)
                        {{ $course->instructor->courses->count() }}
                    @else
                        Unknown
                    @endif
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="#" class="button" style="background: #28a745;">Enroll Now - ${{ $course->price }}</a>
                <a href="/courses" class="button">Back to Courses</a>
            </div>
        </div>

        @if($relatedCourses->count() > 0)
            <h3 style="margin-top: 40px;">More courses by {{ $course->instructor->name }}</h3>
            @foreach($relatedCourses as $related)
                <div style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; margin: 10px 0;">
                    <h4 style="margin: 0 0 10px 0;">{{ $related->title }}</h4>
                    <p style="margin: 0; opacity: 0.8;">{{ $related->duration_hours }} hours - ${{ $related->price }}</p>
                </div>
            @endforeach
        @endif
    </div>
@endsection