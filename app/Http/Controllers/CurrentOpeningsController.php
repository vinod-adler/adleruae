<?php

namespace App\Http\Controllers;

use App\Models\CandidateContactUs;
use App\Models\CandidateDoc;
use App\Models\CurrentOpening;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Log;
use Mail;

class CurrentOpeningsController extends Controller
{
    public function CurrentOpenings()
    {
        $api_url = env('API_URL', 'https://adler.easy2hire.in/api');
        $client = new Client();
        $res = $client->get('' . $api_url . '/jobs?limit=' . '0' . '&offset=' . '0' . '');

        //$parsed = Psr7\Header::parse($res->getBody('data'));

        $jobs_result = json_decode($res->getBody());

        $jobs_list = array();
        $i = 0;
        $location_array = array();
        $posting_title_array = array();

        if (isset($jobs_result) && $jobs_result != '') {

            foreach ($jobs_result as $key => $value) {

                foreach ($value as $k1 => $v1) {

                    $jobs_list[$i]['id'] = $v1->id;

                    if (in_array($v1->city, $location_array)) {

                    } else {
                        $location_array[$i] = $v1->city;
                    }

                    if (in_array($v1->posting_title, $posting_title_array)) {

                    } else {
                        $posting_title_array[$i] = $v1->posting_title;
                    }

                    $i++;
                }
            }
        }

        // Set salary array
        $min_max_array = array();

        for ($i = 1; $i < 30; $i++) {
            $min_max_array[$i] = $i;
        }

        // Set experience array

        $exp_array = array();
        $exp_array['0-1'] = '0-1';
        $exp_array['1-3'] = '1-3';
        $exp_array['3-7'] = '3-7';
        $exp_array['8-13'] = '8-13';
        $exp_array['13-20'] = '13-20';
        $exp_array['21-Year'] = '20+ Year';

        $form_url = getenv('FORM_URL');
        $api_url = getenv('APP_URL');

        // For Set Pagination
        $count = sizeof($jobs_list);
        $jobs_pagination = $count / 20;
        $top_jobs_pagination = $jobs_pagination;

        return view('current_opening', compact('exp_array', 'min_max_array', 'location_array', 'posting_title_array', 'form_url', 'jobs_pagination', 'top_jobs_pagination', 'api_url'));
    }

    public function viewJobDetailsByAjax()
    {

        $limit = $_GET['limit'];
        $offset = $_GET['offset'];

        $api_url = env('API_URL', 'https://adler.easy2hire.in/api');

        $client = new Client();
        $res = $client->get('' . $api_url . '/jobs?limit=' . $limit . '&offset=' . $offset . '');

        $jobs_result = json_decode($res->getBody());

        $jobs_list = array();
        $i = 0;

        if (isset($jobs_result) && $jobs_result != '') {

            foreach ($jobs_result as $key => $value) {

                foreach ($value as $k1 => $v1) {

                    $jobs_list[$i]['id'] = $v1->id;
                    $jobs_list[$i]['company_name'] = $v1->company_name;
                    $jobs_list[$i]['no_of_positions'] = $v1->no_of_positions;
                    $jobs_list[$i]['posting_title'] = $v1->posting_title;

                    $jobs_list[$i]['location'] = $v1->location;
                    $jobs_list[$i]['city'] = $v1->city;
                    $jobs_list[$i]['min_ctc'] = $v1->min_ctc;
                    $jobs_list[$i]['max_ctc'] = $v1->max_ctc;
                    $jobs_list[$i]['work_exp_from'] = $v1->work_exp_from;
                    $jobs_list[$i]['work_exp_to'] = $v1->work_exp_to;

                    $jobs_list[$i]['industry'] = $v1->industry;
                    $jobs_list[$i]['qualifications'] = $v1->qualifications;
                    $jobs_list[$i]['desired_candidate'] = $v1->desired_candidate;
                    $jobs_list[$i]['job_description'] = $v1->job_description;

                    $jobs_list[$i]['new_posting_title'] = $v1->posting_title . " - " . $v1->city;
                    $jobs_list[$i]['added_date'] = date('d F Y', strtotime($v1->added_date));

                    $jobs_list[$i]['diff_in_days'] = round($v1->diff_in_days);
                    $jobs_list[$i]['adler_job_disclosed_checkbox'] = $v1->adler_job_disclosed_checkbox;

                    $i++;
                }
            }
        }

        $count = sizeof($jobs_list);

        // For get total jobs for set pagination

        $client_new = new Client();
        $response = $client_new->get('' . $api_url . '/jobs?limit=' . '0' . '&offset=' . '0' . '');

        $all_jobs_result = json_decode($response->getBody());

        $jobs_list_new = array();
        $i = 0;

        if (isset($all_jobs_result) && $all_jobs_result != '') {

            foreach ($all_jobs_result as $key => $value) {

                foreach ($value as $k1 => $v1) {

                    $jobs_list_new[$i]['id'] = $v1->id;

                    $i++;
                }
            }
        }

        $total_count = sizeof($jobs_list_new);
        $job_pagination_total = $total_count / $limit;

        $jobs_pagination = $count / $limit;

        $data['jobs_list'] = $jobs_list;
        $data['jobs_pagination'] = $jobs_pagination;
        $data['top_jobs_pagination'] = $jobs_pagination;
        $data['job_pagination_total'] = $job_pagination_total;

        return json_encode($data);
    }

