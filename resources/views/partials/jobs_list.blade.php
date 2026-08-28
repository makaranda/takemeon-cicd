@if ($jobs->count() > 0)
    @foreach ($jobs as $job)
        <div class="single-job-items mb-30">
            <div class="job-items">
                <div class="company-img">
                    @php
                        $defaultImage = 'user_profile.png';
                        $profileImage = !empty($job->detail?->profile_img) 
                            ? $job->detail->profile_img 
                            : 'user_profile.png';

                        $image = (
                            $profileImage &&
                            file_exists(public_path('assets/frontend/candidates/' . $profileImage))
                        ) ? $profileImage : $defaultImage;
                    @endphp
                    <a href="{{ route('frontend.job.view', $job->slug) }}">
                        <img src="{{ asset('public/assets/frontend/candidates/' . $image) }}" alt="{{ $job->name }}">
                    </a>
                </div>
                <div class="job-tittle">
                    <a href="{{ route('frontend.job.view', $job->slug) }}"><h4>{{ $job->name }}</h4></a>
                    <ul>
                        <li>{{ $job->latestPastEmployment?->company_name ?? 'Company Not Available' }}</li>
                        <li><i class="fas fa-map-marker-alt"></i>{{ $job->detail?->city?->name ?? 'Sri Lanka' }}</li>
                        <li>
                            @php
                                $salary = $job->expectingArea?->expected_salary;
                            @endphp
                                @if ($salary && $salary !== '')
                                {{-- Rs {{ number_format($salary) }} --}}
                                LKR {{ $salary }}
                            @else
                                Salary Negotiable
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
            <div class="items-link f-right">
                <a href="{{ route('frontend.job.view', $job->slug) }}">
                    {{ $job->expectingArea?->categories?->name ?? 'Full Time' }}
                </a>
                <span>{{ $job->created_at->diffForHumans() }}</span>
            </div>
        </div>     
    @endforeach
@else
    <div class="w-100 alert alert-warning text-center">
        <strong>No candidates found!</strong>
    </div>
@endif