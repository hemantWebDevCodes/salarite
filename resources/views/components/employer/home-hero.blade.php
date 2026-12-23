{{--
    EMPLOYER HOME: hero. Copy + CTAs + stats (left), photo with an "Employer Enquiry" form overlapping its bottom edge (right).
    Style: resources/css/pages/employer-home.css (classes start with eh-)
    Photo: public/images/employer/hero-team.jpg  (swap for a higher-res photo any time, same file name)
--}}
@php
    $has  = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn (string $name) => $has($name) ? route($name) : '#';

    // TODO: sample figure from the design. Replace with the real employer count before going live.
    $employerCount = '1,000+';
    // TODO: point to the real demo booking page / calendar link.
    $demoUrl = '#book-demo';
    // TODO: sample figures from the design. Replace with real numbers before going live.
    $stats = [[$employerCount, 'Employers Hiring'], ['100K+', 'Active Candidates'], ['20-Min', 'First Match']];
    // TODO: connect the enquiry form. Create a POST route named employer.enquiry.store (name, contact, company, message).
    //       Until it exists the form just reloads this page with a GET.
    $enquiryOn = $has('employer.enquiry.store');
@endphp
<section class="eh-hero" aria-labelledby="ehTitle">
    <div class="eh-wrap">
        <div class="eh-copy">
            <p class="eh-tag"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>For Employers</p>

            <h1 class="eh-title" id="ehTitle">
                <span>Hire Smarter.</span>
                <span>Manage Better.</span>
                <span class="eh-title-grad">Grow Faster.</span>
            </h1>

            <p class="eh-lead">Salarite gives employers a single platform for recruitment, training, compliance, and employee management. Featuring Virtual HR&nbsp;&mdash; a dedicated remote HR professional.</p>

            <div class="eh-ctas">
                <x-home.btn :href="$link('employer.registration')">Get Started Free</x-home.btn>
                <a class="eh-demo" href="{{ $demoUrl }}">
                    <span class="eh-demo-ic" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    <span>Book a <u>Demo</u></span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <ul class="eh-stats">
                @foreach ($stats as [$num, $label])
                    <li><strong>{{ $num }}</strong> {{ $label }}</li>
                @endforeach
            </ul>
        </div>

        <div class="eh-visual">
            <figure class="eh-photo">
                <img src="{{ asset('images/employer/hero-team.jpg') }}" width="638" height="357" alt="Two colleagues smiling while reviewing candidates on a laptop" fetchpriority="high" decoding="async">
            </figure>

            <form class="eh-form" id="employer-enquiry" method="{{ $enquiryOn ? 'POST' : 'GET' }}" action="{{ $enquiryOn ? route('employer.enquiry.store') : '#employer-enquiry' }}">
                @if ($enquiryOn) @csrf @endif
                <header class="eh-form-head">
                    <span class="eh-form-ic" aria-hidden="true"><i class="bi bi-envelope-open"></i></span>
                    <div>
                        <h2>Employer Enquiry</h2>
                        <p>Have a question? Our hiring experts are here to help you.</p>
                    </div>
                </header>

                <div class="eh-form-row">
                    <label class="eh-field">
                        <span>Full Name</span>
                        <span class="eh-input"><i class="bi bi-person" aria-hidden="true"></i><input type="text" name="name" placeholder="Enter your name" autocomplete="name" required></span>
                    </label>
                    <label class="eh-field">
                        <span>Work Email or Phone</span>
                        <span class="eh-input"><i class="bi bi-envelope" aria-hidden="true"></i><input type="text" name="contact" placeholder="e.g. name@company.com" autocomplete="email" required></span>
                    </label>
                </div>
                <label class="eh-field">
                    <span>Company Name</span>
                    <span class="eh-input"><i class="bi bi-building" aria-hidden="true"></i><input type="text" name="company" placeholder="Enter company name" autocomplete="organization" required></span>
                </label>
                <label class="eh-field">
                    <span>Message / Hiring Requirement</span>
                    <span class="eh-input"><i class="bi bi-chat-left-text" aria-hidden="true"></i><input type="text" name="message" placeholder="Tell us what you are looking for..."></span>
                </label>

                <button class="eh-form-btn" type="submit">Submit Enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                <p class="eh-form-foot">Join {{ $employerCount }} employers &bull; Quick response within 24 hrs</p>
            </form>
        </div>
    </div>
</section>
