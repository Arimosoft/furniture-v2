@extends('admin.main')
@section('title')
    تعديل من نحن
@endsection

@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">إعدادات الصفحات</a></li>
                    <li class="breadcrumb-item active" aria-current="page">تعديل من نحن</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row layout-top-spacing">
        <div id="basic" class="col-lg-12 layout-spacing">
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <div class="row">
                        <div class="col-xl-12 d-flex justify-content-between align-items-center">
                            <h4>تعديل إعدادات من نحن</h4>
                            <a href="{{ route('about.index') }}" class="btn btn-secondary">رجوع</a>
                        </div>
                    </div>
                </div>

                <div class="widget-content widget-content-area">
                    <form action="{{ route('about.update', $dataShowabout->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf


                        {{-- الإعدادات الأساسية --}}
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">⚙️ الإعدادات الأساسية</h5>
                            </div>
                            <div class="card-body row">
                                <div class="col-md-12 mb-4">
                                    <label for="title">عنوان الصفحة</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title', $dataShowabout->title) }}">
                                    @error('title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>


                                {{-- <div class="col-md-12 mb-4">
                                <label for="image">صورة الصفحة</label>
                                <input type="file" class="form-control" id="image" name="image">
                                @if (!empty($dataShowabout->image) && file_exists(public_path('admin/uploaded/' . $dataShowabout->image)))
                                    <div class="mt-2">
                                        <img src="{{ url('public/admin/uploaded/' . $dataShowabout->image) }}"
                                            style="max-width:150px; border-radius:10px; border:1px solid #ddd; padding:3px;">
                                    </div>
                                @endif
                                @error('image')<p class="text-danger">{{ $message }}</p>@enderror
                            </div> --}}

                                {{-- صور متعددة --}}
                                <div class="col-md-12 mb-4">
                                    <label for="image">📷 صور إضافية للمنتج (يفضل كل الصور نقس المقاس)</label>
                                    <input type="file" class="form-control" id="image" name="image[]" multiple
                                        accept="image/*">
                                    @error('image')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                    <div id="previewGallery" class="mt-3 d-flex flex-wrap gap-2"></div>

                                    @php
                                        $galleryArray = [];
                                        if (!empty($dataShowabout->image)) {
                                            $galleryArray = json_decode($dataShowabout->image, true) ?: [];
                                        }
                                    @endphp

                                    @if (count($galleryArray) > 0)
                                        <div id="carousel-existing-{{ $dataShowabout->id }}" class="carousel slide mt-3"
                                            data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach ($galleryArray as $k => $img)
                                                    <div class="carousel-item {{ $k == 0 ? 'active' : '' }}">
                                                        <img src="{{ url('public/admin/uploaded/' . $img) }}"
                                                            class="d-block w-100"
                                                            style="max-height:360px; object-fit:contain; border-radius:8px;">
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#carousel-existing-{{ $dataShowabout->id }}"
                                                data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">السابق</span>
                                            </button>
                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#carousel-existing-{{ $dataShowabout->id }}"
                                                data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">التالي</span>
                                            </button>
                                        </div>
                                    @else
                                        <p class="text-muted mt-3">لا توجد صور إضافية حالياً.</p>
                                    @endif
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label for="description">محتوى الصفحة</label>
                                    <textarea name="description" id="description" rows="10">{{ old('description', $dataShowabout->description) }}</textarea>
                                    @error('description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- إعدادات SEO --}}
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">🔍 إعدادات الـ SEO</h5>
                            </div>
                            <div class="card-body row">
                                <div class="col-md-6 mb-3">
                                    <label>عنوان الموقع (Meta Title)</label>
                                    <input type="text" class="form-control" name="meta_title"
                                        value="{{ old('meta_title', $dataShowabout->meta_title) }}">
                                    @error('meta_title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>عنوان OG</label>
                                    <input type="text" class="form-control" name="og_title"
                                        value="{{ old('og_title', $dataShowabout->og_title) }}">
                                    @error('og_title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>وصف الموقع (Meta Description)</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ old('meta_description', $dataShowabout->meta_description) }}</textarea>
                                    @error('meta_description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>وصف OG</label>
                                    <textarea class="form-control" name="og_description" rows="3">{{ old('og_description', $dataShowabout->og_description) }}</textarea>
                                    @error('og_description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>الكلمات الدلالية (Keywords)</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ old('meta_keywords', $dataShowabout->meta_keywords) }}</textarea>
                                    @error('meta_keywords')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary mt-2" type="submit">💾 حفظ التعديلات</button>
                            <a href="{{ route('about.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
