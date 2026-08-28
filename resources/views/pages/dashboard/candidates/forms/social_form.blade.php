<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">

<div class="mb-3">
    <label>Facebook</label>
    <input type="text"
           name="facebook_link"
           class="form-control"
           value="{{ $social_links->facebook_link ?? '' }}">
</div>

<div class="mb-3">
    <label>Linkedin</label>
    <input type="text"
           name="linkedin_link"
           class="form-control"
           value="{{ $social_links->linkedin_link ?? '' }}">
</div>

<div class="mb-3">
    <label>Github</label>
    <input type="text"
           name="github_link"
           class="form-control"
           value="{{ $social_links->github_link ?? '' }}">
</div>

<div class="mb-3">
    <label>Instagrame</label>
    <input type="text"
           name="instagrame_link"
           class="form-control"
           value="{{ $social_links->instagrame_link ?? '' }}">
</div>

<div class="mb-3">
    <label>Twitter</label>
    <input type="text"
           name="twitter_link"
           class="form-control"
           value="{{ $social_links->twitter_link ?? '' }}">
</div>