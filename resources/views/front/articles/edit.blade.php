@extends('front.main')
@section('title')
    تفاصيل المقال
@endsection
@section('meta_description', $articles->meta_description)
@section('meta_keywords', $articles->meta_keywords)
@section('og_title', $articles->og_title)
@section('og_description', $articles->og_description)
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
            /* ==========================
       تصميم المقال الاحترافي
    ========================== */
            .article-container {
                max-width: 850px;
                margin: 60px auto;
                background: #fff;
                border-radius: 18px;
                box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                direction: rtl;
                transition: all 0.35s ease;
            }

            .article-container:hover {
                transform: translateY(-6px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
            }

            /* الصورة */
            .article-image img {
                width: 100%;
                height: 420px;
                object-fit: cover;
                border-bottom: 5px solid #b79d63;
                transition: all 0.4s ease;
            }

            .article-container:hover .article-image img {
                filter: brightness(0.9);
            }

            /* المحتوى */
            .article-content {
                padding: 40px;
            }

            .article-content h1 {
                font-size: 2.3rem;
                color: #111;
                margin-bottom: 18px;
                line-height: 1.6;
                font-weight: 800;
                position: relative;
            }

            .article-content h1::after {
                content: "";
                position: absolute;
                bottom: -8px;
                right: 0;
                width: 60px;
                height: 3px;
                background-color: #b79d63;
                border-radius: 2px;
            }

            /* الميتا */
            .article-meta {
                display: flex;
                gap: 30px;
                align-items: center;
                color: #666;
                font-size: 1rem;
                margin: 28px 0 25px;
                flex-wrap: wrap;
            }

            .article-meta span {
                display: flex;
                align-items: center;
                gap: 10px;
                background: #f9f9f9;
                padding: 8px 14px;
                border-radius: 8px;
                transition: all 0.3s ease;
            }

            .article-meta span:hover {
                background: #f1f1f1;
            }

            /* الأيقونات */
            .article-meta svg {
                width: 22px;
                height: 22px;
                fill: #b79d63;
                transition: all 0.3s ease;
            }

            .article-meta span:hover svg {
                fill: #000;
            }

            /* الوصف */
            .article-description {
                font-size: 1.1rem;
                color: #333;
                line-height: 1.95;
                margin-bottom: 35px;
            }

            /* زر واتساب */
            .whatsapp-btn {
                display: inline-block;
                background: linear-gradient(135deg, #25D366, #20bd5f);
                color: #fff;
                padding: 14px 30px;
                border-radius: 10px;
                font-size: 1rem;
                text-decoration: none;
                transition: all 0.3s ease;
                box-shadow: 0 6px 15px rgba(37, 211, 102, 0.3);
            }

            .whatsapp-btn:hover {
                transform: scale(1.07);
                box-shadow: 0 8px 18px rgba(37, 211, 102, 0.4);
            }
        </style>

        <section class="article-container">
            <div class="article-image">
                <img src="{{ url('public/admin/uploaded/' . $articles->image) }}" alt="{{ $articles->title }}">
            </div>

            <div class="article-content">
                <h1>{{ $articles->title }}</h1>

                <div class="article-meta">
                    <span>
                        <!-- أيقونة المستخدم -->
                        <svg aria-hidden="true" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                            <path d="M313.6 304c-28.7 0-54.7 9.7-76.6 25.8-6.4 4.5-14.4 4.5-20.8 0C189.1
                                313.7 163.1 304 134.4 304 60.3 304 0 364.3 0 438.4V464c0 26.5 21.5 48 48
                                48h352c26.5 0 48-21.5 48-48v-25.6C448 364.3 387.7 304 313.6 304zM224
                                256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128z" />
                        </svg>
                        {{ $articles->views }} مشاهدة
                    </span>

                    <span>
                        <!-- أيقونة التاريخ الجديدة -->
                        <svg aria-hidden="true" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                            <path d="M152 64c0-8.8-7.2-16-16-16s-16 7.2-16 16v16H64C28.7
                            80 0 108.7 0 144v304c0 35.3 28.7 64 64
                            64h320c35.3 0 64-28.7 64-64V144c0-35.3-28.7-64-64-64h-56V64c0-8.8-7.2-16-16-16s-16
                            7.2-16 16v16H168V64zm264 384c0 8.8-7.2 16-16
                            16H64c-8.8 0-16-7.2-16-16V208h368v240z" />
                        </svg>
                        {{ $articles->created_at->format('Y-m-d') }}
                    </span>
                </div>

                <div class="article-description">
                    {!! $articles->description !!}
                </div>
            </div>
        </section>


    </div>



@endsection
