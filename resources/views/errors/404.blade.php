@extends('front.main')
@section('title')
    404
@endsection
@section('content')
    <section class="page_title ls s-py-50 corner-title ls invise overflow-visible">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1>404</h1>
                    <div class="divider-15 d-none d-xl-block"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="ls s-pt-50 s-pb-100 error-404 not-found page_404">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center">

                    <header class="page-header">
                        <p>
                            عفواً، لم يتم العثور على الصفحة
                        </p>
                    </header>
                </div>
            </div>
        </div>
        <div class="d-none d-lg-block divider-120"></div>
    </section>
@endsection
