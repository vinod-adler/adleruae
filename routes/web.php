<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CurrentOpeningsController;
use App\Http\Controllers\IndustriesController;
use App\Http\Controllers\CultureController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SpotlightController;
use App\Http\Controllers\EmployeeTestimonialController;
use App\Http\Controllers\AchieverController;
use App\Http\Controllers\TrophiesController;
use App\Http\Controllers\WorkFunController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\SitemapController;

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('users', [UserController::class, 'FetchUserData'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('store', [UserController::class, 'store'])->name('store');
    Route::get('users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('delete/{id}', [UserController::class, 'delete'])->name('delete');

    // Culture Images
    Route::get('cultures-image', [CultureController::class, 'FetchCultureData'])->name('culture.index');
    Route::get('culture/image/create', [CultureController::class, 'create'])->name('culture.create');
    Route::post('store/image', [CultureController::class, 'store'])->name('store.culture');
    Route::get('culture/image/edit/{id}', [CultureController::class, 'edit'])->name('culture.edit');
    Route::post('culture/image/update/{id}', [CultureController::class, 'update'])->name('culture.update');
    Route::delete('delete/image/{id}', [CultureController::class, 'delete'])->name('delete');

    // Culture Videos
    Route::get('cultures-video', [CultureController::class, 'FetchCultureVidData'])->name('culture_vid.index');
    Route::get('culture/video/create', [CultureController::class, 'create_vid'])->name('culture_vid.create');
    Route::post('store/video', [CultureController::class, 'store_vid'])->name('store_vid.culture');
    Route::get('culture/video/edit/{id}', [CultureController::class, 'edit_vid'])->name('culture_vid.edit');
    Route::post('culture/video/update/{id}', [CultureController::class, 'update_vid'])->name('culture_vid.update');
    Route::delete('delete/video/{id}', [CultureController::class, 'delete_vid'])->name('delete_vid');

    // Culture Images
    Route::get('trophies', [TrophiesController::class, 'index'])->name('trophies.index');
    Route::get('trophies/create', [TrophiesController::class, 'create'])->name('trophies.create');
    Route::post('trophies/image', [TrophiesController::class, 'store'])->name('trophies.store');
    Route::get('trophies/edit/{id}', [TrophiesController::class, 'edit'])->name('trophies.edit');
    Route::post('trophies/update/{id}', [TrophiesController::class, 'update'])->name('trophies.update');
    Route::delete('trophies/delete/{id}', [TrophiesController::class, 'delete'])->name('trophies.delete');

    // Blog
    Route::get('blog/create', [BlogPostController::class, 'create'])->name('blog.create');
    Route::post('store/blog', [BlogPostController::class, 'store'])->name('store.blog');
    Route::get('blog/table', [BlogPostController::class, 'table'])->name('blog.table');
    Route::get('blog/edit/{id}', [BlogPostController::class, 'edit'])->name('blog.edit');
    Route::put('blog/update/{id}', [BlogPostController::class, 'update'])->name('blog.update');
    Route::delete('blog/delete/{id}', [BlogPostController::class, 'delete'])->name('blogs.delete');

    // Team
    Route::get('team/create', [TeamController::class, 'create'])->name('team.create');
    Route::post('store/team', [TeamController::class, 'store'])->name('store.team');
    Route::get('team/table', [TeamController::class, 'table'])->name('team.table');
    Route::get('team/edit/{id}', [TeamController::class, 'edit'])->name('team.edit');
    Route::put('team/update/{id}', [TeamController::class, 'update'])->name('team.update');
    Route::delete('team/delete/{id}', [TeamController::class, 'delete'])->name('team.delete');

    // Achiever
    Route::get('achiever/create', [AchieverController::class, 'create'])->name('achiever.create');
    Route::post('store/achiever', [AchieverController::class, 'store'])->name('store.achiever');
    Route::get('achiever/table', [AchieverController::class, 'table'])->name('achiever.table');
    Route::get('achiever/edit/{id}', [AchieverController::class, 'edit'])->name('achiever.edit');
    Route::put('achiever/update/{id}', [AchieverController::class, 'update'])->name('achiever.update');
    Route::delete('achiever/delete/{id}', [AchieverController::class, 'delete'])->name('achiever.delete');

    // Work Fun
    Route::get('work_fun/create', [WorkFunController::class, 'create'])->name('work_fun.create');
    Route::post('store/work_fun', [WorkFunController::class, 'store'])->name('store.work_fun');
    Route::get('work_fun/table', [WorkFunController::class, 'table'])->name('work_fun.table');
    Route::get('work_fun/edit/{id}', [WorkFunController::class, 'edit'])->name('work_fun.edit');
    Route::put('work_fun/update/{id}', [WorkFunController::class, 'update'])->name('work_fun.update');
    Route::delete('work_fun/delete/{id}', [WorkFunController::class, 'delete'])->name('work_fun.delete');

    // Employee Testimonial
    Route::get('testimonials/create', [EmployeeTestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('store/testimonials', [EmployeeTestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('testimonials/table', [EmployeeTestimonialController::class, 'table'])->name('testimonials.table');
    Route::get('testimonials/edit/{id}', [EmployeeTestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('testimonials/update/{id}', [EmployeeTestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('testimonials/delete/{id}', [EmployeeTestimonialController::class, 'delete'])->name('testimonials.delete');

     // SpotLight
    Route::get('spotlight/create', [SpotlightController::class, 'create'])->name('spotlight.create');
    Route::post('store/spotlight', [SpotlightController::class, 'store'])->name('store.spotlight');
    Route::get('spotlight/table', [SpotlightController::class, 'table'])->name('spotlight.table');
    Route::get('spotlight/edit/{id}', [SpotlightController::class, 'edit'])->name('spotlight.edit');
    Route::put('spotlight/update/{id}', [SpotlightController::class, 'update'])->name('spotlight.update');
    Route::delete('spotlight/delete/{id}', [SpotlightController::class, 'delete'])->name('spotlight.delete');

    // Blog Category
    Route::get('blog/category', [BlogPostController::class, 'tableBlogCategory'])->name('blog.category');
    Route::post('blog-category/store', [BlogPostController::class, 'storeBlogCategory'])->name('blog-category.store');
    Route::get('blog-category/edit/{id}', [BlogPostController::class, 'EditBlogCategory'])->name('blog-category.edit');
    Route::put('blog-category/update/{id}', [BlogPostController::class, 'updateBlogCategory'])->name('blog-category.update');

    // Jobs (Adler and Traj)
    Route::get('jobs/create', [CurrentOpeningsController::class, 'create'])->name('jobs.create');
    Route::post('store1', [CurrentOpeningsController::class, 'store1'])->name('store1');
    Route::get('jobs/table', [CurrentOpeningsController::class, 'table'])->name('jobs.table');
    Route::get('jobs/edit/{id}', [CurrentOpeningsController::class, 'edit'])->name('jobs.edit');
    Route::match(['post', 'put'], 'jobs/update/{id}', [CurrentOpeningsController::class, 'update'])->name('jobs.update');
    Route::delete('delete1/{id}', [CurrentOpeningsController::class, 'delete1'])->name('delete1');

    // Subscriber
    Route::get('subscriber/table', [SubscriberController::class, 'table'])->name('subscriber.table');
    Route::post('/subscribers/bulk-delete', [SubscriberController::class, 'bulkDelete'])->name('subscriber.bulk.delete');

    //Drag and Drop
    Route::post('team/sort-update', [TeamController::class, 'updateSortOrder'])->name('team.sort.update');
    Route::post('culture/sort-update', [CultureController::class, 'updateSortOrder'])->name('culture.sort.update');
    Route::post('achiever/sort-update', [AchieverController::class, 'updateSortOrder'])->name('achiever.sort.update');
    Route::post('employee-testimonials/sort-update', [EmployeeTestimonialController::class, 'updateSortOrder'])->name('testimonials.sort.update');
});

Route::get('/connect/raj_lalwani_', [HomeController::class, 'visitingCard'])->name('visiting_card');

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/spotlight/{id}', [HomeController::class, 'show'])->name('spotlight.show');

Route::post('/contact-us', [HomeController::class, 'sendEmail'])->name('sendEmail');
Route::post('/api/subscribe', [HomeController::class, 'storeSubscribe']);

Route::get('/current-jobs/{job_id}', [CurrentOpeningsController::class, 'CurrentjobDetails'])->name('current_job.details');

Route::get('/current-opening', [CurrentOpeningsController::class, 'CurrentOpenings'])->name('current_opening');
Route::get('/current-opening/adler', [HomeController::class, 'CurrentOpeningsAdler'])->name('current_opening.adler');
Route::get('/current-openings/{job_id}', [CurrentOpeningsController::class, 'jobDetails'])->name('current.details');

// AJAX Job Details
Route::get('/jobs/ajax', [CurrentOpeningsController::class, 'viewJobDetailsByAjax'])->name('jobs.ajax');

// Search Routes
Route::get('/search/jobs', [CurrentOpeningsController::class, 'getSearchedJobs'])->name('search.jobs');

// Services pages routes
Route::get('/recruitment', [HomeController::class, 'Recruitment'])->name('recruitment');
Route::get('/hr-excellence', [HomeController::class, 'HrExcellence'])->name('hr_excellence');
Route::get('/staffing-solutions-company', [HomeController::class, 'ContractStaffing'])->name('contract_staffing');


Route::get('/management-consulting', [HomeController::class, 'ManagementConsulting'])->name('management_consulting');




// Recruitment Pages - Services
Route::get('/lateral-hiring', [HomeController::class, 'LateralHiring'])->name('lateral_hiring');
Route::get('/rpo', [HomeController::class, 'Rpo'])->name('rpo');
Route::get('/executive-search', [HomeController::class, 'ExecutiveSearch'])->name('executive_search');
Route::get('/project-based-hiring', [HomeController::class, 'ProjectHiring'])->name('project_based_hiring');
Route::get('/head-hunting', [HomeController::class, 'HeadHunting'])->name('head_hunting');
Route::get('/industry-mapping', [HomeController::class, 'IndustryMap'])->name('industry_mapping');

// HR Excellence Pages - Services
Route::get('/hr-advisory', [HomeController::class, 'HRAdvisory'])->name('hr_advisory');
Route::get('/hr-management', [HomeController::class, 'HRManagement'])->name('hr_management');
Route::get('/hr-outsourcing', [HomeController::class, 'HROutsource'])->name('hr_outsourcing');
Route::get('/virtual-chro', [HomeController::class, 'Virtual'])->name('virtual');
Route::get('/payroll-compliances', [HomeController::class, 'Payroll'])->name('payroll');

// ThinkHR Pages - Services
Route::get('/thinkhr-thinkus', [HomeController::class, 'ThinkHR'])->name('thinkhr');
Route::get('/thinkhr-services', [HomeController::class, 'ThinkHRServices'])->name('hr_services');
Route::get('/thinkhr-mentor', [HomeController::class, 'ThinkHRMentor'])->name('hr_mentor');
Route::get('/thinkhr-tech', [HomeController::class, 'ThinkHRTechnology'])->name('hr_tech');

// Staffing S - Services
Route::get('/corporate-staffing-solutions', [HomeController::class, 'Corporate'])->name('corporate');
Route::get('/industrial-starffing-solutions', [HomeController::class, 'Industrial'])->name('industrial');
Route::get('/gig-staffing-solutions', [HomeController::class, 'GIG'])->name('gig');

// Other pages
Route::get('/team', [HomeController::class, 'team'])->name('team');
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about_us');
Route::get('/md-message', [HomeController::class, 'MdMessage'])->name('md_message');
Route::get('/services', [HomeController::class, 'Service'])->name('services');
Route::post('/current-opening/load-more', [HomeController::class, 'loadMoreJobs']);
Route::get('/current-opening/{id}', [HomeController::class, 'JobShow'])->name('job_show');
Route::get('/candidate-add/{id}', [HomeController::class, 'CandidateAdd'])->name('candidate_add');
Route::post('/candidate-apply', [HomeController::class, 'AdlerCandidateStore'])->name('job.apply');
Route::post('/candidate-apply-adler', [CurrentOpeningsController::class, 'ApplyJob'])->name('candidate.apply');

//Candidate Apply for E2h and adler
Route::get('/candidate-e2h', [CandidateController::class, 'E2hindex'])->name('candidate_e2h.table');
Route::get('/candidate-adler', [CandidateController::class, 'Adlerindex'])->name('candidate_adler.table');

Route::post('/submit-resume-adler', [HomeController::class, 'CandidateAdlerstore'])->name('adler.store');
Route::get('/candidate-adler/{id}', [CandidateController::class, 'show'])->name('candidate_adler.show');

Route::get('/csr', [HomeController::class, 'Csr'])->name('csr');
Route::get('/culture', [HomeController::class, 'Culture'])->name('culture');
Route::get('/achiever/{id}', [HomeController::class, 'showAchiever'])->name('achiever.show');

// Blog routes
Route::get('/blog', [HomeController::class, 'Blog'])->name('blog');
Route::get('/blog/category/{category}', [HomeController::class, 'BlogByCategory'])->name('blog.by.category');
Route::get('/blog/details/{slug}', [HomeController::class, 'BlogDetails'])->name('blogDetails');

Route::get('/contact-us', [HomeController::class, 'ContactUs'])->name('contact_us');
Route::post('/contact-us/client', [HomeController::class, 'clientContactUs'])->name('contactus.client');
Route::get('/comming-soon', [HomeController::class, 'CommingSoon'])->name('comming_soon');

Route::get('/contact-us/table', [ContactUsController::class, 'ContactUsTable'])->name('contact_us.table');
Route::delete('/client/delete/{id}', [ContactUsController::class ,'deleteClient'])->name('delete_client');
Route::post('/client/delete-multiple', [ContactUsController::class, 'deleteMultipleClients'])->name('delete_multiple_clients');

Route::prefix('industries')->group(function () {
    Route::get('/banking', [IndustriesController::class, 'banking'])->name('industries.banking');
    Route::get('/engineering', [IndustriesController::class, 'engineering'])->name('industries.engineering');
    Route::get('/info-tech', [IndustriesController::class, 'infoTech'])->name('industries.infoTech');
    Route::get('/infrastructure', [IndustriesController::class, 'infrastructure'])->name('industries.infrastructure');
    Route::get('/manufacturing', [IndustriesController::class, 'manufacturing'])->name('industries.manufacturing');
    Route::get('/oil', [IndustriesController::class, 'oil'])->name('industries.oil');
    Route::get('/pharmaceutical', [IndustriesController::class, 'pharmaceutical'])->name('industries.pharmaceutical');
    Route::get('/chemicals', [IndustriesController::class, 'chemical'])->name('industries.chemicals');
    Route::get('/port', [IndustriesController::class, 'port'])->name('industries.port');
    Route::get('/power', [IndustriesController::class, 'power'])->name('industries.power');
    Route::get('/real-estate', [IndustriesController::class, 'realEstate'])->name('industries.realEstate');
    Route::get('/travel', [IndustriesController::class, 'travel'])->name('industries.travel');
});

require __DIR__.'/auth.php';

Route::fallback(function () {
    return redirect()->route('home');

});

Route::get('/sitemap_index.xml', [SitemapController::class, 'index']);
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages']);
Route::get('/sitemap-blogs.xml', [SitemapController::class, 'blogs']);
Route::get('/sitemap-jobs.xml', [SitemapController::class, 'jobs']);
Route::get('/sitemap-industries.xml', [SitemapController::class, 'industries']);
