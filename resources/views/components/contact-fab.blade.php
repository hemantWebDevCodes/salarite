{{--
    Floating "Call" + "Chat" buttons (bottom-right, always fixed, also while scrolling).
    The chat has ready-made common questions: tap a question, get the answer. EDIT the questions/answers in $faqs below.
    Style: resources/css/shared/contact-fab.css (classes start with cf-)   Script: resources/js/shared/contact-fab.js
--}}
@php
    use Illuminate\Support\Facades\Route;

    $phone        = '+919602015718';          // same number as the footer
    $phoneLabel   = '+91 9602015718';
    $email        = 'contact@salarite.com';
    $employerUrl  = Route::has('employer.registration') ? route('employer.registration') : url('/employer/registration');

    // [question, answer, optional link label, optional link]
    $faqs = [
        ['How do I register?',
         'Click "Register Now", create your free profile and add your skills, experience and resume. A complete profile gets noticed by employers faster.',
         'Create my profile', route('profile.show')],
        ['Is registration free for job seekers?',
         'Yes. Registration is 100% free for job seekers.',
         null, null],
        ['How do I find and apply for jobs?',
         'Open the Jobs page, search by job title, city or experience, pick a job and press Apply. You can also use the quick filters like Fresher, Remote or Part-Time on the home page.',
         'Browse jobs', route('jobs.index')],
        ['I am an employer. How do I post a job?',
         'Register your company, choose a plan and post your job from the employer dashboard. Start-ups and MSMEs can reach the best-fit talent pool from there.',
         'Employer registration', $employerUrl],
        ['How will I know about new jobs?',
         'Once you are registered you will get instant job alerts for openings that match your profile.',
         null, null],
        ['How can I talk to the team?',
         'Call us on ' . $phoneLabel . ' or write to ' . $email . ' and we will get back to you.',
         'Call now', 'tel:' . $phone],
    ];
@endphp
<div class="cf" id="contactFab">
    <section class="cf-panel" id="cfPanel" role="dialog" aria-modal="false" aria-labelledby="cfTitle" hidden>
        <header class="cf-head">
            <span class="cf-avatar" aria-hidden="true"><i class="bi bi-headset"></i></span>
            <div class="cf-head-text">
                <h2 class="cf-title" id="cfTitle">Salarite Support</h2>
                <p class="cf-sub"><span class="cf-dot" aria-hidden="true"></span>We are here to help</p>
            </div>
            <button type="button" class="cf-close" id="cfClose" aria-label="Close chat"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
        </header>

        <div class="cf-body" id="cfBody" aria-live="polite"></div>

        <div class="cf-chips" id="cfChips" role="group" aria-label="Common questions"></div>

        <footer class="cf-foot">
            <a href="tel:{{ $phone }}"><i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ $phoneLabel }}</a>
            <a href="mailto:{{ $email }}"><i class="bi bi-envelope-fill" aria-hidden="true"></i>Email us</a>
        </footer>
    </section>

    <div class="cf-stack">
        <a class="cf-btn cf-btn--call" href="tel:{{ $phone }}" aria-label="Call us on {{ $phoneLabel }}">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            <span class="cf-tip" aria-hidden="true">Call us</span>
        </a>
        <button type="button" class="cf-btn cf-btn--chat" id="cfToggle" aria-expanded="false" aria-controls="cfPanel" aria-label="Open chat">
            <i class="bi bi-chat-dots-fill cf-ic-open" aria-hidden="true"></i>
            <i class="bi bi-x-lg cf-ic-close" aria-hidden="true"></i>
            <span class="cf-badge" aria-hidden="true"></span>
            <span class="cf-tip" aria-hidden="true">Chat with us</span>
        </button>
    </div>

    <script type="application/json" id="cfData">@json(['faqs' => $faqs, 'welcome' => 'Hi 👋 Welcome to Salarite! Pick a question below and I will answer it right away.'])</script>
</div>
