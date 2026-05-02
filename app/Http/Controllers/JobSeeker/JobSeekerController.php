<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job\Job;
use App\Models\AppliedJob;
use App\Models\JOb\Assesment;
use App\Models\Resume;

class JobSeekerController extends Controller
{
    public function findJobs()
    {
        $jobSeekerId = auth()->id();
        $resume = Resume::where('job_seeker_id',$jobSeekerId)->first();
        $jobs = Job::whereDoesntHave('appliedJobs', function ($query) use ($jobSeekerId) {
            $query->where('job_seeker_id', $jobSeekerId);
        })->latest()->paginate(10);
        return view('frontend.userPanel.jobSeeker.jobs.findJobs', compact('jobs','resume'));
    }

    public function apply(Job $job)
    {
        $jobSeekerId = auth()->id();
        $existingApplication = AppliedJob::where('job_seeker_id', $jobSeekerId)
                                        ->where('job_id', $job->id)
                                        ->first();

        if ($existingApplication) {
            return redirect()->back()->with('message', 'You have already applied for this job.');
        }
        AppliedJob::create([
            'job_seeker_id' => $jobSeekerId,
            'job_id' => $job->id,
            'is_eligible'=> 1,
        ]);
        return redirect()->back()->with('message', 'You have successfully applied for the job.');
    }

    public function applyFail(Job $job)
    {
        $jobSeekerId = auth()->id();
        $existingApplication = AppliedJob::where('job_seeker_id', $jobSeekerId)
                                        ->where('job_id', $job->id)
                                        ->first();

        if ($existingApplication) {
            return redirect()->back()->with('message', 'You have already applied for this job.');
        }
        AppliedJob::create([
            'job_seeker_id' => $jobSeekerId,
            'job_id' => $job->id,
            'is_eligible'=> 0,
        ]);
        return redirect()->back()->with('message', 'You are not eligible fo the job');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $jobSeekerId = auth()->id();

        $jobs = Job::where('title', 'like', "%{$query}%")
            ->orWhere('location', 'like', "%{$query}%")
            ->orWhere('experience', 'like', "%{$query}%")
            ->whereDoesntHave('appliedJobs', function ($query) use ($jobSeekerId) {
                $query->where('job_seeker_id', $jobSeekerId);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'jobs' => $jobs->items(),
            'next_page' => $jobs->nextPageUrl(),
            'prev_page' => $jobs->previousPageUrl()
        ]);
    }

    public function appliedJobs()
    {
        $jobSeekerId = auth()->id();
        $resume = Resume::where('job_seeker_id',$jobSeekerId)->first();

        $jobs = Job::whereHas('appliedJobs', function ($query) use ($jobSeekerId) {
                            $query->where('job_seeker_id', $jobSeekerId)
                                ->where('is_eligible', 1);
                        })->latest()->paginate(10);

        return view('frontend.userPanel.jobSeeker.jobs.appliedJobs', compact('jobs','resume'));
    }
    public function failedJobs()
    {
        $jobSeekerId = auth()->id();
        $resume = Resume::where('job_seeker_id',$jobSeekerId)->first();

        $jobs = Job::whereHas('appliedJobs', function ($query) use ($jobSeekerId) {
                            $query->where('job_seeker_id', $jobSeekerId)
                                ->where('is_eligible', 0);
                        })->latest()->paginate(10);

        return view('frontend.userPanel.jobSeeker.jobs.failedJobs', compact('jobs','resume'));
    }

    public function jobDetails(Job $job)
    {
        $jobSeeker = JobSeeker::where('id', auth()->id())->first();
        $resume = Resume::where('job_seeker_id',$jobSeeker->id)->first();
        $appliedJob = $job->appliedJobs()->where('job_seeker_id', auth()->id())->where('job_id', $job->id)->first();

        $applied = $appliedJob ? 1 : 0;
        $isEligible = $appliedJob ? $appliedJob->is_eligible : null;


        return view('frontend.userPanel.jobSeeker.jobs.details', compact('job', 'applied', 'isEligible','resume'));
    }
    public function getQuestions($jobId)
    {
        $questions = Assesment::where('job_id', $jobId)->get();
        return response()->json(['questions' => $questions]);
    }

    public function submitAnswers(Request $request)
    {
        $answers = $request->input('answers');
        $totalMarks = count($answers);
        $obtainedMarks = 0;

        foreach ($answers as $questionId => $answer) {
            $question = Question::find($questionId);
            if (strtolower(trim($answer)) === strtolower(trim($question->answer))) {
                $obtainedMarks++;
            }
        }

        $percentage = ($obtainedMarks / $totalMarks) * 100;
        $job = Job::find($request->job_id);

        if ($percentage >= 80) {
            return redirect()->route('jobSeeker.apply.job', $job)->with('success', 'You have applied successfully.');
        } else {
            return redirect()->route('jobSeeker.apply.job.fail', $job)->with('error', 'You are not eligible to apply.');
        }
    }

}
