@extends('admin.main')
@section('title')
    E-marketing
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">

            <div class="page-title">
            </div>

            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">لوحة القيادة</a></li>
                    <li class="breadcrumb-item active" aria-current="page">لوحة القيادة
                    </li>
                </ol>
            </nav>

        </div>
    </div>
@endsection
@section('content')
    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">الإحصائيات</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد المشرفين</p>
                        <p class="w-stats">{{ $totalAdmins }}</p>
                    </div>

                </div>

                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد المستخدمين</p>
                        <p class="w-stats">{{ $totalUsers }}</p>
                    </div>

                </div>

                
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائيات المدن</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد المدن</p>
                        <p class="w-stats">{{ $totalCountries }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

     <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائيات الخدمات</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد الخدمات</p>
                        <p class="w-stats">{{ $totalservices }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائيات المدونة</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد المقالات</p>
                        <p class="w-stats">{{ $totalblogs }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائيات سلايدر البانرات</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد البانرات</p>
                        <p class="w-stats">{{ $totalslider }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائيات معرض الصور</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد الصور</p>
                        <p class="w-stats">{{ $totalGphoto }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائيات الارآء</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد الارآء</p>
                        <p class="w-stats">{{ $totalopinions }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">الاحصائات اليدوية</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد الاحصائات</p>
                        <p class="w-stats">{{ $totalmanuals }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six" style="height: 150px;">
            <div class="widget-heading">
                <h6 class="" style="margin-bottom: 17px;">احصائات شريط الاخبار</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">عدد الاخبار في شريط الاخبار</p>
                        <p class="w-stats">{{ $totalnews_tickers }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
