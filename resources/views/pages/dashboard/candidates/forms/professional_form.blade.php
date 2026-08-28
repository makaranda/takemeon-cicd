<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">
<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">

<div class="row">

<div class="form-group mt-2 col-12 col-md-6">
    <label>Total Years Experience <span class="text-danger font-weight-bold">*</span></label>

    <input type="number"
           min="0"
           max="35"
           name="total_years_experience"
           class="form-control custom-input"
           placeholder="Enter Total Years Experience"
           value="{{ old('total_years_experience', optional($professional)->total_years_experience) }}">

    <small class="text-danger error-text total_years_experience_error"></small>
</div>

<div class="form-group mt-2 col-12">
    <label>Skills Summary <span class="text-danger font-weight-bold">*</span></label>

    <input type="text"
           id="skills_summary"
           name="skills_summary"
           class="form-control custom-input"
           placeholder="Enter Skills Summary"
           value="{{ old('skills_summary', optional($professional)->skills_summary) }}">

    <label>
        <span class="font-weight-bold text-danger">
            <small>Use this format : information,technology</small>
        </span>
    </label>

    <small class="text-danger error-text skills_summary_error"></small>
</div>

<div class="form-group mt-2 col-12">
    <label>About yourself <span class="text-danger font-weight-bold">*</span></label>

    <textarea rows="4"
              name="about_yourself"
              class="form-control custom-input"
              placeholder="Enter About yourself">{{ old('about_yourself', optional($professional)->about_yourself) }}</textarea>

    <small class="text-danger error-text about_yourself_error"></small>
</div>

<div class="form-group mt-2 col-12 col-md-6">
    <label>Current Employer</label>

    <input type="text"
           name="current_employer"
           class="form-control custom-input"
           placeholder="Enter Current Employer"
           value="{{ old('current_employer', optional($professional)->current_employer) }}">

    <small class="text-danger error-text current_employer_error"></small>
</div>

<div class="select-form form-group mt-2 col-12 col-md-6">
    <label>Current Industry</label>

    <select class="select2 form-control" name="current_industry" id="current_industry">
        <option value="">Current Industry</option>

        @foreach($emp_industries as $industry)
            <option value="{{ $industry->slug }}"
                {{ old('current_industry', optional($professional)->current_industry) == $industry->slug ? 'selected' : '' }}>
                {{ $industry->name }}
            </option>
        @endforeach
    </select>

    <small class="text-danger error-text current_industry_error"></small>
</div>

<div class="select-form form-group mt-2 col-12 col-md-6">
    <label>Job Type</label>

    <select class="select2 form-control" name="current_business_function" id="current_business_function">
        <option value="">Job Type</option>

        @foreach($emp_main_categories as $job_type)
            <option value="{{ $job_type->slug }}"
                {{ old('current_business_function', optional($professional)->current_business_function) == $job_type->slug ? 'selected' : '' }}>
                {{ $job_type->name }}
            </option>
        @endforeach
    </select>

    <small class="text-danger error-text current_business_function_error"></small>
</div>

<div class="select-form form-group mt-2 col-12 col-md-6">
    <label>Role / Designation <span class="text-danger font-weight-bold">*</span></label>

    <select class="select2 form-control" name="designation" id="role_designation">
        <option value="">Role / Designation</option>

        @foreach($emp_designations as $designation)
            <option value="{{ $designation->slug }}"
                {{ old('designation', optional($professional)->designation) == $designation->slug ? 'selected' : '' }}>
                {{ $designation->name }}
            </option>
        @endforeach
    </select>

    <small class="text-danger error-text designation_error"></small>
</div>

<div class="form-group mt-2 col-12 col-md-6">
    <label>Started in</label>

    <div class="input-group">
        <input type="date"
               name="started_in"
               id="started_in"
               class="form-control custom-input"
               placeholder="Select start date"
               autocomplete="off"
               value="{{ old('started_in', optional($professional)->started_in) }}">

        {{-- <div class="input-group-append">
            <span class="input-group-text bg-white">
                <i class="fa fa-calendar"></i>
            </span>
        </div> --}}
    </div>

    <small class="text-danger error-text started_in_error"></small>
</div>

<div class="select-form form-group mt-2 col-12 col-md-6">
    <label>Notice period (in days) <span class="text-danger font-weight-bold">*</span></label>

    <select class="form-control custom-input select2"
            name="notice_period_days"
            id="notice_period_days">

        <option value="">Select Notice Period</option>

        <option value="0" {{ old('notice_period_days', optional($professional)->notice_period_days) == 0 ? 'selected' : '' }}>Immediately</option>

        <option value="15" {{ old('notice_period_days', optional($professional)->notice_period_days) == 15 ? 'selected' : '' }}>15 Days</option>

        <option value="30" {{ old('notice_period_days', optional($professional)->notice_period_days) == 30 ? 'selected' : '' }}>1 Month</option>

        <option value="60" {{ old('notice_period_days', optional($professional)->notice_period_days) == 60 ? 'selected' : '' }}>2 Months</option>

        <option value="90" {{ old('notice_period_days', optional($professional)->notice_period_days) == 90 ? 'selected' : '' }}>3 Months</option>

    </select>

    <small class="text-danger error-text notice_period_days_error"></small>
</div>

<div class="form-group mt-2 col-12">
    <label>About the current role</label>

    <textarea rows="4"
              name="about_current_role"
              class="form-control custom-input"
              placeholder="Enter About the current role">{{ old('about_current_role', optional($professional)->about_current_role) }}</textarea>

    <small class="text-danger error-text about_current_role_error"></small>
</div>

<div class="form-group mt-2 col-12 col-md-6">
    <label>Current salary (per month) (Rs) <span class="text-danger font-weight-bold">*</span></label>

    <input type="number"
           min="0"
           max="1500000"
           name="current_salary"
           class="form-control custom-input"
           placeholder="Enter Current salary"
           value="{{ old('current_salary', optional($professional)->current_salary) }}">

    <small class="text-danger error-text current_salary_error"></small>
</div>


</div>
