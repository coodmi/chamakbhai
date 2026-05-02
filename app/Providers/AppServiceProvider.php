<?php

namespace App\Providers;

use App\Constants\Constants;
use App\Models\Counter;
use App\Models\FooterSection;
use App\Models\JobSeeker;
use App\Models\Recruiter;
use App\Models\Student;
use App\Models\Trainer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        
        View::composer('*', function($view){
            $view->with('footerSections', FooterSection::first());
            $view->with('counters', Counter::where('is_active', Constants::ISACTIVE)
            ->take(4)
            ->get());

             // Add user data based on guard type
            $this->addUserToView($view, 'student');
            $this->addUserToView($view, 'trainer');
            $this->addUserToView($view, 'recruiter');
            $this->addUserToView($view, 'jobSeeker');
        });
    }

    private function addUserToView($view, $guard)
    {
        if (Auth::guard($guard)->check()) {
            $userClass = $this->getUserModel($guard);
            try {
                $user = $userClass::find(Auth::guard($guard)->id());
                $view->with($guard, $user);
            } catch (\Exception $e) {
                $view->with($guard, null);
            }
        } else {
            $view->with($guard, null);
        }
    }

    private function getUserModel($guard)
    {
        $userModels = [
            'student' => Student::class,
            'trainer' => Trainer::class,
            'recruiter' => Recruiter::class,
            'jobSeeker' => JobSeeker::class,
        ];

        return $userModels[$guard] ?? null;
    }
}
