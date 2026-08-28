<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">

<div class="mb-3">
    <label>Specialization/ Stream</label>
    <select name="specialization" id="specialization" class="form-control select2">
        <option value="">Select Stream</option>
        <option value="maths"
            {{ ($schools->specialization ?? '') == 'maths' ? 'selected' : '' }}>
            Physical Science (Maths)
        </option>
        <option value="biology"
            {{ ($schools->specialization ?? '') == 'biology' ? 'selected' : '' }}>
            Biological Science (Bio)
        </option>
        <option value="commerce"
            {{ ($schools->specialization ?? '') == 'commerce' ? 'selected' : '' }}>
            Commerce
        </option>
        <option value="technology"
            {{ ($schools->specialization ?? '') == 'technology' ? 'selected' : '' }}>
            Technology
        </option>
        <option value="art"
            {{ ($schools->specialization ?? '') == 'art' ? 'selected' : '' }}>
            Art
        </option>
    </select>
</div>

<div class="row">
    <div class="mb-3">
        <label>GCE O/L School</label>
        <input type="text"
            name="ol_school"
            placeholder="Enter GCE O/L School"
            class="form-control"
            value="{{ $schools->ol_school ?? '' }}">
    </div>

    <div class="mb-3">
        <label>GCE O/L Year</label>
        <input type="text"
            name="ol_year"
            placeholder="GCE O/L Year"
            class="form-control"
            value="{{ $schools->ol_year ?? '' }}">
    </div>
</div>

<div class="row">
    <div class="mb-3">
        <label>GCE A/L School</label>
        <input type="text"
            name="al_school"
            placeholder="Enter GCE A/L School"
            class="form-control"
            value="{{ $schools->al_school ?? '' }}">
    </div>

    <div class="mb-3">
        <label>GCE A/L Year</label>
        <input type="text"
            name="al_year"
            placeholder="GCE A/L Year"
            class="form-control"
            value="{{ $schools->al_year ?? '' }}">
    </div>
</div>