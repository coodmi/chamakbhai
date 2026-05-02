<?php

use App\Models\Assignment;
use App\Models\AssignmentFeedback;
use App\Models\Course;
use App\Models\CourseTrainer;
use App\Models\Student;
use App\Models\StudentCourses;
use App\Models\Trainer;
use Illuminate\Support\Facades\Route;

// Test route to verify the discussion system is working
Route::get('/test-discussion-system', function () {
    try {
        // Test 1: Check if models exist and can be instantiated
        $student = new Student();
        $trainer = new Trainer();
        $assignment = new Assignment();
        $feedback = new AssignmentFeedback();

        echo "✅ All models can be instantiated<br>";

        // Test 2: Check if relationships work
        $testFeedback = new AssignmentFeedback([
            'assignment_id' => 1,
            'student_id' => 1,
            'trainer_id' => null,
            'feedback' => 'Test message',
            'message_type' => 'discussion',
            'sender_type' => 'student',
            'is_read' => false
        ]);

        echo "✅ AssignmentFeedback model can be created with new fields<br>";

        // Test 3: Check if accessor methods work
        $testFeedback->student = (object) ['name' => 'Test Student'];
        $testFeedback->sender_type = 'student';

        $senderName = $testFeedback->sender_name;
        echo "✅ Sender name accessor works: {$senderName}<br>";

        // Test 4: Check if scopes work
        $query = AssignmentFeedback::discussion();
        echo "✅ Discussion scope works<br>";

        $query = AssignmentFeedback::unread();
        echo "✅ Unread scope works<br>";

        // Test 5: Check if Student model has the new relationships
        $student = new Student();
        $hasCoursesRelation = method_exists($student, 'courses');
        $hasFeedbacksRelation = method_exists($student, 'assignmentFeedbacks');

        echo $hasCoursesRelation ? "✅ Student courses relationship exists<br>" : "❌ Student courses relationship missing<br>";
        echo $hasFeedbacksRelation ? "✅ Student assignmentFeedbacks relationship exists<br>" : "❌ Student assignmentFeedbacks relationship missing<br>";

        // Test 6: Check if routes exist
        $routes = [
            'assignment.send.message',
            'assignment.get.messages',
            'trainer.assignment.discussions',
            'trainer.assignment.discussion.detail',
            'trainer.assignment.discussion.send'
        ];

        foreach ($routes as $routeName) {
            try {
                $url = route($routeName, ['id' => 1, 'assignment' => 1]);
                echo "✅ Route '{$routeName}' exists<br>";
            } catch (Exception $e) {
                echo "❌ Route '{$routeName}' missing<br>";
            }
        }

        echo "<br><h3>🎉 Discussion System Test Complete!</h3>";
        echo "<p>If you see mostly ✅ marks above, the system is ready to use.</p>";
        echo "<p><strong>Next steps:</strong></p>";
        echo "<ul>";
        echo "<li>Run the migration: <code>php artisan migrate</code></li>";
        echo "<li>Configure broadcasting in your .env file</li>";
        echo "<li>Test the functionality by logging in as a student and trainer</li>";
        echo "</ul>";

    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
        echo "Stack trace: " . $e->getTraceAsString();
    }
});

