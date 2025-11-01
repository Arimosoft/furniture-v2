@extends('front.main')
@section('title')
    جميع المقالات
@endsection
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
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f3f3f78"
                    data-id="f3f3f78" data-element_type="column">


                </div>
            </div>
        </section>

        <style>
            .projects-section {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(303px, 1fr));
                gap: 20px;
                padding: 0 9%;
                background-color: #fff;
            }

            .project-card {
                text-align: center;
                background: #fafafa;
                border-radius: 0px 0px 10px 10px;
                overflow: hidden;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                margin: 0 0 70px 0;
            }

            .project-card img {
                width: 100%;
                height: 200px;
                object-fit: cover;
                display: block;
            }

            .project-card h3 {
                font-size: 1rem;
                padding: 15px 10px;
                color: #333;
            }

            .project-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            }
        </style>

        <section class="projects-section">
            @if (@isset($articles) and !@empty($articles) and count($articles) > 0)
                @foreach ($articles as $info)
                    <a href="{{ route('show.front.articles', ['id' => $info->id, 'link_title' => $info->link_title]) }}">
                        <div class="project-card">
                            <img src="{{ url('public/admin/uploaded/' . $info->image) }}" alt="Residential Projects">
                            <h3>{{ $info->title }}</h3>
                        </div>
                    </a>
                @endforeach
            @else
            @endif


        </section>

    </div>
@endsection