    public function jobDetails($job_id)
    {

        $api_url = env('API_URL', 'https://adler.easy2hire.in/api');

        $client = new Client();
        $res = $client->get('' . $api_url . '/job-details/' . $job_id . '');

        //$parsed = Psr7\Header::parse($res->getBody('data'));

        $jobs_result = json_decode($res->getBody());

        $jobs_list = array();

        if (isset($jobs_result) && $jobs_result != '') {

            foreach ($jobs_result as $key => $value) {

                if (isset($value->id) && $value->id != '') {

                    $jobs_list['id'] = $value->id;
                    $jobs_list['company_name'] = $value->company_name;
                    $jobs_list['no_of_positions'] = $value->no_of_positions;
                    $jobs_list['posting_title'] = $value->posting_title;

                    $jobs_list['location'] = $value->location;
                    $jobs_list['city'] = $value->city;
                    $jobs_list['min_ctc'] = $value->min_ctc;
                    $jobs_list['max_ctc'] = $value->max_ctc;
                    $jobs_list['work_exp_from'] = $value->work_exp_from;
                    $jobs_list['work_exp_to'] = $value->work_exp_to;

                    $jobs_list['industry'] = $value->industry;
                    $jobs_list['qualifications'] = $value->qualifications;
                    $jobs_list['desired_candidate'] = $value->desired_candidate;
                    $jobs_list['job_description'] = $value->job_description;

                    $jobs_list['new_posting_title'] = $value->posting_title . " - " . $value->city;
                    $jobs_list['adler_job_disclosed_checkbox'] = $value->adler_job_disclosed_checkbox;
                } else {

                    return view('errors.404');
                }
            }
        }

        $form_url = env('FORM_URL', 'https://adler.easy2hire.in/candidate/add');

        return view('job_show', compact('jobs_list', 'form_url'));
    }

    public function getSearchedJobs()
    {

        $key_skill = $_GET['key_skill'];
        $desired_location = $_GET['desired_location'];
        $min_experience = $_GET['min_experience'];
        $max_experience = $_GET['max_experience'];
        $min_ctc = $_GET['min_ctc'];
        $max_ctc = $_GET['max_ctc'];
        $limit = $_GET['limit'];
        $offset = $_GET['offset'];

        $api_url = env('API_URL', 'https://adler.easy2hire.in/api');

        $client = new Client();
        $res = $client->get('' . $api_url . '/alljob-details?key_skill=' . $key_skill . '&desired_location=' . $desired_location . '&min_experience=' . $min_experience . '&max_experience=' . $max_experience . '&min_ctc=' . $min_ctc . '&max_ctc=' . $max_ctc . '&limit=' . $limit . '&offset=' . $offset . '');

        $jobs_result = json_decode($res->getBody());

        $jobs_list = array();
        $i = 0;

        if (isset($jobs_result) && $jobs_result != '') {

            foreach ($jobs_result as $key => $value) {

                foreach ($value as $k1 => $v1) {

                    $jobs_list[$i]['id'] = $v1->id;
                    $jobs_list[$i]['company_name'] = $v1->company_name;
                    $jobs_list[$i]['no_of_positions'] = $v1->no_of_positions;
                    $jobs_list[$i]['posting_title'] = $v1->posting_title;

                    $jobs_list[$i]['location'] = $v1->location;
                    $jobs_list[$i]['city'] = $v1->city;
                    $jobs_list[$i]['min_ctc'] = $v1->min_ctc;
                    $jobs_list[$i]['max_ctc'] = $v1->max_ctc;
                    $jobs_list[$i]['work_exp_from'] = $v1->work_exp_from;
                    $jobs_list[$i]['work_exp_to'] = $v1->work_exp_to;

                    $jobs_list[$i]['industry'] = $v1->industry;
                    $jobs_list[$i]['qualifications'] = $v1->qualifications;
                    $jobs_list[$i]['desired_candidate'] = $v1->desired_candidate;
                    $jobs_list[$i]['job_description'] = $v1->job_description;

                    $jobs_list[$i]['new_posting_title'] = $v1->posting_title . " - " . $v1->city;
                    $jobs_list[$i]['added_date'] = date('d F Y', strtotime($v1->added_date));

                    $jobs_list[$i]['diff_in_days'] = round($v1->diff_in_days);
                    $jobs_list[$i]['adler_job_disclosed_checkbox'] = $v1->adler_job_disclosed_checkbox;

                    $i++;
                }
            }
        }

        $count = sizeof($jobs_list);

        // For get total jobs for set pagination

        $client_new = new Client();
        $response = $client_new->get('' . $api_url . '/alljob-details?key_skill=' . $key_skill . '&desired_location=' . $desired_location . '&min_experience=' . $min_experience . '&max_experience=' . $max_experience . '&min_ctc=' . $min_ctc . '&max_ctc=' . $max_ctc . '&limit=' . '0' . '&offset=' . '0' . '');

        $all_jobs_result = json_decode($response->getBody());

        $jobs_list_new = array();
        $i = 0;

        if (isset($all_jobs_result) && $all_jobs_result != '') {

            foreach ($all_jobs_result as $key => $value) {

                foreach ($value as $k1 => $v1) {

                    $jobs_list_new[$i]['id'] = $v1->id;

                    $i++;
                }
            }
        }

        $total_count = sizeof($jobs_list_new);
        $job_pagination_total = $total_count / $limit;

        $jobs_pagination = $count / $limit;

        $data['jobs_list'] = $jobs_list;
        $data['jobs_pagination'] = $jobs_pagination;
        $data['top_jobs_pagination'] = $jobs_pagination;
        $data['job_pagination_total'] = $job_pagination_total;

        return json_encode($data);
    }

