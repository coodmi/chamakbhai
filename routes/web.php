<?php

use App\Http\Controllers\AdminUpdateInfo;
use App\Http\Controllers\Backend\AccountingController;
use App\Http\Controllers\Backend\AnalyticsController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CertificateController;
use App\Http\Controllers\Backend\CompanyTypeController;
use App\Http\Controllers\Backend\CounterController;
use App\Http\Controllers\Backend\CourseController;
use App\Http\Controllers\Backend\CourseWizardController;
use App\Http\Controllers\Backend\DepartmentController;
use App\Http\Controllers\Backend\FooterController;
use App\Http\Controllers\Backend\GuranteedController;
use App\Http\Controllers\Backend\JobController;
use App\Http\Controllers\Backend\JobSeekerManageController;
use App\Http\Controllers\Backend\LessonController;
use App\Http\Controllers\Backend\NeedController;
use App\Http\Controllers\Backend\PartnerController;
use App\Http\Controllers\Backend\QuizController;
use App\Http\Controllers\Backend\RecruiterManageController;
use App\Http\Controllers\Backend\ReviewController;
use App\Http\Controllers\Backend\RoleCategoryController;
use App\Http\Controllers\Backend\SalaryController;
use App\Http\Controllers\Backend\SkillController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\SolutionController;
use App\Http\Controllers\Backend\StudentManageController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\TrainerManageController;
use App\Http\Controllers\Backend\WhatWeGetController;
use App\Http\Controllers\Backend\SubscriptionPlanController;
use App\Http\Controllers\Backend\BatchController;
use App\Http\Controllers\Backend\BatchTemplateController;
use App\Http\Controllers\Backend\SuccessStoryController as BackendSuccessStoryController;
use App\Http\Controllers\Backend\UserSubscriptionController;
use App\Http\Controllers\CampusAmbassadorController;
use App\Http\Controllers\Backend\CampusAmbassadorController as BackendCampusAmbassadorController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\Backend\InstructorController as BackendInstructorController;
use App\Http\Controllers\Backend\SmtpSettingsController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\SuccessStoryController;
use App\Http\Controllers\Frontend\QuizController as FrontendQuizController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SslCommerzPaymentController;
use App\Http\Controllers\Student\RegisterController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Config cache clear



