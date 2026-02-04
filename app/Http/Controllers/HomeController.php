<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\CandidateAdler;
use App\Models\ClientContactUs;
use App\Models\CultureImage;
use App\Models\CurrentOpening;
use App\Models\EmployeeTestimonial;
use App\Models\Spotlight;
use App\Models\Subscriber;
use App\Models\Team;
use App\Models\Trophies;
use App\Models\WorkFun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Mail;

class HomeController extends Controller
{
    public function index()
    {
        $teams = Team::where('department', 0)->limit(4)->get();
        $spotlights = Spotlight::getAllSpotlight();

        return view('home', ['teams' => $teams, 'spotlights' => $spotlights]);
    }

    public function show($id)
    {
        $spotlight = Spotlight::findOrFail($id);

        return view('spotlight', compact('spotlight'));
    }

    public function team()
    {
        $teams = Team::getAllTeams();
        $grouped = [];
        foreach ($teams as $member) {
            $grouped[$member['department']][] = $member;
        }

        $core_team = $grouped['Core Team'] ?? [];
        unset($grouped['Core Team']);

        return view('team', ['core_team' => $core_team, 'grouped_teams' => $grouped]);
    }

    public function aboutUs()
    {
        $teams = Team::getAllTeams();
        $core_team = [];
        $special_departments = ['HR Recruitment', 'HR Excellence', 'Operation'];
        $grouped = [];

        foreach ($teams as $member) {
            if ($member['department'] === 'Core Team') {
                $core_team[] = $member;
            } elseif (in_array($member['department'], $special_departments)) {
                // Only one member for each departments [ HR Recruitment, HR Excellence, Operation ]
                if (!isset($grouped[$member['department']])) {
                    $grouped[$member['department']] = [$member];
                }
            } else {

            }
        }

        return view('about_us', ['core_team' => $core_team, 'grouped_teams' => $grouped]);
    }

    public function MdMessage()
    {
        return view('md_message');
    }

    public function Service()
    {
        return view('service');
    }


    public function ManagementConsulting()
    {
        return view('services.management-consulting');
    }


    public function Recruitment()
    {
        $recruitment_blogs = BlogPost::getAllPublishedBlogs(1);

        return view('recruitment', compact('recruitment_blogs'));
    }

    // Recruitment hr-excellence-services
    public function LateralHiring()
    {
        return view('recuitment-services.lateral');
    }

    public function Rpo()
    {
        return view('recuitment-services.rpo');
    }

    public function ExecutiveSearch()
    {
        return view('recuitment-services.executive');
    }

    public function ProjectHiring()
    {
        return view('recuitment-services.project-based');
    }

    public function HeadHunting()
    {
        return view('recuitment-services.head-hunting');
    }

    public function IndustryMap()
    {
        return view('recuitment-services.industry-mapping');
    }

    public function HrExcellence()
    {
        $hr_excellence_blogs = BlogPost::getAllPublishedBlogs(2);

        return view('hr_excellence', compact('hr_excellence_blogs'));
    }

    // HR Excellence hr-excellence-services
    public function HRAdvisory()
    {
        return view('hr-excellence-services.hr-advisory');
    }

    public function HRManagement()
    {
        return view('hr-excellence-services.hr-management');
    }

    public function HROutsource()
    {
        return view('hr-excellence-services.hr-outsourcing');
    }

    public function Virtual()
    {
        return view('hr-excellence-services.virtual-chro');
    }

    public function Payroll()
    {
        return view('hr-excellence-services.payroll');
    }

    public function ThinkHR()
    {
        return view('hr-excellence-services.thinkhr');
    }

    public function ThinkHRServices()
    {
        return view('thinkhr.hr-services');
    }

    public function ThinkHRMentor()
    {
        return view('thinkhr.hr-mentor');
    }

    public function ThinkHRTechnology()
    {
        return view('thinkhr.hr-tech');
    }

    public function ContractStaffing()
    {
        $contract_staffing_blog = BlogPost::getAllPublishedBlogs(3);

        return view('contract_staffing', compact('contract_staffing_blog'));
    }

    public function Corporate()
    {
        return view('staffing.corporate');
    }

    public function Industrial()
    {
        return view('staffing.industrial');
    }