    public function ApplyJob(Request $request)

        // Current Openings - Adler And Traj
    {

        $request->validate([
            'job_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'contact_number' => 'required|digits_between:10,12',
            'email' => 'required|email|max:255',
            'last_employer' => 'required|string|max:255',
            'education_qualification' => 'required|string|max:255',
            'functional_roles' => 'required|string|max:255',
            'current_salary' => 'required|string|max:255',
            'last_job_title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'g-recaptcha-response' => 'required',
        ]);


        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', ['secret' => config('services.recaptcha.secret'), 'response' => $request->input('g-recaptcha-response'), 'remoteip' => $request->ip(),])->json();

        if (empty($response['success'])) {
            return back()->withInput()->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.']);
        }


        $job_id = $request->input('job_id');

        $candidate = new CandidateContactUs();
        $candidate->name = $request->input('name');
        $candidate->email = $request->input('email');
        $candidate->phone = $request->input('contact_number');
        $candidate->city = $request->input('city');
        $candidate->state = $request->input('state');
        $candidate->functional_area = $request->input('functional_roles');
        $candidate->last_employer = $request->input('last_employer');
        $candidate->education_qualification = $request->input('education_qualification');
        $candidate->last_job_title = $request->input('last_job_title');
        $candidate->current_salary = $request->input('current_salary');

        if ($job_id) {
            $candidate->job_id = $job_id;
        }

        $candidate->save();

        $candidate_id = $candidate->id;

        $resume = $request->file('resume');

        if (isset($resume) && $resume != '') {

            $file_name = $resume->getClientOriginalName();
            $file_size = $resume->getSize();

            $dir = "uploads/candidate/" . $candidate_id . "/";

            if (!file_exists($dir) && !is_dir($dir)) {

                mkdir($dir, 0777, true);
                chmod($dir, 0777);
            }

            $resume->move($dir, $file_name);
            $file_path = $dir . $file_name;

            $candidate_doc = new CandidateDoc();
            $candidate_doc->candidate_id = $candidate_id;
            $candidate_doc->type = "Resume";
            $candidate_doc->file = $file_path;
            $candidate_doc->name = $file_name;
            $candidate_doc->size = $file_size;
            $candidate_doc->created_at = time();
            $candidate_doc->updated_at = time();
            $candidate_doc->save();
        }

        // candidate resume
        if (isset($candidate_doc)) {
            $file = $candidate_doc->file;
        }


        // todo uncomment in production
//        dd('$candidate');

//        try {
//            $formUrl = env('ADLER_FORM_URL', 'https://adler.easy2hire.in/api/candidate/applicant/add');
//            $client = new Client();
//
//            $multipart = [
//                ['name' => 'name', 'contents' => $candidate->name],
//                ['name' => 'contact_number', 'contents' => $candidate->phone],
//                ['name' => 'email', 'contents' => $candidate->email],
//                ['name' => 'city', 'contents' => $candidate->city],
//                ['name' => 'state', 'contents' => $candidate->state],
//                ['name' => 'functional_roles', 'contents' => $candidate->functional_area ?? ''],
//                ['name' => 'last_employer', 'contents' => $candidate->last_employer ?? ''],
//                ['name' => 'education_qualification', 'contents' => $candidate->education_qualification ?? ''],
//                ['name' => 'last_job_title', 'contents' => $candidate->last_job_title ?? ''],
//                ['name' => 'current_salary', 'contents' => $candidate->current_salary ?? ''],
//            ];
//
//            if ($file_path && file_exists($file_path)) {
//                $multipart[] = [
//                    'name' => 'resume',
//                    'contents' => fopen($file_path, 'r'),
//                    'filename' => basename($file_path),
//                ];
//            }
//
//            $response = $client->post($formUrl, [
//                'multipart' => $multipart,
//                'timeout' => 30,
//            ]);
//
//            $responseBody = json_decode($response->getBody()->getContents(), true);
//
//            if (isset($responseBody['status']) && $responseBody['status'] === true) {
//                Log::info('Candidate synced to Easy2Hire', ['id' => $responseBody['candidate_id'] ?? null]);
//            } else {
//                Log::warning('Easy2Hire responded with error', ['response' => $responseBody]);
//            }
//        } catch (Exception $e) {
//            Log::error('Easy2Hire Submission Failed', [
//                'message' => $e->getMessage(),
//                'url' => $formUrl,
//            ]);
//        }

        // get variables form env file
//        $hr_email = getenv('HR_EMAIL');
//        $bhagyashree_email = getenv('BHAGYASHREE_EMAIL');
//        $to_users_array = array($hr_email, $bhagyashree_email);
//        $to_array = implode(",", $to_users_array);
//        $to = explode(",", $to_array);
//
//        $cc_main = getenv('CONTACTMAIL_TO');
//        $cc_marketing = 'marketing@adlertalent.com';
//
//        $cc = [$cc_main, $cc_marketing];
//
//        $from_name = getenv('FROM_NAME');
//        $from_address = getenv('FROM_ADDRESS');
//        $app_url = getenv('APP_URL');
//
//        $input['to'] = $to;
//        $input['cc'] = $cc;
//        $input['from_name'] = $from_name;
//        $input['from_address'] = $from_address;
//        $input['app_url'] = $app_url;
//
//        $input['name'] = $candidate->name;
//        $input['email'] = $candidate->email;
//        $input['phone'] = $candidate->phone;
//        $input['location'] = $candidate->location;
//        $input['subject'] = $candidate->subject;
//        $input['functional_area'] = $candidate->functional_area;
//        $input['msg'] = $candidate->message;
//
//        if (isset($candidate_doc)) {
//            $input['file'] = "/" . $file;
//        }
//
//        Mail::send('candidatecontactusemail', $input, function ($message) use ($input) {
//            $message->from($input['from_address'], $input['from_name']);
//            $message->to($input['to'])->cc($input['cc'])->subject($input['subject']);
//        });

        return redirect()->route('current_opening')->with('success', 'Your Details Submitted Successfully.');
    }

