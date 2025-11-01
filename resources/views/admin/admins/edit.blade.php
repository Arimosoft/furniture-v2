@extends('admin.main')
@section('title')
    تعديل مشرف
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل مشرف</li>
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
                            <h4>تعديل مشرف</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('admin.update',$dataEdit->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="Name">اسم المشرف</label>
                                <input type="text" class="form-control" id="Name" placeholder="ادخل اسم المشرف"
                                    name="name" value="{{ old('name',$dataEdit->name) }}">
                                @error('name')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="Name">البريد الالكتروني</label>
                                <input type="text" class="form-control" id="Name"
                                    placeholder="ادخل البريد الالكتروني" name="email" value="{{ old('email',$dataEdit->email) }}">
                                @error('email')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="Name">كلمة المرور</label>
                                <input type="password" class="form-control" id="Name" placeholder="ادخل كلمة المرور"
                                    name="password">
                                @error('password')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="col-md-12 mb-4">
                                <label for="Name">الهاتف</label>
                                <input type="text" class="form-control" id="Name" placeholder="ادخل الهاتف"
                                    name="phone" value="{{ old('phone',$dataEdit->phone) }}">
                                @error('phone')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="Name">المدينة</label>
                                <select class="form-control" id="country_id" name="country_id">
                                    

                                    <option value="">اختر المدينة</option>
                                    @if (@isset($countries) && !@empty($countries))
                                        @foreach ($countries as $info)
                                            <option value="{{ $info->id }}"
                                                @if (old('country_id',$dataEdit->country_id) == $info->id) selected @endif>
                                                {{ $info->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="Name">العنوان</label>
                                <input type="text" class="form-control" id="Name" placeholder="ادخل العنوان"
                                    name="address" value="{{ old('address',$dataEdit->address) }}">
                                @error('address')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="gender">الجنس</label>
                                <select class="form-control" id="gender" name="gender">
                                    <option value="">اختر الجنس</option>
                                    <option value="1" @if (old('gender',$dataEdit->gender) == '1') selected @endif>ذكر</option>
                                    <option value="0" @if (old('gender',$dataEdit->gender) == '0') selected @endif>أنثى</option>
                                </select>
                                @error('gender')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="status">الحالة</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">اختر الحالة</option>
                                    <option value="1" @if (old('status',$dataEdit->status) == '1') selected @endif>نشط</option>
                                    <option value="0" @if (old('status',$dataEdit->status) == '0') selected @endif>غير نشط</option>
                                </select>
                                @error('status')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <img src="{{ url('public/admin/uploaded/' . $dataEdit->image) }}" alt="image" width="100"
                                height="100">
                            <div class="col-md-12 mb-4">
                                <label for="image">الصورة</label>
                                <input type="file" class="form-control" id="image" name="image">
                                @error('image')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل مشرف</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
