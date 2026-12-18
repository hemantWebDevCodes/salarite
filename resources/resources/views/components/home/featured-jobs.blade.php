{{--
    Home section 4: "Latest Jobs" - category tabs + job cards (same openings as salarite.com home page).
    Tabs filter the cards on the page (js/pages/home-jobs-tabs.js). Tabs with no openings show a small "no openings" note.
    Cards: laptop / desktop = 4 in a row, tablet = 2, phone = swipe slider with dots (reusable <x-grid-slider>).
    Apply button = the common project button (.btn .btn-primary .btn-sm).
    Replace $jobs with a query, e.g. Job::latest()->take(8)->get() (keep a 'category' value that matches one of $tabs).
    Style: resources/css/pages/home.css, block "LATEST JOBS (tabs + cards)" (hm-jt, hm-jb)   |   Slider: components/grid-slider.blade.php
--}}
@php
    // same categories as the links under "Latest Jobs" on salarite.com
    $tabs = ['BFSI', 'Education', 'Manufacturing', 'BPO', 'Technology', 'Human Resource', 'Finance', 'FMCG'];

    $icons = ['BFSI' => 'bi-bank', 'Education' => 'bi-mortarboard', 'Manufacturing' => 'bi-gear', 'BPO' => 'bi-headset', 'Technology' => 'bi-cpu', 'Human Resource' => 'bi-people', 'Finance' => 'bi-percent', 'FMCG' => 'bi-basket'];

    // [title, category (one of $tabs), industry, city, short description, type, salary, experience]
    $jobs = [
        ['Accountant',                     'Finance',   'Financial Services', 'Jaipur', 'Js Financial Services is looking for a skilled and detail-oriented Accountant to join our team in Jaipur.', 'Full Time', '200,000 - 500,000 INR', '2-8 years'],
        ['Business Development Executive', 'BFSI',      'Financial Services', 'Jaipur', 'We are looking for a well-organized and proactive Business Development Executive to join our team.',      'Full Time', '200,000 - 400,000 INR', '0-4 years'],
        ['Field Sales Executive',          'BFSI',      '', 'Jaipur', 'We are seeking a highly motivated and results-driven Field Sales Executive to join our sales team.',       'Full Time', '100,000 - 500,000 INR', '0-3 years'],
        ['Marketing Manager',              'Education', 'Education',          'Ranchi', 'We are seeking an experienced and results-driven Marketing Manager to lead our marketing efforts.',         'Full Time', '100,000 - 300,000 INR', '1-5 years'],
    ];
@endphp
<section class="hm-section hm-jobs-sec" aria-labelledby="hmJobsTitle">
    <div class="hm-wrap">
        <header class="hm-head hm-head--row">
            <div>
                <p class="hm-badge"><span>Latest Jobs</span></p>
                <h2 class="hm-title" id="hmJobsTitle">Fresh jobs from <em>growing teams</em></h2>
            </div>
            <a class="hm-link" href="{{ route('jobs.index') }}">View more jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </header>

        <div class="hm-jt" data-jobs-tabs>
            <div class="hm-jt-bar" role="tablist" aria-label="Job categories">
                <button type="button" class="hm-jt-tab is-active" role="tab" aria-selected="true" data-cat="all"><i class="bi bi-grid" aria-hidden="true"></i>All</button>
                @foreach ($tabs as $tab)
                    <button type="button" class="hm-jt-tab" role="tab" aria-selected="false" tabindex="-1" data-cat="{{ $tab }}"><i class="bi {{ $icons[$tab] }}" aria-hidden="true"></i>{{ $tab }}</button>
                @endforeach
            </div>

            <div class="hm-jt-panel" role="tabpanel" aria-live="polite">
                <x-grid-slider class="hm-jb-grid" label="Latest jobs" :cols="4" :cols-md="2" :cols-sm="2" slide="62%" slide-xs="84%">
                    @foreach ($jobs as [$title, $cat, $industry, $city, $desc, $type, $salary, $exp])
                        <li data-cat="{{ $cat }}">
                            <article class="hm-jb">
                                <div class="hm-jb-top">
                                    @php $logo = $jobs[$loop->index][8] ?? null; @endphp {{-- optional 9th value: image path inside public/ --}}
                                    <span class="hm-jb-logo" aria-hidden="true">
                                        @if ($logo && file_exists(public_path($logo)))
                                            <img src="{{ asset($logo) }}" alt="" loading="lazy">
                                        @else
                                            {{ mb_strtoupper(mb_substr($title, 0, 1)) }}
                                        @endif
                                    </span>
                                    <p class="hm-jb-co"><strong>{{ $city }}</strong>@if ($industry)<span>{{ $industry }}</span>@endif</p>
                                </div>
                                <h3 class="hm-jb-title">{{ $title }}</h3>
                                <p class="hm-jb-desc">{{ $desc }}</p>
                                <ul class="hm-jb-meta">
                                    <li><i class="bi bi-clock" aria-hidden="true"></i>{{ $type }}</li>
                                    <li><i class="bi bi-credit-card" aria-hidden="true"></i>{{ $salary }}</li>
                                    <li><i class="bi bi-folder2" aria-hidden="true"></i>{{ $exp }}</li>
                                </ul>
                                <div class="hm-jb-actions">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="this.closest('article').querySelector('dialog').showModal()">View Details</button>
                                    <a class="btn btn-primary btn-sm" href="{{ route('jobs.index', ['q' => $title]) }}">Apply</a>
                                </div>
                                <dialog class="hm-jb-dialog" aria-label="{{ $title }} details">
                                    <h3>{{ $title }}</h3>
                                    <p class="hm-jb-where">{{ $city }}@if ($industry), {{ $industry }}@endif</p>
                                    <p>{{ $desc }}</p>
                                    <ul class="hm-jb-meta">
                                        <li>{{ $type }}</li><li>{{ $salary }}</li><li>{{ $exp }}</li>
                                    </ul>
                                    <form method="dialog" class="hm-jb-actions">
                                        <button class="btn btn-outline-primary btn-sm">Close</button>
                                        <a class="btn btn-primary btn-sm" href="{{ route('jobs.index', ['q' => $title]) }}">Apply</a>
                                    </form>
                                </dialog>
                            </article>
                        </li>
                    @endforeach
                </x-grid-slider>

                <p class="hm-jt-empty" hidden>No openings in <strong data-jt-name></strong> right now. <a class="hm-link" href="{{ route('jobs.index') }}">Browse all jobs <i class="bi bi-arrow-right" aria-hidden="true"></i></a></p>
            </div>
        </div>
    </div>
</section>
