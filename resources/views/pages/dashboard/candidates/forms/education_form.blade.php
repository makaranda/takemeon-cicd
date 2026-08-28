<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">

<div class="mb-3">
    <label>Highest Education</label>
    <input type="text"
           name="highest_education_level"
           class="form-control"
           required
           data-parsley-required-message="Highest Education is required"
           value="{{ $education->highest_education_level ?? '' }}">
</div>

<div class="mb-3">
    <label>Specialization</label>
    <input type="text"
           name="educational_specialization"
           class="form-control"
           required
           data-parsley-required-message="Specialization is required"
           value="{{ $education->educational_specialization ?? '' }}">
</div>

<div class="mb-3">
    <label>Institute / University</label>
    <input type="text"
           name="institute_university"
           class="form-control"
           required
           data-parsley-required-message="Institute / University is required"
           value="{{ $education->institute_university ?? '' }}">
</div>

<div class="row">
    <div class="col-md-6">
        <label>Start Date</label>
        <input type="date"
               name="start_date"
               class="form-control"
               required
               data-parsley-required-message="Start Date is required"
               value="{{ $education->start_date ?? '' }}">
    </div>

    <div class="col-md-6">
        <label>End Date</label>
        <input type="date"
               name="end_date"
               class="form-control"
               value="{{ $education->end_date ?? '' }}"
               data-parsley-greaterthan="#start_date">
    </div>
</div>