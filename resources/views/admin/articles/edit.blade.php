@extends('admin.main')
@section('title')
    تعديل مقالة
@endsection

@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">المقالات</a></li>
                    <li class="breadcrumb-item active" aria-current="page">تعديل مقالة</li>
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
                            <h4>✏️ تعديل مقالة</h4>
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary">رجوع</a>
                        </div>
                    </div>
                </div>

                <div class="widget-content widget-content-area">
                    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- الإعدادات الأساسية --}}
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">⚙️ الإعدادات الأساسية</h5>
                            </div>
                            <div class="card-body row">

                                <div class="col-md-6 mb-4">
                                    <label for="title">عنوان المقالة</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title', $article->title) }}" placeholder="اكتب عنوان المقالة">
                                    @error('title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="link_title">عنوان الرابط الصديق (link_title)</label>
                                    <input type="text" class="form-control" id="link_title" name="link_title"
                                        value="{{ old('link_title', $article->link_title) }}" placeholder="اكتب عنوان الرابط الصديق (link_title)">
                                    @error('link_title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                               
                                <div class="col-md-12 mb-4">
                                    <label for="description">الوصف</label>
                                    <textarea name="description" id="description" rows="10">{{ old('description', $article->description) }}</textarea>

                                    @error('description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <img src="{{ url('public/admin/uploaded/' . $article->image) }}" alt="img" style="display: {{ $article->image ? 'block' : 'none' }}; width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;" id="imagePreview">

                                <div class="col-md-6 mb-4">
                                    <label for="image">صورة المقالة</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                    @error('image')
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
                                    <label>Meta Title</label>
                                    <input type="text" class="form-control" name="meta_title"
                                        value="{{ old('meta_title', $article->meta_title) }}">
                                    @error('meta_title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>OG Title</label>
                                    <input type="text" class="form-control" name="og_title"
                                        value="{{ old('og_title', $article->og_title) }}">
                                    @error('og_title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="3">{{ old('meta_description', $article->meta_description) }}</textarea>
                                    @error('meta_description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>OG Description</label>
                                    <textarea class="form-control" name="og_description" rows="3">{{ old('og_description', $article->og_description) }}</textarea>
                                    @error('og_description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>Keywords</label>
                                    <textarea class="form-control" name="meta_keywords" rows="2">{{ old('meta_keywords', $article->meta_keywords) }}</textarea>
                                    @error('meta_keywords')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary mt-2" type="submit">💾تحديث المقالة</button>
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    {{-- توليد slug تلقائي --}}
    <script>
        document.getElementById('title').addEventListener('input', function() {
            const value = this.value.trim().toLowerCase().replace(/\s+/g, '-');
            document.getElementById('link_title').value = value;
        });
    </script>
@endsection