    public function GIG()
    {
        return view('staffing.gig');
    }

    public function CandidateAdd($id)
    {
        $job = CurrentOpening::find($id);

        return view('candidate_add', compact('job'));
    }

    public function CandidateAdlerstore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255', 'mobile' => 'required|string|max:20', 'email' => 'required|email|max:255', 'lastemployer' => 'required|string|max:255', 'qualification' => 'required|string|max:255', 'lastjobtitle' => 'required|string|max:255', 'currentsalary' => 'required|string|max:255', 'resume' => 'required|mimes:pdf,doc,docx|max:2048']);

        if ($request->hasFile('resume')) {
            $resumeFile = $request->file('resume');
            $originalName = $resumeFile->getClientOriginalName();
            $resume_path = $resumeFile->storeAs('candidate/adler', $originalName, 'public');
        }

        CandidateAdler::create(['job_name' => $request->job_name, 'name' => $request->name, 'mobile' => $request->mobile, 'phone' => $request->phone, 'email' => $request->email, 'marital_status' => $request->marital_status, 'gender' => $request->gender, 'address' => $request->address, 'street1' => $request->street1, 'street2' => $request->street2, 'city' => $request->city, 'zip' => $request->zip, 'state' => $request->state, 'country' => $request->country, 'lastemployer' => $request->lastemployer, 'skills' => $request->skills, 'qualification' => $request->qualification, 'e_years' => $request->e_years, 'e_month' => $request->e_month, 'lastjobtitle' => $request->lastjobtitle, 'noticeperiod' => $request->noticeperiod, 'currentsalary' => $request->currentsalary, 'expected_salary' => $request->expected_salary, 'resume' => $resume_path ?? null]);

