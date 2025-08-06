<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{

  /**
     * The attributes that are mass assignable.
     * This protects against mass assignment vulnerabilities
     */
    protected $fillable = [
        'title',
        'description', 
        'price',
        'instructor',
        'duration_hours',
        'slug',
        'is_published'
    ];  

   public function getRouteKeyName()
    {
        return 'slug';
    }

     /**
     * A course belongs to a user (instructor)
     * This defines the relationship
     */
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}