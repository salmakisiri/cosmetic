@extends("layouts.app")

@section("content")
        <!--Page Header Start-->
        <section class="page-header">
            <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/home7.webp') }});">
            </div>
            <div class="container">
                <div class="page-header__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <!-- Changed index.html to route('home') -->
                        <li><a href="#">Home</a></li>
                        <li><span>/</span></li>
                        <li>Contact</li>
                    </ul>
                    <h2>Contact</h2>
                </div>
            </div>
        </section>
        <!--Page Header End-->

        <!--Spa Center Three Start-->
        <section class="spa-center-three">
            <div class="container">
                <div class="section-title text-center">
                    <span class="section-title__tagline">Locations</span>
                    <h2 class="section-title__title">Our  Salon & Spa Centers</h2>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="spa-center-three__single">
                            <h3 class="spa-center-three__title">Dar es salaam</h3>
                            <p class="spa-center-three__text">Sinza mugabe
                                <br> Mon - Fri: 9:00 to 19:00</p>
                            <div class="spa-center-three__contact">
                                <a href="mailto:needhelp@company.com">salmakisiri3@gmail.com</a>
                                <a href="tel:8889990000">0743474432</a>
                            </div>
                        </div>
                    </div>
                  <!-- <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="spa-center-three__single">
                            <h3 class="spa-center-three__title">Boston</h3>
                            <p class="spa-center-three__text">22 Texas West Hills
                                <br> Mon - Fri: 9:00 to 19:00</p>
                            <div class="spa-center-three__contact">
                                <a href="mailto:needhelp@company.com">needhelp@company.com</a>
                                <a href="tel:8889990000">888 999 0000</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="spa-center-three__single">
                            <h3 class="spa-center-three__title">New York</h3>
                            <p class="spa-center-three__text">22 Texas West Hills
                                <br> Mon - Fri: 9:00 to 19:00</p>
                            <div class="spa-center-three__contact">
                                <a href="mailto:needhelp@company.com">needhelp@company.com</a>
                                <a href="tel:8889990000">888 999 0000</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="spa-center-three__single">
                            <h3 class="spa-center-three__title">Baltomore</h3>
                            <p class="spa-center-three__text">22 Texas West Hills
                                <br> Mon - Fri: 9:00 to 19:00</p>
                            <div class="spa-center-three__contact">
                                <a href="mailto:needhelp@company.com">needhelp@company.com</a>
                                <a href="tel:8889990000">888 999 0000</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Spa Center Three End-->

        <!--Contact Page Start-->
        <section class="contact-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 col-lg-5">
                        <div class="contact-page__left">
                            <div class="section-title text-left">
                                <span class="section-title__tagline">Contact us</span>
                                <h2 class="section-title__title">Send a Message</h2>
                            </div>
                            <p class="contact-page__text">Interested in our Salon & spa services? We want your <br> spa
                                experience to
                                be a memorable one.</p>
                            <div class="contact-page__social">
                                <a href="#"><i class="fab fa-facebook"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-7">
                        <div class="contact-page__right">
                            <div class="contact-page__content">
                                <!-- Changed action to a Laravel route. You need to create this route in web.php -->
                                <form action="#" method="POST" class="contact-page__form contact-form-validated" novalidate="novalidate">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="contact-page__form-input-box">
                                                <input type="text" placeholder="Full Name" name="name">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="contact-page__form-input-box">
                                                <input type="email" placeholder="Email Address" name="email">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="contact-page__form-input-box">
                                                <input type="text" placeholder="Phone" name="Phone">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="contact-page__form-input-box">
                                                <input type="text" placeholder="Subject" name="Subject">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="contact-page__form-input-box text-message-box">
                                            <textarea name="message" placeholder="Write a Message"></textarea>
                                        </div>
                                        <div class="contact-page__btn-box">
                                            <button type="submit" class="thm-btn contact-page__btn">Send a
                                                message</button>
                                        </div>
                                    </div>
                                </form>
                                <div class="result"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Contact Page End-->

        Google Map Start-->
       <section class="contact-page__google-map">
            <iframe

                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.84065485242!2d39.2188659736678!3d-6.78923616639487!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4eb9faf2474f%3A0x85f80f6ab39a4bd!2sMugabe%20Bus%20Stop!5e0!3m2!1ssw!2stz!4v1769674604433!5m2!1ssw!2stz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                class="contact-page__google-map-one" allowfullscreen></iframe>

        </section>
        <!--Google Map End-->


@endsection
