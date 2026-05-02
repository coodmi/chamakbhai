<footer class="footer">
<button id="backToTop" class="btn">
<i class="fa-solid fa-arrow-up"></i>
</button>
    <div class="container custom-footer-container">
        <div class="row mb-0 mb-xl-5">
            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-3 mb-sm-5 mb-md-0">
                <div class="logo-name">
                    <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="Logo" />
                    <span>{{ $footerSections->footer_about ?? 'Elitepross' }}</span>
                </div>
                <p>{{ $footerSections->footer_content ?? 'Elitepross' }}</p>
                <div class="social-links">
                    <ul>
                        <li>
                            <a href="{{ $footerSections->facebook_url ?? '#' }}" target="_blank">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $footerSections->instagram_url ?? '#' }}" target="_blank">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $footerSections->twitter_url ?? '#' }}" target="_blank">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $footerSections->linkedin_url ?? '#' }}" target="_blank">
                                <i class="fa-brands fa-linkedin"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6">
                <h5 class="footer-section-title">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('about-us') }}">{{ $footerSections->about_us ?? 'About Us' }}</a></li>
                    <li><a href="{{ route('contact-us') }}">{{ $footerSections->contact_us ?? 'Contact Us' }}</a></li>
                    <li><a href="#">{{ $footerSections->case_studies ?? 'Case Studies' }}</a></li>
                    <li><a href="#">{{ $footerSections->quote ?? 'Get a quote' }}</a></li>
                </ul>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6">
                <h5 class="footer-section-title">Legal</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('termsCondition') }}">{{ $footerSections->terms_condition ?? 'Terms Condition' }}</a></li>
                    {{-- <li><a href="#">{{ $footerSections->cookie_policy ?? 'Cookie Policy' }}</a></li> --}}
                    <li><a href="{{ route('privacyPolicy') }}">{{ $footerSections->privacy_policy ?? 'Privacy Policy' }}</a></li>
                    <li><a href="{{ route('refundPolicy') }}">{{ $footerSections->return_policy ?? 'Refund policy' }}</a></li>
                </ul>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-3 col-sm-6 col-6">
                <h5 class="footer-section-title">Join Us</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('campus-ambassador.create') }}">Become Campus ambassador</a></li>
                    <li><a href="{{ route('instructor.create') }}">Become an Instructor</a></li>
                </ul>
            </div>
        </div>
        <div class="row mb-5 pb-5 pb-md-0 mb-md-0">
            <div class="col-md-12">
                <img src="{{ asset('frontend/assets/images/payments.webp') }}" alt="Payment Brand Images" class="img-fluid">
                <p class="text-end license mb-5 mb-md-0">Trade Licence - Moghi UP- 41/2024-2025</p>

            </div>
        </div>
    </div>
</footer>