// Cache Management Routes (Admin Only)
Route::middleware(['auth'])->group(function() {
    Route::get('admin/flush-cache', function () {
        try {
            // Clear all Laravel caches
            Artisan::call('optimize:clear');
            Artisan::call('view:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('cache:clear');
            
            return redirect()->back()->with('success', 'All caches cleared successfully! (Routes, Views, Config, Cache, Optimize)');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    })->name('admin.flush-cache');
});

// Legacy cache clear route (keep for backward compatibility)
Route::get('clear', function () {
    try {
        // Clear all Laravel caches
        Artisan::call('optimize:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('cache:clear');
        
        return redirect()->back()->with('success', 'All caches cleared successfully! (Routes, Views, Config, Cache, Optimize)');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to clear cache: ' . $e->getMessage());
    }
});

 Route::get('flush', function () {
    session()->flush();
    return redirect()->back()->with('success', 'You are loggout');
});

 //if you need to add some additional field in producttion database table or migrate new table then run this command in your browser
 Route::get('migrate', function (){
     Artisan::call('migrate');
     dd('Migrated');
 });

 Route::get('migrate-fresh', function (){
    Artisan::call('migrate:fresh --seed');
    dd('Migrate Fresh');
});

Route::get('/business', function (){
    return view('frontend.landingpage.index');
});

// SSLCOMMERZ Start
Route::get('/checkout', [SslCommerzPaymentController::class, 'exampleEasyCheckout']);
Route::get('/own/{id}/{price}/checkout', [SslCommerzPaymentController::class, 'exampleHostedCheckout']);

Route::post('/pay', [SslCommerzPaymentController::class, 'index']);
Route::post('/pay-via-ajax', [SslCommerzPaymentController::class, 'payViaAjax']);
Route::post('/installment-payment/{paymentId}', [SslCommerzPaymentController::class, 'installmentPayment'])->name('installment.payment.process');

Route::match(['get', 'post'], '/success', [SslCommerzPaymentController::class, 'success']);
Route::get('/thankyou/{tran_id}', [SslCommerzPaymentController::class, 'thankyou']);
Route::match(['get', 'post'], '/fail', [SslCommerzPaymentController::class, 'fail']);
Route::match(['get', 'post'], '/cancel', [SslCommerzPaymentController::class, 'cancel']);



Route::post('/ipn', [SslCommerzPaymentController::class, 'ipn']);
//SSLCOMMERZ END

// API route for promotional timer
Route::get('/api/promotional-timer/active', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'getActiveTimer'])->name('api.promotional-timer.active');

// Test routes for discussion system (remove in production)
if (app()->environment(['local', 'testing'])) {
    include __DIR__ . '/test-discussion.php';
}

Route::get('/', [FrontendController::class, 'index'])->name('front.index');

Route::get('/jobs', [FrontendController::class, 'jobs']);
Route::get('/{job}/job-details', [FrontendController::class, 'jobDetails'])->name('job.details');
Route::get('/recorded-course', [FrontendController::class, 'recordedCourse'])->name('recorded.courses');
Route::get('/live-course', [FrontendController::class, 'liveCourse'])->name('live.courses');
Route::get('/course-details/{course}/{slug}', [FrontendController::class, 'courseDetails'])->name('course.details');


// Landing Page Routes (public)
Route::get('/landing/{slug}', [\App\Http\Controllers\Frontend\LandingPageController::class, 'show'])->name('landing.show');
Route::post('/landing/{slug}/lead', [\App\Http\Controllers\Frontend\LandingPageController::class, 'submitLead'])->name('landing.lead');
Route::get('/landing/{slug}/thank-you', [\App\Http\Controllers\Frontend\LandingPageController::class, 'thankYou'])->name('landing.thankyou');

// Popup Routes (public API)
Route::group(['prefix' => 'api/popups'], function() {
    Route::get('/active', [\App\Http\Controllers\Frontend\PopupController::class, 'getActivePopups'])->name('api.popups.active');
    Route::post('/{popup}/view', [\App\Http\Controllers\Frontend\PopupController::class, 'trackView'])->name('api.popups.track-view');
    Route::post('/{popup}/submit', [\App\Http\Controllers\Frontend\PopupController::class, 'submitLead'])->name('api.popups.submit');
});

// Popup Thank You Page Route
Route::get('/popup/{popup}/thank-you', [\App\Http\Controllers\Frontend\PopupController::class, 'thankYou'])->name('popup.thankyou');


// Frontend Quiz Routes
Route::middleware(['auth:student', 'quiz.access:quiz'])->group(function () {
    Route::get('/quiz/{quiz}', [FrontendQuizController::class, 'show'])->name('quiz.show');
    Route::post('/quiz/{quiz}/start', [FrontendQuizController::class, 'start'])->name('quiz.start');
    Route::get('/quiz/{quiz}/take/{attempt}', [FrontendQuizController::class, 'take'])->name('quiz.take');
    Route::post('/quiz/{quiz}/submit/{attempt}', [FrontendQuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/{quiz}/result/{attempt}', [FrontendQuizController::class, 'result'])->name('quiz.result');

    // AJAX endpoints
    Route::post('/quiz/{quiz}/save-progress/{attempt}', [FrontendQuizController::class, 'saveProgress'])->name('quiz.save-progress');
    Route::get('/quiz/{quiz}/remaining-time/{attempt}', [FrontendQuizController::class, 'getRemainingTime'])->name('quiz.remaining-time');
});



// Policy Route
Route::get('/privacy-policy', [FrontendController::class, 'privacyPolicy'])->name('privacyPolicy');
Route::get('/terms-condition', [FrontendController::class, 'termsCondition'])->name('termsCondition');
Route::get('/refund-policy', [FrontendController::class, 'refundPolicy'])->name('refundPolicy');
Route::get('/about-us', [FrontendController::class, 'aboutUs'])->name('about-us');
Route::get('/contact-us', [FrontendController::class, 'contactUs'])->name('contact-us');
Route::post('/contact-us-store', [FrontendController::class, 'contactUsStore'])->name('contact.us.store');
Route::get('/search/jobs', [FrontendController::class, 'jobSearch'])->name('frontend.jobs.search');
Route::get('/filter/jobs', [FrontendController::class, 'jobFilter'])->name('frontend.jobs.filter');
Route::post('/subscribe', [FrontendController::class, 'subscribe'])->name('subscribe');

// Success Stories Routes
Route::get('/success-stories', [SuccessStoryController::class, 'index'])->name('success-stories');
Route::get('/success-stories/{slug}', [SuccessStoryController::class, 'show'])->name('success-stories.show');

// Subscription Routes
Route::get('/subscriptions', [\App\Http\Controllers\Frontend\SubscriptionController::class, 'plans'])->name('subscriptions.plans');
Route::get('/subscriptions/{plan}/details', [\App\Http\Controllers\Frontend\SubscriptionController::class, 'details'])->name('subscriptions.details');
Route::get('/subscriptions/{plan}/checkout', [\App\Http\Controllers\Frontend\SubscriptionController::class, 'checkout'])->name('subscriptions.checkout');
Route::post('/subscriptions/{plan}/purchase', [\App\Http\Controllers\Frontend\SubscriptionController::class, 'purchase'])->name('subscriptions.purchase');
Route::get('/subscriptions/{plan}/payment', [SslCommerzPaymentController::class, 'subscriptionPayment'])->name('subscription.payment');
Route::get('/subscriptions/{plan}/renew', [\App\Http\Controllers\Frontend\SubscriptionController::class, 'renew'])->name('subscriptions.renew');

// Course Bundle Routes
Route::get('/bundles', [\App\Http\Controllers\Frontend\BundleController::class, 'index'])->name('bundles.index');
Route::get('/bundles/{bundle}', [\App\Http\Controllers\Frontend\BundleController::class, 'show'])->name('bundles.show');
Route::get('/bundles/{bundle}/checkout', [\App\Http\Controllers\Frontend\BundleController::class, 'checkout'])->name('bundles.checkout');
Route::post('/bundles/{bundle}/purchase', [\App\Http\Controllers\Frontend\BundleController::class, 'purchase'])->name('bundles.purchase');
Route::post('/bundles/{bundle}/purchase-checkout', [\App\Http\Controllers\Frontend\SubscriptionController::class, 'bundlePurchase'])->name('bundles.purchase.checkout');
Route::get('/bundles/{bundle}/payment', [SslCommerzPaymentController::class, 'bundlePayment'])->name('bundle.payment');

// Campus Ambassador Routes
Route::get('/campus-ambassador', [CampusAmbassadorController::class, 'create'])->name('campus-ambassador.create');
Route::post('/campus-ambassador', [CampusAmbassadorController::class, 'store'])->name('campus-ambassador.store');

// Instructor Routes
Route::get('/instructor', [InstructorController::class, 'create'])->name('instructor.create');
Route::post('/instructor', [InstructorController::class, 'store'])->name('instructor.store');

// Coupon Routes - Allow guest users to apply coupons for checkout
Route::post('/coupons/apply', [\App\Http\Controllers\Frontend\CouponController::class, 'apply'])->name('coupons.apply');
Route::post('/coupons/remove', [\App\Http\Controllers\Frontend\CouponController::class, 'remove'])->name('coupons.remove');
Route::post('/coupons/preview', [\App\Http\Controllers\Frontend\CouponController::class, 'preview'])->name('coupons.preview');



Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/admin/change/password', [AdminUpdateInfo::class, 'change'])->name('admin.password.change');

// Analytics Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics.index');
    Route::put('/admin/analytics', [AnalyticsController::class, 'update'])->name('admin.analytics.update');
    Route::get('/admin/analytics/test', [AnalyticsController::class, 'testConfiguration'])->name('admin.analytics.test');
});
Route::post('/admin/update/password', [AdminUpdateInfo::class, 'update'])->name('admin.password.update');
Route::get('/admin/change/logo', [AdminUpdateInfo::class, 'changeHeaderLogo'])->name('admin.logo.change');
// Route::get('/admin/change/footer/logo', [AdminUpdateInfo::class, 'changeFooterLogo'])->name('admin.footer.logo.change');
Route::post('/admin/update/logo', [AdminUpdateInfo::class, 'updateHeaderLogo'])->name('admin.logo.update');
// Route::get('/admin/update/footer/logo', [AdminUpdateInfo::class, 'updateFooterLogo'])->name('admin.footer.logo.update');

Route::group(['prefix'=>'admin','as'=>'admin.','middleware'=>['auth']],function(){
    Route::group(['prefix'=>'slider','as'=>'slider.'],function(){
        Route::get('/', [SliderController::class, 'index'])->name('index');
        Route::get('/create', [SliderController::class, 'create'])->name('create');
        Route::post('/store', [SliderController::class, 'store'])->name('store');
        Route::get('/{slider}/edit', [SliderController::class, 'edit'])->name('edit');
        Route::post('/{slider}/update', [SliderController::class, 'update'])->name('update');
        Route::delete('/{slider}/destroy', [SliderController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'promotional-timer','as'=>'promotional-timer.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'create'])->name('create');
        Route::post('/store', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'store'])->name('store');
        Route::get('/{promotionalTimer}/edit', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'edit'])->name('edit');
        Route::post('/{promotionalTimer}/update', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'update'])->name('update');
        Route::post('/{promotionalTimer}/toggle', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'toggle'])->name('toggle');
        Route::delete('/{promotionalTimer}/destroy', [\App\Http\Controllers\Backend\PromotionalTimerController::class, 'destroy'])->name('destroy');
    });

        // Landing Pages
        Route::group(['prefix'=>'landing-pages','as'=>'landing-pages.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\LandingPageController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\LandingPageController::class, 'create'])->name('create');


            Route::post('/store', [\App\Http\Controllers\Backend\LandingPageController::class, 'store'])->name('store');
            Route::get('/{landing_page}/edit', [\App\Http\Controllers\Backend\LandingPageController::class, 'edit'])->name('edit');
            Route::post('/{landing_page}/update', [\App\Http\Controllers\Backend\LandingPageController::class, 'update'])->name('update');
            Route::delete('/{landing_page}/destroy', [\App\Http\Controllers\Backend\LandingPageController::class, 'destroy'])->name('destroy');
        });

        // Popups
        Route::group(['prefix'=>'popups','as'=>'popups.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\PopupController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\PopupController::class, 'create'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Backend\PopupController::class, 'store'])->name('store');
            Route::get('/{popup}', [\App\Http\Controllers\Backend\PopupController::class, 'show'])->name('show');
            Route::get('/{popup}/edit', [\App\Http\Controllers\Backend\PopupController::class, 'edit'])->name('edit');
            Route::put('/{popup}', [\App\Http\Controllers\Backend\PopupController::class, 'update'])->name('update');
            Route::post('/{popup}/toggle', [\App\Http\Controllers\Backend\PopupController::class, 'toggle'])->name('toggle');
            Route::delete('/{popup}', [\App\Http\Controllers\Backend\PopupController::class, 'destroy'])->name('destroy');
            Route::get('/analytics', [\App\Http\Controllers\Backend\PopupController::class, 'analytics'])->name('analytics');
        });


    Route::group(['prefix'=>'partner','as'=>'partner.'],function(){
        Route::get('/', [PartnerController::class, 'index'])->name('index');
        Route::get('/create', [PartnerController::class, 'create'])->name('create');
        Route::post('/store', [PartnerController::class, 'store'])->name('store');
        Route::get('/{partner}/active', [PartnerController::class, 'active'])->name('active');
        Route::get('/{partner}/inactive', [PartnerController::class, 'inactive'])->name('inactive');
        Route::get('/{partner}/edit', [PartnerController::class, 'edit'])->name('edit');
        Route::post('/{partner}/update', [PartnerController::class, 'update'])->name('update');
        Route::delete('/{partner}/destroy', [PartnerController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'solution','as'=>'solution.'],function(){
        Route::get('/', [SolutionController::class, 'index'])->name('index');
        Route::get('/create', [SolutionController::class, 'create'])->name('create');
        Route::post('/store', [SolutionController::class, 'store'])->name('store');
        Route::get('/{solution}/active', [SolutionController::class, 'active'])->name('active');
        Route::get('/{solution}/inactive', [SolutionController::class, 'inactive'])->name('inactive');
        Route::get('/{solution}/edit', [SolutionController::class, 'edit'])->name('edit');
        Route::post('/{id}/update', [SolutionController::class, 'update'])->name('update');
        Route::delete('/{solution}/destroy', [SolutionController::class, 'destroy'])->name('destroy');
    });


        // Landing Leads
        Route::group(['prefix'=>'landing-leads','as'=>'landing-leads.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\LandingLeadController::class, 'index'])->name('index');
            Route::get('/export', [\App\Http\Controllers\Backend\LandingLeadController::class, 'exportCsv'])->name('export');
            Route::delete('/{landing_lead}/destroy', [\App\Http\Controllers\Backend\LandingLeadController::class, 'destroy'])->name('destroy');
        });

    Route::group(['prefix'=>'whatyouget','as'=>'whatyouget.'],function(){
        Route::get('/index', [WhatWeGetController::class, 'index'])->name('index');
        Route::get('/create', [WhatWeGetController::class, 'create'])->name('create');
        Route::post('/store', [WhatWeGetController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [WhatWeGetController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [WhatWeGetController::class, 'update'])->name('update');
        Route::delete('/{id}/destroy', [WhatWeGetController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'need','as'=>'need.'],function(){
        Route::get('/', [NeedController::class, 'index'])->name('index');
        Route::get('/create', [NeedController::class, 'create'])->name('create');
        Route::post('/store', [NeedController::class, 'store'])->name('store');
        Route::get('/{need}/edit', [NeedController::class, 'edit'])->name('edit');
        Route::post('/{need}/update', [NeedController::class, 'update'])->name('update');
        Route::get('/{need}/active', [NeedController::class, 'active'])->name('active');
        Route::get('/{need}/inactive', [NeedController::class, 'inactive'])->name('inactive');
        Route::delete('/{need}/destroy', [NeedController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'department','as'=>'department.'],function(){
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [DepartmentController::class, 'create'])->name('create');
        Route::post('/store', [DepartmentController::class, 'store'])->name('store');
        Route::get('/{department}/edit', [DepartmentController::class, 'edit'])->name('edit');
        Route::post('/{department}/update', [DepartmentController::class, 'update'])->name('update');
        Route::get('/{department}/active', [DepartmentController::class, 'active'])->name('active');
        Route::get('/{department}/inactive', [DepartmentController::class, 'inactive'])->name('inactive');
        Route::delete('/{department}/destroy', [DepartmentController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'counter','as'=>'counter.'],function(){
        Route::get('/', [CounterController::class, 'index'])->name('index');
        Route::get('/create', [CounterController::class, 'create'])->name('create');
        Route::post('/store', [CounterController::class, 'store'])->name('store');
        Route::get('/{counter}/edit', [CounterController::class, 'edit'])->name('edit');
        Route::post('/{counter}/update', [CounterController::class, 'update'])->name('update');
        Route::get('/{counter}/active', [CounterController::class, 'active'])->name('active');
        Route::get('/{counter}/inactive', [CounterController::class, 'inactive'])->name('inactive');
        Route::delete('/{counter}/destroy', [CounterController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'review','as'=>'review.'],function(){
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::get('/create', [ReviewController::class, 'create'])->name('create');
        Route::post('/store', [ReviewController::class, 'store'])->name('store');
        Route::get('/{review}/edit', [ReviewController::class, 'edit'])->name('edit');
        Route::post('/{review}/update', [ReviewController::class, 'update'])->name('update');
        Route::delete('/{review}/destroy', [ReviewController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'salary','as'=>'salary.'],function(){
        Route::get('/', [SalaryController::class, 'index'])->name('index');
        Route::get('/create', [SalaryController::class, 'create'])->name('create');
        Route::post('/store', [SalaryController::class, 'store'])->name('store');
        Route::get('/{salary}/edit', [SalaryController::class, 'edit'])->name('edit');
        Route::post('/{salary}/update', [SalaryController::class, 'update'])->name('update');
        Route::get('/{salary}/active', [SalaryController::class, 'active'])->name('active');
        Route::get('/{salary}/inactive', [SalaryController::class, 'inactive'])->name('inactive');
        Route::delete('/{salary}/destroy', [SalaryController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'companyType','as'=>'companyType.'],function(){
        Route::get('/', [CompanyTypeController::class, 'index'])->name('index');
        Route::get('/create', [CompanyTypeController::class, 'create'])->name('create');
        Route::post('/store', [CompanyTypeController::class, 'store'])->name('store');
        Route::get('/{companyType}/edit', [CompanyTypeController::class, 'edit'])->name('edit');
        Route::post('/{companyType}/update', [CompanyTypeController::class, 'update'])->name('update');
        Route::get('/{companyType}/active', [CompanyTypeController::class, 'active'])->name('active');
        Route::get('/{companyType}/inactive', [CompanyTypeController::class, 'inactive'])->name('inactive');
        Route::delete('/{companyType}/destroy', [CompanyTypeController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'role','as'=>'role.'],function(){
        Route::get('/', [RoleCategoryController::class, 'index'])->name('index');
        Route::get('/create', [RoleCategoryController::class, 'create'])->name('create');
        Route::post('/store', [RoleCategoryController::class, 'store'])->name('store');
        Route::get('/{role}/edit', [RoleCategoryController::class, 'edit'])->name('edit');
        Route::post('/{role}/update', [RoleCategoryController::class, 'update'])->name('update');
        Route::get('/{role}/active', [RoleCategoryController::class, 'active'])->name('active');
        Route::get('/{role}/inactive', [RoleCategoryController::class, 'inactive'])->name('inactive');
        Route::delete('/{role}/destroy', [RoleCategoryController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'job','as'=>'job.'],function(){
        Route::get('/', [JobController::class, 'index'])->name('index');
        Route::get('/dream', [JobController::class, 'dreamJobForm'])->name('dream.form');
        Route::post('/dream/store', [JobController::class, 'dreamJobStore'])->name('dream.store');
        Route::get('/create', [JobController::class, 'create'])->name('create');
        Route::post('/store', [JobController::class, 'store'])->name('store');
        Route::get('/{job}/edit', [JobController::class, 'edit'])->name('edit');
        Route::post('/{job}/update', [JobController::class, 'update'])->name('update');
        Route::get('/{job}/active', [JobController::class, 'active'])->name('active');
        Route::get('/{job}/inactive', [JobController::class, 'inactive'])->name('inactive');
        Route::delete('/{job}/destroy', [JobController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'course','as'=>'course.'],function(){
        Route::get('/', [CourseController::class, 'index'])->name('index');
        
        // Course Creation Wizard Routes
        Route::group(['prefix'=>'wizard','as'=>'wizard.'],function(){
            Route::get('/test', [\App\Http\Controllers\Backend\CourseWizardController::class, 'test'])->name('test');
            Route::post('/test-submit', [\App\Http\Controllers\Backend\CourseWizardController::class, 'testSubmit'])->name('test.submit');
            Route::get('/start', [\App\Http\Controllers\Backend\CourseWizardController::class, 'start'])->name('start');
            Route::get('/step/{step}', [\App\Http\Controllers\Backend\CourseWizardController::class, 'showStep'])->name('step');
            Route::post('/step/{step}', [\App\Http\Controllers\Backend\CourseWizardController::class, 'processStep'])->name('process');
            Route::post('/complete', [\App\Http\Controllers\Backend\CourseWizardController::class, 'complete'])->name('complete');
            Route::get('/cancel', [\App\Http\Controllers\Backend\CourseWizardController::class, 'cancel'])->name('cancel');
        });
        
        Route::get('/review/list', [CourseController::class, 'course_review_list'])->name('review.list');
        Route::get('/review/create', [CourseController::class, 'course_review_create'])->name('review.create');
        Route::post('/review/store', [CourseController::class, 'course_review_store'])->name('review.store');
        
        Route::get('/create', [CourseController::class, 'create'])->name('create');
        Route::post('/store', [CourseController::class, 'store'])->name('store');
        Route::get('/{course}/{slug}/show', [CourseController::class, 'show'])->name('show');
        Route::get('/{course}/{slug}/edit', [CourseController::class, 'edit'])->name('edit');
        Route::post('/{course}/{slug}/update', [CourseController::class, 'update'])->name('update');
        Route::get('/{course}/{slug}/active', [CourseController::class, 'active'])->name('active');
        Route::get('/{course}/{slug}/inactive', [CourseController::class, 'inactive'])->name('inactive');
        Route::delete('/{course}/{slug}/destroy', [CourseController::class, 'destroy'])->name('destroy');

        //Admin can buy course
        Route::get('/buy', [AccountingController::class, 'buyCourse'])->name('buy');
        Route::post('/buy', [AccountingController::class, 'buyCourseStore'])->name('buy.store');
        Route::get('/report', [AccountingController::class, 'courseReport'])->name('report');

        //Module Management
        Route::group(['prefix'=>'{course}/modules','as'=>'modules.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\CourseModuleController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\CourseModuleController::class, 'create'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Backend\CourseModuleController::class, 'store'])->name('store');
            Route::get('/{module}/edit', [\App\Http\Controllers\Backend\CourseModuleController::class, 'edit'])->name('edit');
            Route::put('/{module}/update', [\App\Http\Controllers\Backend\CourseModuleController::class, 'update'])->name('update');
            Route::delete('/{module}/destroy', [\App\Http\Controllers\Backend\CourseModuleController::class, 'destroy'])->name('destroy');
            Route::patch('/{module}/toggle-status', [\App\Http\Controllers\Backend\CourseModuleController::class, 'toggleStatus'])->name('toggle-status');
        });

        //Batch Management
        Route::get('/batch-management', [\App\Http\Controllers\Backend\BatchController::class, 'courseList'])->name('batch.courses');
        Route::group(['prefix'=>'{course}/batch','as'=>'batch.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\BatchController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\BatchController::class, 'create'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Backend\BatchController::class, 'store'])->name('store');
            Route::get('/{batch}/show', [\App\Http\Controllers\Backend\BatchController::class, 'show'])->name('show');
            Route::get('/{batch}/edit', [\App\Http\Controllers\Backend\BatchController::class, 'edit'])->name('edit');
            Route::post('/{batch}/update', [\App\Http\Controllers\Backend\BatchController::class, 'update'])->name('update');
            Route::post('/{batch}/activate', [\App\Http\Controllers\Backend\BatchController::class, 'activate'])->name('activate');
            Route::post('/deactivate', [\App\Http\Controllers\Backend\BatchController::class, 'deactivate'])->name('deactivate');
            Route::delete('/{batch}/destroy', [\App\Http\Controllers\Backend\BatchController::class, 'destroy'])->name('destroy');

            // Batch Content Management Routes
            Route::prefix('{batch}/content')->name('content.')->group(function () {
                Route::get('/edit', [\App\Http\Controllers\Backend\BatchController::class, 'editContent'])->name('edit');
                Route::post('/add', [\App\Http\Controllers\Backend\BatchController::class, 'addContent'])->name('add');
                Route::delete('/remove', [\App\Http\Controllers\Backend\BatchController::class, 'removeContent'])->name('remove');
                Route::put('/update', [\App\Http\Controllers\Backend\BatchController::class, 'updateContent'])->name('update');
                Route::put('/order', [\App\Http\Controllers\Backend\BatchController::class, 'updateContentOrder'])->name('order');
                Route::put('/toggle-status', [\App\Http\Controllers\Backend\BatchController::class, 'toggleContentStatus'])->name('toggle-status');
            });

            // Batch Comparison
            Route::get('/{batch1}/compare/{batch2}', [\App\Http\Controllers\Backend\BatchController::class, 'compare'])->name('compare');

            // Template Creation from Batch
            Route::post('/{batch}/create-template', [\App\Http\Controllers\Backend\BatchController::class, 'createTemplate'])->name('create-template');
        });

        // Batch Template Management Routes
        Route::prefix('batch/templates')->name('batch.templates.')->group(function () {
            Route::get('/', [BatchTemplateController::class, 'index'])->name('index');
            Route::get('/create', [BatchTemplateController::class, 'create'])->name('create');
            Route::post('/', [BatchTemplateController::class, 'store'])->name('store');
            Route::get('/{template}', [BatchTemplateController::class, 'show'])->name('show');
            Route::get('/{template}/edit', [BatchTemplateController::class, 'edit'])->name('edit');
            Route::put('/{template}', [BatchTemplateController::class, 'update'])->name('update');
            Route::delete('/{template}', [BatchTemplateController::class, 'destroy'])->name('destroy');
            Route::post('/{template}/toggle-status', [BatchTemplateController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{template}/duplicate', [BatchTemplateController::class, 'duplicate'])->name('duplicate');
            Route::get('/{template}/export', [BatchTemplateController::class, 'export'])->name('export');
        });

        // AJAX Routes for Templates
        Route::get('/api/batch/templates', [BatchTemplateController::class, 'getTemplates'])->name('api.batch.templates');

        //Certificate Management
        Route::get('/certificate-dashboard', [CertificateController::class, 'index'])->name('certificate.dashboard');
        Route::get('/certificate', [CertificateController::class, 'courseCertificate'])->name('certificate');
        Route::get('/certificate/form', [CertificateController::class, 'courseCertificateForm'])->name('certificate.form');
        Route::post('/certificate/store', [CertificateController::class, 'courseCertificateStore'])->name('certificate.store');
        Route::get('/certificate/edit/{id}', [CertificateController::class, 'courseCertificateEdit'])->name('certificate.edit');
        Route::post('/certificate/update/{id}', [CertificateController::class, 'courseCertificateUpdate'])->name('certificate.update');
        Route::delete('/certificate/destroy/{id}', [CertificateController::class, 'courseCertificateDestroy'])->name('certificate.destroy');

        // Additional Certificate Management Routes
        Route::post('/certificate/generate-auto', [CertificateController::class, 'generateAutomatic'])->name('certificate.generate.auto');
        Route::post('/certificate/bulk-generate', [CertificateController::class, 'bulkGenerate'])->name('certificate.bulk.generate');
        Route::get('/certificate/download/{id}', [CertificateController::class, 'downloadCertificate'])->name('certificate.admin.download');
        Route::post('/certificate/regenerate-pdf/{id}', [CertificateController::class, 'regeneratePdf'])->name('certificate.regenerate.pdf');
        Route::get('/certificate/analytics', [CertificateController::class, 'analytics'])->name('certificate.analytics');
        Route::post('/certificate/check-eligibility', [CertificateController::class, 'checkEligibility'])->name('certificate.check.eligibility');
        Route::get('/certificate/show/{id}', [CertificateController::class, 'show'])->name('certificate.show');
        Route::get('/certificate/export', [CertificateController::class, 'export'])->name('certificate.export');

        // AJAX Routes for Certificate Form
        Route::get('/certificate/get-batches', [CertificateController::class, 'getBatches'])->name('certificate.get-batches');
        Route::get('/certificate/get-students', [CertificateController::class, 'getStudents'])->name('certificate.get-students');

        // Test certificate template
        Route::get('/test-certificate', function() {
            $certificate = \App\Models\Certificate::with(['student', 'course', 'instructor'])->first();
            if (!$certificate) {
                return 'No certificate found';
            }

            // Generate QR code
            $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)
                ->format('svg')
                ->generate(route('certificate.verify', $certificate->certificate_id));

            $data = [
                'certificate' => $certificate,
                'student' => $certificate->student,
                'course' => $certificate->course,
                'instructor' => $certificate->instructor ?? (object)['name' => 'Course Instructor', 'designation' => 'Lead Instructor'],
                'qr_code_svg' => $qrCode,
                'issued_date' => $certificate->issued_at ? $certificate->issued_at->format('F j, Y') : 'Not specified',
                'completion_date' => $certificate->completion_criteria['completion_date'] ?? ($certificate->issued_at ? $certificate->issued_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'))
            ];

            return view('certificates.template', $data);
        });



        // Test route for certificate debugging (remove in production)
        Route::get('/certificate/test-generation', [CertificateController::class, 'testGeneration'])->name('certificate.test');

        //FAQ
        Route::get('/faq/create', [CourseController::class, 'faqCreate'])->name('faq.create');
        Route::post('/faq/store', [CourseController::class, 'faqStore'])->name('faq.store');
        Route::get('/faq/edit/{id}', [CourseController::class, 'faqEdit'])->name('faq.edit');
        Route::post('/faq/update/{id}', [CourseController::class, 'faqUpdate'])->name('faq.update');
        Route::get('/faq/list', [CourseController::class, 'faqList'])->name('faq.list');
        Route::delete('/faq/destroy/{id}', [CourseController::class, 'faqDestroy'])->name('faq.destroy');
    });

    Route::group(['prefix'=>'category','as'=>'category.'],function(){
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}/update', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}/destroy', [CategoryController::class, 'destroy'])->name('destroy');
        Route::get('/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('toggle-status');
    });

    Route::group(['prefix'=>'lesson','as'=>'lesson.'],function(){
        Route::get('/', [LessonController::class, 'index'])->name('index');
        Route::get('/create', [LessonController::class, 'create'])->name('create');
        Route::post('/store', [LessonController::class, 'store'])->name('store');
        Route::get('/{lesson}/show', [LessonController::class, 'show'])->name('show');
        Route::get('/{lesson}/edit', [LessonController::class, 'edit'])->name('edit');
        Route::post('/{lesson}/update', [LessonController::class, 'update'])->name('update');
        Route::get('/{lesson}/active', [LessonController::class, 'active'])->name('active');
        Route::get('/{lesson}/inactive', [LessonController::class, 'inactive'])->name('inactive');
        Route::delete('/{lesson}/destroy', [LessonController::class, 'destroy'])->name('destroy');

        //lesson topics
        Route::get('/topic', [LessonController::class, 'topicIndex'])->name('topic.index');
        Route::get('/{id}/topic/edit', [LessonController::class, 'topic_edit'])->name('topic.edit');
        Route::post('/{id}/topic/update', [LessonController::class, 'topic_update'])->name('topic.update');
        Route::delete('/{id}/topic/destroy', [LessonController::class, 'topic_destroy'])->name('topic.destroy');

        //AJAX endpoints
        Route::get('/course/{course}/modules', [LessonController::class, 'getModulesForCourse'])->name('course.modules');
    });

    // Quiz Management Routes
    Route::group(['prefix' => 'quiz', 'as' => 'quiz.'], function () {
        Route::get('/', [QuizController::class, 'index'])->name('index');
        Route::get('/create', [QuizController::class, 'create'])->name('create');
        Route::post('/store', [QuizController::class, 'store'])->name('store');
        Route::get('/{quiz}', [QuizController::class, 'show'])->name('show');
        Route::get('/{quiz}/edit', [QuizController::class, 'edit'])->name('edit');
        Route::put('/{quiz}', [QuizController::class, 'update'])->name('update');
        Route::delete('/{quiz}', [QuizController::class, 'destroy'])->name('destroy');
        Route::patch('/{quiz}/toggle-status', [QuizController::class, 'toggleStatus'])->name('toggle-status');

        // Question Management
        Route::get('/{quiz}/questions', [QuizController::class, 'manageQuestions'])->name('questions');
        Route::post('/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('questions.store');
        Route::get('/{quiz}/questions/{questionId}/edit', [QuizController::class, 'getQuestionForEdit'])->name('questions.edit');
        Route::put('/{quiz}/questions/{question}', [QuizController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/{quiz}/questions/{question}', [QuizController::class, 'deleteQuestion'])->name('questions.destroy');

        // AJAX endpoints
        Route::get('/lessons-for-course', [QuizController::class, 'getLessonsForCourse'])->name('lessons-for-course');
    });

    // Homepage Content Management Routes
    Route::group(['prefix'=>'homepage-content','as'=>'homepage-content.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\HomepageContentController::class, 'index'])->name('index');
        Route::get('/initialize-defaults', [\App\Http\Controllers\Backend\HomepageContentController::class, 'initializeDefaults'])->name('initialize-defaults');
        Route::post('/clear-cache', [\App\Http\Controllers\Backend\HomepageContentController::class, 'clearCache'])->name('clear-cache');
        
        // Section Management
        Route::get('/edit-section/{sectionName}', [\App\Http\Controllers\Backend\HomepageContentController::class, 'editSection'])->name('edit-section');
        Route::put('/update-section/{sectionName}', [\App\Http\Controllers\Backend\HomepageContentController::class, 'updateSection'])->name('update-section');
        
        // Statistics Management
        Route::get('/statistics', [\App\Http\Controllers\Backend\HomepageContentController::class, 'statistics'])->name('statistics');
        Route::post('/store-statistic', [\App\Http\Controllers\Backend\HomepageContentController::class, 'storeStatistic'])->name('store-statistic');
        Route::delete('/delete-statistic/{id}', [\App\Http\Controllers\Backend\HomepageContentController::class, 'deleteStatistic'])->name('delete-statistic');
        
        // Features Management
        Route::get('/features/{sectionName}', [\App\Http\Controllers\Backend\HomepageContentController::class, 'features'])->name('features');
        Route::post('/store-feature', [\App\Http\Controllers\Backend\HomepageContentController::class, 'storeFeature'])->name('store-feature');
        Route::delete('/delete-feature/{id}', [\App\Http\Controllers\Backend\HomepageContentController::class, 'deleteFeature'])->name('delete-feature');
    });

    // System Settings Management Routes
    Route::group(['prefix'=>'settings','as'=>'settings.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\SystemSettingsController::class, 'index'])->name('index');
        Route::post('/update', [\App\Http\Controllers\Backend\SystemSettingsController::class, 'update'])->name('update');
        Route::post('/reset-default', [\App\Http\Controllers\Backend\SystemSettingsController::class, 'resetToDefault'])->name('reset-default');
        Route::get('/get-value', [\App\Http\Controllers\Backend\SystemSettingsController::class, 'getValue'])->name('get-value');
    });


    //Footer pages url
    Route::get('/privacy/policy', [FooterController::class, 'privacyPolicy'])->name('privacy.policy');
    Route::get('/terms/conditions', [FooterController::class, 'termsConditions'])->name('terms.conditions');
    Route::get('/refund/policy', [FooterController::class, 'refundPolicy'])->name('refund.policy');
    Route::get('/about/us', [FooterController::class, 'aboutUs'])->name('about.us');

    Route::post('/privacy/policy/update', [FooterController::class, 'privacyPolicyUpdate'])->name('privacy.policy.update');
    Route::post('/terms/conditions/update', [FooterController::class, 'termsConditionsUpdate'])->name('terms.conditions.update');
    Route::post('/refund/policy/update', [FooterController::class, 'refundPolicyUpdate'])->name('refund.policy.update');
    Route::post('/about-us/update', [FooterController::class, 'aboutUsUpdate'])->name('about.us.update');

    Route::group(['prefix'=>'footer','as'=>'footer.'],function(){
        Route::get('/', [FooterController::class, 'index'])->name('index');
        Route::post('/update', [FooterController::class, 'update'])->name('update');
    });

    Route::group(['prefix'=>'guaranteed','as'=>'guaranteed.'],function(){
        Route::get('/', [GuranteedController::class, 'index'])->name('create');
        Route::post('/update', [GuranteedController::class, 'update'])->name('update');
    });

    Route::group(['prefix'=>'skill','as'=>'skill.'],function(){
        Route::get('/', [SkillController::class, 'index'])->name('index');
        Route::get('/create', [SkillController::class, 'create'])->name('create');
        Route::post('/store', [SkillController::class, 'store'])->name('store');
        Route::get('/{skill}/edit', [SkillController::class, 'edit'])->name('edit');
        Route::post('/{skill}/update', [SkillController::class, 'update'])->name('update');
        Route::get('/{skill}/active', [SkillController::class, 'active'])->name('active');
        Route::get('/{skill}/inactive', [SkillController::class, 'inactive'])->name('inactive');
        Route::delete('/{skill}/destroy', [SkillController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'testimonial','as'=>'testimonial.'],function(){
        Route::get('/', [TestimonialController::class, 'index'])->name('index');
        Route::get('/create', [TestimonialController::class, 'create'])->name('create');
        Route::post('/store', [TestimonialController::class, 'store'])->name('store');
        Route::get('/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('edit');
        Route::put('/{testimonial}/update', [TestimonialController::class, 'update'])->name('update');
        Route::delete('/{testimonial}/destroy', [TestimonialController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'trainer','as'=>'trainer.'],function(){
        Route::get('/', [TrainerManageController::class, 'index'])->name('index');
        Route::get('/create', [TrainerManageController::class, 'create'])->name('create');
        Route::post('/store', [TrainerManageController::class, 'store'])->name('store');
        Route::get('/{trainer}/edit', [TrainerManageController::class, 'edit'])->name('edit');
        Route::put('/{trainer}/update', [TrainerManageController::class, 'update'])->name('update');
        Route::get('/{trainer}/active', [TrainerManageController::class, 'active'])->name('inactive');
        Route::get('/{trainer}/inactive', [TrainerManageController::class, 'inactive'])->name('active');
        Route::delete('/{trainer}/destroy', [TrainerManageController::class, 'destroy'])->name('destroy');
        Route::get('/account/verify/{trainer}', [TrainerManageController::class, 'verifyEmail'])->name('verify');
    });
    Route::group(['prefix'=>'student','as'=>'student.'],function(){
        Route::get('/', [StudentManageController::class, 'index'])->name('index');
        Route::get('/{student}/edit', [StudentManageController::class, 'edit'])->name('edit');
        Route::put('/{student}/update', [StudentManageController::class, 'update'])->name('update');
        Route::get('/{student}/active', [StudentManageController::class, 'active'])->name('inactive');
        Route::get('/{student}/inactive', [StudentManageController::class, 'inactive'])->name('active');
        Route::delete('/{student}/destroy', [StudentManageController::class, 'destroy'])->name('destroy');
    });
    Route::group(['prefix'=>'recruiter','as'=>'recruiter.'],function(){
        Route::get('/', [RecruiterManageController::class, 'index'])->name('index');
        Route::get('/{recruiter}/edit', [RecruiterManageController::class, 'edit'])->name('edit');
        Route::put('/{recruiter}/update', [RecruiterManageController::class, 'update'])->name('update');
        Route::get('/{recruiter}/active', [RecruiterManageController::class, 'active'])->name('inactive');
        Route::get('/{recruiter}/inactive', [RecruiterManageController::class, 'inactive'])->name('active');
        Route::delete('/{recruiter}/destroy', [RecruiterManageController::class, 'destroy'])->name('destroy');
    });
    Route::group(['prefix'=>'jobSeeker','as'=>'jobSeeker.'],function(){
        Route::get('/', [JobSeekerManageController::class, 'index'])->name('index');
        Route::get('/create', [JobSeekerManageController::class, 'create'])->name('create');
        Route::post('/store', [JobSeekerManageController::class, 'store'])->name('store');
        Route::get('/{jobSeeker}/edit', [JobSeekerManageController::class, 'edit'])->name('edit');
        Route::put('/{jobSeeker}/update', [JobSeekerManageController::class, 'update'])->name('update');
        Route::get('/{jobSeeker}/active', [JobSeekerManageController::class, 'active'])->name('inactive');
        Route::get('/{jobSeeker}/inactive', [JobSeekerManageController::class, 'inactive'])->name('active');
        Route::delete('/{jobSeeker}/destroy', [JobSeekerManageController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'orders','as'=>'orders.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\OrderController::class, 'index'])->name('index');
        Route::get('/{id}/show', [\App\Http\Controllers\Backend\OrderController::class, 'show'])->name('show');
        Route::get('/installments', [\App\Http\Controllers\Backend\OrderController::class, 'installments'])->name('installments');
        Route::get('/full-payments', [\App\Http\Controllers\Backend\OrderController::class, 'fullPayments'])->name('full-payments');
        Route::get('/export', [\App\Http\Controllers\Backend\OrderController::class, 'exportCsv'])->name('export');
    });

    Route::group(['prefix'=>'installments','as'=>'installments.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\InstallmentController::class, 'index'])->name('index');
        Route::get('/dashboard', [\App\Http\Controllers\Backend\InstallmentController::class, 'dashboard'])->name('dashboard');
        Route::get('/create', [\App\Http\Controllers\Backend\InstallmentController::class, 'create'])->name('create');
        Route::post('/store', [\App\Http\Controllers\Backend\InstallmentController::class, 'store'])->name('store');
        Route::get('/{id}/show', [\App\Http\Controllers\Backend\InstallmentController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [\App\Http\Controllers\Backend\InstallmentController::class, 'updateStatus'])->name('update-status');

        Route::get('/payments', [\App\Http\Controllers\Backend\InstallmentController::class, 'payments'])->name('payments');
        Route::get('/overdue', [\App\Http\Controllers\Backend\InstallmentController::class, 'overduePayments'])->name('overdue');
        Route::get('/upcoming', [\App\Http\Controllers\Backend\InstallmentController::class, 'upcomingPayments'])->name('upcoming');
        Route::post('/payments/{id}/mark-paid', [\App\Http\Controllers\Backend\InstallmentController::class, 'markAsPaid'])->name('payments.mark-paid');
    });

    // Subscription Plans Management
    Route::group(['prefix'=>'subscription-plans','as'=>'subscription-plans.'],function(){
        Route::get('/', [SubscriptionPlanController::class, 'index'])->name('index');
        Route::get('/create', [SubscriptionPlanController::class, 'create'])->name('create');
        Route::post('/store', [SubscriptionPlanController::class, 'store'])->name('store');
        Route::get('/{subscriptionPlan}/show', [SubscriptionPlanController::class, 'show'])->name('show');
        Route::get('/{subscriptionPlan}/edit', [SubscriptionPlanController::class, 'edit'])->name('edit');
        Route::put('/{subscriptionPlan}/update', [SubscriptionPlanController::class, 'update'])->name('update');
        Route::get('/{subscriptionPlan}/toggle-status', [SubscriptionPlanController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{subscriptionPlan}/destroy', [SubscriptionPlanController::class, 'destroy'])->name('destroy');
        
        // Course Management Routes
        Route::get('/{subscriptionPlan}/manage-courses', [SubscriptionPlanController::class, 'manageCourses'])->name('manage-courses');
        Route::post('/{subscriptionPlan}/update-courses', [SubscriptionPlanController::class, 'updateCourses'])->name('update-courses');
        Route::get('/course-analytics', [SubscriptionPlanController::class, 'courseAnalytics'])->name('course-analytics');
        Route::get('/search-courses', [SubscriptionPlanController::class, 'searchCourses'])->name('search-courses');
    });

    // Course Bundles Management
    Route::group(['prefix'=>'course-bundles','as'=>'course-bundles.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\CourseBundleController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Backend\CourseBundleController::class, 'create'])->name('create');
        Route::post('/store', [\App\Http\Controllers\Backend\CourseBundleController::class, 'store'])->name('store');
        Route::get('/{courseBundle}/show', [\App\Http\Controllers\Backend\CourseBundleController::class, 'show'])->name('show');
        Route::get('/{courseBundle}/edit', [\App\Http\Controllers\Backend\CourseBundleController::class, 'edit'])->name('edit');
        Route::put('/{courseBundle}/update', [\App\Http\Controllers\Backend\CourseBundleController::class, 'update'])->name('update');
        Route::get('/{courseBundle}/toggle-status', [\App\Http\Controllers\Backend\CourseBundleController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{courseBundle}/destroy', [\App\Http\Controllers\Backend\CourseBundleController::class, 'destroy'])->name('destroy');

        // Bundle FAQ Management
        Route::group(['prefix'=>'{courseBundle}/faq','as'=>'faq.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\CourseBundleController::class, 'faqIndex'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\CourseBundleController::class, 'faqCreate'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Backend\CourseBundleController::class, 'faqStore'])->name('store');
            Route::get('/{faq}/edit', [\App\Http\Controllers\Backend\CourseBundleController::class, 'faqEdit'])->name('edit');
            Route::put('/{faq}/update', [\App\Http\Controllers\Backend\CourseBundleController::class, 'faqUpdate'])->name('update');
            Route::delete('/{faq}/destroy', [\App\Http\Controllers\Backend\CourseBundleController::class, 'faqDestroy'])->name('destroy');
        });

        // Bundle Feature Points Management
        Route::group(['prefix'=>'{courseBundle}/feature-points','as'=>'feature-points.'],function(){
            Route::get('/', [\App\Http\Controllers\Backend\CourseBundleController::class, 'featurePointIndex'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\CourseBundleController::class, 'featurePointCreate'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Backend\CourseBundleController::class, 'featurePointStore'])->name('store');
            Route::get('/{featurePoint}/edit', [\App\Http\Controllers\Backend\CourseBundleController::class, 'featurePointEdit'])->name('edit');
            Route::put('/{featurePoint}/update', [\App\Http\Controllers\Backend\CourseBundleController::class, 'featurePointUpdate'])->name('update');
            Route::delete('/{featurePoint}/destroy', [\App\Http\Controllers\Backend\CourseBundleController::class, 'featurePointDestroy'])->name('destroy');
        });
    });

    // User Subscriptions Management
    Route::group(['prefix'=>'subscriptions','as'=>'subscriptions.'],function(){
        Route::get('/', [UserSubscriptionController::class, 'index'])->name('index');
        Route::get('/analytics', [UserSubscriptionController::class, 'analytics'])->name('analytics');
        Route::get('/expiring-soon', [UserSubscriptionController::class, 'expiringSoon'])->name('expiring-soon');
        Route::get('/{subscription}/show', [UserSubscriptionController::class, 'show'])->name('show');
        Route::post('/{subscription}/cancel', [UserSubscriptionController::class, 'cancel'])->name('cancel');
        Route::post('/{subscription}/reactivate', [UserSubscriptionController::class, 'reactivate'])->name('reactivate');
        Route::post('/{subscription}/extend', [UserSubscriptionController::class, 'extend'])->name('extend');
    });

    // Campus Ambassador Management
    Route::group(['prefix'=>'campus-ambassador','as'=>'campus-ambassador.'],function(){
        Route::get('/', [BackendCampusAmbassadorController::class, 'index'])->name('index');
        Route::get('/{application}/show', [BackendCampusAmbassadorController::class, 'show'])->name('show');
        Route::patch('/{application}/status', [BackendCampusAmbassadorController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{application}', [BackendCampusAmbassadorController::class, 'destroy'])->name('destroy');
    });

    // Instructor Management
    Route::group(['prefix'=>'instructor','as'=>'instructor.'],function(){
        Route::get('/', [BackendInstructorController::class, 'index'])->name('index');
        Route::get('/{application}/show', [BackendInstructorController::class, 'show'])->name('show');
        Route::patch('/{application}/status', [BackendInstructorController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{application}', [BackendInstructorController::class, 'destroy'])->name('destroy');
    });

    // Coupon Management
    Route::group(['prefix'=>'coupons','as'=>'coupons.'],function(){
        Route::get('/', [\App\Http\Controllers\Backend\CouponController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Backend\CouponController::class, 'create'])->name('create');
        Route::post('/store', [\App\Http\Controllers\Backend\CouponController::class, 'store'])->name('store');
        Route::get('/analytics', [\App\Http\Controllers\Backend\CouponController::class, 'analytics'])->name('analytics');
        Route::get('/{coupon}/show', [\App\Http\Controllers\Backend\CouponController::class, 'show'])->name('show');
        Route::get('/{coupon}/edit', [\App\Http\Controllers\Backend\CouponController::class, 'edit'])->name('edit');
        Route::put('/{coupon}/update', [\App\Http\Controllers\Backend\CouponController::class, 'update'])->name('update');
        Route::post('/{coupon}/toggle-status', [\App\Http\Controllers\Backend\CouponController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{coupon}/destroy', [\App\Http\Controllers\Backend\CouponController::class, 'destroy'])->name('destroy');
    });

    // SMTP Settings Routes
    Route::group(['prefix'=>'smtp-settings','as'=>'smtp-settings.'],function(){
        Route::get('/', [SmtpSettingsController::class, 'index'])->name('index');
        Route::post('/store', [SmtpSettingsController::class, 'store'])->name('store');
        Route::post('/test-email', [SmtpSettingsController::class, 'testEmail'])->name('test-email');
    });

    // Success Stories Management Routes
    Route::group(['prefix'=>'success-stories','as'=>'success-stories.'],function(){
        Route::get('/', [BackendSuccessStoryController::class, 'index'])->name('index');
        Route::get('/create', [BackendSuccessStoryController::class, 'create'])->name('create');
        Route::post('/store', [BackendSuccessStoryController::class, 'store'])->name('store');
        Route::get('/{successStory}/show', [BackendSuccessStoryController::class, 'show'])->name('show');
        Route::get('/{successStory}/edit', [BackendSuccessStoryController::class, 'edit'])->name('edit');
        Route::put('/{successStory}/update', [BackendSuccessStoryController::class, 'update'])->name('update');
        Route::delete('/{successStory}/destroy', [BackendSuccessStoryController::class, 'destroy'])->name('destroy');
        Route::post('/{successStory}/toggle-featured', [BackendSuccessStoryController::class, 'toggleFeatured'])->name('toggle-featured');
        Route::post('/{successStory}/toggle-published', [BackendSuccessStoryController::class, 'togglePublished'])->name('toggle-published');
        
        // Enhanced image management routes
        Route::delete('/{successStory}/remove-image', [BackendSuccessStoryController::class, 'removeImage'])->name('remove-image');
        Route::post('/{successStory}/reorder-images', [BackendSuccessStoryController::class, 'reorderImages'])->name('reorder-images');
    });
});

// Certificate Verification Routes (Public)
Route::get('/certificate/verify/{certificateId?}', [\App\Http\Controllers\CertificateVerificationController::class, 'verify'])->name('certificate.verify');
Route::post('/certificate/verify-ajax', [\App\Http\Controllers\CertificateVerificationController::class, 'verifyAjax'])->name('certificate.verify.ajax');
Route::get('/certificate/download/{certificateId}', [\App\Http\Controllers\CertificateVerificationController::class, 'download'])->name('certificate.download');
Route::get('/certificate/authenticity/{certificateId}', [\App\Http\Controllers\CertificateVerificationController::class, 'authenticityCheck'])->name('certificate.authenticity');

// View certificate template for specific certificate (Public)
Route::get('/certificate/{certificateId}/view', function($certificateId) {
    $certificate = \App\Models\Certificate::where('certificate_id', $certificateId)
        ->with(['student', 'course', 'instructor'])
        ->first();

    if (!$certificate) {
        abort(404, 'Certificate not found');
    }

    // Validate that all required data exists
    if (!$certificate->student) {
        abort(404, 'Certificate student data is missing or invalid');
    }

    if (!$certificate->course) {
        abort(404, 'Certificate course data is missing or invalid');
    }

    // Ensure student and course names exist
    if (!$certificate->student || empty($certificate->student->name)) {
        abort(404, 'Student name is missing');
    }

    if (!$certificate->course || empty($certificate->course->title)) {
        abort(404, 'Course title is missing');
    }

    // Get instructor information
    $instructor = $certificate->instructor;

    // If no instructor is directly assigned, try to get from course trainers
    if (!$instructor) {
        $courseTrainer = $certificate->course->trainers()->with('trainer')->first();
        if ($courseTrainer && $courseTrainer->trainer) {
            $instructor = (object)[
                'name' => $courseTrainer->trainer->first_name . ' ' . $courseTrainer->trainer->last_name,
                'designation' => $courseTrainer->trainer->qualification ?? 'Course Instructor'
            ];
        } else {
            $instructor = (object)['name' => 'Course Instructor', 'designation' => 'Lead Instructor'];
        }
    }

    // Fix issued date - use created_at if issued_at is null
    $issuedDate = $certificate->issued_at ?
        $certificate->issued_at->format('F j, Y') :
        ($certificate->created_at ? $certificate->created_at->format('F j, Y') : now()->format('F j, Y'));

    // Generate QR code
    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)
        ->format('svg')
        ->generate(route('certificate.verify', $certificate->certificate_id));

    $data = [
        'certificate' => $certificate,
        'student' => $certificate->student,
        'course' => $certificate->course,
        'instructor' => $instructor,
        'qr_code_svg' => $qrCode,
        'issued_date' => $issuedDate,
        'completion_date' => $certificate->completion_criteria['completion_date'] ?? ($certificate->issued_at ? $certificate->issued_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')),
        'show_download_button' => true
    ];

    return view('certificates.template', $data);
})->name('certificate.view');

// Admin routes for homepage content management
