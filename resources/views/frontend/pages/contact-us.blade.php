@extends('frontend.master')

@section('content')
<article class="contact-us-page">
    <section class="about-us-banner mb-5 pb-5">
        <div class="container-xl">
            <div class="row justify-center">
                <div class="col-md-12 px-xl-0">
                    <div class="about-us-img">
                        <div class="contact-banner-placeholder">
                            <div class="banner-content">
                                <i class="fas fa-envelope"></i>
                                <h3>Contact Us</h3>
                                <p>Get in touch with our team</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-us-wrapper mb-5 pb-5">
        <div class="container-xxl">
            <div class="row justify-center">
                <div class="col-md-12">
                    <div class="wrapper-contact">
                        <div class="contact-info" style="background-image: url('../../frontend/assets/images/about/bg-contact.png');">
                            <div class="titles">
                                <h2>Reach Us <span>With Your Queries,</span> </h2>
                                <h3>Let Us Know How We Can Help You</h3>
                            </div>
                            <ul class="contact-list">
                                <li>
                                    <i class="fas fa-phone"></i>
                                    <span>07482720335</span>

                                </li>
                                <li>
                                    <i class="fas fa-envelope"></i>
                                    <span>info@elitepross.com</span>
                                </li>
                                <li>
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>102-105 Lichfield Street, Tamworth, Staffordshire, B79 7QB</span>
                                </li>
                            </ul>
                            <div class="social-info">
                                <h2>Join Social Media</h2>
                                <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>

                                </ul>
                            </div>
                        </div>
                        <div class="contact-us-content">

                            <form class="contact-form w-100 w-md-75 w-lg-50 mx-auto">

                                <!-- Name row -->
                                <div class="row gx-md-5 gy-4">
                                    <div class="col-lg-6">
                                        <label class="form-label">First&nbsp;Name</label>
                                        <input type="text" class="form-control" placeholder="" />
                                    </div>

                                    <div class="col-lg-6">
                                        <label class="form-label">Last&nbsp;Name</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="Doe"
                                            value="Doe" />
                                    </div>
                                </div>


                                <div class="row gx-md-5 gy-4 mt-1">
                                    <div class="col-lg-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" placeholder="" />
                                    </div>

                                    <div class="col-lg-6">
                                        <label class="form-label">Phone&nbsp;Number</label>

                                        <div class="input-group phone-group">
                                            <!-- Country code selector  -->
                                            <select class="form-select flex-shrink-0 country-dd" name="dial_code">
                                                <option value="+1" selected>🇺🇸 +1</option>
                                                <option value="+44">🇬🇧 +44</option>
                                                <option value="+61">🇦🇺 +61</option>
                                                <option value="+91">🇮🇳 +91</option>
                                                <option value="+880">🇧🇩 +880</option>
                                                <!-- add as many as you need -->
                                            </select>

                                            <!-- Local number -->
                                            <input
                                                type="tel"
                                                class="form-control"
                                                name="phone"
                                                placeholder="012 3456 789" />
                                        </div>
                                    </div>

                                </div>


                                <div class="mt-5">
                                    <p class="fw-bold mb-3">Select&nbsp;Subject?</p>

                                    <div class="d-flex gap-4">
                                        <div class="form-check d-flex align-items-center ps-0">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="subject"
                                                id="general"
                                                checked />
                                            <label class="form-check-label ms-2" for="general">
                                                General&nbsp;Inquiry
                                            </label>
                                        </div>

                                        <div class="form-check d-flex align-items-center ">
                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="subject"
                                                id="quote" />
                                            <label class="form-check-label ms-2" for="quote">
                                                Get&nbsp;A&nbsp;Quote
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Message -->
                                <div class="mt-5">
                                    <label class="form-label visually-hidden">Message</label>
                                    <textarea
                                        class="form-control"
                                        rows="3"
                                        placeholder="Write your message.."></textarea>
                                </div>

                                <!-- CTA -->
                                <div class="mt-5">
                                    <button type="submit" class="btn btn-submit">
                                        Send&nbsp;Message
                                    </button>
                                </div>
                            </form>
                            <div class="rocket-img text-end">
                                <div class="contact-decoration">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
    </section>
</article>
@endsection
