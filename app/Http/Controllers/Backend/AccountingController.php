<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use App\Models\Student;
use App\Models\StudentCourses;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingController extends Controller
{
    public function buyCourse()
    {
        $students = Student::orderBy('id', 'desc')->get();
        $courses = Course::orderBy('id', 'desc')->get();
        return view('backend.pages.course.buy-course', compact('students', 'courses'));
    }

    public function buyCourseStore(Request $request)
    {
        $this->validate($request, [
            'student_id' => 'required',
            'course_id' => 'required',
            'paid_amount' => 'required'
        ]);

        DB::beginTransaction();

        try{
            $student = Student::where('id', $request->student_id)->first();

            $enrollment = StudentCourses::create([
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'paid_amount' => $request->paid_amount - ($request->paid_amount * 2.5 / 100),
            ]);

            // Assign to active batch
            try {
                $batchService = app(\App\Services\BatchService::class);
                $batchService->assignEnrollmentToBatch($enrollment);
            } catch (\Exception $e) {
                // If batch assignment fails, still allow enrollment but log the error
                \Log::warning('Failed to assign enrollment to batch: ' . $e->getMessage());
            }

            Order::create([
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'amount' => $request->paid_amount - ($request->paid_amount * 2.5 / 100),
                'ssl_amount' => $request->paid_amount * 2.5 / 100,
                'address' => $student->address,
                'transaction_id' => 'Admission from admin',
                'currency' => 'BDT'
            ]);
            DB::commit(); 
            $this->setSuccessMessage('Admission has been successfully submitted');
            
        }catch(Exception $exception){
            DB::rollBack();
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }

        return redirect()->back();

    }
}
