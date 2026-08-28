<input type="hidden" name="user_id" id="frm_user_id" value="{{ $user_id }}">
<input type="hidden" name="subscription_plan_id" id="subscription_plan_id">
<input type="hidden" name="plan_duration" id="plan_duration">
<div class="row">

    @foreach($subscription_plans as $plan)

        <div class="col-md-4 mb-3">

            <div class="card subscription-card h-100 shadow-sm">

                <div class="card-body">

                    <h4 class="mb-2">{{ $plan->name }}</h4>

                    <span class="badge bg-primary">
                        {{ strtoupper($plan->type) }}
                    </span>

                    <p class="mt-3 text-muted">
                        {{ $plan->description }}
                    </p>

                    <div class="subscription-prices mt-3">

                        {{-- Monthly --}}
                        <div class="mb-2">
                            <label class="w-100">

                                <input type="radio"
                                       name="subscription_selection"
                                       value="{{ $plan->id }}|monthly"
                                       {{ isset($subscription) &&
                                          $subscription->subscription_plan_id == $plan->id &&
                                          $subscription->plan_duration == 'monthly'
                                          ? 'checked' : '' }}>

                                Rs {{ number_format($plan->monthly_price,2) }}

                                <span class="badge badge-warning">
                                    Monthly
                                </span>

                            </label>
                        </div>

                        {{-- Quarterly --}}
                        <div class="mb-2">
                            <label class="w-100">

                                <input type="radio"
                                       name="subscription_selection"
                                       value="{{ $plan->id }}|quarterly"
                                       {{ isset($subscription) &&
                                          $subscription->subscription_plan_id == $plan->id &&
                                          $subscription->plan_duration == 'quarterly'
                                          ? 'checked' : '' }}>

                                Rs {{ number_format($plan->quarterly_price,2) }}

                                <span class="badge badge-info">
                                    3 Months
                                </span>

                            </label>
                        </div>

                        {{-- Yearly --}}
                        <div>
                            <label class="w-100">

                                <input type="radio"
                                       name="subscription_selection"
                                       value="{{ $plan->id }}|yearly"
                                       {{ isset($subscription) &&
                                          $subscription->subscription_plan_id == $plan->id &&
                                          $subscription->plan_duration == 'yearly'
                                          ? 'checked' : '' }}>

                                Rs {{ number_format($plan->yearly_price,2) }}

                                <span class="badge badge-danger">
                                    Yearly
                                </span>

                            </label>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>