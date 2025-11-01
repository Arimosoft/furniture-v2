@extends('admin.main')
@section('title')
    تعديل احصاء
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل احصاء</li>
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
                            <h4>تعديل احصاء</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('manual_statistics.update', $ManualShow->id) }}"  method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="title">الاسم</label>
                                <input type="text" class="form-control" id="title" placeholder="ادخل الاسم" name="title" value="{{ old('title', $ManualShow->title) }}">
                                @error('title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="value">القيمة</label>
                               <input type="text" class="form-control" id="value" placeholder="ادخل القيمة" name="value" value="{{ old('value', $ManualShow->value) }}">
                                @error('value')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                           
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل</button>
                        <a href="{{ route('manual_statistics.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