        return redirect()->route('culture')->with('success', 'Your resume has been submitted successfully.');
    }

    public function AdlerCandidateStore(Request $request)
    {
        $request->validate(['resume' => 'required|file|mimes:pdf,doc,docx|max:2048', 'name' => 'required|string', 'contact_number' => 'required|digits:10', 'email' => 'required|email', 'city' => 'required|string', 'state' => 'required|string', 'mode_of_work' => 'required|in:WFH,WFO,hybrid', 'role' => 'required|string',]);

        if ($request->hasFile('resume')) {
            $resumeFile = $request->file('resume');
            $originalName = $resumeFile->getClientOriginalName();
            $resume_path = $resumeFile->storeAs('candidate/adler', $originalName, 'public');
        }

        CandidateAdler::create(['resume' => $resume_path, 'name' => $request->name, 'mobile' => $request->contact_number, 'email' => $request->email, 'city' => $request->city, 'state' => $request->state, 'mode_of_work' => $request->mode_of_work, 'job_name' => $request->role, 'lastemployer' => '', 'qualification' => '', 'lastjobtitle' => '', 'currentsalary' => '',]);

        return back()->with('success', 'Application submitted successfully!');
    }

    public function Csr()
    {
        return view('csr');
    }

    public function Culture()
    {
        $images = CultureImage::all();
        $trophies = Trophies::all();

        $reviews = EmployeeTestimonial::latest()->take(20)->get();

        $reward1 = Achiever::where('place', 1)->where('show_rewards', 1)->latest()->get();
        $reward2 = Achiever::where('place', 2)->where('show_rewards', 1)->latest()->get();
        $reward3 = Achiever::where('place', 3)->where('show_rewards', 1)->latest()->get();

        $achiever1 = Achiever::where('place', 1)->where('show_rewards', 0)->latest()->get();
        $achiever2 = Achiever::where('place', 2)->where('show_rewards', 0)->latest()->get();
        $achiever3 = Achiever::where('place', 3)->where('show_rewards', 0)->latest()->get();

        $work_fun1 = WorkFun::where('position', 1)->latest()->get();
        $work_fun2 = WorkFun::where('position', 2)->latest()->get();
        $work_fun3 = WorkFun::where('position', 3)->latest()->get();
        $work_fun4 = WorkFun::where('position', 4)->latest()->get();
        $work_fun5 = WorkFun::where('position', 5)->latest()->get();
        $work_fun6 = WorkFun::where('position', 6)->latest()->get();

        return view('culture', compact('images', 'reviews', 'trophies', 'achiever1', 'achiever2', 'achiever3', 'reward1', 'reward2', 'reward3', 'work_fun1', 'work_fun2', 'work_fun3', 'work_fun4', 'work_fun5', 'work_fun6'));
    }

    public function showAchiever($id)
    {
        $achiever = Achiever::findOrFail($id);

        return view('achiver', compact('achiever'));
    }

    public function CurrentOpeningsAdler()
    {
        $active_jobs = CurrentOpening::where('status', 'active')->paginate(10);

        return view('current_adler', compact('active_jobs'));
    }

    public function Blog()
    {
        $blogs = BlogPost::getAllPublishedBlogs();

        return view('blog', compact('blogs'));
    }

    public function BlogByCategory($category)
    {

        $name = str_replace('-', ' ', $category);
        $category_data = BlogCategory::whereRaw('LOWER(name) = ?', [strtolower($name)])->firstOrFail();
        $blogs = BlogPost::getAllPublishedBlogs($category_data->id);
        $blog_category = BlogCategory::get();

        return view('blog', compact('blogs', 'blog_category'));
    }

    public function BlogDetails($slug)
    {

        $blog = BlogPost::getBlogDetailsById($slug);

        $related_blogs = BlogPost::getRelatedBlogs($blog->category_id, $blog->id, 2);

        $blog_category = BlogCategory::get();

        $latest_blogs = BlogPost::getLatestBlogs();

        return view('blog_detail', compact('blog', 'related_blogs', 'blog_category', 'latest_blogs'));
    }

    public function ContactUs()
    {
        return view('contact_us');
    }

    public function clientContactUsold(Request $request)
    {

        $request->validate(['contact_name' => 'required|string|max:255', 'email' => 'required|email|max:255', 'phone' => 'required', 'country_code' => 'required', 'company_name' => 'required|string|max:255', 'message' => 'required|string|max:300', 'g-recaptcha-response' => 'required|captcha']);

        $recaptchaResponse = $request->input('g-recaptcha-response');
        $recaptchaSecret = config('services.recaptcha.secret');

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', ['secret' => $recaptchaSecret, 'response' => $recaptchaResponse, 'remoteip' => $request->ip(),])->json();

        if (!isset($response['success']) || $response['success'] != true) {
            return back()->withInput()->with('clientmsg', 'reCAPTCHA verification failed. Please try again.');
        }

        if ($request->country_code === '+91' && !preg_match('/^\d{10}$/', $request->phone)) {
            return back()->withInput()->with('clientmsg', 'Please enter a valid 10-digit Indian mobile number.');
        }
        if ($request->country_code === '+971' && !preg_match('/^\d{9}$/', $request->phone)) {
            return back()->withInput()->with('clientmsg', 'Please enter a valid 9-digit Dubai mobile number.');
        }

        $contact_us = new ClientContactUs();
        $contact_us->company_name = $request->company_name;
        $contact_us->contact_name = $request->contact_name;
        $contact_us->email = $request->email;
        $contact_us->phone = $request->phone;
        $contact_us->subject = $request->subject ?: 'New Contact Us Enquiry';
        $contact_us->industry = $request->industry;
        $contact_us->message = $request->message;
        $contact_us->save();

        $to = getenv('CONTACTMAIL_TO');
        $from_name = getenv('FROM_NAME');
        $from_address = getenv('FROM_ADDRESS');
        $app_url = getenv('APP_URL');

        $input = ['to' => $to, 'from_name' => $from_name, 'from_address' => $from_address, 'company_name' => $request->company_name, 'contact_name' => $request->contact_name, 'email' => $request->email, 'phone' => $request->phone, 'subject' => $request->subject ?: 'New Contact Us Enquiry', 'industry' => $request->industry, 'msg' => $request->message,];

        $cc_emails = ['mihir@adlertalent.com', 'info@adlertalent.com', 'ops1@adlertalent.com'];

        Mail::send('clientcontactusmail', $input, function ($message) use ($input, $cc_emails) {
            $message->from($input['from_address'], $input['from_name']);
            $message->to($input['to'])->subject($input['subject']);
            $message->cc($cc_emails);
        });

        return redirect()->route('contact_us')->with('clientmsg', 'Your Details Submitted Successfully.');
    }


    public function clientContactUs(Request $request)
    {
        /* ----------------------------
         | Step 1: Base Validation
         ---------------------------- */
        $validator = Validator::make($request->all(), ['contact_name' => 'required|string|max:255', 'email' => 'required|email', 'country_code' => 'required', 'phone' => 'required', 'company_name' => 'required|string|max:255', 'services' => 'required|string|max:255', 'message' => 'required|string', 'g-recaptcha-response' => 'required',]);

        /* ----------------------------
         | Step 2: Country-wise Phone Validation
         ---------------------------- */
        $validator->after(function ($validator) use ($request) {
            if ($request->country_code === '+91' && !preg_match('/^\d{10}$/', $request->phone)) {
                $validator->errors()->add('phone', 'Please enter a valid 10-digit Indian mobile number.');
            }

            if ($request->country_code === '+971' && !preg_match('/^\d{9}$/', $request->phone)) {
                $validator->errors()->add('phone', 'Please enter a valid 9-digit UAE mobile number.');
            }
        });

        $validator->validate();

        /* ----------------------------
         | Step 3: Google reCAPTCHA Verify
         ---------------------------- */
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', ['secret' => config('services.recaptcha.secret'), 'response' => $request->input('g-recaptcha-response'), 'remoteip' => $request->ip(),])->json();

        if (empty($response['success'])) {
            return back()->withInput()->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.']);
        }

        /* ----------------------------
         | Step 4: Save to Database
         ---------------------------- */
        $contact = new ClientContactUs();
        $contact->company_name = $request->company_name;
        $contact->contact_name = $request->contact_name;
        $contact->email = $request->email;
        $contact->phone = $request->country_code . $request->phone;
        $contact->subject = $request->subject ?: 'New Contact Us Enquiry';
        $contact->industry = $request->services;
        $contact->message = $request->message;
        $contact->save();


        /* ----------------------------
         | Step 5: Send Email
         ---------------------------- */
        $mailData = ['company_name' => $request->company_name,
            'contact_name' => $request->contact_name,
            'email' => $request->email,
            'phone' => $request->country_code . $request->phone,
            'subject' => $request->subject ?: 'New Contact Us Enquiry',
            'service' => $request->services,
            'msg' => $request->message,];

        $toEmails = ['vkdeveloper900@gmail.com' // todo change to emails
        ];

//        $toEmails = ['rajlalwani@adlertalent.ae'];

        $ccEmails = ['vinod.e2h@gmail.com' // todo change to emails
        ];

//        $ccEmails = [
//            'mihir@adlertalent.com',
//            'info@adlertalent.com',
//            'ops1@adlertalent.com'
//        ];

        Mail::send('clientcontactusmail', $mailData, function ($message) use ($mailData, $toEmails, $ccEmails) {
            $message->from(config('mail.from.address'), config('mail.from.name'));
            $message->to($toEmails)->cc($ccEmails)->subject($mailData['subject']);
        });


        /* ----------------------------
         | Step 6: Redirect Success
         ---------------------------- */
        return redirect()->route('contact_us')->with('clientmsg', 'Your details have been submitted successfully.');
    }


    public function CommingSoon()
    {
        return view('comming_soon');
    }

    public function visitingCard()
    {
        return view('visiting_card');
    }

    public function storeSubscribe(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255', 'email' => 'required|email|unique:subscribers,email',]);

        $subscriber = Subscriber::create(['name' => $request->name, 'email' => $request->email,]);

        $input = ['app_url' => env('APP_URL'), 'contact_name' => $subscriber->name, 'email' => $subscriber->email,];

        $from_address = env('FROM_ADDRESS');
        $from_name = env('FROM_NAME');

        $cc_emails = ['mihir@adlertalent.com', 'info@adlertalent.com', 'ops1@adlertalent.com', 'marketing@adlertalent.com'];

        Mail::send('clientsubscriberusmail', $input, function ($message) use ($subscriber, $from_address, $from_name, $cc_emails) {
            $message->from($from_address, $from_name);
            $message->to($subscriber->email)->cc($cc_emails)->subject('Thank you for subscribing – Adler Talent');
        });

        return response()->json(['success' => true, 'message' => 'Thank you for subscribing!',]);
    }
}
