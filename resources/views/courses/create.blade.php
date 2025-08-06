@extends('layouts.app')

@section('title', 'Create New Course')

@section('content')
    <div style="max-width: 600px; margin: 0 auto; text-align: left;">
        <h1>Create New Course</h1>
        
         @if ($errors->any())
            <div style="background: rgba(255, 0, 0, 0.2); border: 2px solid #ff6b6b; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <h4 style="margin: 0 0 10px 0; color: #ff6b6b;">Please fix these errors:</h4>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li style="color: #ff6b6b;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="/courses" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px;">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Course Title</label>
                <input type="text" name="title" required 
                       style="width: 100%; padding: 10px; border: none; border-radius: 5px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Description</label>
                <textarea name="description" required rows="4"
                          style="width: 100%; padding: 10px; border: none; border-radius: 5px; font-size: 1rem; resize: vertical;"></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Price ($)</label>
                    <input type="number" name="price" step="0.01" min="0" required
                           style="width: 100%; padding: 10px; border: none; border-radius: 5px; font-size: 1rem;">
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Duration (hours)</label>
                    <input type="number" name="duration_hours" min="1" required
                           style="width: 100%; padding: 10px; border: none; border-radius: 5px; font-size: 1rem;">
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Instructor Name</label>
                <input type="text" name="instructor" required
                       style="width: 100%; padding: 10px; border: none; border-radius: 5px; font-size: 1rem;">
            </div>
            
            <div style="text-align: center;">
                <button type="submit" class="button" style="background: #28a745;">
                    Create Course
                </button>
                <a href="/courses" class="button">Cancel</a>
            </div>
        </form>
    </div>
@endsection