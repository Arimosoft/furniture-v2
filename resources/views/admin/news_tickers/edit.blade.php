@extends('admin.main')
@section('title')
    تعديل خبر في شريط الاخبار
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل خبر في شريط الاخبار</li>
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
                            <h4>تعديل خبر في شريط الاخبار</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('news_tickers.update', $newsShow->id) }}"  method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="title">الاسم</label>
                                <input type="text" class="form-control" id="title" placeholder="ادخل الاسم" name="title" value="{{ old('title', $newsShow->title) }}">
                                @error('title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="link">الرابط</label>
                               <input type="text" class="form-control" id="link" placeholder="ادخل الرابط" name="link" value="{{ old('link', $newsShow->link) }}">
                                @error('link')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                           
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل</button>
                        <a href="{{ route('news_tickers.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
