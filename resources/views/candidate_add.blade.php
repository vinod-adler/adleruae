<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

form {
    max-width: 1300px;
    margin: 30px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    font-weight: bold;
    text-transform: uppercase;
    color: #4B0082;
}

h4 {
    margin-top: 20px;
    color: #4B0082;
    font-weight: bold;
    border-bottom: 2px solid #4B0082;
    padding-bottom: 5px;
}

label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

.form-group {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.form-group div {
    width: 48%;
}

button {
    background-color: #4B0082;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    margin-top: 20px;
    font-size: 16px;
    transition: 0.3s;
}

button:hover {
    background-color: #6A0DAD;
}

.required {
    color: orange;
}

.job-title {
    color: black;
    font-weight: bold;
}
</style>
<form action="{{ route('adler.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <h2>Submit Your Resume for the Job:<span class="job-title"> {{ $job->name }}</span></h2>
    <input type="hidden" name="job_name" value="{{ $job->name }}">

    <!-- Basic Information -->
    <h4>Basic Information</h4>
    <div class="form-group">
        <div>
            <label>Full Name: <span class="required">*</span></label>
            <input type="text" name="name" placeholder="Full Name" required>
        </div>
        <div>
            <label>Mobile Number: <span class="required">*</span></label>
            <input type="tel" name="mobile" placeholder="Mobile Number" required>
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>Phone Number:</label>
            <input type="tel" name="phone" placeholder="Phone Number">
        </div>
        <div>
            <label>Email: <span class="required">*</span></label>
            <input type="email" name="email" placeholder="Email" required>
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>Marital Status:</label>
            <select name="marital_status">
                <option>Select Marital Status</option>
                <option>Single</option>
                <option>Married</option>
            </select>
        </div>
        <div>
            <label>Gender:</label>
            <select name="gender">
                <option>Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>
    </div>

    <!-- Address Information -->
    <h4>Address Information</h4>
    <label>Candidate Address:</label>
    <input type="text" name="address" placeholder="Candidate Address">

    <div class="form-group">
        <div>
            <label>Street 1:</label>
            <input type="text" name="street1" placeholder="Street 1">
        </div>
        <div>
            <label>Street 2:</label>
            <input type="text" name="street2" placeholder="Street 2">
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>City:</label>
            <input type="text" name="city" placeholder="City">
        </div>
        <div>
            <label>Zip Code:</label>
            <input type="text" name="zip" placeholder="Zip Code">
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>State:</label>
            <input type="text" name="state" placeholder="State">
        </div>
        <div>
            <label>Country:</label>
            <input type="text" name="country" placeholder="Country">
        </div>
    </div>

    <!-- Education and Professional Information -->
    <h4>Education and Professional Information</h4>
    <div class="form-group">
        <div>
            <label>Last Employer: <span class="required">*</span></label>
            <input type="text" name="lastemployer" placeholder="Last Employer" required>
        </div>
        <div>
            <label>Key Skills:</label>
            <input type="text" name="skills" placeholder="Key Skills">
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>Education Qualification: <span class="required">*</span></label>
            <input type="text" name="qualification" placeholder="Education Qualification" required>
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>Experience (Years):</label>
            <input type="number" name="e_years" placeholder="Experience Years">
        </div>
        <div>
            <label>Experience (month):</label>
            <input type="number" name="e_month" placeholder="Experience Month">
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>Last Job Title: <span class="required">*</span></label>
            <input type="text" name="lastjobtitle" placeholder="Last Job Title" required>
        </div>
        <div>
            <label>Notice Period:</label>
            <input type="text" name="noticeperiod" placeholder="Notice Period">
        </div>
    </div>

    <div class="form-group">
        <div>
            <label>Current Salary (Per Anum.): <span class="required">*</span></label>
            <input type="text" name="currentsalary" placeholder="Current Salary" required>
        </div>
        <div>
            <label>Expected Salary (Per Anum.):</label>
            <input type="text" name="expected_salary" placeholder="Expected Salary">
        </div>
        
    </div>

    <!-- Attachment Information -->
    <h4>Attachment Information</h4>
    <label>Resume: <span class="required">*</span></label>
    <input type="file" name="resume" accept=".pdf,.doc,.docx" required>

    <!-- Submit Button -->
    <button type="submit">Submit</button>
</form>
