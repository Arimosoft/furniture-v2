@extends('front.main')
@section('title', $data->meta_title)
@section('meta_description', $data->meta_description)
@section('meta_keywords', $data->meta_keywords)
@section('og_title', $data->og_title)
@section('og_description', $data->og_description)
@section('content')
    <div data-elementor-type="wp-page" data-elementor-id="11" class="elementor elementor-11">
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-5312973d elementor-section-full_width elementor-section-height-min-height elementor-section-height-default elementor-section-items-middle"
            data-id="5312973d" data-element_type="section"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-42d1523a"
                    data-id="42d1523a" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-733b2ef5 elementor-widget-tablet__width-inherit full elementor-widget elementor-widget-prime-slider-general"
                            data-id="733b2ef5" data-element_type="widget" id="slider"
                            data-widget_type="prime-slider-general.default">
                            <div class="elementor-widget-container">
                                <div class="bdt-prime-slider">
                                    <div class="bdt-prime-slider-skin-general">
                                        <div class="bdt-position-relative bdt-visible-toggle"
                                            bdt-slideshow="{&quot;animation&quot;:&quot;fade&quot;,&quot;ratio&quot;:&quot;32:17&quot;,&quot;min-height&quot;:640,&quot;autoplay&quot;:true,&quot;autoplay-interval&quot;:&quot;6000&quot;,&quot;pause-on-hover&quot;:true,&quot;draggable&quot;:true,&quot;velocity&quot;:1,&quot;finite&quot;:false}"
                                            data-settings="{&quot;id&quot;:&quot;#bdt-733b2ef5&quot;,&quot;animation_status&quot;:&quot;no&quot;}"
                                            id="bdt-733b2ef5">
                                            <ul class="bdt-slideshow-items">

                                                @if (@isset($slider) and !@empty($slider) and count($slider) > 0)
                                                    @foreach ($slider as $info)
                                                        <li
                                                            class="bdt-slideshow-item bdt-flex bdt-flex-middle bdt-flex-center elementor-repeater-item-9f9a850">
                                                            <div
                                                                class="bdt-position-cover bdt-animation-kenburns bdt-transform-origin-center-left">


                                                                <div class="bdt-ps-slide-img"
                                                                    style="background-image: url('{{ url('public/admin/uploaded/' . $info->image) }}')">
                                                                </div>


                                                            </div>

                                                            <div class="bdt-overlay-default bdt-position-cover"></div>

                                                            <a href="{{ $info->link }}">
                                                                <div class="bdt-prime-slider-wrapper">
                                                                    <div class="bdt-prime-slider-content">
                                                                        <div class="bdt-prime-slider-desc">


                                                                            <div data-reveal="reveal-active"
                                                                                class="bdt-main-title"
                                                                                data-bdt-slideshow-parallax="x: 100,0,-20; opacity: 1,1,0">
                                                                                <h1 class="bdt-title-tag" style="color: {{ $info->color_title }};">
                                                                                    {{ $info->title }} </h1>
                                                                            </div>


                                                                            <div
                                                                                data-bdt-slideshow-parallax="x: 150,0,-30; opacity: 1,1,0">
                                                                                <div class="bdt-btn-wrapper">
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div data-reveal="reveal-active"
                                                                            class="bdt-slider-excerpt"
                                                                            data-bdt-slideshow-parallax="y: 50,0,-10; opacity: 1,1,0" style="{{ $info->color_title }};">
                                                                            {{ $info->contect }}</div>

                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                @else
                                                    <li
                                                        class="bdt-slideshow-item bdt-flex bdt-flex-middle bdt-flex-center elementor-repeater-item-9f9a850">
                                                        <div
                                                            class="bdt-position-cover bdt-animation-kenburns bdt-transform-origin-center-left">


                                                            <div class="bdt-ps-slide-img"
                                                                style="background-image: url('{{ url('public/front/assets/opps.jpg') }}')">
                                                            </div>


                                                        </div>

                                                        <div class="bdt-overlay-default bdt-position-cover"></div>

                                                        <div class="bdt-prime-slider-wrapper">
                                                            <div class="bdt-prime-slider-content">
                                                                <div class="bdt-prime-slider-desc">


                                                                    <div data-reveal="reveal-active" class="bdt-main-title"
                                                                        data-bdt-slideshow-parallax="x: 100,0,-20; opacity: 1,1,0">
                                                                        <h1 class="bdt-title-tag">
                                                                            <span>عذرا لا يوجد بيانات</span>
                                                                        </h1>
                                                                    </div>


                                                                    <div
                                                                        data-bdt-slideshow-parallax="x: 150,0,-30; opacity: 1,1,0">
                                                                        <div class="bdt-btn-wrapper">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div data-reveal="reveal-active" class="bdt-slider-excerpt"
                                                                    data-bdt-slideshow-parallax="y: 50,0,-10; opacity: 1,1,0">
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </li>
                                                @endif
                                            </ul>

                                            <div class="reveal-muted">
                                                <a class="bdt-position-bottom-right bdt-prime-slider-previous"
                                                    href="#" bdt-slidenav-previous bdt-slideshow-item="previous"></a>
                                                <a class="bdt-position-bottom-right bdt-prime-slider-next" href="#"
                                                    bdt-slidenav-next bdt-slideshow-item="next"></a>
                                            </div>



                                            <div>
                                                <ul
                                                    class="bdt-slideshow-nav bdt-dotnav bdt-margin-large bdt-position-bottom-left bdt-text-center reveal-muted">
                                                </ul>
                                            </div>

                                        </div>

                                        <div class="bdt-prime-slider-social-icon reveal-muted">


                                            <a target="_blank" href="{{ $dataShow->facebook }}" class="bdt-social-animate"
                                                data-bdt-tooltip="title: Facebook; pos: right">
                                                <svg aria-hidden="true" class="fa-fw e-font-icon-svg e-fab-facebook-f"
                                                    viewBox="0 0 320 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z">
                                                    </path>
                                                </svg> </a>
                                            <a target="_blank" href="{{ $dataShow->twitter }}" class="bdt-social-animate"
                                                data-bdt-tooltip="title: Twitter; pos: right">
                                                <svg aria-hidden="true" class="fa-fw e-font-icon-svg e-fab-twitter"
                                                    viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z">
                                                    </path>
                                                </svg> </a>
                                            <a target="_blank" href="{{ $dataShow->instagram }}" class="bdt-social-animate"
                                                data-bdt-tooltip="title: Instagram; pos: right">
                                                <svg aria-hidden="true" class="fa-fw e-font-icon-svg e-fab-instagram"
                                                    viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z">
                                                    </path>
                                                </svg> </a>
                                        </div>

                                        <div class="bdt-scroll-down-wrapper">
                                            <button class="bdt-scroll-down reveal-muted" data-settings="[]"
                                                data-selector="#my-header">
                                                <span bdt-scrollspy="cls: bdt-animation-slide-right; repeat: true"
                                                    class="bdt-scroll-down-content-wrapper">
                                                    <span class="bdt-scroll-icon">

                                                        {{-- <svg version="1.1" id="Capa_1"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                            viewBox="0 0 64 64" style="enable-background:new 0 0 64 64;"
                                                            xml:space="preserve">
                                                            <g>
                                                                <g>
                                                                    <polygon
                                                                        points="31,0 31,60.586 23.707,53.293 22.293,54.854 31.293,64 32.707,64 41.707,54.854 40.293,53.366 33,60.586 33,0 " />
                                                                </g>
                                                            </g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                            <g></g>
                                                        </svg> --}}

                                                    </span>
                                                    
                                                </span>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-7a2ce7d elementor-section-full_width elementor-section-height-min-height elementor-hidden-desktop elementor-hidden-tablet elementor-hidden-mobile elementor-section-height-default elementor-section-items-middle"
            data-id="7a2ce7d" data-element_type="section"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f6f535c"
                    data-id="f6f535c" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-36ae1b7 elementor-widget-tablet__width-inherit full elementor-widget elementor-widget-prime-slider-general"
                            data-id="36ae1b7" data-element_type="widget" data-widget_type="prime-slider-general.slide">
                            <div class="elementor-widget-container">
                                <div class="bdt-prime-slider">
                                    <div class="bdt-prime-slider-skin-slide">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-97b21f8 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="97b21f8" data-element_type="section">
            <div class="elementor-container elementor-column-gap-default" id="#bdt-scroll-down-text">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f3f3f78"
                    data-id="f3f3f78" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-b75fa9a elementor-widget__width-auto animated-slow elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_button"
                            data-id="b75fa9a" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:&quot;200&quot;}"
                            data-widget_type="qi_addons_for_elementor_button.default">
                            <div class="elementor-widget-container">
                                <a class="qodef-shortcode qodef-m qodef-qi-button qodef-html--link qodef-layout--textual qodef-icon--right qodef-hover--icon-move-horizontal-short qodef-text-underline qodef-underline--left"
                                    href="{{ route('index.front.about') }}" target="_self">
                                    <span class="qodef-m-text" id="#bdt-scroll-down-text" style="font-size: 18px;">من
                                        نحن</span>
                                    <span class="qodef-m-icon">
                                        <span class="qodef-m-icon-inner">
                                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="7px"
                                                height="7px" viewBox="1.25 1.25 7 7" xml:space="preserve">
                                                <polygon fill="#ffffff"
                                                    points="1.25,1.25 1.25,2.25 6.543,2.25 1.25,7.543 1.958,8.25 7.25,2.957 7.25,8.25 8.25,8.25 8.25,1.25 8.25,1.25 ">
                                                </polygon>
                                            </svg> </span>
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-8302278 elementor-widget elementor-widget-qi_addons_for_elementor_animated_text"
                            data-id="8302278" data-element_type="widget"
                            data-widget_type="qi_addons_for_elementor_animated_text.default">
                            <div class="elementor-widget-container">
                                <div class="qodef-shortcode qodef-m qodef-qi-animated-text qodef-qi--has-appear">
                                    <h2 class="qodef-m-title slide-from-left">
                                        <span class="qodef-e-word-holder">نبذة مختصرة عن الشركة</span>
                                    </h2>
                                </div>
                            </div>

                            <style>
                                .slide-from-left {
                                    display: inline-block;
                                    position: relative;
                                    opacity: 0;
                                    transform: translateX(-50px);
                                    animation: slideInLeft 1s ease forwards;
                                }

                                @keyframes slideInLeft {
                                    0% {
                                        opacity: 0;
                                        transform: translateX(-50px);
                                    }

                                    100% {
                                        opacity: 1;
                                        transform: translateX(0);
                                    }
                                }
                            </style>

                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-c8a97fc elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="c8a97fc" data-element_type="section"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-6204000"
                    data-id="6204000" data-element_type="column"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-38d19d2 animated-slow elementor-widget__width-initial elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_cards_slider"
                            data-id="38d19d2" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}"
                            data-widget_type="qi_addons_for_elementor_cards_slider.default">
                            <div class="elementor-widget-container">
                                <div class="qodef-shortcode qodef-m qodef-qi-cards-slider qodef-orientation--one-side qodef-navigation--hover-move qodef-orientation--left"
                                    data-orientation="left" data-offset="25">
                                    @php
                                        $about = App\Models\About::first();
                                        $images = json_decode($about->image, true);
                                    @endphp

                                    <div class="qodef-e-inner">
                                        @if (!empty($images))
                                            @foreach ($images as $img)
                                                <div class="qodef-m-card">
                                                    <div class="qodef-m-bundle-item">
                                                        <img loading="lazy" decoding="async"
                                                            src="{{ url('public/admin/uploaded/' . $img) }}"
                                                            alt="about image" width="450" height="400" />
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>


                                    <div class="qodef-m-fake-card">
                                        <img loading="lazy" decoding="async" src="#" alt="logo"
                                            width="450" height="400" />
                                    </div>
                                    <div class="qodef-m-navigation">
                                        <div class="qodef-nav qodef--prev"><svg class="qodef-swiper-arrow-left"
                                                xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 34.2 32.3"
                                                xml:space="preserve" style="stroke-width: 2;">
                                                <line x1="0.5" y1="16" x2="33.5" y2="16" />
                                                <line x1="0.3" y1="16.5" x2="16.2" y2="0.7" />
                                                <line x1="0" y1="15.4" x2="16.2" y2="31.6" />
                                            </svg></div>
                                        <div class="qodef-nav qodef--next"><svg class="qodef-swiper-arrow-right"
                                                xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 34.2 32.3"
                                                xml:space="preserve" style="stroke-width: 2;">
                                                <line x1="0" y1="16" x2="33" y2="16" />
                                                <line x1="17.3" y1="0.7" x2="33.2" y2="16.5" />
                                                <line x1="17.3" y1="31.6" x2="33.5" y2="15.4" />
                                            </svg></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-ac5079e"
                    data-id="ac5079e" data-element_type="column"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-1893371 animated-slow elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_tabs_horizontal"
                            data-id="1893371" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                            data-widget_type="qi_addons_for_elementor_tabs_horizontal.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="qodef-shortcode qodef-m qodef-qi-tabs-horizontal qodef-qi-clear qodef-layout--simple qodef-title-hover--underline-draw qodef-title-underline-from-left">
                                    <ul class="qodef-tabs-horizontal-navigation">



                                    </ul>
                                    <div class="qodef-tabs-horizontal-content" id="qodef-tab-de6d4f0">
                                        @php
                                            // خُد المحتوى الأصلي زي ما هو
                                            $content = $about->description;

                                            // استخدم مكتبة Str::words لقص النص بعدد كلمات مش حروف (عشان ميكسرش الوسوم)
                                            $shortContent = Str::words($content, 400, '...');
                                        @endphp

                                        <div style="font-size: 17px;">{!! $shortContent !!}</div>
                                    </div>


                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-86f60c7 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="86f60c7" data-element_type="section">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-b8e560a"
                    data-id="b8e560a" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-13b5185 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="13b5185" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-c33586d"
                                    data-id="c33586d" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-b2cef8c elementor-widget elementor-widget-qi_addons_for_elementor_animated_text"
                                            data-id="b2cef8c" data-element_type="widget"
                                            data-widget_type="qi_addons_for_elementor_animated_text.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="qodef-shortcode qodef-m qodef-qi-animated-text qodef-qi--has-appear">
                                                    <h2 class="qodef-m-title slide-from-left">
                                                        <span class="qodef-e-word-holder">خدماتنا الأساسية</span>
                                                    </h2>
                                                </div>
                                            </div>

                                            <style>
                                                .slide-from-left {
                                                    display: inline-block;
                                                    position: relative;
                                                    opacity: 0;
                                                    transform: translateX(-50px);
                                                    animation: slideInLeft 1s ease forwards;
                                                    white-space: nowrap;
                                                    direction: rtl;
                                                    
                                                }

                                                @keyframes slideInLeft {
                                                    0% {
                                                        opacity: 0;
                                                        transform: translateX(-50px);
                                                    }

                                                    100% {
                                                        opacity: 1;
                                                        transform: translateX(0);
                                                    }
                                                }
                                            </style>

                                        </div>

                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-8cf9373"
                                    data-id="8cf9373" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-d9ee8e9 elementor-widget__width-auto animated-slow elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_button"
                                            data-id="d9ee8e9" data-element_type="widget"
                                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:&quot;200&quot;}"
                                            data-widget_type="qi_addons_for_elementor_button.default">
                                            <div class="elementor-widget-container">
                                                <a class="qodef-shortcode qodef-m qodef-qi-button qodef-html--link qodef-layout--textual qodef-icon--right qodef-hover--icon-move-horizontal-short qodef-text-underline qodef-underline--left"
                                                    href="{{ route('index.front.services') }}" target="_self">
                                                    <span class="qodef-m-text" style="font-size: 18px;">جميع
                                                        الخدمات</span>
                                                    <span class="qodef-m-icon">
                                                        <span class="qodef-m-icon-inner">
                                                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                                                width="7px" height="7px" viewBox="1.25 1.25 7 7"
                                                                xml:space="preserve">
                                                                <polygon fill="#ffffff"
                                                                    points="1.25,1.25 1.25,2.25 6.543,2.25 1.25,7.543 1.958,8.25 7.25,2.957 7.25,8.25 8.25,8.25 8.25,1.25 8.25,1.25 ">
                                                                </polygon>
                                                            </svg> </span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-e719daa elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="e719daa" data-element_type="section">

                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-3a50264"
                                    data-id="3a50264" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-6ac91f6 elementor-widget elementor-widget-ucaddon_carousel_flip_box"
                                            data-id="6ac91f6" data-element_type="widget"
                                            data-widget_type="ucaddon_carousel_flip_box.default">
                                            <div class="elementor-widget-container">

                                                <!-- start Flip Box Carousel -->
                                                <link id='font-awesome-css'
                                                    href='{{ url('public/front/assets/css3/fontawesome-all.min.css') }}'
                                                    type='text/css' rel='stylesheet'>
                                                <link id='font-awesome-4-shim-css'
                                                    href='{{ url('public/front/assets/css3/fontawesome-v4-shims.min.css') }}'
                                                    type='text/css' rel='stylesheet'>
                                                <link id='uc_ac_assets_file_ue_flipbox_styles_css_12033-css'
                                                    href='{{ url('public/front/assets/css3/ue-flipbox-styles.css') }}'
                                                    type='text/css' rel='stylesheet'>

                                                @if (isset($services) && count($services) > 0)
                                                    <div class="ue-flipbox-carousel">
                                                        <div class="ue-carousel owl-carousel uc-items-wrapper"
                                                            id="uc_carousel_flip_box_elementor_6ac91f6">

                                                            @foreach ($services as $info)
                                                                <div
                                                                    class="ue-flip-box ue-flip-box-1 elementor-repeater-item-{{ $loop->index }}">
                                                                    <style>
                                                                        .ue-flip-box-1.elementor-repeater-item-{{ $loop->index }} .ue-flip-box__panel--front {
                                                                            background-image: url('{{ url('public/admin/uploaded/' . $info->image) }}');
                                                                            background-size: cover;
                                                                            background-position: center;
                                                                        }

                                                                        .ue-flip-box-1.elementor-repeater-item-{{ $loop->index }} .ue-flip-box__panel--back {
                                                                            background-image: url('{{ url('public/admin/uploaded/' . $info->image_icon) }}');
                                                                            background-size: cover;
                                                                            background-position: center;
                                                                        }
                                                                    </style>

                                                                    <div
                                                                        class="ue-flip-box__container uc-hide flip_left ue-flip-box__container--hover">
                                                                        <div
                                                                            class="ue-flip-box__panel ue-flip-box__panel--front">
                                                                            <div class="ue-flip-box__panel__wrapper">
                                                                                <div class="ue-flip-box__panel__content">
                                                                                    <div
                                                                                        class="ue-flip-box__panel__element ue-flip-box__title">
                                                                                        {{ $info->title }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div
                                                                            class="ue-flip-box__panel ue-flip-box__panel--back">
                                                                            <div class="ue-flip-box__panel__wrapper">
                                                                                <div class="ue-flip-box__panel__content">
                                                                                    <div
                                                                                        class="ue-flip-box__panel__element ue-flip-box__description">
                                                                                        @php

                                                                                            $desc = $info->description;

                                                                                            $plainText = strip_tags(
                                                                                                $desc,
                                                                                            );

                                                                                            $shortText = mb_substr(
                                                                                                $plainText,
                                                                                                0,
                                                                                                150,
                                                                                            );

                                                                                            $finalText =
                                                                                                '<p>' .
                                                                                                nl2br(e($shortText)) .
                                                                                                '...</p>';
                                                                                        @endphp

                                                                                        <div
                                                                                            class="ue-flip-box__panel__element ue-flip-box__description">
                                                                                            {!! $finalText !!}
                                                                                        </div>

                                                                                    </div>
                                                                                    <div
                                                                                        class="ue-flip-box__panel__element ue-flip-box__button">
                                                                                        <a href="{{ route('show.front.services', ['id' => $info->id, 'link_title' => $info->link_title]) }}"
                                                                                            class="ue_btn">تعرف أكتر</a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach

                                                        </div>
                                                    </div>
                                                @endif

                                                <!-- end Flip Box Carousel -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- سكربت تشغيل الـ Owl Carousel -->
                        <script>
                            $(document).ready(function() {
                                $('#uc_carousel_flip_box_elementor_6ac91f6').owlCarousel({
                                    loop: true,
                                    margin: 20,
                                    nav: true,
                                    dots: false,
                                    autoplay: true,
                                    autoplayTimeout: 2500,
                                    smartSpeed: 800,
                                    responsive: {
                                        0: {
                                            items: 1
                                        },
                                        768: {
                                            items: 2
                                        },
                                        1200: {
                                            items: 3
                                        }
                                    }
                                });
                            });
                        </script>


                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-94b3d1c elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="94b3d1c" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-default">

                                @if (@isset($manual_statistics) and !@empty($manual_statistics) and count($manual_statistics) > 0)
                                    @foreach ($manual_statistics as $info)
                                        <div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-14ebb44"
                                            data-id="14ebb44" data-element_type="column">
                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                <div class="elementor-element elementor-element-d4856ea animated-slow elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_counter"
                                                    data-id="d4856ea" data-element_type="widget"
                                                    data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:&quot;100&quot;}"
                                                    data-widget_type="qi_addons_for_elementor_counter.default">
                                                    <div class="elementor-widget-container">
                                                        <div style="text-align: center;"
                                                            class="qodef-shortcode qodef-m qodef-qi-counter qodef-layout--simple"
                                                            data-start-digit="1" data-end-digit="{{ $info->value }}"
                                                            data-step-digit="4" data-digit-label="+">
                                                            <div class="qodef-m-digit-wrapper">
                                                                <div class="qodef-m-digit"></div>
                                                            </div>
                                                            <div class="qodef-m-separator qodef-qi-clear">
                                                                <div
                                                                    class="qodef-shortcode qodef-m qodef-qi-separator qodef-qi-clear qodef-separator--standard">
                                                                    <div class="qodef-m-line"></div>
                                                                </div>
                                                            </div>
                                                            <div class="qodef-m-content">
                                                                <h3 class="qodef-m-title" style="text-align: center;">
                                                                    {{ $info->title }} </h3>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="elementor-heading-title elementor-size-default">لا يوجد بيانات</p>
                                @endif
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-6234e6d elementor-section-full_width animated-slow elementor-section-height-default elementor-section-height-default elementor-invisible"
            data-id="6234e6d" data-element_type="section"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeIn&quot;}">
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-45cefd2"
                    data-id="45cefd2" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-2a54941 elementor-widget elementor-widget-qi_addons_for_elementor_text_marquee"
                            data-id="2a54941" data-element_type="widget"
                            data-widget_type="qi_addons_for_elementor_text_marquee.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="qodef-shortcode qodef-m qodef-qi-text-marquee qodef-layout--default qodef-text-stroke-effect">
                                    <div class="qodef-m-content">
                                        <div class="qodef-m-text qodef-text--original">
                                            @if (@isset($news_tickers) and !@empty($news_tickers) and count($news_tickers) > 0)
                                                @foreach ($news_tickers as $info)
                                                    <a href="{{ $info->link }}"><span
                                                            class="qodef-m-text-item elementor-repeater-item-8193270">{{ $info->title }}</span></a>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="qodef-m-text qodef-text--copy">
                                            @if (@isset($news_tickers) and !@empty($news_tickers) and count($news_tickers) > 0)
                                                @foreach ($news_tickers as $info)
                                                    <a href="{{ $info->link }}"><span
                                                            class="qodef-m-text-item elementor-repeater-item-8193270">{{ $info->title }}</span></a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-609016b1 elementor-section-full_width elementor-section-height-default elementor-section-height-default"
            data-id="609016b1" data-element_type="section"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-321051e5"
                    data-id="321051e5" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-4d5a2607 elementor-widget elementor-widget-qi_addons_for_elementor_process"
                            data-id="4d5a2607" data-element_type="widget"
                            data-widget_type="qi_addons_for_elementor_process.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="qodef-shortcode qodef-m qodef-qi-process qodef-qi--has-appear qodef-qi-grid qodef-layout--qi-columns qodef-col-num--4 qodef-item-layout--horizontal qodef-responsive--predefined">
                                    <div class="qodef-grid-inner">
                                        <div
                                            class="qodef-e qodef-process-item qodef-grid-item elementor-repeater-item-e90ae08">
                                            <div class="qodef-e-inner">
                                                <div class="qodef-e-content">
                                                    <div class="qodef-e-icon-holder">
                                                        <div class="qodef-e-icon">
                                                            <span class="qodef-e-item-icon-text">
                                                                <svg aria-hidden="true"
                                                                    class="e-font-icon-svg e-fas-globe-africa"
                                                                    viewBox="0 0 496 512"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M248 8C111.03 8 0 119.03 0 256s111.03 248 248 248 248-111.03 248-248S384.97 8 248 8zm160 215.5v6.93c0 5.87-3.32 11.24-8.57 13.86l-15.39 7.7a15.485 15.485 0 0 1-15.53-.97l-18.21-12.14a15.52 15.52 0 0 0-13.5-1.81l-2.65.88c-9.7 3.23-13.66 14.79-7.99 23.3l13.24 19.86c2.87 4.31 7.71 6.9 12.89 6.9h8.21c8.56 0 15.5 6.94 15.5 15.5v11.34c0 3.35-1.09 6.62-3.1 9.3l-18.74 24.98c-1.42 1.9-2.39 4.1-2.83 6.43l-4.3 22.83c-.62 3.29-2.29 6.29-4.76 8.56a159.608 159.608 0 0 0-25 29.16l-13.03 19.55a27.756 27.756 0 0 1-23.09 12.36c-10.51 0-20.12-5.94-24.82-15.34a78.902 78.902 0 0 1-8.33-35.29V367.5c0-8.56-6.94-15.5-15.5-15.5h-25.88c-14.49 0-28.38-5.76-38.63-16a54.659 54.659 0 0 1-16-38.63v-14.06c0-17.19 8.1-33.38 21.85-43.7l27.58-20.69a54.663 54.663 0 0 1 32.78-10.93h.89c8.48 0 16.85 1.97 24.43 5.77l14.72 7.36c3.68 1.84 7.93 2.14 11.83.84l47.31-15.77c6.33-2.11 10.6-8.03 10.6-14.7 0-8.56-6.94-15.5-15.5-15.5h-10.09c-4.11 0-8.05-1.63-10.96-4.54l-6.92-6.92a15.493 15.493 0 0 0-10.96-4.54H199.5c-8.56 0-15.5-6.94-15.5-15.5v-4.4c0-7.11 4.84-13.31 11.74-15.04l14.45-3.61c3.74-.94 7-3.23 9.14-6.44l8.08-12.11c2.87-4.31 7.71-6.9 12.89-6.9h24.21c8.56 0 15.5-6.94 15.5-15.5v-21.7C359.23 71.63 422.86 131.02 441.93 208H423.5c-8.56 0-15.5 6.94-15.5 15.5z">
                                                                    </path>
                                                                </svg> </span>
                                                            <div class="qodef-e-number">
                                                                1. </div>
                                                        </div>
                                                        <div class="qodef-e-line">
                                                            <div class="qodef-e-line-inner"></div>
                                                        </div>
                                                    </div>
                                                    <h3 class="qodef-e-title">
                                                        {{ $action_steps1->name }} </h3>
                                                    <p class="qodef-e-text">
                                                        {{ $action_steps1->description_details }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="qodef-e qodef-process-item qodef-grid-item elementor-repeater-item-eedc822">
                                            <div class="qodef-e-inner">
                                                <div class="qodef-e-content">
                                                    <div class="qodef-e-icon-holder">
                                                        <div class="qodef-e-icon">
                                                            <span class="qodef-e-item-icon-text">
                                                                <svg aria-hidden="true"
                                                                    class="e-font-icon-svg e-fab-artstation"
                                                                    viewBox="0 0 512 512"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M2 377.4l43 74.3A51.35 51.35 0 0 0 90.9 480h285.4l-59.2-102.6zM501.8 350L335.6 59.3A51.38 51.38 0 0 0 290.2 32h-88.4l257.3 447.6 40.7-70.5c1.9-3.2 21-29.7 2-59.1zM275 304.5l-115.5-200L44 304.5z">
                                                                    </path>
                                                                </svg> </span>
                                                            <div class="qodef-e-number">
                                                                2. </div>
                                                        </div>
                                                        <div class="qodef-e-line">
                                                            <div class="qodef-e-line-inner"></div>
                                                        </div>
                                                    </div>
                                                    <h3 class="qodef-e-title">
                                                        {{ $action_steps2->name }} </h3>
                                                    <p class="qodef-e-text">
                                                        {{ $action_steps2->description_details }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="qodef-e qodef-process-item qodef-grid-item elementor-repeater-item-ba4f0f7">
                                            <div class="qodef-e-inner">
                                                <div class="qodef-e-content">
                                                    <div class="qodef-e-icon-holder">
                                                        <div class="qodef-e-icon">
                                                            <span class="qodef-e-item-icon-text">
                                                                <svg aria-hidden="true"
                                                                    class="e-font-icon-svg e-fab-digital-ocean"
                                                                    viewBox="0 0 512 512"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M87 481.8h73.7v-73.6H87zM25.4 346.6v61.6H87v-61.6zm466.2-169.7c-23-74.2-82.4-133.3-156.6-156.6C164.9-32.8 8 93.7 8 255.9h95.8c0-101.8 101-180.5 208.1-141.7 39.7 14.3 71.5 46.1 85.8 85.7 39.1 107-39.7 207.8-141.4 208v.3h-.3V504c162.6 0 288.8-156.8 235.6-327.1zm-235.3 231v-95.3h-95.6v95.6H256v-.3z">
                                                                    </path>
                                                                </svg> </span>
                                                            <div class="qodef-e-number">
                                                                3. </div>
                                                        </div>
                                                        <div class="qodef-e-line">
                                                            <div class="qodef-e-line-inner"></div>
                                                        </div>
                                                    </div>
                                                    <h3 class="qodef-e-title">
                                                        {{ $action_steps3->name }} </h3>
                                                    <p class="qodef-e-text">
                                                        {{ $action_steps3->description_details }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="qodef-e qodef-process-item qodef-grid-item elementor-repeater-item-a7a238a">
                                            <div class="qodef-e-inner">
                                                <div class="qodef-e-content">
                                                    <div class="qodef-e-icon-holder">
                                                        <div class="qodef-e-icon">
                                                            <span class="qodef-e-item-icon-text">
                                                                <svg aria-hidden="true"
                                                                    class="e-font-icon-svg e-fab-creative-commons-sa"
                                                                    viewBox="0 0 496 512"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M247.6 8C389.4 8 496 118.1 496 256c0 147.1-118.5 248-248.4 248C113.6 504 0 394.5 0 256 0 123.1 104.7 8 247.6 8zm.8 44.7C130.2 52.7 44.7 150.6 44.7 256c0 109.8 91.2 202.8 203.7 202.8 103.2 0 202.8-81.1 202.8-202.8.1-113.8-90.2-203.3-202.8-203.3zM137.7 221c13-83.9 80.5-95.7 108.9-95.7 99.8 0 127.5 82.5 127.5 134.2 0 63.6-41 132.9-128.9 132.9-38.9 0-99.1-20-109.4-97h62.5c1.5 30.1 19.6 45.2 54.5 45.2 23.3 0 58-18.2 58-82.8 0-82.5-49.1-80.6-56.7-80.6-33.1 0-51.7 14.6-55.8 43.8h18.2l-49.2 49.2-49-49.2h19.4z">
                                                                    </path>
                                                                </svg> </span>
                                                            <div class="qodef-e-number">
                                                                4. </div>
                                                        </div>
                                                        <div class="qodef-e-line">
                                                            <div class="qodef-e-line-inner"></div>
                                                        </div>
                                                    </div>
                                                    <h3 class="qodef-e-title">
                                                        {{ $action_steps4->name }} </h3>
                                                    <p class="qodef-e-text">
                                                        {{ $action_steps4->description_details }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-6c2f5ce elementor-section-height-min-height elementor-section-stretched elementor-section-boxed elementor-section-height-default elementor-section-items-middle"
            data-id="6c2f5ce" data-element_type="section"
            data-settings="{&quot;stretch_section&quot;:&quot;section-stretched&quot;,&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-1d49993"
                    data-id="1d49993" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-7096d60 animated-slow elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_typeout_text"
                            data-id="7096d60" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="qi_addons_for_elementor_typeout_text.default">
                            <div class="elementor-widget-container">
                                <div class="qodef-shortcode qodef-m qodef-qi-typeout-text" data-strings="[&quot;&quot;]">
                                    <h1 class="qodef-m-text">
                                        هل لديك مشروع في ذهنك؟ <span class="qodef-typeout-holder">
                                            <span class="qodef-typeout"></span>
                                        </span>
                                    </h1>
                                </div>
                            </div>
                        </div>

                        <style>
                            .elementor-11 .elementor-element.elementor-element-6c2f5ce:not(.elementor-motion-effects-element-type-background),
                            .elementor-11 .elementor-element.elementor-element-6c2f5ce>.elementor-motion-effects-container>.elementor-motion-effects-layer {
                                background-image: url('{{ url('public/front/assets/20.jpg') }}');
                            }
                        </style>
                        <div class="elementor-element elementor-element-d044966 elementor-widget__width-auto animated-slow elementor-invisible elementor-widget elementor-widget-qi_addons_for_elementor_button"
                            data-id="d044966" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:&quot;200&quot;}"
                            data-widget_type="qi_addons_for_elementor_button.default">
                            <div class="elementor-widget-container">
                                <a class="qodef-shortcode qodef-m qodef-qi-button qodef-html--link qodef-layout--outlined qodef-type--icon-boxed qodef-icon--right qodef-hover--icon-move-horizontal-short qodef-text-underline qodef-underline--left"
                                    href="https://wa.me/{{ $dataShow->phone }}?text=السلام عليكم، محتاج أستفسر عن تنفيذ مشروع جديد."
                                    target="_self" style="background-color: #590e22;">
                                    <span class="qodef-m-text">دعنا نتحدث</span>
                                    <span class="qodef-m-icon">
                                        <span class="qodef-m-icon-inner">
                                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="7px"
                                                height="7px" viewBox="1.25 1.25 7 7" xml:space="preserve">
                                                <polygon fill="#ffffff"
                                                    points="1.25,1.25 1.25,2.25 6.543,2.25 1.25,7.543 1.958,8.25 7.25,2.957 7.25,8.25 8.25,8.25 8.25,1.25 8.25,1.25 ">
                                                </polygon>
                                            </svg> </span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-ba6ab31 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="ba6ab31" data-element_type="section">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-db3bb7c"
                    data-id="db3bb7c" data-element_type="column">
                    <div style="text-align: center;" class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-2413973 elementor-widget elementor-widget-qi_addons_for_elementor_animated_text"
                            data-id="2413973" data-element_type="widget"
                            data-widget_type="qi_addons_for_elementor_animated_text.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="qodef-shortcode qodef-m qodef-qi-animated-text qodef--animated-by-letter qodef-qi--has-appear qodef--appear-from-right">
                                    <h2 class="qodef-m-title" style="text-align: center;">
                                        عملائنا
                                    </h2>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-f8a7077 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-id="f8a7077" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">عملاؤنا هم شركاؤنا في النجاح،
                                    مبدعون اختارونا بثقتهم، ومشاريعهم اليوم تترك بصمة مميزة تُلهم وتُثري حياة الناس.</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="testimonials">
            <div class="container">
                <h2 class="title">شهادات العملاء</h2>
                <p class="subtitle">آراء عملائنا اللي جربوا خدماتنا ومنتجاتنا</p>

                @if (isset($opinions) && count($opinions) > 0)
                    <div class="avatars">
                        @foreach ($opinions as $index => $info)
                            <img src="{{ url('public/admin/uploaded/' . $info->image) }}" alt="{{ $info->title }}"
                                data-index="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}">
                        @endforeach
                    </div>

                    <div class="review">
                        <p class="comment">{{ $opinions[0]->contint_op }}</p>
                        <div class="stars">★★★★★</div>
                        <h4 class="name">{{ $opinions[0]->title }}</h4>
                    </div>
                @else
                    <p>لا توجد آراء حالياً.</p>
                @endif
            </div>
        </section>

        <style>
            .testimonials {
                background: #e4e4e4;
                padding: 70px 0;
                text-align: center;
            }

            .title {
                font-size: 28px;
                color: #111;
                margin-bottom: 10px;
            }

            .subtitle {
                color: #888;
                margin-bottom: 40px;
            }

            .avatars {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 20px;
                margin: 0 auto 30px;
                width: 350px;
                overflow: hidden;
                position: relative;
            }

            .avatars img {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                cursor: pointer;
                transition: transform 0.3s, border 0.3s;
                border: 3px solid transparent;
                object-fit: cover;
                flex-shrink: 0;
            }

            .avatars img.active {
                border-color: #00bcd4;
                transform: scale(1.2);
            }

            .review {
                max-width: 700px;
                margin: 0 auto;
                background: #fff;
                border-radius: 20px;
                padding: 25px;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
                animation: fadeIn 0.6s ease;
            }

            .comment {
                font-size: 18px;
                color: #333;
                line-height: 1.8;
                margin-bottom: 15px;
            }

            .stars {
                color: #ffbb00;
                font-size: 22px;
                margin-bottom: 10px;
            }

            .name {
                color: #222;
                font-weight: bold;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>

        <script>
            const reviews = @json($opinions);

            const avatars = document.querySelectorAll('.avatars img');
            const avatarsContainer = document.querySelector('.avatars');
            const comment = document.querySelector('.comment');
            const name = document.querySelector('.name');

            let current = 0;
            const visibleCount = 3;


            function updateVisibleAvatars() {
                const start = Math.max(0, current - 1);
                const end = start + visibleCount;
                avatars.forEach((img, index) => {
                    if (index >= start && index < end) {
                        img.style.display = 'block';
                    } else {
                        img.style.display = 'none';
                    }
                });
            }


            function showReview(index) {
                avatars.forEach(img => img.classList.remove('active'));
                avatars[index].classList.add('active');

                comment.style.opacity = 0;
                name.style.opacity = 0;

                setTimeout(() => {
                    comment.textContent = reviews[index].contint_op;
                    name.textContent = reviews[index].title;
                    comment.style.opacity = 1;
                    name.style.opacity = 1;
                }, 300);

                current = index;
                updateVisibleAvatars();
            }


            avatars.forEach((avatar, index) => {
                avatar.addEventListener('click', () => showReview(index));
            });


            function autoSlide() {
                current = (current + 1) % reviews.length;
                showReview(current);
            }


            updateVisibleAvatars();

            setInterval(autoSlide, 4000);
        </script>


    </div>
@endsection
