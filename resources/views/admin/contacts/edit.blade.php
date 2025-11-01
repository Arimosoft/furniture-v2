@extends('admin.main')
@section('title')
    تعديل اتصال بنا
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <div class="page-title"></div>
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل اتصال بنا</li>
                    <li class="breadcrumb-item active" aria-current="page">الرئيسية</li>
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
                            <h4>تعديل اتصال بنا</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('contacts.update', $dataShowContact->id) }}" method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="name">اسم الصفحة</label>
                                <input type="text" class="form-control" id="name" placeholder="ادخل اسم الصفحة"
                                    name="name" value="{{ old('name', $dataShowContact->name) }}">
                                @error('name')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="titleLocation">العنوان</label>
                                <input type="text" class="form-control" id="titleLocation" placeholder="ادخل العنوان"
                                    name="titleLocation"
                                    value="{{ old('titleLocation', $dataShowContact->titleLocation) }}">
                                @error('titleLocation')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="email">البريد الالكتروني</label>
                                <input type="email" class="form-control" id="email"
                                    placeholder="ادخل البريد الالكتروني" name="email"
                                    value="{{ old('email', $dataShowContact->email) }}">
                                @error('email')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="phone">رقم الهاتف</label>
                                <input type="text" class="form-control" id="phone" placeholder="ادخل رقم الهاتف"
                                    name="phone" value="{{ old('phone', $dataShowContact->phone) }}">
                                @error('phone')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="location">الموقع على الخريطة</label>
                                <small class="form-text text-muted mb-2">
                                    عشان تجيب رابط الخريطة:
                                    1. افتح Google Maps على المكان اللي انت عايزه.
                                    2. اضغط على زر "مشاركة" أو "Share".
                                    3. بعدين اختار "Embed a map" أو "تضمين الخريطة".
                                    4. هيظهرلك كود iframe كامل، ابحث جوه الكود على الخاصية src="...".
                                    5. انسخ الرابط اللي جوه src وحطه في الخانة دي.
                                    بعد كده، الرابط ده هيشتغل ويظهر الخريطة في الموقع.
                                </small>
                                <input type="text" class="form-control" id="location"
                                    placeholder="ادخل الموقع على الخريطة" name="location"
                                    value="{{ old('location', $dataShowContact->location) }}">
                                @error('location')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل</button>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
