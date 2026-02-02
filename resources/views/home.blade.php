@extends("layouts.app")
 <!--Main Slider Start-->
 @section("content")
        <section class="main-slider">
            <div class="swiper-container thm-swiper__slider" data-swiper-options='{"slidesPerView": 1, "loop": true,
        "effect": "fade",
        "pagination": {
        "el": "#main-slider-pagination",
        "type": "bullets",
        "clickable": true
        },
        "navigation": {
        "nextEl": "#main-slider__swiper-button-next",
        "prevEl": "#main-slider__swiper-button-prev"
        },
        "autoplay": {
        "delay": 5000
        }}'>
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="image-layer"
                            style="background-image: url('{{ asset('assets/images/backgrounds/main-slider-1-1.jpg') }}');"></div>
                        <!-- /.image-layer -->

                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider__content">
                                        <div class="main-slider__icon">
                                            <img src="{{ asset('assets/images/icon/main-slider-icon-1.png') }}" alt="">
                                        </div>
                                        <p class="main-slider__sub-title">ideal place to unwind</p>
                                        <h2 class="main-slider__title">Spa Beauty</h2>
                                        <div class="main-slider__btn-box">
                                            <a href="services.html" class="thm-btn main-slider__btn">Discover more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="image-layer"
                            style="background-image: url('{{ asset('assets/images/backgrounds/main-slider-1-2.jpg') }}');"></div>
                        <!-- /.image-layer -->

                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider__content">
                                        <div class="main-slider__icon">
                                            <img src="{{ asset('assets/images/icon/main-slider-icon-1.png') }}" alt="">
                                        </div>
                                        <p class="main-slider__sub-title">ideal place to unwind</p>
                                        <h2 class="main-slider__title">Spa Beauty</h2>
                                        <div class="main-slider__btn-box">
                                            <a href="services.html" class="thm-btn main-slider__btn">Discover more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="image-layer"
                            style="background-image: url('{{ asset('assets/images/backgrounds/main-slider-1-3.jpg') }}');"></div>
                        <!-- /.image-layer -->

                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider__content">
                                        <div class="main-slider__icon">
                                            <img src="{{ asset('assets/images/icon/main-slider-icon-1.png') }}" alt="">
                                        </div>
                                        <p class="main-slider__sub-title">ideal place to unwind</p>
                                        <h2 class="main-slider__title">Spa Beauty</h2>
                                        <div class="main-slider__btn-box">
                                            <a href="services.html" class="thm-btn main-slider__btn">Discover more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="swiper-pagination" id="main-slider-pagination"></div>
                <!-- If we need navigation buttons -->


            </div>
        </section>
        <!--Main Slider End-->

        <!--Welcome One Start-->
        <section class="welcome-one">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="welcome-one__left">
                            <div class="welcome-one__img-box wow slideInLeft" data-wow-delay="100ms"
                                data-wow-duration="2500ms">
                                <div class="welcome-one__img">
                                    <img src="{{ asset('assets/images/resources/welcome-one-img-1.jpg') }}" alt="">
                                    <div class="welcome-one__shape-1 float-bob-y">
                                        <img src="{{ asset('assets/images/shapes/welcome-one-shape-1.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="welcome-one__right">
                            <div class="section-title text-left">
                                <span class="section-title__tagline">Get to know us</span>
                                <h2 class="section-title__title">Welcome to the
                                    <br>  Sally Beauty & Spa Center</h2>
                            </div>
                            <p class="welcome-one__text">There are many variations of passages of Lorem Ipsum available,
                                but the majority have suffered alteration simply free text in some form, by injected
                                humour.</p>
                            <ul class="welcome-one__points list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="icon-special"></span>
                                    </div>
                                    <div class="text">
                                        <h3>Special Offers</h3>
                                        <p>Duo ea homero sense
                                            fugit quando</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-gift"></span>
                                    </div>
                                    <div class="text">
                                        <h3>Special Offers</h3>
                                        <p>Duo ea homero sense
                                            fugit quando</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="welcome-one__btn-box">
                                <a href="services.html" class="welcome-one__btn thm-btn">Discover more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Welcome One End-->

        <!--Services One Start-->
        <section class="services-one">
            <div class="container">
                <div class="section-title text-center">
                    <span class="section-title__tagline">Our services</span>
                    <h2 class="section-title__title">What We’re Offering</h2>
                </div>
                <div class="row">
                    <!--Services One Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                        <div class="services-one__single">
                            <div class="services-one__single-inner">
                                <div class="services-one__shape-1">
                                    <img src="{{ asset('assets/images/shapes/services-one-shape-1.png') }}" alt="">
                                </div>
                                <div class="services-one__shape-2">
                                    <img src="{{ asset('assets/images/shapes/services-one-shape-2.png') }}" alt="">
                                </div>
                                <div class="services-one__img-box">
                                    <div class="services-one__img">
                                        <img src="{{ asset('assets/images/services/services-1-1.jpg') }}" alt="">
                                    </div>
                                    <div class="services-one__icon">
                                        <span class="icon-facial-mask"></span>
                                    </div>
                                </div>
                                <h3 class="services-one__title"><a href="spa-facials.html">Facial Care</a></h3>
                                <p class="services-one__text">I was impresed by the moling services, not lorem ipsum is
                                    simply free text.</p>
                                <div class="services-one__btn-box">
                                    <a href="spa-facials.html" class="services-one__btn">Book now<i
                                            class="icon-right-arrow"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Services One Single End-->
                    <!--Services One Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                        <div class="services-one__single">
                            <div class="services-one__single-inner">
                                <div class="services-one__shape-1">
                                    <img src="{{ asset('assets/images/shapes/services-one-shape-1.png') }}" alt="">
                                </div>
                                <div class="services-one__shape-2">
                                    <img src="{{ asset('assets/images/shapes/services-one-shape-2.png') }}" alt="">
                                </div>
                                <div class="services-one__img-box">
                                    <div class="services-one__img">
                                        <img src="{{ asset('assets/images/services/services-1-2.jpg') }}" alt="">
                                    </div>
                                    <div class="services-one__icon">
                                        <span class="icon-massage"></span>
                                    </div>
                                </div>
                                <h3 class="services-one__title"><a href="massages.html">Massages</a></h3>
                                <p class="services-one__text">I was impresed by the moling services, not lorem ipsum is
                                    simply free text.</p>
                                <div class="services-one__btn-box">
                                    <a href="massages.html" class="services-one__btn">Book now<i
                                            class="icon-right-arrow"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Services One Single End-->
                    <!--Services One Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                        <div class="services-one__single">
                            <div class="services-one__single-inner">
                                <div class="services-one__shape-1">
                                    <img src="{{ asset('assets/images/shapes/services-one-shape-1.png') }}" alt="">
                                </div>
                                <div class="services-one__shape-2">
                                    <img src="{{ asset('assets/images/shapes/services-one-shape-2.png') }}" alt="">
                                </div>
                                <div class="services-one__img-box">
                                    <div class="services-one__img">
                                        <img src="{{ asset('assets/images/services/services-1-3.jpg') }}" alt="">
                                    </div>
                                    <div class="services-one__icon">
                                        <span class="icon-lotus"></span>
                                    </div>
                                </div>
                                <h3 class="services-one__title"><a href="hydro-therapy.html">Hydro Therapy</a></h3>
                                <p class="services-one__text">I was impresed by the moling services, not lorem ipsum is
                                    simply free text.</p>
                                <div class="services-one__btn-box">
                                    <a href="hydro-therapy.html" class="services-one__btn">Book now<i
                                            class="icon-right-arrow"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Services One Single End-->
                </div>
            </div>
        </section>
        <!--Services One End-->

        <!--Video One Start-->
        <section class="video-one">
            <div class="video-one__bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
                style="background-image: url('{{ asset('assets/images/backgrounds/video-one-bg.jpg') }}');"></div>
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="video-one__left">
                            <div class="section-title text-left">
                                <span class="section-title__tagline">What else we do</span>
                                <h2 class="section-title__title">Get An Incredible Spa
                                    Experience with Mellis
                                    Spa Center</h2>
                            </div>
                            <div class="video-one__video-link">
                                <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                    <div class="video-one__video-icon">
                                        <span class="fa fa-play"></span>
                                        <i class="ripple"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="video-one__right">
                            <ul class="video-one__points list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Aroma Therapy</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Sauna Relax</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Geothermal Spa</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Body Massage</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Body Wrap</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Hand & Feet</p>
                                </li>
                            </ul>
                            <ul class="video-one__points video-one__points-2 list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Face Masks</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Hydro Therapy</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Hot Stone</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Spring Water</p>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <p class="text">Manicure</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Video One End-->

        <!--Counter One Start-->
        <section class="counter-one">
            <div class="counter-one__bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
                style="background-image: url('{{ asset('assets/images/backgrounds/counter-one-bg.jpg') }}');">
            </div>
            <div class="container">
                <div class="row">
                    <!--Counter One Single Start-->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="counter-one__single">
                            <div class="counter-one__icon">
                                <span class="icon-massage-1"></span>
                            </div>
                            <div class="counter-one__content-box">
                                <div class="counter-one__count-box">
                                    <h3 class="odometer" data-count="23">00</h3>
                                </div>
                                <p class="counter-one__text">Years Experience</p>
                            </div>
                        </div>
                    </div>
                    <!--Counter One Single End-->
                    <!--Counter One Single Start-->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="counter-one__single counter-one__single-2">
                            <div class="counter-one__icon">
                                <span class="icon-lotus-1"></span>
                            </div>
                            <div class="counter-one__content-box">
                                <div class="counter-one__count-box">
                                    <h3 class="odometer" data-count="860">00</h3>
                                </div>
                                <p class="counter-one__text">Wellness & Spa</p>
                            </div>
                        </div>
                    </div>
                    <!--Counter One Single End-->
                    <!--Counter One Single Start-->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="counter-one__single counter-one__single-3">
                            <div class="counter-one__icon">
                                <span class="icon-herbal"></span>
                            </div>
                            <div class="counter-one__content-box">
                                <div class="counter-one__count-box">
                                    <h3 class="odometer" data-count="30">00</h3>
                                </div>
                                <p class="counter-one__text">Herbal Treatment</p>
                            </div>
                        </div>
                    </div>
                    <!--Counter One Single End-->
                    <!--Counter One Single Start-->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="counter-one__single counter-one__single-4">
                            <div class="counter-one__icon">
                                <span class="icon-customer-service"></span>
                            </div>
                            <div class="counter-one__content-box">
                                <div class="counter-one__count-box">
                                    <h3 class="odometer" data-count="980">00</h3>
                                </div>
                                <p class="counter-one__text">Happy Clients</p>
                            </div>
                        </div>
                    </div>
                    <!--Counter One Single End-->
                </div>
            </div>
        </section>
        <!--Counter One End-->

        <!--Process One Start-->
        <section class="process-one">
            <div class="container">
                <div class="process-one__inner">
                    <div class="process-one__shape-1"></div>
                    <div class="section-title text-center">
                        <span class="section-title__tagline">3 easy steps</span>
                        <h2 class="section-title__title">How It Works?</h2>
                    </div>
                    <div class="row">
                        <!--Process One Single Start-->
                        <div class="col-xl-4 col-lg-4">
                            <div class="process-one__single">
                                <div class="process-one__img-box">
                                    <div class="process-one__img">
                                        <img src="{{ asset('assets/images/resources/process-1-1.jpg') }}" alt="">
                                    </div>
                                    <div class="process-one__count"></div>
                                </div>
                                <h3 class="process-one__title"><a href="services.html">Meeting</a></h3>
                                <p class="process-one__text">Lorem ipsum dolor sit amet, consectetur notted adipisicing
                                    elit
                                    sed do eiusmod.</p>
                            </div>
                        </div>
                        <!--Process One Single End-->
                        <!--Process One Single Start-->
                        <div class="col-xl-4 col-lg-4">
                            <div class="process-one__single">
                                <div class="process-one__img-box">
                                    <div class="process-one__img">
                                        <img src="{{ asset('assets/images/resources/process-1-2.jpg') }}" alt="">
                                    </div>
                                    <div class="process-one__count"></div>
                                </div>
                                <h3 class="process-one__title"><a href="services.html">Treatment</a></h3>
                                <p class="process-one__text">Lorem ipsum dolor sit amet, consectetur notted adipisicing
                                    elit
                                    sed do eiusmod.</p>
                            </div>
                        </div>
                        <!--Process One Single End-->
                        <!--Process One Single Start-->
                        <div class="col-xl-4 col-lg-4">
                            <div class="process-one__single">
                                <div class="process-one__img-box">
                                    <div class="process-one__img">
                                        <img src="{{ asset('assets/images/resources/process-1-3.jpg') }}" alt="">
                                    </div>
                                    <div class="process-one__count"></div>
                                </div>
                                <h3 class="process-one__title"><a href="services.html">Finalizing</a></h3>
                                <p class="process-one__text">Lorem ipsum dolor sit amet, consectetur notted adipisicing
                                    elit
                                    sed do eiusmod.</p>
                            </div>
                        </div>
                        <!--Process One Single End-->
                    </div>
                </div>
            </div>
        </section>
        <!--Process One End-->

        <!--Testimonial One Start-->
        <section class="testimonial-one">
            <div class="testimonial-one__bg-box">
                <div class="testimonial-one__bg"
                    style="background-image: url('{{ asset('assets/images/backgrounds/testimonial-one-bg.jpg') }}');"></div>
            </div>
            <div class="container">
                <div class="testimonial-one__top">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="testimonial-one__left">
                                <div class="section-title text-left">
                                    <span class="section-title__tagline">Customer Reviews</span>
                                    <h2 class="section-title__title">What They’re Talking
                                        About Center</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="testimonial-one__right">
                                <p class="testimonial-one__text">There are many variations of passages of available but
                                    the
                                    majority have suffered in form, by injected words which don't look. There are many
                                    variations of passages.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-one__bottom">
                    <div class="testimonial-one__carousel thm-owl__carousel owl-theme owl-carousel" data-owl-options='{
                        "items": 1,
                        "margin": 30,
                        "smartSpeed": 700,
                        "loop":true,
                        "autoplay": 6000,
                        "nav":false,
                        "dots":false,
                        "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
                        "responsive":{
                            "0":{
                                "items":1
                            },
                            "768":{
                                "items":2
                            },
                            "992":{
                                "items": 2
                            },
                            "1200":{
                                "items": 3
                            }
                        }
                    }'>
                        <!--Testimonial One Single Start-->
                        <div class="item">
                            <div class="testimonial-one__single">
                                <div class="testimonial-one__icon-quote">
                                    <img src="{{ asset('assets/images/icon/icon-quote.png') }}" alt="">
                                </div>
                                <div class="testimonial-one__single-inner">
                                    <div class="testimonial-one__rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <p class="testimonial-one__text-2">I was very impresed by the avivon service, lorem
                                        ipsum is simply free text used by copytyping.</p>
                                    <div class="testimonial-one__client-info">
                                        <div class="testimonial-one__client-img">
                                            <img src="{{ asset('assets/images/testimonial/testimonial-1-1.jpg') }}" alt="">
                                        </div>
                                        <div class="testimonial-one__content">
                                            <h3 class="testimonial-one__client-name">Edna Marxten</h3>
                                            <p class="testimonial-one__client-sub-title">Customer</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial One Single End-->
                        <!--Testimonial One Single Start-->
                        <div class="item">
                            <div class="testimonial-one__single">
                                <div class="testimonial-one__icon-quote">
                                    <img src="{{ asset('assets/images/icon/icon-quote.png') }}" alt="">
                                </div>
                                <div class="testimonial-one__single-inner">
                                    <div class="testimonial-one__rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <p class="testimonial-one__text-2">I was very impresed by the avivon service, lorem
                                        ipsum is simply free text used by copytyping.</p>
                                    <div class="testimonial-one__client-info">
                                        <div class="testimonial-one__client-img">
                                            <img src="{{ asset('assets/images/testimonial/testimonial-1-2.jpg') }}" alt="">
                                        </div>
                                        <div class="testimonial-one__content">
                                            <h3 class="testimonial-one__client-name">Mike Hardson</h3>
                                            <p class="testimonial-one__client-sub-title">Customer</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial One Single End-->
                        <!--Testimonial One Single Start-->
                        <div class="item">
                            <div class="testimonial-one__single">
                                <div class="testimonial-one__icon-quote">
                                    <img src="{{ asset('assets/images/icon/icon-quote.png') }}" alt="">
                                </div>
                                <div class="testimonial-one__single-inner">
                                    <div class="testimonial-one__rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <p class="testimonial-one__text-2">I was very impresed by the avivon service, lorem
                                        ipsum is simply free text used by copytyping.</p>
                                    <div class="testimonial-one__client-info">
                                        <div class="testimonial-one__client-img">
                                            <img src="{{ asset('assets/images/testimonial/testimonial-1-3.jpg') }}" alt="">
                                        </div>
                                        <div class="testimonial-one__content">
                                            <h3 class="testimonial-one__client-name">Jessica Brown</h3>
                                            <p class="testimonial-one__client-sub-title">Customer</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial One Single End-->
                    </div>
                </div>
            </div>
        </section>
        <!--Testimonial One End-->

        <!--Instagram Start-->
        <section class="instagram">
            <div class="container">
                <div class="instagram__title">
                    <h3>Follow mollis on Instagram</h3>
                </div>
                <div class="row">
                    <!--Instagram Single Start-->
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="instagram__single">
                            <div class="instagram__img">
                                <img src="{{ asset('assets/images/resources/instagram-1-1.jpg') }}" alt="">
                                <div class="instagram__img-icon">
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Instagram Single End-->
                    <!--Instagram Single Start-->
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="instagram__single">
                            <div class="instagram__img">
                                <img src="{{ asset('assets/images/resources/instagram-1-2.jpg') }}" alt="">
                                <div class="instagram__img-icon">
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Instagram Single End-->
                    <!--Instagram Single Start-->
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="instagram__single">
                            <div class="instagram__img">
                                <img src="{{ asset('assets/images/resources/instagram-1-3.jpg') }}" alt="">
                                <div class="instagram__img-icon">
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Instagram Single End-->
                    <!--Instagram Single Start-->
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="instagram__single">
                            <div class="instagram__img">
                                <img src="{{ asset('assets/images/resources/instagram-1-4.jpg') }}" alt="">
                                <div class="instagram__img-icon">
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Instagram Single End-->
                    <!--Instagram Single Start-->
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="instagram__single">
                            <div class="instagram__img">
                                <img src="{{ asset('assets/images/resources/instagram-1-5.jpg') }}" alt="">
                                <div class="instagram__img-icon">
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Instagram Single End-->
                    <!--Instagram Single Start-->
                    <div class="col-xl-2 col-lg-4 col-md-6">
                        <div class="instagram__single">
                            <div class="instagram__img">
                                <img src="{{ asset('assets/images/resources/instagram-1-6.jpg') }}" alt="">
                                <div class="instagram__img-icon">
                                    <a href="#"><span class="fab fa-instagram"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Instagram Single End-->
                </div>
            </div>
        </section>
        <!--Instagram End-->

        <!--Spa Center Start-->
        <section class="spa-center">
            <div class="spa-center__bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
                style="background-image: url('{{ asset('assets/images/backgrounds/spa-center-bg.jpg') }}');">
            </div>
            <div class="spa-center__inner">
                <div class="container">
                    <div class="spa-center__content text-center">
                        <div class="spa-center__img">
                            <img src="{{ asset('assets/images/resources/spa-center-img-1.png') }}" alt="">
                        </div>
                        <h3 class="spa-center__title">Our Spa Center is the
                            <br> True Splendor</h3>
                        <div class="spa-center__btn-box">
                            <a href="contact.html" class="thm-btn spa-center__btn">book now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Spa Center End-->

        <!--Google Map Start-->
        <section class="google-map">
            <div class="container">
                <div class="google-map__inner">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4562.753041141002!2d-118.80123790098536!3d34.152323469614075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80e82469c2162619%3A0xba03efb7998eef6d!2sCostco+Wholesale!5e0!3m2!1sbn!2sbd!4v1562518641290!5m2!1sbn!2sbd"
                        class="google-map__one" allowfullscreen>
                    </iframe>
                    <div class="google-map__opening-hours">
                        <h4 class="google-map__opening-hours-title">Opening <br> Hours</h4>
                        <div class="google-map__opening-hours-icon">
                            <span class="icon-time"></span>
                        </div>
                        <ul class="list-unstyled google-map__opening-hours-list">
                            <li>
                                <p>Monday</p>
                                <h5>12:00 pm - 19:00 pm</h5>
                            </li>
                            <li>
                                <p>Tuesday to Friday</p>
                                <h5>8:00 am - 19:00 pm</h5>
                            </li>
                            <li>
                                <p>Saturday</p>
                                <h5>8:00 am to 3:30 pm</h5>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--Google Map End-->

        <!--Blog One Start-->
        <section class="blog-one">
            <div class="container">
                <div class="section-title text-center">
                    <span class="section-title__tagline">Blog Posts</span>
                    <h2 class="section-title__title">Latest News & Articles</h2>
                </div>
                <div class="row">
                    <!--Blog One Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                        <div class="blog-one__single">
                            <div class="blog-one__img">
                                <img src="{{ asset('assets/images/blog/blog-1-1.jpg') }}" alt="">
                            </div>
                            <div class="blog-one__content">
                                <div class="blog-one__date">
                                    <p>28</p>
                                    <span>july</span>
                                </div>
                                <ul class="blog-one__meta list-unstyled">
                                    <li>
                                        <a href="#"><i class="far fa-user-circle"></i>Admin</a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="far fa-comments"></i>2 Comments</a>
                                    </li>
                                </ul>
                                <h3 class="blog-one__title"><a href="#">Best place of true
                                        <br> splander</a></h3>
                                <p class="blog-one__text">Lorem ipsum dolor sit amet, coned sectetur notted elit do.</p>
                                <div class="blog-one__read-more">
                                    <a href="#">Read more <span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog One Single End-->
                    <!--Blog One Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                        <div class="blog-one__single">
                            <div class="blog-one__img">
                                <img src="{{ asset('assets/images/blog/blog-1-2.jpg') }}" alt="">
                            </div>
                            <div class="blog-one__content">
                                <div class="blog-one__date">
                                    <p>28</p>
                                    <span>july</span>
                                </div>
                                <ul class="blog-one__meta list-unstyled">
                                    <li>
                                        <a href="#"><i class="far fa-user-circle"></i>Admin</a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="far fa-comments"></i>2 Comments</a>
                                    </li>
                                </ul>
                                <h3 class="blog-one__title"><a href="#">Top 6 tips for <br>
                                        choosing a day spa</a></h3>
                                <p class="blog-one__text">Lorem ipsum dolor sit amet, coned sectetur notted elit do.</p>
                                <div class="blog-one__read-more">
                                    <a href="#">Read more <span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog One Single End-->
                    <!--Blog One Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                        <div class="blog-one__single">
                            <div class="blog-one__img">
                                <img src="{{ asset('assets/images/blog/blog-1-3.jpg') }}" alt="">
                            </div>
                            <div class="blog-one__content">
                                <div class="blog-one__date">
                                    <p>28</p>
                                    <span>july</span>
                                </div>
                                <ul class="blog-one__meta list-unstyled">
                                    <li>
                                        <a href="#"><i class="far fa-user-circle"></i>Admin</a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="far fa-comments"></i>2 Comments</a>
                                    </li>
                                </ul>
                                <h3 class="blog-one__title"><a href="#">Best ocean islands <br>
                                        for winter sun</a></h3>
                                <p class="blog-one__text">Lorem ipsum dolor sit amet, coned sectetur notted elit do.</p>
                                <div class="blog-one__read-more">
                                    <a href="#">Read more <span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog One Single End-->
                </div>
            </div>
        </section>
        <!--Blog One End-->

        <!--Brand One Start-->
        <section class="brand-one">
            <div class="brand-one__shape-1 float-bob-x">
                <img src="{{ asset('assets/images/shapes/brand-one-shape-1.png') }}" alt="">
            </div>
            <div class="container">
                <div class="thm-swiper__slider swiper-container" data-swiper-options='{"spaceBetween": 100,
                "slidesPerView": 5,
                "loop": true,
                "navigation": {
                    "nextEl": "#brand-one__swiper-button-next",
                    "prevEl": "#brand-one__swiper-button-prev"
                },
                "autoplay": { "delay": 5000 },
                "breakpoints": {
                    "0": {
                        "spaceBetween": 30,
                        "slidesPerView": 2
                    },
                    "375": {
                        "spaceBetween": 30,
                        "slidesPerView": 2
                    },
                    "575": {
                        "spaceBetween": 30,
                        "slidesPerView": 3
                    },
                    "767": {
                        "spaceBetween": 50,
                        "slidesPerView": 4
                    },
                    "991": {
                        "spaceBetween": 50,
                        "slidesPerView": 5
                    },
                    "1199": {
                        "spaceBetween": 100,
                        "slidesPerView": 5
                    }
                }}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-1.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-2.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-3.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-4.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-5.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-1.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-2.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-3.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-4.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/images/brand/brand-1-5.png') }}" alt="">
                        </div><!-- /.swiper-slide -->
                    </div>
                </div>
            </div>
        </section>
        <!--Brand One End-->

@endsection