    public function create()
    {

        return view('admin.jobs.create');
    }

    public function store1(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required',
            'location' => 'required',
            'experience' => 'required',
            'position' => 'required',
            'description' => 'required',
            'criteria' => 'required',
            'status' => 'required'
        ]);

        $data = new CurrentOpening();
        $data->name = $request->name;
        $data->location = $request->location;
        $data->experience = $request->experience;
        $data->position = $request->position;
        $data->description = $request->description;
        $data->criteria = $request->criteria;
        $data->status = $request->status;
        $data->save();

        return redirect()->route('jobs.table')->with('message', 'Data Inserted Successfully...!');

    }

    public function table()
    {
        $data = CurrentOpening::get();
        return view('admin.jobs.table', compact('data'));
    }

    public function edit($id)
    {
        $data = CurrentOpening::find($id);
        return view('admin.jobs.edit', compact('data'));
    }

    public function CurrentjobDetails($id)
    {
        $jobs_list = CurrentOpening::find($id);

        return view('current_job_show', compact('jobs_list'));
    }

    public function update(Request $request, $id)
    {

        $data = CurrentOpening::find($id);
        $data->name = $request->name;
        $data->location = $request->location;
        $data->experience = $request->experience;
        $data->position = $request->position;
        $data->description = $request->description;
        $data->criteria = $request->criteria;
        $data->status = $request->status;
        $data->save();

        return redirect()->route('jobs.table')->with('message', 'Data Updated Successfully ...!');
    }

    public function delete1($id)
    {

        $data = CurrentOpening::find($id);
        $data->delete();

        return redirect()->route('jobs.table')->with('message', 'Data deleted Successfully..!');
    }
}
