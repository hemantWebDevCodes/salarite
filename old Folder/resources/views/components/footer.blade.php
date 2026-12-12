{{--
    Site footer (candidate + employer, ek hi component).
    Optional: footerClass, footerMessage  (employer layout dono pass karta hai)
--}}
@php
    $link = fn (string $name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $categories = [
        ['label' => 'Search Jobs',                'href' => $link('jobs.index')],
        ['label' => 'Career Counseling',          'href' => '#'],
        ['label' => 'Job Posting',                'href' => $link('employer.jobs.create')],
        ['label' => 'Internship',                 'href' => '#'],
        ['label' => 'Customized Hiring Solutions','href' => '#'],
    ];

    $socials = [
        ['label' => 'Facebook',  'icon' => 'bi-facebook',  'href' => '#'],
        ['label' => 'X',         'icon' => 'bi-twitter-x', 'href' => '#'],
        ['label' => 'LinkedIn',  'icon' => 'bi-linkedin',  'href' => '#'],
        ['label' => 'YouTube',   'icon' => 'bi-youtube',   'href' => '#'],
        ['label' => 'Instagram', 'icon' => 'bi-instagram', 'href' => '#'],
    ];

    $legal = [
        ['label' => 'Privacy Policy',       'href' => '#'],
        ['label' => 'Terms & Conditions',   'href' => '#'],
        ['label' => 'Sitemap',              'href' => '#'],
    ];

    // Newsletter form ka status (kaunse form se submit hua, wahi message dikhega)
    $nlSource  = session('newsletter_source') ?? old('source');
    $nlStatus  = session('newsletter_status');
    $nlError   = $errors->newsletter->first('email');
@endphp

<div class="ft-root {{ $footerClass ?? '' }}">

    {{-- ===== Newsletter band ===== --}}
    <section class="ft-news" aria-labelledby="ftNewsTitle">
        <div class="ft-news-card">
            <div class="ft-news-art" aria-hidden="true">
                <svg viewBox="0 0 150 90" width="150" height="90" focusable="false">
                    <path class="ft-trail" d="M6 78c-8-14 0-30 12-30 11 0 12 16 3 22-5 4-1 9 7 8 16-2 33-10 46-22" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="3 4"/>
                    <path d="M138 8 64 38l22 8z" fill="#8f82da"/>
                    <path d="M138 8 86 46l6 24 14-18z" fill="#554994"/>
                    <path d="M138 8 106 52l-14 18z" fill="#3f3680"/>
                </svg>
            </div>

            <div class="ft-news-text">
                <h2 id="ftNewsTitle">Stay Updated with Salarite</h2>
                <p>Get the latest job alerts and career tips directly in your inbox.</p>
            </div>

            <form class="ft-form ft-form-band" method="POST" action="{{ route('newsletter.subscribe') }}#ftNewsTitle" novalidate data-newsletter>
                @csrf
                <input type="hidden" name="source" value="band">
                <input type="text" name="website" class="ft-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

                <div class="ft-form-row">
                    <label class="ft-field" for="ftNewsEmailBand">
                        <span class="visually-hidden">Email address</span>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input type="email" id="ftNewsEmailBand" name="email" inputmode="email" autocomplete="email"
                               placeholder="Enter your email address" required maxlength="190"
                               value="{{ $nlSource === 'band' ? old('email') : '' }}"
                               aria-invalid="{{ $nlSource === 'band' && $nlError ? 'true' : 'false' }}"
                               aria-describedby="ftNewsMsgBand">
                    </label>
                    <button type="submit" class="ft-btn ft-btn-primary">
                        <span>Subscribe</span><i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <p class="ft-msg {{ $nlSource === 'band' && $nlError ? 'is-error' : '' }} {{ $nlSource === 'band' && $nlStatus ? 'is-ok' : '' }}"
                   id="ftNewsMsgBand" role="status" aria-live="polite">
                    @if ($nlSource === 'band') {{ $nlError ?: $nlStatus }} @endif
                </p>
            </form>
        </div>
    </section>

    {{-- ===== Main footer ===== --}}
    <footer class="site-footer" id="site-footer">
        <div class="ft-inner">
            <div class="ft-cols">

                <div class="ft-col ft-brand-col">
                    <a class="ft-logo ft-logo-image" href="{{ url('/') }}" aria-label="Salarite home">
                        <img src="{{ asset('images/logo.png') }}" alt="Salarite">
                    </a>
                    <p class="ft-about">Empowering both job seekers and employers with tailored solutions for an enhanced and efficient hiring experience. Connect with us today!</p>

                    <ul class="ft-social" aria-label="Salarite on social media">
                        @foreach ($socials as $s)
                            <li>
                                <a href="{{ $s['href'] }}" aria-label="{{ $s['label'] }}" @if ($s['href'] !== '#') target="_blank" rel="noopener noreferrer" @endif>
                                    <i class="bi {{ $s['icon'] }}" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <nav class="ft-col" aria-labelledby="ftCatTitle">
                    <h3 class="ft-title" id="ftCatTitle"><i class="bi bi-grid-fill" aria-hidden="true"></i>Categories</h3>
                    <ul class="ft-links">
                        @foreach ($categories as $c)
                            <li><a href="{{ $c['href'] }}"><i class="bi bi-chevron-right" aria-hidden="true"></i><span>{{ $c['label'] }}</span></a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="ft-col" aria-labelledby="ftContactTitle" role="group">
                    <h3 class="ft-title" id="ftContactTitle"><i class="bi bi-telephone-fill" aria-hidden="true"></i>Contact</h3>
                    <ul class="ft-contact">
                        <li>
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                            <div>
                                <strong>Call us:</strong> <a href="tel:+919602015718">+91 9602015718</a>
                                <small>(Monday to Saturday, 10:00 AM to 6:30 PM)</small>
                            </div>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                            <div>
                                <strong>Email:</strong>
                                <a href="mailto:contact@salarite.com">contact@salarite.com</a>
                            </div>
                        </li>
                        <li>
                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                            <address>
                                <strong>Address:</strong> Arcade Mall, 501, Plot No. K-12, Malviya Marg, opposite Airtel, Sunny House, C Scheme, Jaipur, Rajasthan 302001
                            </address>
                        </li>
                    </ul>
                </div>

                <div class="ft-col ft-sub-col">
                    <h3 class="ft-title ft-title-plane"><i class="bi bi-send-fill" aria-hidden="true"></i><span>Sign Up for Latest Updates</span></h3>

                    <form class="ft-form ft-form-foot" method="POST" action="{{ route('newsletter.subscribe') }}#ftNewsMsgFoot" novalidate data-newsletter>
                        @csrf
                        <input type="hidden" name="source" value="footer">
                        <input type="text" name="website" class="ft-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <label class="ft-field" for="ftNewsEmailFoot">
                            <span class="visually-hidden">Email address</span>
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input type="email" id="ftNewsEmailFoot" name="email" inputmode="email" autocomplete="email"
                                   placeholder="Enter your email address" required maxlength="190"
                                   value="{{ $nlSource === 'footer' ? old('email') : '' }}"
                                   aria-invalid="{{ $nlSource === 'footer' && $nlError ? 'true' : 'false' }}"
                                   aria-describedby="ftNewsMsgFoot">
                        </label>
                        <button type="submit" class="ft-btn ft-btn-accent">
                            <span>Subscribe</span><i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                        <p class="ft-msg {{ $nlSource === 'footer' && $nlError ? 'is-error' : '' }} {{ $nlSource === 'footer' && $nlStatus ? 'is-ok' : '' }}"
                           id="ftNewsMsgFoot" role="status" aria-live="polite">
                            @if ($nlSource === 'footer') {{ $nlError ?: $nlStatus }} @endif
                        </p>
                    </form>
                </div>
            </div>

            <div class="ft-bottom">
                <p class="ft-copy">&copy; {{ date('Y') }} <a href="{{ url('/') }}">Salarite</a>. All rights reserved.</p>
                <ul class="ft-legal">
                    @foreach ($legal as $l)
                        <li><a href="{{ $l['href'] }}">{{ $l['label'] }}</a></li>
                    @endforeach
                </ul>
                <button type="button" class="ft-top" data-back-to-top aria-label="Back to top" hidden>
                    <i class="bi bi-arrow-up" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </footer>
</div>
