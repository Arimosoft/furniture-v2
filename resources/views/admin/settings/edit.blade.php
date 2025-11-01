@extends('admin.main')
@section('title')
    تعديل اعدادات الموقع
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل اعدادات الموقع</li>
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
                            <h4>تعديل اعدادات الموقع</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('settings.update') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="meta_title">اسم الموقع</label>
                                <input type="text" class="form-control" id="meta_title" placeholder="ادخل اسم الموقع"
                                    name="meta_title" value="{{ old('meta_title', $dataShow->meta_title) }}">
                                @error('meta_title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email"
                                    placeholder="ادخل البريد الإلكتروني" name="email"
                                    value="{{ old('email', $dataShow->email) }}">
                                @error('email')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="phone">الهاتف</label>
                                <input type="text" class="form-control" id="phone" placeholder="ادخل الهاتف"
                                    name="phone" value="{{ old('phone', $dataShow->phone) }}">
                                @error('phone')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="og_title">عنوان الموقع</label>
                                <input type="text" class="form-control" id="og_title" placeholder="ادخل عنوان الموقع"
                                    name="og_title" value="{{ old('og_title', $dataShow->og_title) }}">
                                @error('og_title')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="meta_description">وصف الموقع</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" rows="3"
                                    placeholder="ادخل وصف الموقع">{{ old('meta_description', $dataShow->meta_description) }}</textarea>
                                @error('meta_description')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="og_description">وصف OG</label>
                                <textarea class="form-control" id="og_description" name="og_description" rows="3" placeholder="ادخل وصف OG">{{ old('og_description', $dataShow->og_description) }}</textarea>
                                @error('og_description')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror

                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="meta_keywords">الكلمات المفتاحية</label>
                                <textarea class="form-control" id="meta_keywords" name="meta_keywords" rows="3"
                                    placeholder="ادخل الكلمات المفتاحية">{{ old('meta_keywords', $dataShow->meta_keywords) }}</textarea>
                                @error('meta_keywords')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror

                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="facebook">فيسبوك</label>
                                <textarea class="form-control" id="facebook" name="facebook" rows="3" placeholder="ادخل رابط فيسبوك">{{ old('facebook', $dataShow->facebook) }}</textarea>
                                @error('facebook')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror

                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="twitter">تويتر</label>
                                <textarea class="form-control" id="twitter" name="twitter" rows="3" placeholder="ادخل رابط تويتر">{{ old('twitter', $dataShow->twitter) }}</textarea>
                                @error('twitter')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="linkedin">لينكدإن</label>
                                <textarea class="form-control" id="linkedin" name="linkedin" rows="3" placeholder="ادخل رابط لينكدإن">{{ old('linkedin', $dataShow->linkedin) }}</textarea>
                                @error('linkedin')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="instagram">انستجرام</label>
                                <textarea class="form-control" id="instagram" name="instagram" rows="3" placeholder="ادخل رابط انستجرام">{{ old('instagram', $dataShow->instagram) }}</textarea>
                                @error('instagram')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="youtube">يوتيوب</label>
                                <textarea class="form-control" id="youtube" name="youtube" rows="3" placeholder="ادخل رابط يوتيوب">{{ old('youtube', $dataShow->youtube) }}</textarea>
                                @error('youtube')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="status">الحالة</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">اختر الحالة</option>
                                    <option value="1" @if (old('status', $dataShow->status) == '1') selected @endif>نشط</option>
                                    <option value="0" @if (old('status', $dataShow->status) == '0') selected @endif>غير نشط
                                    </option>
                                </select>
                                @error('status')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="logo">الشعار</label><br>
                                <img src="{{ url('public/admin/uploaded/' . $dataShow->logo) }}" alt="logo" width="100"
                                    height="100" class="mb-2">
                                <input type="file" class="form-control" id="logo" name="logo">
                                @error('logo')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="favicon">الفافيكون</label><br>
                                <img src="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" alt="favicon"
                                    width="100" height="100" class="mb-2">
                                <input type="file" class="form-control" id="favicon" name="favicon">
                                @error('favicon')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل</button>
                        <a href="{{ route('settings.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
