@extends('admin.main')
@section('title')
    إعدادات من نحن
@endsection

@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <div class="page-title"></div>
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">الإعدادات</a></li>
                    <li class="breadcrumb-item active" aria-current="page">من نحن</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-lg-12 col-12 layout-spacing">

        <div class="statbox widget box box-shadow">
            <div class="widget-header d-flex justify-content-between align-items-center">
                <h4>إعدادات من نحن</h4>
                <a href="{{ route('about.show') }}" class="btn btn-primary">تعديل الإعدادات</a>
            </div>

            <div class="widget-content widget-content-area">

                @if (isset($data) && !empty($data))

                    {{-- القسم الأول: الإعدادات الأساسية --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light d-flex align-items-center">
                            <h5 class="mb-0">⚙️ الإعدادات الأساسية</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <tbody>
                                    <tr>
                                        <th>#</th>
                                        <td>{{ $data->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>عنوان الصفحة</th>
                                        <td>{{ $data->title ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th>صور الصفحة</th>
                                        {{-- صور المعرض (gallery) --}}
                                        <td style="width:160px;">
                                            @if (!empty($data->image) && count(json_decode($data->image)) > 0)
                                                @php $gallery = json_decode($data->image, true); @endphp
                                                <div id="carousel-{{ $data->id }}" class="carousel slide"
                                                    data-bs-ride="carousel">
                                                    <div class="carousel-inner" style="width: 28%; height: 100px;">
                                                        @foreach ($gallery as $index => $img)
                                                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                                <img src="{{ url('public/admin/uploaded/' . $img) }}"
                                                                    class="d-block w-100"
                                                                    style="height: 70px; object-fit: cover; border-radius: 6px;">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <button class="carousel-control-prev" type="button"
                                                        data-bs-target="#carousel-{{ $data->id }}" data-bs-slide="prev"
                                                        style="width: 20px;">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"
                                                            style="filter: invert(1); width:10px; height:10px;"></span>
                                                    </button>
                                                    <button class="carousel-control-next" type="button"
                                                        data-bs-target="#carousel-{{ $data->id }}" data-bs-slide="next"
                                                        style="width: 20px;">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"
                                                            style="filter: invert(1); width:10px; height:10px;"></span>
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-muted">لا توجد صور</span>
                                            @endif
                                        </td>

                                    </tr>
                                    <tr>
                                        <th>المحتوى</th>
                                        <td>{!! $data->description ?? '—' !!}</td>
                                    </tr>
                                    <tr>
                                        <th>تاريخ آخر تعديل</th>
                                        <td>{{ $data->updated_at ? date('d/m/Y - h:i A', strtotime($data->updated_at)) : '—' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- القسم الثاني: إعدادات SEO --}}
                    <div class="card">
                        <div class="card-header bg-light d-flex align-items-center">
                            <h5 class="mb-0">🔍 إعدادات الـ SEO</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <tbody>
                                    <tr>
                                        <th>عنوان الموقع (Meta Title)</th>
                                        <td>{{ $data->meta_title ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th>عنوان OG</th>
                                        <td>{{ $data->og_title ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th>الوصف (Meta Description)</th>
                                        <td>{{ $data->meta_description ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th>الوصف OG</th>
                                        <td>{{ $data->og_description ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th>الكلمات الدلالية (Keywords)</th>
                                        <td>{{ $data->meta_keywords ?? '—' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <p class="text-center text-danger mt-3 fs-5">لا توجد بيانات لعرضها.</p>
                @endif

            </div>
        </div>

    </div>
@endsection
