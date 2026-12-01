@php
    $ws = $v('work_status', 'experienced');
    $np = $v('notice_period');
@endphp
<section class="screen" id="s2" data-save="{{ route('profile.quick', 2) }}">
    <div class="screen-body">
        <label class="form-label d-block">I am <span class="text-danger">*</span></label>
        <div class="chip-group mb-3">
            <input type="hidden" name="work_status" value="{{ $ws }}">
            <span class="chip {{ $ws === 'fresher' ? 'on' : '' }}" data-value="fresher">Fresher</span>
            <span class="chip {{ $ws === 'experienced' ? 'on' : '' }}" data-value="experienced">Experienced</span>
            <span class="chip {{ $ws === 'intern' ? 'on' : '' }}" data-value="intern">Intern</span>
        </div>

        <div class="exp-only">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="job_role"><span class="js-label" data-intern="Internship role">Current or last job role</span> <span class="text-danger">*</span></label>
                    <input class="form-control" id="job_role" name="job_role" value="{{ $v('job_role') }}" placeholder="e.g. UI/UX designer" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="company"><span class="js-label" data-intern="Internship company">Current or last company</span> <span class="text-danger">*</span></label>
                    <input class="form-control" id="company" name="company" value="{{ $v('company') }}" placeholder="e.g. Salarite" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="experience_years"><span class="js-label" data-intern="Internship duration">Total experience</span></label>
                    <div class="d-flex gap-2">
                        <select class="form-select" id="experience_years" name="experience_years">
                            @for ($y = 0; $y <= 40; $y++)
                                <option value="{{ $y }}" @selected((int) $v('experience_years', 0) === $y)>{{ $y }} {{ $y === 1 ? 'year' : 'years' }}</option>
                            @endfor
                        </select>
                        <select class="form-select" id="experience_months" name="experience_months">
                            @for ($m = 0; $m < 12; $m++)
                                <option value="{{ $m }}" @selected((int) $v('experience_months', 0) === $m)>{{ $m }} {{ $m === 1 ? 'month' : 'months' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label d-block"><span class="js-label" data-intern="Available to join">Notice period</span></label>
                    <div class="chip-group">
                        <input type="hidden" name="notice_period" value="{{ $np }}">
                        @foreach (['Immediate', '15 days', '30 days', '60+ days'] as $n)
                            <span class="chip {{ $np === $n ? 'on' : '' }}" data-value="{{ $n }}">{{ $n }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <label class="form-label d-block mt-3">Preferred work location <span class="text-danger">*</span></label>
        <div class="tag-input" data-required>
            <input type="hidden" name="preferred_location" value="{{ $v('preferred_location') }}">
            <input type="text" class="tag-text" placeholder="Type a city and press Enter">
        </div>
        <div class="chip-group suggest-row mt-2">
            @foreach ($suggestCities as $c)
                <span class="chip" data-suggest="{{ $c }}"><i class="bi bi-plus-lg me-1"></i>{{ $c }}</span>
            @endforeach
        </div>
    </div>
</section>
