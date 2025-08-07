<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;

class CourseController extends Controller
{ /**
     * Display all published courses with instructor relationships
     */
    public function index()
    {
        echo "<!-- Using eager loading to prevent N+1 queries -->\n";
        
        // GOOD: This prevents N+1 query problem
        $courses = Course::with('instructor')
                        ->where('is_published', true)
                        ->get();
        
        echo "<!-- All data loaded with just 2 queries! -->\n";
        
        return view('courses', ['courses' => $courses]);
    }
    /**
     * Show the form for creating a new course
     */
    public function create()
    {
        return view('courses.create');
    }
    
    /**
     * Store a newly created course in the database
     */
    public function store(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0|max:9999.99',
            'instructor' => 'required|string|max:255',
            'duration_hours' => 'required|integer|min:1|max:1000',
        ]);
        
        // Generate slug from title
        $slug = $this->generateSlug($validatedData['title']);
        
        // Make sure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        // For now, we'll still use the string instructor field
        // In a real app, you'd have a dropdown to select from existing users
        Course::create([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'price' => $validatedData['price'],
            'instructor' => $validatedData['instructor'],  // Keep using string for now
            'duration_hours' => $validatedData['duration_hours'],
            'slug' => $slug,
            'is_published' => false
        ]);
        
        return redirect('/courses')->with('success', 'Course created successfully!');
    }
    
    /**
     * Display a single course with related courses
     * Route Model Binding automatically finds the course by slug
     */
    public function show(Course $course)
    {
        // Load the instructor relationship if not already loaded
        $course->load('instructor');
        
        // Find related courses by same instructor using instructor_id
        $relatedCourses = Course::where('instructor_id', $course->instructor_id)
                               ->where('id', '!=', $course->id)
                               ->where('is_published', true)
                               ->limit(3)
                               ->get();
        
        return view('course-details', [
            'course' => $course,
            'relatedCourses' => $relatedCourses
        ]);
    }
    
    /**
     * Search courses by title or description
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $courses = Course::with('instructor')  // Include instructor relationship
                        ->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->where('is_published', true)
                        ->get();
        
        return view('search-results', [
            'courses' => $courses,
            'query' => $query
        ]);
    }
    
    /**
     * Show instructor profile with their courses
     */
    public function instructor($name)
    {
        // Find user by name and get their courses
        $instructor = User::where('name', $name)->first();
        
        if (!$instructor) {
            abort(404, 'Instructor not found');
        }
        
        $courses = $instructor->courses()->where('is_published', true)->get();
        
        // Calculate instructor stats
        $totalHours = $courses->sum('duration_hours');
        $averagePrice = $courses->avg('price');
        
        return view('instructor-profile', [
            'instructor' => $instructor->name,
            'courses' => $courses,
            'totalHours' => $totalHours,
            'averagePrice' => round($averagePrice, 2)
        ]);
    }
    
    /**
     * Generate a URL-friendly slug from title
     */
    private function generateSlug($title)
    {
        return strtolower(str_replace([' ', '.', '!', '?'], ['-', '', '', ''], $title));
    }
}