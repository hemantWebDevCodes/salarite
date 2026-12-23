{{-- Employer testimonials: reuses the home testimonials slider. Row = [name, role + company, story, city, industry, photo] --}}
@php
    $stories = [
        ['Smriti Vyas', 'Owner, RK Vyas Industryz Private Limited',
         'We’ve been using Salarite’s Virtual HR services for a few months, and the experience has been excellent. The HR experts are knowledgeable, responsive, and truly understand the challenges MSMEs face. They’ve helped us streamline our processes and focus more on business growth instead of daily HR hassles.',
         null, null, null],
        ['Vaibhav Dhawan', 'MD, Taurus Spice Mills',
         'Salarite’s Virtual HR service has been a huge support for our organization. Their team handles everything from employee onboarding to daily HR coordination with complete professionalism. It has saved us both time and cost while keeping our HR operations organized and compliant. Highly satisfied with their service!',
         null, null, 'images/home/partner-taurus.png'],
        ['Umesh Johari', 'Owner, The Money Express',
         'As the owner of The Money Express, I’m impressed with Salarite\'s hiring ecosystem. We needed top-notch Telecallers and Relationship Managers, and Salarite delivered beyond our expectations. Their intuitive platform and exceptional candidate pool stood out. We\'ve seen significant improvement in the quality of our hires and overall team performance. Salarite has become an indispensable part of our growth strategy.',
         null, null, null],
        ['Rolika Singh', 'Director, Arena Animation – Jaipur',
         'Salarite revolutionized our hiring at Arena Animation, saving us time in finding Admin, HR, and Educational Consultant roles. The candidate quality was exceptional, and we filled positions faster than ever. Their user-friendly platform and responsive support made the process smooth. Salarite is our go-to solution for building strong teams quickly.',
         null, null, null],
    ];
@endphp

<x-home.testimonials class="eh-ts" :stories="$stories" badge="Testimonials"
    title="What Our <em>Employers</em> Say" sub="Feedback from businesses that work with Salarite." />