// Test route to create sample data
Route::get('/create-test-discussion-data', function () {
    try {
        // Create a test course
        $course = Course::firstOrCreate([
            'title' => 'Test Course for Discussions'
        ], [
            'slug' => 'test-course-discussions',
            'description' => 'A test course for testing the discussion system',
            'price' => 0,
            'is_active' => true
        ]);

        // Create a test trainer
        $trainer = Trainer::firstOrCreate([
            'email' => 'test.trainer@example.com'
        ], [
            'first_name' => 'Test',
            'last_name' => 'Trainer',
            'slug' => 'test-trainer',
            'password' => bcrypt('password'),
            'phone' => '1234567890',
            'is_active' => true
        ]);

        // Create a test student
        $student = Student::firstOrCreate([
            'email' => 'test.student@example.com'
        ], [
            'name' => 'Test Student',
            'slug' => 'test-student',
            'password' => bcrypt('password'),
            'phone' => '0987654321',
            'is_active' => true
        ]);

        // Assign trainer to course
        CourseTrainer::firstOrCreate([
            'trainer_id' => $trainer->id,
            'course_id' => $course->id
        ]);

        // Enroll student in course
        StudentCourses::firstOrCreate([
            'student_id' => $student->id,
            'course_id' => $course->id
        ]);

        // Create a test assignment
        $assignment = Assignment::firstOrCreate([
            'course_id' => $course->id,
            'title' => 'Test Assignment for Discussions'
        ], [
            'description' => 'A test assignment for testing the discussion system',
            'content' => 'Please complete this test assignment and use the discussion feature.',
            'due_date' => now()->addDays(7),
            'max_marks' => 100
        ]);

        echo "<h3>✅ Test Data Created Successfully!</h3>";
        echo "<p><strong>Test Accounts:</strong></p>";
        echo "<ul>";
        echo "<li>Student: test.student@example.com (password: password)</li>";
        echo "<li>Trainer: test.trainer@example.com (password: password)</li>";
        echo "</ul>";
        echo "<p><strong>Test Data:</strong></p>";
        echo "<ul>";
        echo "<li>Course: {$course->title} (ID: {$course->id})</li>";
        echo "<li>Assignment: {$assignment->title} (ID: {$assignment->id})</li>";
        echo "</ul>";
        echo "<p>You can now test the discussion system by:</p>";
        echo "<ol>";
        echo "<li>Logging in as the student and going to the assignment page</li>";
        echo "<li>Sending a discussion message</li>";
        echo "<li>Logging in as the trainer and checking the discussions</li>";
        echo "</ol>";

    } catch (Exception $e) {
        echo "❌ Error creating test data: " . $e->getMessage();
    }
});

// Debug route to test AJAX endpoints
Route::get('/test-ajax-endpoints', function () {
    echo "<h3>Testing AJAX Endpoints</h3>";

    // Test student send message endpoint
    echo "<h4>Student Send Message Test</h4>";
    echo "<form id='studentMessageForm'>";
    echo "<input type='text' id='studentMessage' placeholder='Type a test message' style='width: 300px; padding: 8px;'>";
    echo "<button type='submit' style='padding: 8px 16px; margin-left: 8px;'>Send as Student</button>";
    echo "</form>";
    echo "<div id='studentResult' style='margin: 10px 0; padding: 10px; background: #f5f5f5;'></div>";

    // Test get messages endpoint
    echo "<h4>Get Messages Test</h4>";
    echo "<button onclick='testGetMessages()' style='padding: 8px 16px;'>Load Messages</button>";
    echo "<div id='messagesResult' style='margin: 10px 0; padding: 10px; background: #f5f5f5;'></div>";

    echo "<script>";
    echo "
    document.getElementById('studentMessageForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const message = document.getElementById('studentMessage').value;
        const resultDiv = document.getElementById('studentResult');

        if (!message) {
            resultDiv.innerHTML = '❌ Please enter a message';
            return;
        }

        try {
            const response = await fetch('/student-assignments-send-message/1', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
                },
                body: JSON.stringify({ feedback: message })
            });

            const data = await response.json();
            resultDiv.innerHTML = '✅ Response: ' + JSON.stringify(data, null, 2);
        } catch (error) {
            resultDiv.innerHTML = '❌ Error: ' + error.message;
        }
    });

    async function testGetMessages() {
        const resultDiv = document.getElementById('messagesResult');

        try {
            const response = await fetch('/student-assignments-get-messages/1');
            const data = await response.json();
            resultDiv.innerHTML = '✅ Messages: ' + JSON.stringify(data, null, 2);
        } catch (error) {
            resultDiv.innerHTML = '❌ Error: ' + error.message;
        }
    }
    ";
    echo "</script>";
});
