<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Assignment discussion channels
Broadcast::channel('assignment.{assignmentId}', function ($user, $assignmentId) {
    // Check if user is a student enrolled in the assignment's course or a trainer for the course
    if (Auth::guard('student')->check()) {
        $student = Auth::guard('student')->user();
        $assignment = \App\Models\Assignment::find($assignmentId);
        if ($assignment) {
            return $student->courses()->where('course_id', $assignment->course_id)->exists();
        }
    } elseif (Auth::guard('trainer')->check()) {
        $trainer = Auth::guard('trainer')->user();
        $assignment = \App\Models\Assignment::find($assignmentId);
        if ($assignment) {
            return \App\Models\CourseTrainer::where('trainer_id', $trainer->id)
                ->where('course_id', $assignment->course_id)
                ->exists();
        }
    }
    return false;
});
