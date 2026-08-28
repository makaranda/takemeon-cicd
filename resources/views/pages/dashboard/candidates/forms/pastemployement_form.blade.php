<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">
<div class="row">
    <div class="col-12 col-md-6 mb-3">
        <label>
            Company / Employer
            <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="company_name"
               value="{{ $employment->company_name ?? '' }}"
               placeholder="Type Company / Employer"
               class="form-control">

        <small class="text-danger error-text company_name_error"></small>
    </div>

    <div class="col-12 col-md-6 mb-3">
        <label>
            Role / Designation
            <span class="text-danger">*</span>
        </label>

        <select name="designation_id" class="form-control select2">
            <option value="">Select Designation</option>

            @foreach($empDesignations as $designation)
                <option value="{{ $designation->id }}"
                    {{ isset($employment) && $employment->role == $designation->id ? 'selected' : '' }}>
                    {{ $designation->name }}
                </option>
            @endforeach
        </select>

        <small class="text-danger error-text designation_id_error"></small>
    </div>

    <div class="col-12 col-md-6 mb-3">
        <label>
            Employee Category
            <span class="text-danger">*</span>
        </label>

        <select name="category_id" class="form-control select2">
            <option value="">Select Category</option>

            @foreach($empMainCategory as $category)
                <option value="{{ $category->id }}"
                    {{ isset($employment) && $employment->employee_category == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <small class="text-danger error-text category_id_error"></small>
    </div>

    <div class="col-12 col-md-6 mb-3">
        <label>Industry (Optional)</label>

        <select name="industry_id" class="form-control select2">
            <option value="">Select Industry</option>

            @foreach($empIndustries as $industry)
                <option value="{{ $industry->id }}"
                    {{ isset($employment) && $employment->industry == $industry->id ? 'selected' : '' }}>
                    {{ $industry->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12 col-md-6 mb-3">
        <label>
            Start Date
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="date"
                   name="start_date"
                   id="add_start_date"
                   class="form-control"
                   value="{{ $employment->start_date ?? '' }}"
                   placeholder="Select Start Date">

            {{-- <div class="input-group-append">
                <span class="input-group-text">
                    <i class="fa fa-calendar"></i>
                </span>
            </div> --}}
        </div>

        <small class="text-danger error-text start_date_error"></small>
    </div>

    <div class="col-12 col-md-6 mb-3">
        <label>
            End Date
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="date"
                   name="end_date"
                   id="add_end_date"
                   class="form-control"
                   value="{{ $employment->end_date ?? '' }}"
                   placeholder="Select End Date">

            {{-- <div class="input-group-append">
                <span class="input-group-text">
                    <i class="fa fa-calendar"></i>
                </span>
            </div> --}}
        </div>

        <small class="text-danger error-text end_date_error"></small>
    </div>

    <div class="col-12 mb-3">
        <label>About the Role</label>

        <textarea name="about_role"
                  class="form-control"
                  rows="5">{{ $employment->about_role ?? '' }}</textarea>
    </div>

</div>