{{--
    Home section: "Frequently Asked Questions" - heading + help card left (sticky), accordion right.
    PLACE: after <x-home.testimonials />.  Add a question = add one row to $faqs (only questions that have an answer).
    Accordion style: the shared .sp-faq (resources/css/shared/common.css) - same one the employer service pages use.
    Section style: resources/css/pages/home.css -> block "FAQ" (classes start with hm-faq)
--}}
@php
    // [question, answer]
    $faqs = [
        ['How do I get registered?',
         'Registering with Salarite is a hassle-free 2-step process: simply enter your mobile number, type in the OTP, and you\'re all set to get registered!'],
        ['How can I connect with a career counsellor?',
         'Once you are registered, open the Services section and choose Talk to Counselor. Our career counsellors will call you, understand your goals and guide you on jobs, resume and interview preparation.'],
        ['How can I find relevant jobs?',
         'Open the Jobs page, search by job title, city or experience, pick a job and press Apply. You can also use the quick filters like Fresher, Remote or Part-Time on the home page.'],
        ['Do I need to pay for any services?',
         'Registration is 100% free for job seekers.'],
        ['How to get notified of any relevant job updates?',
         'Once you are registered you will get instant job alerts for openings that match your profile.'],
        ['Why should I register with Salarite?',
         'Salarite matches you with openings that fit your skills and goals, sends instant job alerts and gives you access to career counsellors, so you can find the right job faster, all with a free and simple registration.'],
        ['What are the services available on Salarite?',
         'Salarite offers job search and instant job alerts, one-to-one career counselling, and support to help you with your profile and interview preparation, all in one place.'],
    ];
    $phone = '+919602015718'; $phoneLabel = '+91 9602015718'; $email = 'contact@salarite.com';   // same as the footer / contact chat
@endphp
<section class="hm-section hm-faq" aria-labelledby="hmFaqTitle">
    <div class="hm-wrap hm-faq-grid">
        <div class="hm-faq-side">
            <header class="hm-head hm-head--side">
                <p class="hm-badge"><span><i class="bi bi-question-circle-fill" aria-hidden="true"></i> FAQs</span></p>
                <h2 class="hm-title" id="hmFaqTitle">Frequently Asked <em>Questions</em></h2>
                <p class="hm-sub">We hope these FAQs have answered your questions. If you have any further inquiries, feel free to reach out to us. Happy job hunting with Salarite!</p>
            </header>

            <div class="hm-faq-help">
                <span class="hm-faq-help-ic" aria-hidden="true"><i class="bi bi-headset"></i></span>
                <div>
                    <h3>Still have questions?</h3>
                    <p>Call or write to us and we will get back to you.</p>
                </div>
                <x-home.btn :href="'tel:' . $phone">Call {{ $phoneLabel }}</x-home.btn>
                <a class="hm-link" href="mailto:{{ $email }}"><i class="bi bi-envelope" aria-hidden="true"></i> {{ $email }}</a>
            </div>
        </div>

        <div class="sp-faq">
            @foreach ($faqs as [$q, $a])
                <details name="hmFaq" @if ($loop->first) open @endif>
                    <summary><span>{{ $q }}</span><i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <p>{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
