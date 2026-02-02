@extends("layouts.app")

@section("content")

        <!--Product Start-->
        <section class="product">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3">
                        <div class="product__sidebar">
                            <div class="shop-search product__sidebar-single">
                                <!-- Updated Form Action -->
                                <form action="#">
                                    <input type="text" placeholder="Search">
                                </form>
                            </div>
                            <div class="product__price-ranger product__sidebar-single">
                               <!-- <h3 class="product__sidebar-title">Price</h3>
                                <div class="price-ranger">
                                    <div id="slider-range"></div>
                                    <div class="ranger-min-max-block">
                                        <input type="text" readonly class="min">
                                        <span>-</span>
                                        <input type="text" readonly class="max">
                                        <input type="submit" value="Filter">
                                    </div>
                                </div>
                            </div>
                            <div class="shop-category product__sidebar-single">
                                <h3 class="product__sidebar-title">Categories</h3>
                                <ul class="list-unstyled">
                                    <!-- Updated Category Links -->


                                    <li><a href="#">Face Care</a></li>
                                    <li><a href="#">Cosmetics</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9">
                        <div class="product__items">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="product__showing-result">
                                        <div class="product__showing-text-box">
                                           <!-- <p class="product__showing-text">Showing 1–9 of 12 Results</p>
                                        </div>
                                        <div class="product__showing-sort">
                                            <select class="selectpicker" aria-label="Default select example">
                                                <option selected>Sort by popular</option>
                                                <option value="1">Sort by popular-01</option>
                                                <option value="2">Sort by popular-02</option>
                                                <option value="3">Sort by popular-03</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="product__all">
                                <div class="row">
                                    <!--Product All Single Start-->
                                    <div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <!-- Updated Image Source -->
                                                <img src="{{ asset('assets/images/backgrounds/soap.jpeg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <!-- Updated Add to Cart Link -->
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <!-- Updated Product Details Link -->
                                                <h4 class="product__all-title"><a href="#">Face
                                                        soap</a></h4>
                                                <p class="product__all-price">10000Tzs</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                    <div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                              <!--  <img src="#" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Lip
                                                        Balm</a></h4>
                                                <p class="product__all-price">$35.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                   <!-- <div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                               < <img src="{{ asset('assets/images/shop/shop-product-1-3.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Facial
                                                        Cream</a></h4>
                                                <p class="product__all-price">$40.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                    <!--<div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <img src="{{ asset('assets/images/shop/shop-product-1-4.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Body
                                                        Lotion</a></h4>
                                                <p class="product__all-price">$18.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                    <!--<div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <img src="{{ asset('assets/images/shop/shop-product-1-5.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Body
                                                        Care</a></h4>
                                                <p class="product__all-price">$49.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                    <!--<div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <img src="{{ asset('assets/images/shop/shop-product-1-6.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Spa
                                                        Foundation</a></h4>
                                                <p class="product__all-price">$56.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                   <!-- <div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <img src="{{ asset('assets/images/shop/shop-product-1-7.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Snail
                                                        Repairing</a></h4>
                                                <p class="product__all-price">$96.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                   <!-- <div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <img src="{{ asset('assets/images/shop/shop-product-1-8.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a
                                                        href="#">Foundation</a></h4>
                                                <p class="product__all-price">$88.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                    <!--Product All Single Start-->
                                    <!--<div class="col-xl-4 col-lg-4 col-md-6">
                                        <div class="product__all-single">
                                            <div class="product__all-img">
                                                <img src="{{ asset('assets/images/shop/shop-product-1-9.jpg') }}" alt="">
                                                <div class="product__all-btn-box">
                                                    <a href="#" class="thm-btn product__all-btn">Add to
                                                        Cart</a>
                                                </div>
                                            </div>
                                            <div class="product__all-content">
                                                <h4 class="product__all-title"><a href="#">Milk
                                                        Cosmetics</a></h4>
                                                <p class="product__all-price">$72.00</p>
                                                <div class="product__all-review">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Product All Single End-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Product End-->

@endsection
