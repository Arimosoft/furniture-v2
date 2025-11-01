@extends('front.main')
@section('title', $about->meta_title)
@section('meta_description', $about->meta_description)
@section('meta_keywords', $about->meta_keywords)
@section('og_title', $about->og_title)
@section('og_description', $about->og_description)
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

                                                <li
                                                    class="bdt-slideshow-item bdt-flex bdt-flex-middle bdt-flex-center elementor-repeater-item-9f9a850">
                                                    <div
                                                        class="bdt-position-cover bdt-animation-kenburns bdt-transform-origin-center-left">


                                                        @foreach ($slider as $info)
                                                            <div class="bdt-ps-slide-img"
                                                                style="background-image: url('{{ url('public/admin/uploaded/' . $info->image) }}')">
                                                            </div>
                                                        @endforeach


                                                    </div>
                                                    <div class="bdt-overlay-default bdt-position-cover"></div>
                                                </li>
                                            </ul>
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

                        </div>
                        <div class="elementor-element elementor-element-8302278 elementor-widget elementor-widget-qi_addons_for_elementor_animated_text"
                            data-id="8302278" data-element_type="widget"
                            data-widget_type="qi_addons_for_elementor_animated_text.default">
                            <div class="elementor-widget-container">
                                <div class="qodef-shortcode qodef-m qodef-qi-animated-text qodef-qi--has-appear">
                                    <h2 class="qodef-m-title slide-from-left fds">
                                        <span class="qodef-e-word-holder" >{{ $about->title }}</span>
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
                                        <img loading="lazy" decoding="async" src="#" alt="logo" width="450"
                                            height="400" />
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

                                            $content = $about->description;
                                        @endphp

                                        <div style="font-size: 17px;">{!! $content !!}</div>
                                    </div>


                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
    <br style="margin-bottom: 50px;">
@endsection
