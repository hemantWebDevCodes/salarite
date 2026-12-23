{{-- EMPLOYER FAQ only: own questions, same design as the candidate FAQ. Row = [question, answer] --}}
@php
    // [question, answer]
    $faqs = [
        ['Is Virtual HR a software or AI tool?',
         'No. Virtual HR is a real human professional who works remotely for you, handling your HR operations.'],
        ['Can I use Recruitment services without Virtual HR?',
         'Yes. All services are available independently. Virtual HR is an added advantage for those who want dedicated HR support.'],
        ['Can I scale the hours of my Virtual HR?',
         'Absolutely. Choose from 20, 40 or 60 hours per month — and scale up or down anytime.'],
        ['How can I register with your platform?',
         'You can register in three ways: (1) Share your official email ID for verification. (2) If you do not have an official website, submit your company KYC details, including GST Certificate, Certificate of Incorporation, PAN, TAN and Udyog Aadhaar. (3) If you have neither a website nor GST, submit documents such as Certificate of Incorporation, PAN, TAN and Udyog Aadhaar.'],
        ['How can I learn about all the services you offer?',
         'As soon as you’re registered, you will be directly connected to a Relationship Manager (RM) who will guide you throughout.'],
        ['How can I connect with the assigned RM at my convenient time?',
         'Your RM will be available from 10:00 a.m. to 6:30 p.m. from Monday to Saturday via Call, WhatsApp and Email. You can also send queries by WhatsApp or email at any time.'],
        ['Can I manage my job postings and access applicants’ details?',
         'Yes, you can manage your job postings and access applicants’ details through our platform.'],
        ['What services do you provide?',
         'We take care of all your recruitment needs with Talent Acquisition, Job Posting, Campus Recruitment, Intern Hiring and Training Needs.'],
    ];
    $phone = '+918905987208'; $phoneLabel = '+91 8905987208'; $email = 'contact@salarite.com';   // same as the footer / contact chat
@endphp
<section class="hm-section hm-faq" aria-labelledby="ehFaqTitle">
    <div class="hm-wrap hm-faq-grid">
        <div class="hm-faq-side">
            <header class="hm-head hm-head--side">
                <p class="hm-badge"><span><i class="bi bi-question-circle-fill" aria-hidden="true"></i> FAQs</span></p>
                <h2 class="hm-title" id="ehFaqTitle">Frequently Asked <em>Questions</em></h2>
                <p class="hm-sub">Answers about Virtual HR, registration and hiring with Salarite. If you have more questions, feel free to reach out to us.</p>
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
                <details name="ehFaq" @if ($loop->first) open @endif>
                    <summary><span>{{ $q }}</span><i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <p>{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
