 <div class="page-wrapper">
        <header class="main-header">
            <div class="main-header__top">
                <div class="main-header__top-wrapper">
                    <div class="main-header__top-inner">
                        <div class="main-header__top-left">
                            <ul class="list-unstyled main-header__contact-list">
                                <li>
                                    <div class="icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="text">
                                        <p><a href="mailto:sallybeauty@gmail.com">sallybeauty@gmail.com</a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="text">
                                        <p><a href="tel:9288006930">+255 0743474432</a></p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="main-header__top-right">
                            <div class="main-header__social">
                                <a href="https://web.facebook.com/" target="_blank" class="text-blue-600 hover:text-blue-800 text-xl transition">
                                    <i class="fab fa-facebook"></i>
                                  </a>
                                </a>

    <!-- Instagram Link (Updated) -->
    <a href="https://www.instagram.com/culen_sally/" target="_blank" class="text-pink-600 hover:text-pink-800 text-xl transition">
        <i class="fab fa-instagram"></i>
    </a>
</div>
                            </div>
                            <div class="main-header__btn-box">
                                <a href="{{ url('/contact') }}" class="thm-btn main-header__btn">Book for Appointment</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="main-menu">
                <div class="main-menu__wrapper">
                    <div class="main-menu__wrapper-inner">
                        <div class="main-menu__left">
                            <div class="main-menu__logo">
                                <a href="{{ url('/') }}"><img src="{{ asset('assets/images/backgrounds/logo-removebg-preview.png') }}"  style="width: 140px !important;" ></a>
                            </div>
                        </div>
                        <div class="main-menu__main-menu-box">
                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                            <ul class="main-menu__list">
                                <li class="dropdown">
                                    <a href="{{ url('/') }}">Home </a>

                                </li>
                                <li class="dropdown">
                                    <a href="{{ url('/services') }}">Services</a>

                                </li>

                             <li class="dropdown">
                                    <a href="{{ url('/product') }}">Product</a>

                                </li>

                                 <li class="dropdown">
                                    <a href="{{ url('/gallery') }}">Gallery</a>

                                </li>

                                </li>

                                <li class="dropdown">
                                    <a href="{{ url('/contact') }}">Contact</a>


                        </div>

                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->
