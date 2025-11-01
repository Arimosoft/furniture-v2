@extends('front.main')
@section('title')
    تفاصيل الخدمة
@endsection
@section('meta_description', $service->meta_description)
@section('meta_keywords', $service->meta_keywords)
@section('og_title', $service->og_title)
@section('og_description', $service->og_description)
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
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f3f3f78"
                    data-id="f3f3f78" data-element_type="column">


                </div>
            </div>
        </section>

        <style>
            .product-details {
                display: flex;
                direction: rtl;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 40px;
                padding: 60px 20px;
                background-color: #fff;
            }

            .product-image img {
                width: 100%;
                max-width: 500px;
                border-radius: 12px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
                object-fit: cover;
            }

            .product-info {
                max-width: 500px;
            }

            .product-info h2 {
                font-size: 2rem;
                color: #222;
                margin-bottom: 15px;
            }

            .product-description {
                font-size: 1rem;
                color: #555;
                line-height: 1.6;
                margin-bottom: 20px;
            }

            .product-features {
                list-style: none;
                padding: 0;
                margin-bottom: 20px;
            }

            .product-features li {
                margin-bottom: 8px;
                color: #444;
                position: relative;
                padding-left: 15px;
            }

            .product-features li::before {
                content: "•";
                position: absolute;
                left: 0;
                color: #000;
            }

            .product-price {
                font-size: 1.2rem;
                font-weight: bold;
                margin-bottom: 25px;
            }

            .product-price span {
                color: #111;
            }

            .whatsapp-btn {
                display: inline-block;
                background-color: #000;
                color: #fff;
                padding: 12px 25px;
                border-radius: 6px;
                font-size: 1rem;
                text-decoration: none;
                transition: background 0.3s ease, transform 0.3s ease;
            }

            .whatsapp-btn:hover {
                background-color: #333;
                transform: scale(1.05);
            }
        </style>

        <section class="product-details">
            <div class="product-image">
                <img src="{{ url('public/admin/uploaded/' . $service->image) }}" alt="Product Image">
            </div>

            <div class="product-info">
                <h2>{{ $service->title }}</h2>
                <p class="product-description">
                    {!! $service->description !!}
                </p>
                <a href="https://wa.me/{{ $service->whatsapp_number }}?text={{ urlencode('مرحبا، انا مهتم بخدمة: ' . $service->title . ' - رابط الخدمة: ' . url()->current()) }}"
                    class="whatsapp-btn" target="_blank" style="background: #590e22;">
                    اطلب من واتساب
                </a>

            </div>
        </section>

    </div>
@endsection
