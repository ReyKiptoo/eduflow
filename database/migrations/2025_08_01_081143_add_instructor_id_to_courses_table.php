<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Add instructor_id column that references users table
            $table->foreignId('instructor_id')->nullable()->after('instructor');
            
            // Keep the old instructor column for now (we'll remove it later)
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['instructor_id']);
            $table->dropColumn('instructor_id');
        });
    }
};

/*
🤔 WHAT'S HAPPENING:

1. foreignId('instructor_id'): Creates an integer column that references another table
2. nullable(): Allows null values (temporary, while we transition)  
3. after('instructor'): Places column after the instructor column
4. dropForeign(): Removes the foreign key constraint in rollback
5. dropColumn(): Removes the column in rollback

WHY FOREIGN KEYS?
- Database enforces data integrity
- Can't create course with instructor_id that doesn't exist
- Prevents orphaned records
- Enables efficient joins
*/