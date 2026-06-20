<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <title>Ecobazar | Home</title>
    <link rel="shortcut icon" href="{{ asset('frontend/images/fav.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('frontend/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/venobox.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
</head>



<body>


    <!-- =============== HEADING START ==================== -->
    <section id="heading">
        <div class="container">
            <div class="row justify-content-between">

                <div class="col-lg-5  d-flex align-items-center">
                    <span class="location"><iconify-icon icon="fluent:location-28-regular" width="20"
                            height="20"></iconify-icon></span>
                    <span class="location_text">Store Location: Lincoln- 344, Illinois, Chicago, USA</span>
                </div>

                <div class="col-lg-4 heading_right">
                    <div>
                        <select name="" id="">
                            <option value="">Bng</option>
                            <option value="">Eng</option>
                        </select>

                        <select name="" id="">
                            <option value="">BDT</option>
                            <option value="">USD</option>
                        </select>
                    </div>
                    <span class="divider"></span>
                    <div class="heading_right_secondary">
                        <a href="#">Sign In</a>
                        <span class="slash">/</span>
                        <a href="#">Sign Up</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- =============== HEADING END ==================== -->


    <!-- =============== HEADING TWO START ==================== -->
    <section id="secondary_heading" class="py-3">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="logo col-lg-3">
                    <a href="./index.html">
                        <img src="./assets/images/Logo.png" alt="logo.png">
                    </a>
                </div>
                <div class="col-lg-5">
                    <form action="" class="search_bar">
                        <span class="search_icon"><iconify-icon icon="uil:search" width="20"
                                height="21"></iconify-icon></span>
                        <input type="text" placeholder="Search">
                        <button class="search_btn">Search</button>
                    </form>
                </div>
                <div class="col-lg-3">
                    <div class="cart_parent">
                        <div class="wishlist_icon">
                            <a href="wishlist.html"><span><iconify-icon icon="bi:heart" width="35"
                                        height="33"></iconify-icon></span></a>
                            <!-- <span id="wishlistCount">0</span> -->
                        </div>
                        <div class="second_divider"></div>
                        <div class="shopping_bag">
                            <span style="cursor: pointer;" class="cart-icon" id="cartToggleDesktop"><iconify-icon
                                    icon="teenyicons:bag-outline" width="30" height="30"></iconify-icon></span>
                            <span id="cartCountDesktop" class="count cart-badge">0</span>
                            <div class="shop">
                                <p class="shopping_text mb-0">Shopping cart:</p>
                                <b id="cartSubtotalNav" class="price">$0</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =============== HEADING TWO END ==================== -->

    <!-- ========== Start nav ========== -->
    <nav id="nav" class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="d-lg-none" href=""><img src="./assets/images/Logo.png" alt=""></a>
            <div class="d-none d-lg-block">
                <div class="dropdown one">
                    <button class="btn btn-secondary dropdown-toggle category_bar" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <iconify-icon icon="material-symbols-light:menu-rounded" width="24" height="24"></iconify-icon>
                        <span class="categories_text">All Categories </span>
                        <iconify-icon icon="iconamoon:arrow-down-2-duotone" width="24" height="24"></iconify-icon>
                    </button>
                    <ul class="dropdown_menu dropdown-menu">
                        <li><a class="dropdown-item" href="#">Action</a></li>
                        <li><a class="dropdown-item" href="#">Another action</a></li>
                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                    </ul>
                </div>
            </div>

            <button class="menu_icon d-lg-none navbar-toggler" type="button" data-bs-toggle="offcanvas"
                href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                <iconify-icon icon="ic:outline-menu" width="33" height="33"></iconify-icon>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Home <iconify-icon icon="iconamoon:arrow-down-2-light" width="24"
                                height="24"></iconify-icon>
                        </a>
                        <ul class="dropdown-menu child">
                            <li><a class="dropdown-item" href="index.html">Home-1</a></li>
                            <li><a class="dropdown-item" href="index.html">Home-2</a></li>
                            <li><a class="dropdown-item" href="index.html">Home-3</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Shop <iconify-icon icon="iconamoon:arrow-down-2-light" width="24"
                                height="24"></iconify-icon>
                        </a>
                        <ul class="dropdown-menu child">
                            <li><a class="dropdown-item" href="shop.html">Shop-1</a></li>
                            <li><a class="dropdown-item" href="shop.html">Shop-2</a></li>
                            <li><a class="dropdown-item" href="shop.html">Shop-3</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Pages <iconify-icon icon="iconamoon:arrow-down-2-light" width="24"
                                height="24"></iconify-icon>
                        </a>
                        <ul class="dropdown-menu child">
                            <li><a class="dropdown-item" href="#">Pages-1</a></li>
                            <li><a class="dropdown-item" href="#">Pages-2</a></li>
                            <li>
                            </li>
                            <li><a class="dropdown-item" href="#">Pages-3</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Blog <iconify-icon icon="iconamoon:arrow-down-2-light" width="24"
                                height="24"></iconify-icon>
                        </a>
                        <ul class="dropdown-menu child">
                            <li><a class="dropdown-item" href="#">Blog-1</a></li>
                            <li><a class="dropdown-item" href="#">Blog-2</a></li>
                            <li>
                            </li>
                            <li><a class="dropdown-item" href="#">Blog-3</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav_link" href="">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav_link" href="">Contact Us</a>
                    </li>
                </ul>
                <div class="call">
                    <a href="">
                        <iconify-icon icon="lucide:phone-call" width="24" height="24"></iconify-icon> <span>(219)
                            555-0114</span></a>
                </div>

            </div>
        </div>
    </nav>
    <!-- ========== End nav ========== -->

    <!-- ========== Start offcanvas ========== -->

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <a href="index.html">
                <img class="img-fluid" src="./assets/images/Logo.png" alt="">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span>Home</span>
                        <iconify-icon icon="iconamoon:arrow-down-2-light" width="24" height="24"></iconify-icon>
                    </a>
                    <ul class="dropdown-menu child">
                        <li><a class="dropdown-item" href="index.html">Home-1</a></li>
                        <li><a class="dropdown-item" href="index.html">Home-2</a></li>
                        <li><a class="dropdown-item" href="index.html">Home-3</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span>Shop</span>
                        <iconify-icon icon="iconamoon:arrow-down-2-light" width="24" height="24"></iconify-icon>
                    </a>
                    <ul class="dropdown-menu child">
                        <li><a class="dropdown-item" href="shop.html">Shop-1</a></li>
                        <li><a class="dropdown-item" href="shop.html">Shop-2</a></li>
                        <li><a class="dropdown-item" href="shop.html">Shop-3</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span>Pages</span>
                        <iconify-icon icon="iconamoon:arrow-down-2-light" width="24" height="24"></iconify-icon>
                    </a>
                    <ul class="dropdown-menu child">
                        <li><a class="dropdown-item" href="#">Pages-1</a></li>
                        <li><a class="dropdown-item" href="#">Pages-2</a></li>
                        <li>
                        </li>
                        <li><a class="dropdown-item" href="#">Pages-3</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle dropdown_bar" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span>Blog</span>
                        <iconify-icon icon="iconamoon:arrow-down-2-light" width="24" height="24"></iconify-icon>
                    </a>
                    <ul class="dropdown-menu child">
                        <li><a class="dropdown-item" href="#">Blog-1</a></li>
                        <li><a class="dropdown-item" href="#">Blog-2</a></li>
                        <li>
                        </li>
                        <li><a class="dropdown-item" href="#">Blog-3</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav_link" href="">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav_link" href="">Contact Us</a>
                </li>
            </ul>
            <div class="heading_right_secondary">
                <a href="#">Sign In</a>
                <a href="#">Sign Up</a>
            </div>
        </div>
    </div>
    <!-- ========== End offcanvas ========== -->

    <!-- ========== Start mobile_footer ========== -->


    <section id="mobile_footer" class=" d-lg-none shadow ">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-3 home">
                    <a href="index.html"><iconify-icon icon="ic:baseline-home" width="30"
                            height="30"></iconify-icon></a>
                    <p>home</p>
                </div>
                <div class="col-3 category" style="padding-top: 6px;">
                    <a href="wishlist.html"><iconify-icon icon="bi:heart" width="26" height="26"></iconify-icon></a>
                    <p>Wishlist</p>
                </div>
                <div class="col-3 search">
                    <span><iconify-icon icon="weui:search-filled" width="30" height="30"></iconify-icon></span>
                    <p>Search</p>
                </div>
                <div class="cart col-3">
                    <div class="cart-container">
                        <span class="cart-icon" id="cartToggleMobile"><iconify-icon icon="teenyicons:bag-outline"
                                width="30" height="30"></iconify-icon></span>
                        <span id="cartCountMobile" class="cart-badge">0</span>
                    </div>
                    <p>Cart</p>
                </div>
            </div>
        </div>
    </section>


    <!-- ========== End mobile_footer ========== -->
    <!-- ========== Start search_contain ========== -->
    <section id="search_contain" class="d-lg-none">
        <div class="container">
            <form action="">
                <input type="text" placeholder="search">
                <button type="submit"><iconify-icon icon="weui:search-filled" width="24"
                        height="24"></iconify-icon></button>
                <span class="close"><iconify-icon icon="line-md:close" width="24" height="24"></iconify-icon></span>
            </form>

            <div class="filter_card">
                <div class="row g-3 my-2">
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/1.png" alt="">
                            <div class="details">
                                <h4>Green Apple</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/2.png" alt="">
                            <div class="details">
                                <h4>Surjapur Mango</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/3.png" alt="">
                            <div class="details">
                                <h4>Red Tomatos</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/4.png" alt="">
                            <div class="details">
                                <h4>Eggplant</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/4.png" alt="">
                            <div class="details">
                                <h4>Eggplant</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/4.png" alt="">
                            <div class="details">
                                <h4>Eggplant</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/4.png" alt="">
                            <div class="details">
                                <h4>Eggplant</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                    <div class="card_box col-6">
                        <div class="card_contain shadow">
                            <img class="img-fluid" src="./assets/images/search_img/4.png" alt="">
                            <div class="details">
                                <h4>Eggplant</h4>
                                <b>$14.99</b>
                                <del>$20.99</del>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- ========== End search_contain ========== -->
    <!-- Notification Toast -->
    <div id="toast" class="toast-message"></div>

    <!-- ========== Start cart_sidebar ========== -->
    <section class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Shopping Cart <span>(<b id="header_item">0</b>)</span></h3>
            <button id="closeCart" class="close_btn btn-close"></button>
        </div>

        <div id="cartItems" class="cart-items">
        </div>

        <div class="cart-footer">
            <div class="subtotal-row">
                <div>
                    <span id="item_number">0</span>
                    <span>products</span>
                </div>
                <div>
                    <strong id="cartSubtotal">0.00</strong>
                </div>
            </div>

            <div class="cart-actions">
                <a class="checkout" href="checkout.html">Checkout</a>
                <a class="" href="cart.html" id="goToCart" class="btn primary">Go to Cart</a>
            </div>
        </div>
    </section>
    <!-- ========== End cart_sidebar ========== -->


    <!-- ========== Start ad ========== -->
    <section class="popup-overlay" id="popup">
        <div class="row popup">
            <div class="popup-img col-lg-4">
                <div class="image"><img class="img-fluid" src="./assets/images/ad image.png" alt="Newsletter"></div>
            </div>
            <div class="popup-content col-lg-6">
                <div class="details">
                    <span class="close" id="closeBtn"><iconify-icon icon="material-symbols:close-rounded" width="24"
                            height="24"></iconify-icon></span>
                    <h2>Subscribe to Our Newsletter</h2>
                    <p>Subscribe to our newsletter and Save your <b>20% <br> money</b> with discount code today.</p>
                    <div class="parent_form">
                        <form action="">
                            <input class="email" type="email" placeholder="Enter your email">
                            <button>Subscribe</button>
                        </form>
                    </div>

                    <!-- Checkbox -->
                    <div class="checkbox-container">
                        <input type="checkbox" id="dontShow">
                        <label for="dontShow">Do not show this window</label>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========== End ad ========== -->

    <!-- ========== Start breadcrumbs_bg ========== -->
    <section id="breadcrumbs_bg" style="background-image: url(./assets/images/details_bg.png);">
        <div class="container">
            <div class="title">
                <p>

                    <span class="icon"><iconify-icon icon="bitcoin-icons:home-outline" width="24"
                            height="24"></iconify-icon></span>
                    >
                    <span>Shopping cart</span>
                    >
                    <span>Checkout</span>

                </p>
            </div>
        </div>
    </section>
    <!-- ========== End breadcrumbs_bg ========== -->


    <!-- ========== Start billing ========== -->
    <section id="billing">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 billing_form">
                    <div class="form_head">
                        <h4>Billing Information</h4>
                    </div>
                    <form action="">
                        <div class="row name_row">
                            <div class="col-lg-4 px-2">
                                <label for="f-name">
                                    First name
                                </label>
                                <input type="text" placeholder="Your first name" id="f-name" required>
                            </div>
                            <div class="col-lg-4 px-2">
                                <label for="l-name">
                                    Last name
                                </label>
                                <input type="text" placeholder="Your last name" id="l-name" required>
                            </div>
                            <div class="col-lg-4 px-2">
                                <label for="c-name">
                                    Company Name <span class="option">(optional)</span>
                                </label>
                                <input type="text" placeholder="Company name" id="c-name">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 px-2">
                                <label for="Address">Street Address</label>
                                <input type="text" id="Address" placeholder="Address">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 px-2">
                                <label for="country">
                                    Country / Region
                                </label>
                                <select name="" id="" required>
                                    <option value="" disabled selected>select</option>
                                    <option value="">Bangladesh</option>
                                    <option value="">India</option>
                                    <option value="">USA</option>
                                    <option value="">Pakistan</option>
                                    <option value="">China</option>
                                </select>
                            </div>
                            <div class="col-lg-4 px-2">
                                <label for="country">
                                    States
                                </label>
                                <select name="" id="" required>
                                    <option value="" disabled selected>select</option>
                                    <option value="">Chittagong</option>
                                    <option value="">Dhaka</option>
                                    <option value="">Rangpur</option>
                                    <option value="">Barishal</option>
                                    <option value="">Sylhet</option>
                                </select>
                            </div>
                            <div class="col-lg-4 px-2">
                                <label for="zip">Zip code</label>
                                <input type="text" placeholder="Zip code" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 px-2">
                                <label for="Email">Email</label>
                                <input type="text" placeholder="Email Address" id="Email" required>
                            </div>
                            <div class="col-lg-6 px-2">
                                <label for="Phone">Phone</label>
                                <input type="text" placeholder="Phone number" id="Phone" required>
                            </div>
                        </div>
                        <div class="check">
                            <input type="checkbox" id="Ship">
                            <label for="Ship">Ship to a different address</label>
                        </div>
                        <div class="additional">
                            <h4>Additional Info</h4>
                            <div class="order">
                                <label for="order">Order Notes (Optional)</label>
                                <input type="text" style="height: 100px;">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4">
                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        <div class="order_items" id="orderItems"></div>
                        <div class="total_amount">
                            <p>Subtotal: <span id="checkoutSubtotal">$0.00</span></p>
                            <p>Shipping: <span>Free</span></p>
                            <p>Total: <span id="checkoutTotal">$0.00</span></p>
                        </div>
                        <h4 class="payment_head">Payment Method</h4>
                        <div class="payment_method">
                            <label><input style="width: 15px; height: 15px;" type="radio" name="payment" value="cod">
                                Cash on Delivery</label>
                            <label><input style="width: 15px; height: 15px;" type="radio" name="payment" value="paypal">
                                Paypal</label>
                            <label><input style="width: 15px; height: 15px;" type="radio" name="payment" value="amazon">
                                Amazon Pay</label>
                        </div>
                        <button type="submit" id="placeOrderBtn">Place Order</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========== End billing ========== -->





    <!-- ========== Start newslatter ========== -->
    <section id="newslatter">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <h4>Subcribe our Newsletter</h4>
                    <p>Pellentesque eu nibh eget mauris congue mattis mattis nec tellus. Phasellus imperdiet elit eu
                        magna.</p>
                </div>
                <div class="col-lg-5">
                    <form action="">
                        <input type="text" placeholder="Your email address">
                        <button>Subscribe</button>
                    </form>
                </div>
                <div class="col-lg-2 icons">
                    <span><iconify-icon icon="ri:facebook-fill" width="24" height="24"></iconify-icon></span>
                    <span><iconify-icon icon="mdi:twitter" width="24" height="24"></iconify-icon></span>
                    <span><iconify-icon icon="jam:pinterest" width="24" height="24"></iconify-icon></span>
                    <span><iconify-icon icon="uil:instagram" width="24" height="24"></iconify-icon></span>
                </div>
            </div>
        </div>
    </section>
    <!-- ========== End newslatter ========== -->


    <!-- ========== Start footer ========== -->
    <footer id="footer">
        <div class="container">
            <div class="row first_row">
                <div class="col-lg-4 first">
                    <a href="./index.html">
                        <img class="img-fluid" src="./assets/images/footer_logo.png" alt="">
                    </a>
                    <p class="contain">Morbi cursus porttitor enim lobortis molestie. Duis gravida turpis dui, eget
                        bibendum magna congue nec.</p>
                    <p><b>(219) 555-0114</b> or <b>Proxy@gmail.com</b></p>
                </div>
                <div class="col-lg-2 last">
                    <div>
                        <div class="head">
                            <h4>My Account</h4>
                        </div>
                        <ul>
                            <li><a href="">My Account</a></li>
                            <li><a href="">Order History</a></li>
                            <li><a href="">Shoping Cart</a></li>
                            <li><a href="">Wishlist</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 last">
                    <div>
                        <div class="head">
                            <h4>Helps</h4>
                        </div>
                        <ul>
                            <li><a href="">Contact</a></li>
                            <li><a href="">Faqs</a></li>
                            <li><a href="">Terms & Condition</a></li>
                            <li><a href="">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 last">
                    <div>

                        <div class="head">
                            <h4>Proxy</h4>
                        </div>
                        <ul>
                            <li><a href="">About</a></li>
                            <li><a href="">Shop</a></li>
                            <li><a href="">Product</a></li>
                            <li><a href="">Track Order</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 last">
                    <div>

                        <div class="head">
                            <h4>Categories</h4>
                        </div>
                        <ul>
                            <li><a href="">Fruit & Vegetables</a></li>
                            <li><a href="">Meat & Fish</a></li>
                            <li><a href="">Bread & Bakery</a></li>
                            <li><a href="">Beauty & Health</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row secondary_row justify-content-between">
                <div class="col-lg-4 order-2 order-lg-1">
                    <div class="footer_title">
                        <p>Ecobazar eCommerce © 2021. All Rights Reserved</p>
                    </div>
                </div>
                <div class="col-lg-4 order-1 order-lg-2">
                    <div class="payment">
                        <a href=""><img src="./assets/images/payment/1.png" alt=""></a>
                        <a href=""><img src="./assets/images/payment/2.png" alt=""></a>
                        <a href=""><img src="./assets/images/payment/3.png" alt=""></a>
                        <a href=""><img src="./assets/images/payment/4.png" alt=""></a>
                        <a href=""><img src="./assets/images/payment/5.png" alt=""></a>
                    </div>
                </div>

            </div>
        </div>
    </footer>
    <!-- ========== End footer ========== -->




     <script src="{{ asset('frontend/js/jquery-3.7.1.min.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.countdown.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/js/category-filter.js') }}"></script>
    <script src="{{ asset('frontend/js/syotimer.examples.js') }}"></script>
    <script src="{{ asset('frontend/js/venobox.min.js') }}"></script>
    <script src="{{ asset('frontend/js/app.js') }}"></script>
    <script src="{{ asset('frontend/js/zoomsl.js') }}"></script>

    
</body>

</html>