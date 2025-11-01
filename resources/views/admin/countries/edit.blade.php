@extends('admin.main')
@section('title')
    تعديل مدينة
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل مدينة</li>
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
                            <h4>إضافة مدينة</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('countries.update',$editCountry->id) }}"  method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="Name">اسم المدينة</label>
                                <input type="text" class="form-control" id="Name" placeholder="ادخل اسم المدينة" name="name" value="{{ old('name',$editCountry->name) }}">
                                @error('name')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="country_id">الحالة</label>
                                <select class="form-control" id="country_id" name="status">
                                    <option value="">اختر الحالة</option>
                                    <option value="1" @if(old('status',$editCountry->status) == 1) selected @endif>مفعل</option>
                                    <option value="0" @if(old('status',$editCountry->status) == 0) selected @endif>غير مفعل</option>
                                </select>
                                @error('status')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل مدينة</button>
                        <a href="{{ route('countries.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
