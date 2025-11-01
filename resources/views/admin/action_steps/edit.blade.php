@extends('admin.main')
@section('title')
    تعديل خطوات العمل
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>تعديل خطوات العمل</li>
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
                            <h4>تعديل خطوات العمل</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form class="simple-example" action="{{ route('action_steps.update', $ArtionShow->id) }}"  method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-12 mb-4">
                                <label for="name">الاسم</label>
                                <input type="text" class="form-control" id="name" placeholder="ادخل الاسم" name="name" value="{{ old('name', $ArtionShow->name) }}">
                                @error('name')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="description_details">الوصف</label>
                               {{-- <input type="text" class="form-control" id="description_details" placeholder="ادخل الوصف" name="description_details" value="{{ old('description_details', $ArtionShow->description_details) }}"> --}}
                               <textarea name="description_details" class="form-control" id="description_details" cols="30" rows="10">{{ old('description_details', $ArtionShow->description_details) }}</textarea>
                                @error('description_details')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                           
                        </div>
                        <button class="btn btn-primary submit-fn mt-2" type="submit">تعديل</button>
                        <a href="{{ route('action_steps.index') }}" class="btn btn-secondary mt-2">إلغاء</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
