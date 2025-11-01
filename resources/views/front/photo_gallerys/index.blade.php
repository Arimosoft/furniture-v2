@extends('front.main')
@section('title')
    جميع الصور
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
            :root {
                --bg: #f4f6f8;
                --card: #ffffff;
                --accent: #ff3b30;
                --muted: #6b7280;
                --shadow: 0 8px 30px rgba(16, 24, 40, 0.08);
            }

            .gallery-section {
                direction: rtl;
                max-width: 1200px;
                margin: 50px auto;
                padding: 30px;
                background: var(--bg);
                border-radius: 14px;
                box-shadow: var(--shadow);
                font-family: 'Inter', system-ui, Arial, sans-serif;
            }

            .gallery-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
                margin-bottom: 18px;
                padding: 0 10px;
            }

            .gallery-title {
                font-size: 1.4rem;
                font-weight: 700;
                color: #0f172a;
            }

            .gallery-sub {
                color: var(--muted);
                font-size: 0.95rem;
            }

            .gallery-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 14px;
                padding: 10px;
            }

            .gallery-item {
                position: relative;
                overflow: hidden;
                border-radius: 12px;
                background: var(--card);
                box-shadow: 0 6px 18px rgba(12, 18, 30, 0.06);
                transform: translateZ(0);
            }

            .gallery-item img {
                width: 100%;
                height: 100%;
                display: block;
                object-fit: cover;
                transition: transform .6s cubic-bezier(.2, .9, .2, 1);
                will-change: transform;
            }

            .gallery-overlay {
                position: absolute;
                inset: 0;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                padding: 14px;
                background: linear-gradient(180deg, rgba(0, 0, 0, 0) 40%, rgba(0, 0, 0, 0.45) 100%);
                color: #fff;
                opacity: 0;
                transform: translateY(6px);
                transition: all .35s ease;
            }

            .gallery-item:hover img {
                transform: scale(1.08);
            }

            .gallery-item:hover .gallery-overlay {
                opacity: 1;
                transform: translateY(0);
            }

            .overlay-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 10px;
            }

            .caption {
                font-weight: 600;
                font-size: 0.98rem;
                letter-spacing: 0.2px;
            }

            .meta {
                font-size: 0.84rem;
                color: rgba(255, 255, 255, 0.85);
            }

            .view-btn {
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.12);
                padding: 8px 10px;
                border-radius: 8px;
                font-size: 0.9rem;
                color: #fff;
                text-decoration: none;
                transition: all .25s;
            }

            .view-btn:hover {
                transform: translateY(-3px);
                background: rgba(255, 255, 255, 0.18);
            }

            .lb-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(2, 6, 23, 0.75);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1200;
                padding: 20px;
                opacity: 0;
                pointer-events: none;
                transition: opacity .2s ease;
            }

            .lb-backdrop.show {
                opacity: 1;
                pointer-events: auto;
            }

            .lb-card {
                max-width: 1100px;
                width: 100%;
                border-radius: 12px;
                overflow: hidden;
                background: #0b1220;
                box-shadow: 0 30px 80px rgba(2, 6, 23, 0.6);
                position: relative;
            }

            .lb-img {
                width: 100%;
                height: 70vh;
                min-height: 350px;
                background: #111;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .lb-img img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
            }

            .lb-info {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 14px 18px;
                color: #e6eef8;
                border-top: 1px solid rgba(255, 255, 255, 0.04);
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            }

            .lb-caption {
                font-weight: 700;
                font-size: 1.05rem;
                color: #fff;
            }

            .lb-actions {
                display: flex;
                gap: 10px;
                align-items: center;
            }

            .icon-btn {
                background: transparent;
                border: 1px solid rgba(255, 255, 255, 0.06);
                color: #fff;
                padding: 10px 12px;
                border-radius: 10px;
                cursor: pointer;
                font-size: 1rem;
            }

            .icon-btn:hover {
                transform: translateY(-3px);
            }

            .lb-arrow {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                font-size: 1.6rem;
                color: #fff;
                background: rgba(0, 0, 0, 0.25);
                border-radius: 50%;
                width: 48px;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                border: none;
            }

            .lb-arrow.left {
                left: 18px;
            }

            .lb-arrow.right {
                right: 18px;
            }

            @media (max-width:640px) {
                .lb-img {
                    height: 55vh;
                }

                .gallery-grid {
                    gap: 10px;
                }
            }
        </style>

        <section class="gallery-section" aria-label="معرض الصور">
            <div class="gallery-header">
                <div>
                    <div class="gallery-title">📸 معرض الصور</div>
                    <div class="gallery-sub">شاهد صور المشاريع، اضغط للتكبير والمشاركة</div>
                </div>
                <div class="gallery-sub" style="font-size:0.95rem; color:var(--muted)">
                    مجموع الصور: <span id="total-count">{{ $photos->count() }}</span>
                </div>
            </div>

            <div class="gallery-grid" id="galleryGrid">
                @foreach ($photos as $index => $photo)
                    <figure class="gallery-item">
                        <img loading="lazy" data-idx="{{ $index }}"
                            src="{{ url('public/admin/uploaded/' . $photo->image) }}" alt="{{ $photo->title }}">
                        <figcaption class="gallery-overlay">
                            <div class="overlay-row">
                                <div>
                                    <div class="caption">{{ $photo->title }}</div>
                                    <div class="meta">نقرة واحدة للتكبير</div>
                                </div>
                                <div>
                                    <a class="view-btn" data-idx="{{ $index }}" href="javascript:void(0)">عرض</a>
                                </div>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>

        <div id="lightbox" class="lb-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
            <div class="lb-card" role="document">
                <button class="lb-arrow left" id="prevBtn" aria-label="السابق">&#10094;</button>
                <button class="lb-arrow right" id="nextBtn" aria-label="التالي">&#10095;</button>

                <div class="lb-img" id="lbImageWrap">
                    <img id="lbImage" src="" alt="">
                </div>

                <div class="lb-info">
                    <div class="lb-caption" id="lbCaption">عنوان الصورة</div>
                    <div class="lb-actions">
                        <a id="downloadBtn" class="icon-btn" download target="_blank">تحميل</a>
                        <button id="shareBtn" class="icon-btn">مشاركة</button>
                        <button id="closeBtn" class="icon-btn">إغلاق</button>
                    </div>
                </div>
            </div>
        </div>

        @php
            $images = $photos
                ->map(function ($p) {
                    return [
                        'src' => url('public/admin/uploaded/' . $p->image),
                        'title' => $p->title ?? '',
                        'link' => isset($p->link) ? $p->link : '',
                    ];
                })
                ->toArray();
        @endphp

        <script>
            const IMAGES = @json($images);

            const lightbox = document.getElementById('lightbox');
            const lbImage = document.getElementById('lbImage');
            const lbCaption = document.getElementById('lbCaption');
            const downloadBtn = document.getElementById('downloadBtn');
            const closeBtn = document.getElementById('closeBtn');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            let currentIndex = 0;

            function openLightbox(idx) {
                currentIndex = idx;
                const data = IMAGES[idx];
                lbImage.src = data.src;
                lbImage.alt = data.title;
                lbCaption.textContent = data.title;
                downloadBtn.href = data.src;
                downloadBtn.setAttribute('download', data.title.replace(/\s+/g, '_') + '.jpg');
                lightbox.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('show');
                document.body.style.overflow = '';
            }

            function showNext() {
                currentIndex = (currentIndex + 1) % IMAGES.length;
                openLightbox(currentIndex);
            }

            function showPrev() {
                currentIndex = (currentIndex - 1 + IMAGES.length) % IMAGES.length;
                openLightbox(currentIndex);
            }

            document.querySelectorAll('.gallery-item img, .view-btn').forEach(el => {
                el.addEventListener('click', e => {
                    const idx = parseInt(e.currentTarget.dataset.idx, 10);
                    openLightbox(idx);
                });
            });

            closeBtn.addEventListener('click', closeLightbox);
            nextBtn.addEventListener('click', showNext);
            prevBtn.addEventListener('click', showPrev);
            lightbox.addEventListener('click', e => {
                if (e.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', e => {
                if (lightbox.classList.contains('show')) {
                    if (e.key === 'ArrowRight') showNext();
                    if (e.key === 'ArrowLeft') showPrev();
                    if (e.key === 'Escape') closeLightbox();
                }
            });
        </script>




    </div>
@endsection
