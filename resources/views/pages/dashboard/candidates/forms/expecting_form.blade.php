<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">

<div class="row">

    <div class="select-form form-group col-12 col-md-6">
        <label>
            Job Industry
            <span class="text-danger font-weight-bold">*</span>
        </label>

        <select class="select2 form-control" name="job_industry" id="job_industry">
            <option value="">Select Industry</option>

            @foreach($emp_industries as $industry)
                <option value="{{ $industry->slug }}"
                    {{ old('job_industry', optional($expecting)->job_industry) == $industry->slug ? 'selected' : '' }}>
                    {{ $industry->name }}
                </option>
            @endforeach
        </select>

        <small class="text-danger error-text job_industry_error"></small>
    </div>

    <div class="select-form form-group col-12 col-md-6">
        <label>
            Job Type
            <span class="text-danger font-weight-bold">*</span>
        </label>

        <select class="select2 form-control" name="job_type" id="job_type">
            <option value="">Select Job Type</option>

            @foreach($emp_main_categories as $job_type)
                <option value="{{ $job_type->slug }}"
                    {{ old('job_type', optional($expecting)->job_type) == $job_type->slug ? 'selected' : '' }}>
                    {{ $job_type->name }}
                </option>
            @endforeach
        </select>

        <small class="text-danger error-text job_type_error"></small>
    </div>

    <div class="select-form form-group col-12 col-md-6">
        <label>
            Job Role
            <span class="text-danger font-weight-bold">*</span>
        </label>

        <select class="select2 form-control" name="job_role" id="job_role">
            <option value="">Select Job Role</option>

            @foreach($emp_sub_categories as $job_role)
                <option value="{{ $job_role->slug }}"
                    {{ old('job_role', optional($expecting)->job_role) == $job_role->slug ? 'selected' : '' }}>
                    {{ $job_role->name }}
                </option>
            @endforeach
        </select>

        <small class="text-danger error-text job_role_error"></small>
    </div>

    @php
        $salaries = [
            "0-50" => "0-50000",
            "50-100" => "50000-100000",
            "100-150" => "100000-150000",
            "150-200" => "150000-200000",
            "200-400" => "200000-400000",
            "400+" => "400000 Above"
        ];
    @endphp

    <div class="select-form form-group col-12 col-md-6">

        <label>
            Expected Salary
            <span class="text-danger font-weight-bold">*</span>
        </label>

        <select name="expected_salary" id="expected_salary" class="select2 form-control">
            <option value="">Select Expected Salary</option>

            @foreach($salaries as $value => $label)
                <option value="{{ $value }}"
                    {{ old('expected_salary', optional($expecting)->expected_salary) == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach

        </select>

        <small class="text-danger error-text expected_salary_error"></small>

    </div>

</div>