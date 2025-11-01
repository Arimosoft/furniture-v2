<!DOCTYPE html>
<html lang="en-US">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description', '......')">
    <meta name="keywords" content="@yield('meta_keywords', '.........')">
    <meta property="og:title" content="@yield('og_title', '.........')">
    <meta property="og:description" content="@yield('og_description', '........')">
    <style>
        img:is([sizes="auto" i],
        [sizes^="auto," i]) {
            contain-intrinsic-size: 3000px 1500px
        }
    </style>

    <link rel='dns-prefetch' href='http://fonts.googleapis.com/' />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">



    <link rel='stylesheet' id='hfe-widgets-style-css' href='{{ url('public/front/assets/css/frontend.css') }}'
        type='text/css' media='all' />


    <link rel='stylesheet' id='fontello-css' href='{{ url('public/front/assets/css/fontello.css') }}' type='text/css'
        media='all' />
    <link rel='stylesheet' id='pixelwars-core-shortcodes-css' href='{{ url('public/front/assets/css/shortcodes.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-style-css' href='{{ url('public/front/assets/css/header-footer-elementor.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-frontend-css' href='{{ url('public/front/assets/css/frontend.min.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-8-css' href='{{ url('public/front/assets/css/post-8.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='ps-general-css' href='{{ url('public/front/assets/css/ps-general.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='e-animation-fadeInUp-css' href='{{ url('public/front/assets/css/fadeInUp.min.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='widget-heading-css' href='{{ url('public/front/assets/css/widget-heading.min.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='e-animation-fadeInLeft-css'
        href='{{ url('public/front/assets/css/fadeInLeft.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='e-animation-fadeInRight-css'
        href='{{ url('public/front/assets/css/fadeInRight.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='widget-icon-list-css'
        href='{{ url('public/front/assets/css/widget-icon-list.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='e-animation-fadeIn-css' href='{{ url('public/front/assets/css/fadeIn.min.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='ps-blog-css' href='{{ url('public/front/assets/css/ps-blog.css') }}' type='text/css'
        media='all' />
    <link rel='stylesheet' id='mediaelement-css'
        href='{{ url('public/front/assets/css/mediaelementplayer-legacy.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='wp-mediaelement-css' href='{{ url('public/front/assets/css/wp-mediaelement.min.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-11-css' href='{{ url('public/front/assets/css/post-11.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-8147-css' href='{{ url('public/front/assets/css/post-8147.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-post-8027-css' href='{{ url('public/front/assets/css/post-8027.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='qi-addons-for-elementor-grid-style-css'
        href='{{ url('public/front/assets/css/grid.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='qi-addons-for-elementor-helper-parts-style-css'
        href='{{ url('public/front/assets/css/helper-parts.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='qi-addons-for-elementor-style-css'
        href='{{ url('public/front/assets/css/main.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='archy-font-arkipelago-css' href='{{ url('public/front/assets/css/stylesheet.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='archy-font-texgyreadventor-css'
        href='{{ url('public/front/assets/css_2/stylesheet.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='archy-font-now-css' href='{{ url('public/front/assets/css3/stylesheet.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='archy-fonts-css'
        href='http://fonts.googleapis.com/css?family=Urbanist%3A100%2C100i%2C200%2C200i%2C300%2C300i%2C400%2C400i%2C500%2C500i%2C600%2C600i%2C700%2C700i%2C800%2C800i%2C900%2C900i%7CJost%3A100%2C100i%2C200%2C200i%2C300%2C300i%2C400%2C400i%2C500%2C500i%2C600%2C600i%2C700%2C700i%2C800%2C800i%2C900%2C900i&amp;ver=6.8.3'
        type='text/css' media='all' />
    <link rel='stylesheet' id='normalize-css' href='{{ url('public/front/assets/css/normalize.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='bootstrap-css' href='{{ url('public/front/assets/css/bootstrap.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='fluidbox-css' href='{{ url('public/front/assets/css/fluidbox.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='magnific-popup-css' href='{{ url('public/front/assets/css/magnific-popup.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='owl-carousel-css' href='{{ url('public/front/assets/css/owl.carousel.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='archy-main-css' href='{{ url('public/front/assets/css/main.css') }}' type='text/css'
        media='all' />
    <link rel='stylesheet' id='archy-768-css' href='{{ url('public/front/assets/css/768.css') }}' type='text/css'
        media='all' />
    <link rel='stylesheet' id='archy-992-css' href='{{ url('public/front/assets/css/992.css') }}' type='text/css'
        media='all' />
    <link rel='stylesheet' id='archy-style-css' href='{{ url('public/front/assets/css/style.css') }}'
        type='text/css' media='all' />

    <style id='archy-style-inline-css' type='text/css'>
        .site-title {
            font-family: 'Arkipelago', sans-serif;
        }

        .nav-menu,
        .entry-meta,
        .owl-nav,
        label,
        .page-links,
        .navigation,
        .entry-title i,
        .site-info,
        .filters {
            font-family: 'Urbanist';
        }

        .widget-title {
            font-family: 'TeXGyreAdventor', sans-serif;
        }

        h1,
        .entry-title,
        .footer-subscribe h3,
        .widget_categories ul li,
        .widget_recent_entries ul li a,
        .widget_pages ul li,
        .widget_nav_menu ul li,
        .widget_archive ul li,
        .widget_most_recommended_posts ul li a,
        .widget_calendar table caption,
        .tptn_title,
        .nav-single a,
        .widget_recent_comments ul li,
        .widget_product_categories ul li,
        .widget_meta ul li,
        .widget_rss ul a.rsswidget {
            font-family: 'Urbanist';
        }

        h2,
        h3,
        h4,
        h5,
        h6,
        blockquote,
        .tab-titles {
            font-family: 'Urbanist';
        }

        .slider-box .entry-title {
            font-family: 'Now', sans-serif;
        }

        body {
            font-family: 'Jost';
        }

        .link-box .entry-title {
            font-family: 'Now', sans-serif;
        }

        .button,
        button,
        html .elementor-button,
        html .ekit-wid-con .elementskit-btn,
        html .ekit-wid-con .ekit_creative_button,
        .more-link {
            font-family: 'Jost';
        }

        .top-bar {
            font-family: 'Jost';
        }

        @media screen and (min-width: 992px) {
            .site-header .site-title {
                font-size: 36px;
            }
        }

        @media screen and (min-width: 992px) {
            h1 {
                font-size: 94px;
            }
        }

        @media screen and (min-width: 992px) {
            html {
                font-size: 17px;
            }
        }

        @media screen and (max-width: 991px) {
            html {
                font-size: 16px;
            }
        }

        @media screen and (min-width: 992px) {
            .nav-menu>ul {
                font-size: 16px;
            }
        }

        @media screen and (min-width: 992px) {
            .blog-stream .entry-content {
                font-size: 16px;
            }
        }

        @media screen and (min-width: 992px) {
            .blog-stream.blog-small .entry-content {
                font-size: 15px;
            }
        }

        .widget-title {
            font-size: 13px;
        }

        @media screen and (min-width: 992px) {
            .nav-menu ul ul {
                font-size: 14px;
            }
        }

        .top-bar {
            font-size: 12px;
        }

        .site-footer .site-info {
            font-size: 13px;
        }

        .site-title {
            font-weight: 400;
        }

        h1,
        .entry-title,
        .footer-subscribe h3 {
            font-weight: 600;
        }

        h2,
        h3,
        h4,
        h5,
        h6,
        blockquote,
        .comment-meta .fn {
            font-weight: 400;
        }

        .slider-box .entry-title {
            font-weight: 700;
        }

        .widget-title {
            font-weight: 700;
        }

        @media screen and (min-width: 992px) {
            .nav-menu>ul {
                font-weight: 600;
            }
        }

        @media screen and (min-width: 992px) {
            .nav-menu ul ul {
                font-weight: 600;
            }
        }

        .link-box .entry-title {
            font-weight: 700;
        }

        .top-bar {
            font-weight: 500;
        }

        .site-footer .site-info {
            font-weight: 700;
        }

        .entry-meta {
            font-weight: 700;
        }

        @media screen and (min-width: 992px) {
            .nav-menu>ul {
                letter-spacing: 0px;
            }
        }

        @media screen and (min-width: 992px) {
            .nav-menu ul ul {
                letter-spacing: 0px;
            }
        }

        .widget-title {
            letter-spacing: 3px;
        }

        .site-footer .site-info {
            letter-spacing: 5px;
        }

        @media screen and (min-width: 992px) {
            html {
                line-height: 1.7;
            }
        }

        .header-wrap:after {
            bottom: -1px;
        }

        @media screen and (min-width: 992px) {
            .site-title img {
                max-height: 30px;
            }
        }

        .top-bar {
            line-height: 36px;
        }

        .layout-medium,
        .is-header-row .header-wrap-inner,
        .is-header-small .header-wrap-inner,
        .is-menu-bar.is-menu-fixed-bg .menu-wrap,
        .is-header-fixed-width .header-wrap,
        .is-header-fixed-width.is-menu-bar .site-navigation,
        .is-header-float-box:not(.is-header-float-box-menu) .site-header:not(.clone) .header-wrap,
        .is-header-float-box.is-menu-bar .site-header:not(.clone) .site-navigation:not(.clone),
        .is-body-boxed .site,
        .is-body-boxed .header-wrap,
        .is-body-boxed.is-menu-bar .site-navigation,
        .is-body-boxed:not(.is-menu-bar) .site-header,
        .is-middle-boxed .site-main,
        .intro-content,
        .is-footer-boxed .site-footer,
        .is-content-boxed .site-main .layout-fixed,
        .top-bar .top-bar-wrap,
        .is-top-bar-fixed .top-bar,
        .is-top-bar-fixed-bg .top-bar,
        .is-menu-bottom.is-menu-bottom-overflow .site-header:not(.clone) .site-navigation:not(.clone) .menu-wrap,
        .site-branding-wrap,
        .is-header-border-fixed .header-wrap:after,
        .is-header-border-fixed .menu-wrap:after,
        html .tutor-container,
        html .lp-content-area,
        html .learn-press-breadcrumb {
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
        }

        .layout-fixed,
        .blog-list,
        .blog-regular,
        .is-content-boxed .single .site-content,
        .is-content-boxed .page .site-content {
            max-width: 800px;
        }

        @media screen and (min-width: 992px) {

            .is-header-small .header-wrap,
            .is-menu-bar .nav-menu>ul>li,
            .is-header-vertical .nav-menu>ul>li {
                line-height: 55px;
            }

            .is-header-small .site-branding {
                max-height: 55px;
            }

        }

        @media screen and (min-width: 992px) {

            .is-header-small.is-header-smaller .site-header.clone .header-wrap,
            .is-header-row.is-header-smaller .site-header.clone .nav-menu>ul>li,
            .is-menu-bar.is-header-smaller .site-navigation.clone .nav-menu>ul>li,
            .is-menu-bar.is-header-smaller .site-header.clone .site-navigation .nav-menu>ul>li {
                line-height: 55px;
            }

            .is-header-small.is-header-smaller .site-header.clone .site-branding {
                max-height: 55px;
            }

        }

        a {
            color: #cbb581;
        }

        a:hover {
            color: #cbb581;
        }

        .header-wrap:after {
            opacity: 0.08;
        }

        @media screen and (min-width: 992px) {
            .nav-menu>ul>li.current-menu-item>a {
                color: #ffffff !important;
            }
        }

        @media screen and (min-width: 992px) {
            .nav-menu li.current-menu-item>a .link-text:before {
                background-color: #0a0101 !important;
                border-color: #0a0101 !important;
            }
        }

        @media screen and (min-width: 992px) {

            html .nav-menu>ul>li>a:hover,
            .nav-menu>ul>li.has-submenu:hover>a {
                color: #0a0a0a;
            }
        }

        @media screen and (min-width: 992px) {

            html.loaded .nav-menu ul li a .link-text:before,
            .nav-menu li.has-submenu:hover>a .link-text:before {
                background-color: #fcf1e5;
                border-color: #fcf1e5;
            }
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        blockquote,
        .tab-titles {
            color: #0a0a0a;
        }

        body {
            color: #756b66;
        }

        body {
            background: #ffffff;
        }

        .site .footer-subscribe {
            background: #ebe6da;
        }

        .site-footer .site-info {
            color: #353535;
        }

        .top-bar,
        .top-bar select option {
            background-color: #495149;
        }

        .header-wrap:after {
            color: #222222;
        }

        .is-menu-bar .menu-wrap:after {
            color: #222222;
        }
    </style>
    <link rel='stylesheet' id='swiper-css' href='{{ url('public/front/assets/css/swiper.min.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-elementor-icons-css'
        href='{{ url('public/front/assets/css/elementor-icons.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-icons-list-css'
        href='{{ url('public/front/assets/css_2/widget-icon-list.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-social-icons-css'
        href='{{ url('public/front/assets/css/widget-social-icons.min.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-social-share-icons-brands-css'
        href='{{ url('public/front/assets/css/brands.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-social-share-icons-fontawesome-css'
        href='{{ url('public/front/assets/css/fontawesome.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='hfe-nav-menu-icons-css' href='{{ url('public/front/assets/css/solid.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='bdt-uikit-css' href='{{ url('public/front/assets/css/bdt-uikit.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='prime-slider-site-css'
        href='{{ url('public/front/assets/css/prime-slider-site.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-roboto-css' href='{{ url('public/front/assets/css/roboto.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-robotoslab-css'
        href='{{ url('public/front/assets/css/robotoslab.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-jost-css' href='{{ url('public/front/assets/css/jost.css') }}'
        type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-urbanist-css'
        href='{{ url('public/front/assets/css/urbanist.css') }}' type='text/css' media='all' />
    <link rel='stylesheet' id='elementor-gf-local-bebasneue-css'
        href='{{ url('public/front/assets/css/bebasneue.css') }}' type='text/css' media='all' />





    <script type="text/javascript" src="{{ url('public/front/assets/js/jquery.min.js') }}" id="jquery-core-js"></script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/jquery-migrate.min.js') }}" id="jquery-migrate-js">
    </script>
    <script type="text/javascript" id="jquery-js-after">
        /* <![CDATA[ */ ! function($) {
            "use strict";
            $(document).ready(function() {
                $(this).scrollTop() > 100 && $(".hfe-scroll-to-top-wrap").removeClass("hfe-scroll-to-top-hide"), $(
                    window).scroll(function() {
                    $(this).scrollTop() < 100 ? $(".hfe-scroll-to-top-wrap").fadeOut(300) : $(
                        ".hfe-scroll-to-top-wrap").fadeIn(300)
                }), $(".hfe-scroll-to-top-wrap").on("click", function() {
                    $("html, body").animate({
                        scrollTop: 0
                    }, 300);
                    return !1
                })
            })
        }(jQuery);
        ! function($) {
            'use strict';
            $(document).ready(function() {
                var bar = $('.hfe-reading-progress-bar');
                if (!bar.length) return;
                $(window).on('scroll', function() {
                    var s = $(window).scrollTop(),
                        d = $(document).height() - $(window).height(),
                        p = d ? s / d * 100 : 0;
                    bar.css('width', p + '%')
                });
            });
        }(jQuery);
        /* ]]> */
    </script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/bdt-uikit.min.js') }}" id="bdt-uikit-js"></script>




    <meta name="generator"
        content="Elementor 3.32.2; features: e_font_icon_svg, additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap">
    <style>
        .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
        .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
            background-image: none !important;
        }

        @media screen and (max-height: 1024px) {

            .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
            .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
                background-image: none !important;
            }
        }

        @media screen and (max-height: 640px) {

            .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
            .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
                background-image: none !important;
            }
        }
    </style>
    <link rel="icon" type="image/x-icon" href="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" />
    <link rel="icon" href="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" sizes="32x32" />
    <link rel="icon" href="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" sizes="192x192" />
    <link rel="apple-touch-icon" href="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" />
    <meta name="msapplication-TileImage" content="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" />
    <style type="text/css" id="wp-custom-css">
        #slider .bdt-prime-slider-skin-general .bdt-slider-excerpt {
            margin: 0 !important;
        }

        span.bdt-scroll-down-text {
            margin: 10px 0px 0px 0px;
        }

        span.bdt-scroll-down-text:hover {
            margin: -12px 0px 0px 0px;
        }

        .owl-nav {
            display: block !important;
        }

        .owl-nav .owl-prev {
            width: auto !important;
            height: auto !important;
        }

        .owl-nav .owl-next {
            width: auto !important;
            height: auto !important;
        }

        .owl-carousel .owl-nav .owl-next:before {
            content: none !important;
        }

        .owl-carousel .owl-nav .owl-prev:before {
            content: none !important;
        }

        @media (max-width: 768px) {

            .elementor-11 .elementor-element.elementor-element-6ac91f6 .owl-carousel .owl-nav .owl-next,
            .elementor-11 .elementor-element.elementor-element-6ac91f6 .owl-carousel .owl-nav .owl-prev {
                top: 148px;
                border-radius: 0px;
                width: 62px;
                height: 62px;
                line-height: 62px;
                font-size: 24px;
                background-color: #ffffff00 !important;
                color: #ffffff !important;
            }
        }
    </style>
    <style>
        .elementor-11 .elementor-element.elementor-element-6234e6d:not(.elementor-motion-effects-element-type-background),
        .elementor-11 .elementor-element.elementor-element-6234e6d>.elementor-motion-effects-container>.elementor-motion-effects-layer {
            background-color: #1C1D24;
            background-image: url('{{ url('public/front/assets/20.jpg') }}');
            background-position: center center;
            background-size: cover;
        }
    </style>
    <style>
        .elementor-8027 .elementor-element.elementor-element-4ffa29b0:not(.elementor-motion-effects-element-type-background),
        .elementor-8027 .elementor-element.elementor-element-4ffa29b0>.elementor-motion-effects-container>.elementor-motion-effects-layer {
            background-color: #590e22;
            direction: rtl;
        }

        .elementor-8027 .elementor-element.elementor-element-cd6b973:not(.elementor-motion-effects-element-type-background),
        .elementor-8027 .elementor-element.elementor-element-cd6b973>.elementor-motion-effects-container>.elementor-motion-effects-layer {
            background-color: #590e22;
        }

        #uc_fullscreen_navigation_menu_elementor_84a1e38.menu-opened .ue_menu>div.ue_inner_menu {
            background-color: #590e22;
        }

        .elementor-element.elementor-element-1893371.animated-slow.elementor-widget.elementor-widget-qi_addons_for_elementor_tabs_horizontal.animated.fadeInRight {
            direction: rtl;
        }

        .elementor-social-icons-wrapper.elementor-grid {
            text-align: right;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Cairo', sans-serif !important;
        }

        .elementor-8147 .elementor-element.elementor-element-7ae53e75 img {
            width: 151px;
            max-width: 226px;
            height: 95px;
            margin-left: 5px;
            border-radius: 6px;
        }

        h2.elementor-heading-title.elementor-size-default {
            text-align: right;
        }


        .elementor-11 .elementor-element.elementor-element-f8a7077 .elementor-heading-title {
            font-family: "Jost", Sans-serif;
            font-size: 18px;
            line-height: 1.1em;
            color: #CBB581;
            text-align: center;
        }

        span.qodef-e-word-holder {
            font-size: 28px;
        }
    </style>

</head>

<body
    class="home wp-singular page-template page-template-elementor_header_footer page page-id-11 wp-theme-archy-wp ehf-header ehf-footer ehf-template-archy-wp ehf-stylesheet-archy-wp qodef-qi--no-touch qi-addons-for-elementor-1.9.3 elementor-default elementor-template-full-width elementor-kit-8 elementor-page elementor-page-11">
    <div id="page" class="hfeed site">
        <header id="masthead" itemscope="itemscope" itemtype="https://schema.org/WPHeader">
            <p class="main-title bhf-hidden" itemprop="headline"><a href="#" rel="home">demo</a></p>
            <div data-elementor-type="wp-post" data-elementor-id="8147" class="elementor elementor-8147">
                <div class="elementor-element elementor-element-39794ae4 e-flex e-con-boxed e-con e-child"
                    data-id="39794ae4" data-element_type="container"
                    data-settings="{&quot;position&quot;:&quot;absolute&quot;,&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                        <div class="elementor-element elementor-element-7ae53e75 elementor-widget__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-image"
                            data-id="7ae53e75" data-element_type="widget" data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <a href="{{ route('home') }}">
                                    <img fetchpriority="high" width="375" height="331"
                                        src="{{ url('public/admin/uploaded/' . $dataShow->logo) }}"
                                        class="attachment-full size-full wp-image-8850" alt=""
                                        srcset="{{ url('public/admin/uploaded/' . $dataShow->logo) }} 375w, {{ url('public/admin/uploaded/' . $dataShow->logo) }}"
                                        sizes="(max-width: 375px) 100vw, 375px" /> </a>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-84a1e38 elementor-widget elementor-widget-ucaddon_fullscreen_navigation_menu"
                            data-id="84a1e38" data-element_type="widget"
                            data-widget_type="ucaddon_fullscreen_navigation_menu.default">
                            <div class="elementor-widget-container">

                                <!-- start Fullscreen Menu -->
                                <link id='font-awesome-css'
                                    href='{{ url('public/front/assets/css/fontawesome-all.min.css') }}'
                                    type='text/css' rel='stylesheet'>
                                <link id='font-awesome-4-shim-css'
                                    href='{{ url('public/front/assets/css/fontawesome-v4-shims.min.css') }}'
                                    type='text/css' rel='stylesheet'>

                                <style>
                                    /* widget: Fullscreen Menu */

                                    .elementor-sticky {
                                        overflow: visible !important;
                                    }


                                    body.menu-opened,
                                    html.menu-opened {
                                        overflow: hidden;
                                    }



                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 * {
                                        box-sizing: border-box;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 a,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 a:visited,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 a:hover,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 a:active {
                                        text-decoration: none;
                                    }


                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue-input-wrapper {
                                        position: relative;

                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue-input-wrapper-align {
                                        display: flex;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger * {
                                        transition: all 200ms;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger_custom_open svg {
                                        height: 1em;
                                        width: 1em;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger_custom_close svg {
                                        height: 1em;
                                        width: 1em;
                                    }


                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 {
                                        position: relative;
                                        z-index: 99998;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle {
                                        position: absolute;
                                        z-index: 100000000;
                                        cursor: pointer;
                                        opacity: 0;
                                        top: 0px;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle:checked+.ue_hamburger>div:after {
                                        opacity: 0;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38.menu-opened .ue_menu {
                                        pointer-events: auto;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38.menu-opened .ue_menu>div.ue_inner_menu {
                                        visibility: visible;
                                        -webkit-transition-duration: 0.75s;
                                        transition-duration: 0.75s;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38.menu-opened .ue_menu>div.ue_inner_menu>div>div {
                                        opacity: 1;
                                        transition: opacity 0.4s ease 0.4s;
                                    }

                                    /* start open transition animations */
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu .ue_inner_menu {
                                        transform: scale(0);
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38.menu-opened .ue_menu>div.ue_inner_menu {
                                        -webkit-transform: scale(1);
                                        transform: scale(1);
                                        -webkit-transition-duration: 0.75s;
                                        transition-duration: 0.75s;
                                    }

                                    /* end open transition animations */

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger {
                                        top: 0;
                                        cursor: pointer;
                                        transition: 0.4s;
                                        backface-visibility: hidden;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        position: absolute;
                                        z-index: 99999999;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle:checked+.ue_hamburger>div {
                                        transform: rotate(135deg);
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle:checked+.ue_hamburger>div:before,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle:checked+.ue_hamburger>div:after {
                                        top: 0;
                                        -webkit-transform: rotate(90deg);
                                        transform: rotate(90deg);
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle:checked:hover+.ue_hamburger>div {
                                        transform: rotate(225deg);
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div {
                                        position: relative;
                                        -webkit-box-flex: 0;
                                        flex: none;
                                        width: 100%;
                                        height: 2px;
                                        transition: all 0.4s ease;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        background-color: #FFFFFF;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .checkbox-toggle:checked+.ue_hamburger>div {
                                        color: #FFFFFF;
                                        background-color: '';
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 input:hover+.ue_hamburger>div {
                                        background-color: #FFFFFF;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div:before,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div:after {
                                        content: '';
                                        position: absolute;
                                        z-index: 1;
                                        top: -10px;
                                        left: 0;
                                        width: 100%;
                                        height: 2px;
                                        background: inherit;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div:after {
                                        top: 10px;
                                    }



                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu {
                                        position: fixed;
                                        top: 0;
                                        left: 0;
                                        width: 100%;
                                        pointer-events: none;
                                        visibility: hidden;
                                        backface-visibility: hidden;
                                        outline: none;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                    }

                                    /* start protection from doubled fixed section in elementor */
                                    .uc-hidden #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu {
                                        opacity: 0;
                                        pointer-events: none;
                                    }

                                    .uc-visible #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu {
                                        opacity: 1;
                                        pointer-events: all;
                                    }

                                    /* end protection from doubled fixed section in elementor */

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu .ue_inner_menu {
                                        color: #fff;
                                        transition: all 0.4s ease;
                                        height: 100vh;
                                        overflow-y: auto;
                                        overflow-x: hidden;
                                        display: flex;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_inner_menu-box {
                                        margin-top: auto;

                                        margin-bottom: auto;
                                        width: 100vw;
                                        flex: none;
                                        backface-visibility: hidden;
                                        display: flex;
                                        flex-direction: column;
                                        align-items: center;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu>div>div>div {
                                        max-width: 90vw;
                                        width: 100%;
                                        opacity: 0;
                                        -webkit-transition: opacity 0.4s ease;
                                        transition: opacity 0.4s ease;
                                        overflow-y: auto;
                                        flex: none;
                                        display: flex;
                                        align-items: center;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 ul:not(#uc_fullscreen_navigation_menu_elementor_84a1e38 section ul) {
                                        list-style: none;
                                        margin: 0;
                                        display: block;
                                        padding: 0px;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu div div ul li {
                                        padding: 0;
                                        display: block;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu div div ul li a {
                                        position: relative;
                                        display: inline-flex;
                                        align-items: center;
                                        cursor: pointer;
                                        transition: color 0.4s ease;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu div div ul li a:hover {}

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu div div ul li a:hover:after {
                                        width: 100%;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu div div ul li a:after {
                                        content: '';
                                        position: absolute;
                                        z-index: 1;
                                        bottom: 0;
                                        left: 0;
                                        width: 0;
                                        height: 2px;
                                        transition: width 0.4s ease;
                                    }





                                    .ue_menu_wrapper {
                                        position: relative;
                                    }




                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu-social-icons a {
                                        display: inline-block;
                                        line-height: 1em;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_menu-social-icons a svg {
                                        height: 1em;
                                        width: 1em;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .sub-menu {
                                        transition: 0.5s;
                                        overflow: hidden;
                                        height: auto;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .collapsed i::before,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .expanded i::before {
                                        font-weight: 900;
                                        font-size: 14px;
                                        line-height: 1em;
                                        display: inline-block;
                                        vertical-align: middle;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .uc-menu-item-pointer {
                                        position: absolute;
                                        pointer-events: all;
                                        right: -15px;
                                        transform: translate(14px, 0);
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .uc-menu-item-pointer>* {
                                        pointer-events: none;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .uc-menu-item-pointer svg {
                                        width: 14px;
                                        height: 14px;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div:before,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_hamburger>div:after {
                                        outline: 0px solid #FFFFFF;
                                    }

                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 input:hover+.ue_hamburger>div,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 input:hover+.ue_hamburger>div:before,
                                    #uc_fullscreen_navigation_menu_elementor_84a1e38 input:hover+.ue_hamburger>div:after {
                                        outline: 0px solid #FFFFFF;
                                    }
                                </style>

                                <div class="outer-menu" id="uc_fullscreen_navigation_menu_elementor_84a1e38">

                                    <div class="ue_menu_wrapper">
                                        <div class="ue-input-wrapper-align">
                                            <div class="ue-input-wrapper">
                                                <input id="uc_fullscreen_navigation_menu_elementor_84a1e38_input"
                                                    name="fullscreen_menu_input" class="checkbox-toggle"
                                                    type="checkbox" />
                                                <div class="ue_hamburger">
                                                    <div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="ue_menu">

                                            <div class="ue_inner_menu" data-closeothers="no" data-clickable='false'
                                                data-icon-position="end" data-icon-source="" data-expand>

                                                <div class="ue_inner_menu_expand_icon" style="display: none"><i
                                                        class='fas fa-arrow-down'></i></div>
                                                <div class="ue_inner_menu_collapse_icon" style="display: none"><i
                                                        class='fas fa-arrow-up'></i></div>
                                                <div class="ue_inner_menu-box">
                                                    <div></div>
                                                    <div>
                                                        <ul id="menu-archy" class="uc-list-menu">
                                                            <li id="menu-item-847"
                                                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-11 current_page_item menu-item-847">
                                                                <a href="{{ route('home') }}"
                                                                    aria-current="page">الرئيسية</a>
                                                            </li>
                                                            <li id="menu-item-1001"
                                                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1001">
                                                                <a href="{{ route('index.front.about') }}">من نحن</a>
                                                            </li>
                                                            <li id="menu-item-1247"
                                                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1247">
                                                                <a
                                                                    href="{{ route('index.front.services') }}">الخدمات</a>
                                                            </li>
                                                            <li id="menu-item-8804"
                                                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-8804">
                                                                <a
                                                                    href="{{ route('index.front.articles') }}">المقالات</a>
                                                            </li>

                                                            <li id="menu-item-8804"
                                                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-8804">
                                                                <a href="{{ route('index.front.photo_gallerys') }}">معرض
                                                                    الصور</a>
                                                            </li>

                                                            <li id="menu-item-1000"
                                                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1000">
                                                                <a href="{{ route('index.front.contacts') }}">اتصل
                                                                    بنا</a>
                                                            </li>
                                                        </ul>
                                                    </div>




                                                    <div></div>

                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- end Fullscreen Menu -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-5f90c02 e-con-full elementor-hidden-desktop elementor-hidden-tablet e-flex e-con e-child"
                    data-id="5f90c02" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="elementor-element elementor-element-2803841b elementor-widget__width-initial elementor-hidden-desktop elementor-hidden-tablet elementor-hidden-mobile elementor-widget elementor-widget-image"
                        data-id="2803841b" data-element_type="widget" data-widget_type="image.default">
                        <div class="elementor-widget-container">
                            <a href="{{ route('home') }}">
                                <img width="450" height="105"
                                    src="{{ url('public/admin/uploaded/' . $dataShow->logo) }}"
                                    class="attachment-full size-full wp-image-7833" alt=""
                                    srcset="{{ url('public/admin/uploaded/' . $dataShow->logo) }} 450w, {{ url('public/admin/uploaded/' . $dataShow->logo) }} 300w"
                                    sizes="(max-width: 450px) 100vw, 450px" /> </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        @yield('content')
        <footer itemtype="https://schema.org/WPFooter" itemscope="itemscope" id="colophon" role="contentinfo">
            <div class='footer-width-fixer'>
                <div data-elementor-type="wp-post" data-elementor-id="8027" class="elementor elementor-8027">
                    <div class="elementor-element elementor-element-4ffa29b0 e-flex e-con-boxed e-con e-parent"
                        data-id="4ffa29b0" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-20420fe5 e-con-full e-flex e-con e-child"
                                data-id="20420fe5" data-element_type="container">
                                <div class="elementor-element elementor-element-7cf339ba elementor-widget elementor-widget-heading"
                                    data-id="7cf339ba" data-element_type="widget" data-widget_type="heading.default">
                                    <div class="elementor-widget-container">
                                        <img src="{{ url('public/admin/uploaded/' . $dataShow->logo) }}"
                                            alt="logo" class="elementor-hidden-phone elementor-hidden-tablet"
                                            style="height: 100px;">
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-6a6bffdf elementor-widget elementor-widget-text-editor"
                                    data-id="6a6bffdf" data-element_type="widget"
                                    data-widget_type="text-editor.default">
                                    <div class="elementor-widget-container">
                                        <p>
                                        <p>{{ $dataShow->meta_description }}</p>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-53e1a2dd e-con-full e-flex e-con e-child"
                                data-id="53e1a2dd" data-element_type="container">
                                <div class="elementor-element elementor-element-77708575 elementor-widget elementor-widget-heading"
                                    data-id="77708575" data-element_type="widget" data-widget_type="heading.default">
                                    <div class="elementor-widget-container">
                                        <h2 class="elementor-heading-title elementor-size-default">روابط مهمة</h2>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-d0a6ad2 hfe-link-redirect-self_link hfe-nav-menu__breakpoint-none hfe-nav-menu__align-left hfe-submenu-icon-arrow elementor-widget elementor-widget-navigation-menu"
                                    data-id="d0a6ad2" data-element_type="widget"
                                    data-settings="{&quot;padding_horizontal_menu_item&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:12,&quot;sizes&quot;:[]},&quot;padding_vertical_menu_item&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:8,&quot;sizes&quot;:[]},&quot;padding_horizontal_menu_item_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_horizontal_menu_item_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_vertical_menu_item_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_vertical_menu_item_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;menu_space_between&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;menu_space_between_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;menu_space_between_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;dropdown_border_radius&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;dropdown_border_radius_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;dropdown_border_radius_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;padding_horizontal_dropdown_item&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_horizontal_dropdown_item_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_horizontal_dropdown_item_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_vertical_dropdown_item&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:15,&quot;sizes&quot;:[]},&quot;padding_vertical_dropdown_item_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;padding_vertical_dropdown_item_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;distance_from_menu&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;distance_from_menu_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;distance_from_menu_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_size&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_size_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_size_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_border_width&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_border_width_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_border_width_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_border_radius&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_border_radius_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;toggle_border_radius_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}"
                                    data-widget_type="navigation-menu.default">
                                    <div class="elementor-widget-container">
                                        <div class="hfe-nav-menu hfe-layout-vertical hfe-nav-menu-layout vertical"
                                            data-layout="vertical">
                                            <div role="button" class="hfe-nav-menu__toggle elementor-clickable"
                                                tabindex="0" aria-label="Menu Toggle">
                                                <span class="screen-reader-text">Menu</span>
                                                <div class="hfe-nav-menu-icon">
                                                </div>
                                            </div>
                                            <nav class="hfe-nav-menu__layout-vertical hfe-nav-menu__submenu-arrow"
                                                data-toggle-icon="" data-close-icon="" data-full-width="">
                                                <ul id="menu-1-d0a6ad2" class="hfe-nav-menu">
                                                    <li id="menu-item-847"
                                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-11 current_page_item parent hfe-creative-menu">
                                                        <a href="{{ route('home') }}"
                                                            class="hfe-menu-item">الرئيسية</a>
                                                    </li>
                                                    <li id="menu-item-1001"
                                                        class="menu-item menu-item-type-post_type menu-item-object-page parent hfe-creative-menu">
                                                        <a href="{{ route('index.front.about') }}"
                                                            class="hfe-menu-item">من نحن</a>
                                                    </li>
                                                    <li id="menu-item-1247"
                                                        class="menu-item menu-item-type-post_type menu-item-object-page parent hfe-creative-menu">
                                                        <a href="{{ route('index.front.services') }}"
                                                            class="hfe-menu-item">الخدمات</a>
                                                    </li>
                                                    <li id="menu-item-8804"
                                                        class="menu-item menu-item-type-post_type menu-item-object-page parent hfe-creative-menu">
                                                        <a href="{{ route('index.front.articles') }}"
                                                            class="hfe-menu-item">المقالات</a>
                                                    </li>

                                                    <li id="menu-item-1000"
                                                        class="menu-item menu-item-type-post_type menu-item-object-page parent hfe-creative-menu">
                                                        <a href="{{ route('index.front.contacts') }}"
                                                            class="hfe-menu-item">اتصل بنا</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-40998c04 e-con-full e-flex e-con e-child"
                                data-id="40998c04" data-element_type="container">
                                <div class="elementor-element elementor-element-654bccaf elementor-widget elementor-widget-heading"
                                    data-id="654bccaf" data-element_type="widget" data-widget_type="heading.default">
                                    <div class="elementor-widget-container">
                                        <h2 class="elementor-heading-title elementor-size-default">منصاة التواصل </h2>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-5871c9ae e-grid-align-left elementor-shape-circle elementor-grid-0 elementor-widget elementor-widget-social-icons"
                                    data-id="5871c9ae" data-element_type="widget"
                                    data-widget_type="social-icons.default">
                                    <div class="elementor-widget-container">
                                        <div class="elementor-social-icons-wrapper elementor-grid" role="list">
                                            <span class="elementor-grid-item" role="listitem">
                                                <a href="{{ $dataShow->facebook }}"
                                                    class="elementor-icon elementor-social-icon elementor-social-icon-facebook elementor-repeater-item-747f675"
                                                    target="_blank">
                                                    <span class="elementor-screen-only">Facebook</span>
                                                    <svg aria-hidden="true" class="e-font-icon-svg e-fab-facebook"
                                                        viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z">
                                                        </path>
                                                    </svg> </a>
                                            </span>
                                            <span class="elementor-grid-item" role="listitem">
                                                <a href="{{ $dataShow->instagram }}"
                                                    class="elementor-icon elementor-social-icon elementor-social-icon-instagram elementor-repeater-item-7558d56"
                                                    target="_blank">
                                                    <span class="elementor-screen-only">Instagram</span>
                                                    <svg aria-hidden="true" class="e-font-icon-svg e-fab-instagram"
                                                        viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z">
                                                        </path>
                                                    </svg> </a>
                                            </span>
                                            <span class="elementor-grid-item" role="listitem">
                                                <a href="{{ $dataShow->linkedin }}"
                                                    class="elementor-icon elementor-social-icon elementor-social-icon-linkedin elementor-repeater-item-8a4bf71"
                                                    target="_blank">
                                                    <span class="elementor-screen-only">Linkedin</span>
                                                    <svg aria-hidden="true" class="e-font-icon-svg e-fab-linkedin"
                                                        viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z">
                                                        </path>
                                                    </svg> </a>
                                            </span>

                                            <span class="elementor-grid-item" role="listitem">
                                                <a href="{{ $dataShow->twitter }}"
                                                    class="elementor-icon elementor-social-icon elementor-social-icon-twitter elementor-repeater-item-8a4bf71"
                                                    target="_blank">
                                                    <span class="elementor-screen-only">Twitter</span>
                                                    <svg aria-hidden="true" class="e-font-icon-svg e-fab-twitter"
                                                        viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M459.4 151.7c.3 4.5.3 9.1.3 13.7 0 139.1-105.9 299.2-299.2 299.2-59.4 0-114.6-17.4-161.1-47.3 8.4.9 16.6 1.2 25.2 1.2 49.1 0 94.2-16.6 130.3-44.8-46.1-.9-84.8-31.2-98.1-72.7 6.5 1.2 13.2 1.8 20.1 1.8 9.7 0 19.1-1.2 28-3.8-48.1-9.7-84.3-52.1-84.3-103v-1.2c14.1 7.8 30.4 12.6 47.5 13.2-28.3-18.9-46.8-51-46.8-87.4 0-19.4 5.2-37.2 14.4-52.8 52.1 63.9 130.3 105.9 218.4 110.7-1.8-7.8-2.7-16-2.7-24.3 0-58.5 47.5-106 106-106 30.4 0 57.8 12.6 77 32.9 24.3-4.5 47.2-13.5 67.9-25.5-7.8 24.6-24.6 45.1-46.1 58.2 21.6-2.4 42.5-8.4 61.8-17-14.4 21.3-32.4 40.2-53.1 55.2z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            </span>

                                            <span class="elementor-grid-item" role="listitem">
                                                <a href="{{ $dataShow->youtube }}"
                                                    class="elementor-icon elementor-social-icon elementor-social-icon-youtube elementor-repeater-item-8a4bf71"
                                                    target="_blank">
                                                    <span class="elementor-screen-only">YouTube</span>
                                                    <svg aria-hidden="true" class="e-font-icon-svg e-fab-youtube"
                                                        viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M549.655 124.083c-6.281-23.64-24.84-42.2-48.48-48.48C458.867 64 288 64 288 64s-170.867 0-213.175 11.603c-23.64 6.281-42.2 24.84-48.48 48.48C15.742 166.39 15.742 256 15.742 256s0 89.61 10.603 131.917c6.281 23.64 24.84 42.2 48.48 48.48C117.133 448 288 448 288 448s170.867 0 213.175-11.603c23.64-6.281 42.2-24.84 48.48-48.48C560.258 345.61 560.258 256 560.258 256s0-89.61-10.603-131.917zM232 338.5v-165l142 82.5-142 82.5z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            </span>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-28a41c48 e-con-full e-flex e-con e-child"
                                data-id="28a41c48" data-element_type="container">
                                <div class="elementor-element elementor-element-37f25478 elementor-widget elementor-widget-heading"
                                    data-id="37f25478" data-element_type="widget" data-widget_type="heading.default">
                                    <div class="elementor-widget-container">
                                        <h2 class="elementor-heading-title elementor-size-default">تواصل معنا</h2>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-6a79a138 elementor-align-left elementor-mobile-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                    data-id="6a79a138" data-element_type="widget"
                                    data-widget_type="icon-list.default">
                                    <div class="elementor-widget-container">
                                        <ul class="elementor-icon-list-items">
                                            <li class="elementor-icon-list-item">
                                                <a href="tel:{{ $dataShow->phone }}">

                                                    <span class="elementor-icon-list-icon">
                                                        <svg aria-hidden="true"
                                                            class="e-font-icon-svg e-fas-phone-alt"
                                                            viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z">
                                                            </path>
                                                        </svg> </span>
                                                    <span
                                                        class="elementor-icon-list-text">{{ $dataShow->phone }}</span>
                                                </a>
                                            </li>

                                            <li class="elementor-icon-list-item">
                                                <a href="mailto:{{ $dataShow->email }}">

                                                    <span class="elementor-icon-list-icon">
                                                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope"
                                                            viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z">
                                                            </path>
                                                        </svg> </span>
                                                    <span
                                                        class="elementor-icon-list-text">{{ $dataShow->email }}</span>
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-cd6b973 e-flex e-con-boxed e-con e-parent"
                        data-id="cd6b973" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-ceac4d1 e-con-full e-flex e-con e-child"
                                data-id="ceac4d1" data-element_type="container">
                                <div class="elementor-element elementor-element-c18f28e elementor-widget elementor-widget-text-editor"
                                    data-id="c18f28e" data-element_type="widget"
                                    data-widget_type="text-editor.default">
                                    <div class="elementor-widget-container">
                                        <p>جميع الحقوق محفوظة لدي {{ $dataShow->meta_title }} &copy;
                                            {{ date('Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script>
        const lazyloadRunObserver = () => {
            const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
            const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        let lazyloadBackground = entry.target;
                        if (lazyloadBackground) {
                            lazyloadBackground.classList.add('e-lazyloaded');
                        }
                        lazyloadBackgroundObserver.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '200px 0px 200px 0px'
            });
            lazyloadBackgrounds.forEach((lazyloadBackground) => {
                lazyloadBackgroundObserver.observe(lazyloadBackground);
            });
        };
        const events = [
            'DOMContentLoaded',
            'elementor/lazyload/observe',
        ];
        events.forEach((event) => {
            document.addEventListener(event, lazyloadRunObserver);
        });
    </script>
    <link rel='stylesheet' id='widget-image-css' href='{{ url('public/front/assets/css/widget-image.min.css') }}'
        type='text/css' media='all' />


    <script type="text/javascript" src='{{ url('public/front/assets/js/webpack.runtime.min.js') }}'
        id="elementor-webpack-runtime-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/frontend-modules.min.js') }}'
        id="elementor-frontend-modules-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/core.min.js') }}' id="jquery-ui-core-js"></script>
    <script type="text/javascript" id="elementor-frontend-js-before">
        /* <![CDATA[ */
        var elementorFrontendConfig = {
            "environmentMode": {
                "edit": false,
                "wpPreview": false,
                "isScriptDebug": false
            },
            "i18n": {
                "shareOnFacebook": "Share on Facebook",
                "shareOnTwitter": "Share on Twitter",
                "pinIt": "Pin it",
                "download": "Download",
                "downloadImage": "Download image",
                "fullscreen": "Fullscreen",
                "zoom": "Zoom",
                "share": "Share",
                "playVideo": "Play Video",
                "previous": "Previous",
                "next": "Next",
                "close": "Close",
                "a11yCarouselPrevSlideMessage": "Previous slide",
                "a11yCarouselNextSlideMessage": "Next slide",
                "a11yCarouselFirstSlideMessage": "This is the first slide",
                "a11yCarouselLastSlideMessage": "This is the last slide",
                "a11yCarouselPaginationBulletMessage": "Go to slide"
            },
            "is_rtl": false,
            "breakpoints": {
                "xs": 0,
                "sm": 480,
                "md": 768,
                "lg": 1025,
                "xl": 1440,
                "xxl": 1600
            },
            "responsive": {
                "breakpoints": {
                    "mobile": {
                        "label": "Mobile Portrait",
                        "value": 767,
                        "default_value": 767,
                        "direction": "max",
                        "is_enabled": true
                    },
                    "mobile_extra": {
                        "label": "Mobile Landscape",
                        "value": 880,
                        "default_value": 880,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "tablet": {
                        "label": "Tablet Portrait",
                        "value": 1024,
                        "default_value": 1024,
                        "direction": "max",
                        "is_enabled": true
                    },
                    "tablet_extra": {
                        "label": "Tablet Landscape",
                        "value": 1200,
                        "default_value": 1200,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "laptop": {
                        "label": "Laptop",
                        "value": 1366,
                        "default_value": 1366,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "widescreen": {
                        "label": "Widescreen",
                        "value": 2400,
                        "default_value": 2400,
                        "direction": "min",
                        "is_enabled": false
                    }
                },
                "hasCustomBreakpoints": false
            },
            "version": "3.32.2",
            "is_static": false,
            "experimentalFeatures": {
                "e_font_icon_svg": true,
                "additional_custom_breakpoints": true,
                "container": true,
                "nested-elements": true,
                "home_screen": true,
                "global_classes_should_enforce_capabilities": true,
                "e_variables": true,
                "cloud-library": true,
                "e_opt_in_v4_page": true,
                "import-export-customization": true
            },
            // "urls": {
            //     "assets": "https:\/wp-content\/plugins\/elementor\/assets\/",
            //     "ajaxurl": "https:\/wp-admin\/admin-ajax.php",
            //     "uploadUrl": "https:\/wp-content\/uploads"
            // }
            "urls": {
                "assets": "https:\/\/archonomic.com\/wp-content\/plugins\/elementor\/assets\/",
                "ajaxurl": "https:\/\/archonomic.com\/wp-admin\/admin-ajax.php",
                "uploadUrl": "https:\/\/archonomic.com\/wp-content\/uploads"

            },
            "nonces": {
                "floatingButtonsClickTracking": "e57fe631dc"
            },
            "swiperClass": "swiper",
            "settings": {
                "page": [],
                "editorPreferences": []
            },
            "kit": {
                "active_breakpoints": ["viewport_mobile", "viewport_tablet"],
                "global_image_lightbox": "yes",
                "lightbox_enable_counter": "yes",
                "lightbox_enable_fullscreen": "yes",
                "lightbox_enable_zoom": "yes",
                "lightbox_enable_share": "yes",
                "lightbox_title_src": "title",
                "lightbox_description_src": "description"
            },
            "post": {
                "id": 11,
                "title": "arimosoft",
                "excerpt": "",
                "featuredImage": false
            }
        };
        /* ]]> */
    </script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/frontend.min.js') }}" id="elementor-frontend-js">
    </script>
    <script type="text/javascript" src="{{ url('public/front/assets/css3/tabs.min.js') }}" id="jquery-ui-tabs-js"></script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/progressbar.min.js') }}" id="progress-bar-js">
    </script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/swiper.min.js') }}" id="swiper-js"></script>

    <script type="text/javascript" src="{{ url('public/front/assets/js/typed.js') }}" id="typed-js"></script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/fslightbox.min.js') }}" id="fslightbox-js">
    </script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/isotope.pkgd.min.js') }}" id="isotope-js"></script>
    <script type="text/javascript" src="{{ url('public/front/assets/js/packery-mode.pkgd.min.js') }}" id="packery-js">
    </script>
    <script type="text/javascript" id="qi-addons-for-elementor-script-js-extra">
        /* <![CDATA[ */
        var qodefQiAddonsGlobal = {
            "vars": {
                "adminBarHeight": 0,
                "iconArrowLeft": "<svg  xmlns=\"http:\/\/www.w3.org\/2000\/svg\" x=\"0px\" y=\"0px\" viewBox=\"0 0 34.2 32.3\" xml:space=\"preserve\" style=\"stroke-width: 2;\"><line x1=\"0.5\" y1=\"16\" x2=\"33.5\" y2=\"16\"\/><line x1=\"0.3\" y1=\"16.5\" x2=\"16.2\" y2=\"0.7\"\/><line x1=\"0\" y1=\"15.4\" x2=\"16.2\" y2=\"31.6\"\/><\/svg>",
                "iconArrowRight": "<svg  xmlns=\"http:\/\/www.w3.org\/2000\/svg\" x=\"0px\" y=\"0px\" viewBox=\"0 0 34.2 32.3\" xml:space=\"preserve\" style=\"stroke-width: 2;\"><line x1=\"0\" y1=\"16\" x2=\"33\" y2=\"16\"\/><line x1=\"17.3\" y1=\"0.7\" x2=\"33.2\" y2=\"16.5\"\/><line x1=\"17.3\" y1=\"31.6\" x2=\"33.5\" y2=\"15.4\"\/><\/svg>",
                "iconClose": "<svg  xmlns=\"http:\/\/www.w3.org\/2000\/svg\" x=\"0px\" y=\"0px\" viewBox=\"0 0 9.1 9.1\" xml:space=\"preserve\"><g><path d=\"M8.5,0L9,0.6L5.1,4.5L9,8.5L8.5,9L4.5,5.1L0.6,9L0,8.5L4,4.5L0,0.6L0.6,0L4.5,4L8.5,0z\"\/><\/g><\/svg>"
            }
        };
        /* ]]> */
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/main.min.js') }}'
        id="qi-addons-for-elementor-script-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.fitvids.js') }}' id="fitvids-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jarallax.min.js') }}' id="jarallax-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jarallax-video.min.js') }}' id="jarallax-video-js">
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.fluidbox.min.js') }}' id="fluidbox-js">
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.validate.js') }}' id="jqueryvalidation-js">
    </script>

    <script type="text/javascript" id="jqueryvalidation-js-after">
        /* <![CDATA[ */
        (function($) {
            "use strict";
            $.extend($.validator.messages, {
                required: "This field is required.",
                remote: "Please fix this field.",
                email: "Please enter a valid email address.",
                url: "Please enter a valid URL.",
                date: "Please enter a valid date.",
                dateISO: "Please enter a valid date ( ISO ).",
                number: "Please enter a valid number.",
                digits: "Please enter only digits.",
                equalTo: "Please enter the same value again.",
                maxlength: $.validator.format("Please enter no more than {0} characters."),
                minlength: $.validator.format("Please enter at least {0} characters."),
                rangelength: $.validator.format("Please enter a value between {0} and {1} characters long."),
                range: $.validator.format("Please enter a value between {0} and {1}."),
                max: $.validator.format("Please enter a value less than or equal to {0}."),
                min: $.validator.format("Please enter a value greater than or equal to {0}."),
                step: $.validator.format("Please enter a multiple of {0}.")
            });
        })(jQuery);
        /* ]]> */
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.magnific-popup.min.js') }}'
        id="magnific-popup-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/owl.carousel.min.js') }}' id="owl-carousel-js">
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/imagesloaded.min.js') }}' id="imagesloaded-js">
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.collagePlus.min.js') }}'
        id="collagePlus-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.fittext.js') }}' id="fittext-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/resize-sensor.js') }}' id="resize-sensor-js">
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/jquery.sticky-sidebar.min.js') }}'
        id="sticky-sidebar-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/main.js') }}' id="archy-main-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/smooth-scroll.js') }}' id="smooth-scroll-js">
    </script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/shortcodes.js') }}'
        id="pixelwars-core-shortcodes-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/prime-slider-site.min.js') }}'
        id="prime-slider-site-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/menu.js') }}'
        id="uc_ac_assets_file_menu_js_9513-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/ue-flip-box-item.js') }}'
        id="uc_ac_assets_file_ue_flip_box_item_js_3131-js"></script>
    <script type="text/javascript" src='{{ url('public/front/assets/js/frontend.js') }}' id="hfe-frontend-js-js"></script>




    <!--   Unlimited Elements 1.5.103 Scripts -->
    <script type='text/javascript' id='unlimited-elements-scripts'>
        /* Fullscreen Menu scripts: */

        jQuery(document).ready(function() {
            function uc_fullscreen_navigation_menu_elementor_84a1e38_start() {


                var objWidget = jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38");
                var objCheckbox = objWidget.find(".checkbox-toggle");
                var objInputWrapper = objWidget.find(".ue-input-wrapper-align");

                var menuOpenedClass = "menu-opened";

                if (objCheckbox.is(":checked"))
                    objCheckbox.removeAttr("checked");

                objCheckbox.prop('checked', false);
                objWidget.removeClass(menuOpenedClass);

                var objLinks = jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38 .uc-list-menu a");
                var objBody = jQuery("body.elementor-page");
                var objHTML = jQuery("html");


                objWidget.delegate(".checkbox-toggle", "click", function() {
                    console.log('test')
                    if (objCheckbox.is(":checked")) {
                        objBody.addClass(menuOpenedClass);
                        objHTML.addClass(menuOpenedClass);
                        objWidget.addClass(menuOpenedClass);
                        objMenu.collapseAll();
                        objMenu.openCurrentPageMenuItem();
                        objLinks.each(function() {
                            var objLink = jQuery(this);
                            toggleIcon(objLink);
                        });

                    } else {
                        objBody.removeClass(menuOpenedClass);
                        objHTML.removeClass(menuOpenedClass);
                        objWidget.removeClass(menuOpenedClass);
                    }
                });

                function toggleIcons() {
                    var objLinks = jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38 .uc-list-menu a");
                    var objMenu = jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38");
                    var objExpandIcon = objMenu.find(".ue_inner_menu_expand_icon").html();
                    var objCollapseIcon = objMenu.find(".ue_inner_menu_collapse_icon").html();

                    objLinks.each(function() {
                        var objLink = jQuery(this);
                        var isLinkOpened = objLink.hasClass('expanded');
                        var objLinkContainer = objLink.find('.uc-menu-item-pointer');

                        // Update icon based on the state of the menu item
                        if (isLinkOpened) {
                            objLinkContainer.html(objCollapseIcon);
                        } else {
                            objLinkContainer.html(objExpandIcon);
                        }
                    });
                }

                function toggleIcon(objLink) {
                    var isLinkOpened = objLink.hasClass('expanded');
                    var objLinkContainer = objLink.find('.uc-menu-item-pointer');
                    var objMenu = jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38");
                    var objExpandIcon = objMenu.find(".ue_inner_menu_expand_icon").html();
                    var objCollapseIcon = objMenu.find(".ue_inner_menu_collapse_icon").html();

                    // Update icon based on the state of the menu item
                    if (isLinkOpened) {
                        objLinkContainer.html(objCollapseIcon);
                    } else {
                        objLinkContainer.html(objExpandIcon);
                    }

                    // Update all icons
                    toggleIcons();
                }


                jQuery(window).on("keydown", function(e) {
                    if (e.key == "Escape") {
                        if (objCheckbox.is(":checked"))
                            objCheckbox.removeAttr("checked");

                        objCheckbox.prop('checked', false);
                        objWidget.removeClass(menuOpenedClass);

                        objHTML.removeClass(menuOpenedClass);
                    }
                });

                //imitate top position of the close icon


                if (typeof UCFullscreenMenu == "undefined")
                    console.log(
                        "fullscreen menu error: the fullscreen file: menu.js in ac_assets folder is missing or empty, please check"
                    );

                var objMenu = new UCFullscreenMenu(
                    "uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_inner_menu");
                objMenu.runMenu();

                objLinks.click(function(e) {
                    var objLink = jQuery(this);

                    toggleIcon(objLink);

                    var url = objLink.attr("href");
                    url = jQuery.trim(url);

                    if (!url)
                        return (true);

                    var objLinkParent = objLink.parent();
                    var isClickable = jQuery(
                        "#uc_fullscreen_navigation_menu_elementor_84a1e38 .ue_inner_menu").data(
                        'clickable');

                    function goToItem() {
                        if (objCheckbox.is(":checked"))
                            objCheckbox.removeAttr("checked");

                        objCheckbox.prop('checked', false);
                        objWidget.removeClass(menuOpenedClass);


                        objBody.removeClass(menuOpenedClass);
                        objHTML.removeClass(menuOpenedClass);
                    }

                    var expandCollapsed = jQuery('.uc-menu-item-pointer');
                    var target = e.target

                    if (target.className == expandCollapsed[0].className)
                        return (true);

                    if (isClickable == false) {

                        if (objLinkParent.hasClass('menu-item-has-children'))
                            return (true)
                        else
                            goToItem();

                    } else {
                        goToItem();
                    }

                    return (true);
                });



                objLinks.each(function() {
                    objLink = jQuery(this);
                    toggleIcon(objLink);
                });



                /**
                 * fix for sticky parent section
                 */
                function initFixForStickyParent() {
                    var objParents = objWidget.parents();
                    var objStikyParent;

                    objParents.each(function() {
                        var objParent = jQuery(this);

                        if (objParent.hasClass("elementor-sticky") == true) {
                            var isParentVisible = objParent.is(":visible");

                            if (isParentVisible == true) {
                                objParent.addClass("uc-visible")
                                objParent.removeClass("uc-hidden")
                            } else {
                                objParent.addClass("uc-hidden")
                                objParent.removeClass("uc-visible")
                            }

                        }

                    });
                }

                //init fix for sticky
                setTimeout(initFixForStickyParent, 300);

                jQuery(window).on("scroll", function() {
                    //init fix for sticky
                    setTimeout(initFixForStickyParent, 100);
                });

                // Fix: safari browser fullscrenn menu not displayed correctly
                jQuery(document).ready(function() {
                    var isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
                    if (isSafari) {
                        jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38").closest(
                            ".e-flex.e-con-boxed.e-con.e-parent").css("overflow", "visible");
                    }
                });

            }
            if (jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38").length)
                uc_fullscreen_navigation_menu_elementor_84a1e38_start();
            jQuery(document).on('elementor/popup/show', (event, id, objPopup) => {
                if (objPopup.$element.has(jQuery("#uc_fullscreen_navigation_menu_elementor_84a1e38"))
                    .length) uc_fullscreen_navigation_menu_elementor_84a1e38_start();
            });
        });



        /* Flip Box Carousel scripts: */

        jQuery(document).ready(function() {
            function uc_carousel_flip_box_elementor_6ac91f6_start() {


                var objWidget = jQuery('#uc_carousel_flip_box_elementor_6ac91f6');

                /**
                 * init flipbox
                 */
                function initFlipbox() {
                    var objFlips = objWidget.find(".ue-flip-box");

                    jQuery.each(objFlips, function(index, flip) {
                        var objFlip = jQuery(flip);

                        new UEFlipboxItem(objFlip);
                    });
                }

                //carousel type owl

                /**
                 * init owl
                 */
                function initCarousel() {
                    objWidget.owlCarousel({
                        loop: true,
                        rtl: false,
                        setActiveClassOnMobile: true,
                        changeItemOnClick: false,
                        center: true,
                        margin: 20,
                        autoplay: true,
                        autoplayHoverPause: true,
                        paddingType: "none",
                        slideTransition: 'ease',
                        autoplayTimeout: 5000,
                        smartSpeed: 1000,
                        dots: false,



                        nav: false,


                        responsiveClass: true,
                        mouseDrag: true,
                        touchDrag: true,
                        responsive: {
                            0: {
                                items: 1,


                            },
                            768: {
                                items: 2,


                            },
                            980: {
                                items: 4,


                            }
                        }
                    });


                    objWidget.trigger("uc-object-ready");
                    jQuery(document).trigger("uc-remote-parent-init", [objWidget]);

                }

                //init carousel
                initCarousel();

                //init events
                objWidget.on("uc_ajax_refreshed", function() {
                    objWidget.trigger('destroy.owl.carousel');
                    initCarousel();
                });

                //end carousel type owl 

                //carousel type marquee
                //end carousel type marquee

                setTimeout(initFlipbox, 500);

            }
            if (jQuery("#uc_carousel_flip_box_elementor_6ac91f6").length)
                uc_carousel_flip_box_elementor_6ac91f6_start();
            jQuery(document).on('elementor/popup/show', (event, id, objPopup) => {
                if (objPopup.$element.has(jQuery("#uc_carousel_flip_box_elementor_6ac91f6")).length)
                    uc_carousel_flip_box_elementor_6ac91f6_start();
            });
        });
    </script>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#description'), {
                language: 'ar',
                toolbar: [
                    'heading', '|', 'bold', 'italic', 'underline', 'strikethrough',
                    'link', '|', 'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                    'blockQuote', '|', 'undo', 'redo', '|', 'fontColor', 'fontBackgroundColor',
                    'fontSize', 'fontFamily'
                ],
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>
