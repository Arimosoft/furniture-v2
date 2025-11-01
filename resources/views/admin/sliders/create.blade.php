@extends('admin.main')
@section('title')
    إضافة سليدر جديد
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>إضافة سليدر جديد</li>
                    <li class="breadcrumb-item active" aria-current="page">الرئيسية
                    </li>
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
                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                            <h4>إضافة سليدر جديد</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('sliders.store') }}"  method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="title">العنوان</label>
                                <input type="text" class="form-control" id="title" placeholder="ادخل عنوان السليدر" name="title" value="{{ old('title') }}">
                                @error('title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="color_title">لون الخط</label>
                                <input type="color" class="form-control" id="color_title" name="color_title" value="{{ old('color_title') }}" style="height: 50px;">
                                @error('color_title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="contect">الوصف</label>
                                <input type="text" class="form-control" id="contect" placeholder="ادخل وصف السليدر" name="contect" value="{{ old('contect') }}">
                                @error('contect')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="link">رابط السليدر</label>
                                <textarea class="form-control" id="link" placeholder="ادخل رابط السليدر" name="link">{{ old('link') }}</textarea>
                                @error('link')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="image">صورة السليدر</label>
                                <input type="file" class="form-control" id="image" name="image">
                                @error('image')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">إضافة سليدر</button>
                        <a href="{{ route('sliders.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
