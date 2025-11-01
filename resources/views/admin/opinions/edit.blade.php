@extends('admin.main')
@section('title')
    تعديل الرأي
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل الرأي</li>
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
                            <h4>تعديل الرأي</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('opinions.update', $OpinionShow->id) }}"  method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="title">الاسم</label>
                                <input type="text" class="form-control" id="title" placeholder="ادخل الاسم" name="title" value="{{ old('title', $OpinionShow->title) }}">
                                @error('title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="contint_op">الوصف</label>
                                <textarea class="form-control" id="contint_op" placeholder="ادخل الوصف" name="contint_op">{{ old('contint_op', $OpinionShow->contint_op) }}</textarea>
                                @error('contint_op')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <img src="{{ url('public/admin/uploaded/' . $OpinionShow->image) }}" alt="img" width="100" height="50">
                            <div class="col-md-12 mb-4">
                                <label for="image">صورة السليدر</label>
                                <input type="file" class="form-control" id="image" name="image">
                                @error('image')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل</button>
                        <a href="{{ route('opinions.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
