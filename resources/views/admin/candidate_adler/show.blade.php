@extends('admin.layout.master')

@section('content')
<div class="container pt-3">
    <h4>Candidate Details</h4>
    
    <table class="table table-bordered">
        <tr><th>Job Name:</th> <td>{{ $candidate->job_name }}</td></tr>
        <tr><th>Name:</th> <td>{{ $candidate->name }}</td></tr>
        <tr><th>Mobile:</th> <td>{{ $candidate->mobile }}</td></tr>
        <tr><th>Phone:</th> <td>{{ $candidate->phone }}</td></tr>
        <tr><th>Email:</th> <td>{{ $candidate->email }}</td></tr>
        <tr><th>Marital Status:</th> <td>{{ $candidate->marital_status }}</td></tr>
        <tr><th>Gender:</th> <td>{{ $candidate->gender }}</td></tr>
        <tr><th>Address:</th> <td>{{ $candidate->address }}</td></tr>
        <tr><th>Street 1:</th> <td>{{ $candidate->street1 }}</td></tr>
        <tr><th>Street 2:</th> <td>{{ $candidate->street2 }}</td></tr>
        <tr><th>City:</th> <td>{{ $candidate->city }}</td></tr>
        <tr><th>ZIP Code:</th> <td>{{ $candidate->zip }}</td></tr>
        <tr><th>State:</th> <td>{{ $candidate->state }}</td></tr>
        <tr><th>Country:</th> <td>{{ $candidate->country }}</td></tr>
        <tr><th>Last Employer:</th> <td>{{ $candidate->lastemployer }}</td></tr>
        <tr><th>Skills:</th> <td>{{ $candidate->skills }}</td></tr>
        <tr><th>Qualification:</th> <td>{{ $candidate->qualification }}</td></tr>
        <tr><th>Experience (Years):</th> <td>{{ $candidate->e_years }}</td></tr>
        <tr><th>Experience (Months):</th> <td>{{ $candidate->e_month }}</td></tr>
        <tr><th>Last Job Title:</th> <td>{{ $candidate->lastjobtitle }}</td></tr>
        <tr><th>Notice Period:</th> <td>{{ $candidate->noticeperiod }}</td></tr>
        <tr><th>Current Salary:</th> <td>{{ $candidate->currentsalary }}</td></tr>
        <tr><th>Expected Salary:</th> <td>{{ $candidate->expected_salary }}</td></tr>
        <tr>
            <th>Resume:</th> 
            <td>
                @if ($candidate->resume)
                    <a href="{{ asset('storage/candidate/adler/' . $candidate->resume) }}" target="_blank" rel="noopener noreferrer">Download Resume</a>
                 @else
                    No Resume Uploaded
                @endif
            </td>
        </tr>
    </table>

    <a href="{{ route('candidate_adler.table') }}" rel="noopener noreferrer" class="btn btn-primary">Back</a>
</div>
@endsection
