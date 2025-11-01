@extends('front.main')
@section('title')
    تواصل معنا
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
            /* Section */
            .contact-section {
                direction: rtl;
                width: 100%;
                background: #fff;
                font-family: 'Poppins', sans-serif;
            }

            /* Wrapper */
            .contact-wrapper {
                width: 70%;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: stretch;
                gap: 40px;
                padding: 60px 0;
            }

            /* Left Side (cards design) */
            .contact-info {
                flex: 1;
                background: #fff;
                padding: 20px;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
                gap: 18px;
            }

            .contact-info h2 {
                font-size: 1.9rem;
                color: #222;
                margin: 0 0 6px 0;
            }

            /* الوصف الصغير تحت العنوان العام */
            .contact-info .section-desc {
                color: #666;
                font-size: 0.95rem;
                line-height: 1.45;
                margin-bottom: 6px;
            }

            .cards {
                display: flex;
                flex-direction: column;
                gap: 14px;
                margin-top: 6px;
            }

            .contact-card {
                display: flex;
                gap: 14px;
                align-items: center;
                padding: 14px;
                border-radius: 10px;
                background: linear-gradient(180deg, #ffffff 0%, #fbfbfb 100%);
                box-shadow: 0 6px 18px rgba(11, 22, 40, 0.04);
                border: 1px solid #f0f0f0;
                transition: transform 0.18s ease, box-shadow 0.18s ease;
            }

            .contact-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 12px 30px rgba(11, 22, 40, 0.08);
            }

            .card-icon {
                width: 56px;
                height: 56px;
                border-radius: 12px;
                display: grid;
                place-items: center;
                flex-shrink: 0;
                background: linear-gradient(135deg, rgba(183, 157, 99, 0.12), rgba(89, 14, 34, 0.06));
            }

            .card-icon svg {
                width: 22px;
                height: 22px;
                fill: #b79d63;
            }

            .card-body {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            .card-title {
                font-size: 1rem;
                color: #222;
                font-weight: 700;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .card-sub {
                font-size: 0.92rem;
                color: #555;
            }

            .card-extra {
                font-size: 0.85rem;
                color: #888;
            }

            /* Right Side (form card) */
            .contact-form {
                flex: 1;
                background: #f9f9f9;
                padding: 30px 25px;
                box-sizing: border-box;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
                display: flex;
                flex-direction: column;
                justify-content: center;
                transition: all 0.3s ease;
            }

            .contact-form:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
            }

            .contact-form form {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .contact-form input,
            .contact-form textarea,
            .contact-form select {
                width: 100%;
                border: none;
                border-bottom: 1px solid #dcdcdc;
                padding: 12px 8px;
                font-size: 0.95rem;
                outline: none;
                background: transparent;
                transition: border-color 0.25s ease, box-shadow 0.25s ease;
                border-radius: 4px;
            }

            .contact-form input::placeholder,
            .contact-form textarea::placeholder {
                color: #9b9b9b;
            }

            .contact-form input:focus,
            .contact-form textarea:focus,
            .contact-form select:focus {
                border-bottom-color: #b79d63;
                box-shadow: 0 6px 20px rgba(183, 157, 99, 0.06);
            }

            .contact-form button {
                background-color: #590e22;
                color: #fff;
                border: none;
                padding: 12px 18px;
                border-radius: 8px;
                font-size: 1rem;
                cursor: pointer;
                width: 100%;
                transition: background 0.2s ease, transform 0.12s ease;
            }

            .contact-form button:hover {
                background-color: #7a1530;
                transform: translateY(-2px);
            }

            /* Map - Full Width */
            .contact-map {
                width: 100%;
                margin: 0;
                padding: 0;
                margin-top: 26px;
            }

            .contact-map iframe {
                display: block;
                width: 100%;
                height: 400px;
                border: none;
                border-radius: 8px;
            }

            /* Responsive */
            @media (max-width: 1100px) {
                .contact-wrapper {
                    width: 92%;
                    gap: 24px;
                }
            }

            @media (max-width: 992px) {
                .contact-wrapper {
                    width: 92%;
                    flex-direction: column;
                }

                .contact-form {
                    width: 100%;
                }
            }

            @media (max-width: 600px) {
                .contact-wrapper {
                    width: 95%;
                }

                .contact-card {
                    padding: 12px;
                    gap: 12px;
                }

                .card-icon {
                    width: 48px;
                    height: 48px;
                }
            }

            .button.is-primary {
                color: #ffffff;
            }
        </style>

        <section class="contact-section">
            <div class="contact-wrapper">
                <!-- Left Side -->
                <div class="contact-info">
                    <h2>{{ $contacts->name }}</h2>

                    <!-- وصف صغير يشرح القسم للزائر -->
                    <p class="section-desc">
                        لو عندك استفسار سريع أو عايز تتواصل معانا مباشرةً، هنا هتلاقي طرق التواصل الرسمية: رقم التليفون،
                        الإيميل،
                        والموقع. احنا دايمًا جاهزين نساعدك — سواء استفسار عن خدمة، متابعة طلب، أو ترتيب ميعاد.
                    </p>

                    <div class="cards">
                        <!-- كارد التليفون -->
                        <div class="contact-card">
                            <div class="card-icon" aria-hidden="true">
                                <!-- تلفون SVG -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                    <path
                                        d="M493.4 24.6l-104-24c-11.3-2.6-23.1 2.3-29.6 12.3l-48 72c-5.4 8.1-4.5 19.1 2.2 26l60.1 60.1c-34.9 73.6-94.3 133-168 168l-60.1-60.1c-6.9-6.9-17.9-7.6-26-2.2l-72 48c-10 6.5-14.9 18.3-12.3 29.6l24 104c2.3 10 11.7 17.4 22 17.4C362.2 512 512 362.2 512 133.4c0-10.3-7.4-19.7-17.4-22z" />
                                </svg>
                            </div>
                            <div class="card-body">
                                <div class="card-title">رقم التليفون</div>
                                <div class="card-sub">{{ $contacts->phone }}</div>
                                <div class="card-extra">مستخدم للاتصالات الفورية والواتساب
                                    محادثة.</div>
                            </div>
                        </div>

                        <!-- كارد الايميل -->
                        <div class="contact-card">
                            <div class="card-icon" aria-hidden="true">
                                <!-- ايميل SVG -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20"
                                    fill="#b79d63" style="flex-shrink: 0; margin-top: 2px;">
                                    <path
                                        d="M502.3 190.8L327.4 338.7a24 24 0 0 1-31.2 0L9.7 190.8A24 24 0 0 1 0 176V144a48 48 0 0 1 48-48h416a48 48 0 0 1 48 48v32a24 24 0 0 1-9.7 14.8zM480 208L336 328a48 48 0 0 1-60 0L32 208v208a48 48 0 0 0 48 48h352a48 48 0 0 0 48-48V208z" />
                                </svg>

                            </div>
                            <div class="card-body">
                                <div class="card-title">البريد الإلكتروني</div>
                                <div class="card-sub">{{ $contacts->email }}</div>
                                <div class="card-extra">للاستفسارات الرسمية، إرسال المستندات، أو طلب عروض أسعار — هنرد عليك
                                    خلال 24 ساعة عادة.</div>
                            </div>
                        </div>

                        <!-- كارد العنوان -->
                        <div class="contact-card">
                            <div class="card-icon" aria-hidden="true">
                                <!-- خريطة SVG -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" aria-hidden="true">
                                    <path
                                        d="M192 0C86 0 0 86 0 192c0 77 112 288 192 320 80-32 192-243 192-320 0-106-86-192-192-192zm0 272a80 80 0 1 1 0-160 80 80 0 0 1 0 160z" />
                                </svg>
                            </div>
                            <div class="card-body">
                                <div class="card-title">المكان / العنوان</div>
                                <div class="card-sub">{{ $contacts->titleLocation }}</div>
                                <div class="card-extra">زورنا لو حابب تتكلم ورايًا وجهًا لِوجه — اضغط على الخريطة في الأسفل
                                    لفتح الاتجاهات.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side (نفس كودك بالظبط - مفيش تغيير في المتغيرات ولا في الجافاسكربت) -->
                <div class="contact-form">
                    <form id="whatsappForm">
                        <input type="text" id="name" placeholder="الاسم" required>
                        <input type="email" id="email" placeholder="الإيميل" required>

                        <!-- نوع التصميم -->
                        <select id="designType" required>
                            <option value="">اختر نوع التصميم</option>
                            <option value="مودرن">مودرن</option>
                            <option value="كلاسيك">كلاسيك</option>
                            <option value="الترا مودرن">الترا مودرن</option>
                            <option value="الترا كلاسيك">الترا كلاسيك</option>
                            <option value="أخرى">أخرى</option>
                        </select>

                        <!-- خانة الاضافة لما يختار "أخرى" -->
                        <input type="text" id="otherDesign" placeholder="من فضلك اكتب نوع التصميم"
                            style="display:none; margin-top: 10px;">

                        <!-- المساحة -->
                        <input type="text" id="space" placeholder="المساحة" required>

                        <!-- العنوان -->
                        <input type="text" id="address" placeholder="العنوان" required>

                        <!-- الوصف -->
                        <textarea id="message" rows="4" placeholder="الوصف" required></textarea>

                        <button type="submit">
                            إرسال عبر واتساب
                        </button>
                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var designSelect = document.getElementById('designType');
                            var otherDesignInput = document.getElementById('otherDesign');

                            designSelect.addEventListener('change', function() {
                                if (this.value === 'أخرى') {
                                    otherDesignInput.style.display = 'block';
                                    otherDesignInput.setAttribute('required', 'required');
                                } else {
                                    otherDesignInput.style.display = 'none';
                                    otherDesignInput.removeAttribute('required');
                                    otherDesignInput.value = '';
                                }
                            });

                            document.getElementById('whatsappForm').addEventListener('submit', function(e) {
                                e.preventDefault();

                                var name = document.getElementById('name').value.trim();
                                var email = document.getElementById('email').value.trim();
                                var designType = designSelect.value.trim();
                                var otherDesign = otherDesignInput.value.trim();
                                var space = document.getElementById('space').value.trim();
                                var address = document.getElementById('address').value.trim();
                                var message = document.getElementById('message').value.trim();
                                var phone = "{{ $contacts->phone }}";

                                if (!name || !email || !designType || !space || !address || !message) {
                                    alert('من فضلك املى كل البيانات قبل الإرسال ✅');
                                    return;
                                }

                                if (designType === 'أخرى' && !otherDesign) {
                                    alert('من فضلك اكتب نوع التصميم في الخانة المخصصة ✅');
                                    return;
                                }

                                var finalDesign = (designType === 'أخرى') ? `أخرى (${otherDesign})` : designType;

                                var text =
                                    `📩 استفسار جديد من الموقع:%0A%0A` +
                                    `👤 الاسم: ${name}%0A` +
                                    `📧 الإيميل: ${email}%0A` +
                                    `🎨 نوع التصميم: ${finalDesign}%0A` +
                                    `📐 المساحة: ${space}%0A` +
                                    `📍 العنوان: ${address}%0A` +
                                    `📝 الوصف: ${message}%0A%0A` +
                                    `🔗 رابط الصفحة: {{ url()->current() }}`;

                                var url = `https://wa.me/${phone}?text=${text}`;
                                window.open(url, '_blank');
                            });
                        });
                    </script>
                </div>
            </div>

            <!-- Full Width Map -->
            <div class="contact-map">
                <iframe src="{{ $contacts->location }}" width="100%" height="400" style="border:0;"
                    allowfullscreen="" loading="lazy"></iframe>
            </div>
        </section>



    </div>
@endsection
