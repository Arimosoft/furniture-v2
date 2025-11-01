<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>تسجيل الدخول الي لوحة التحكم</title>
    <link rel="icon" type="image/x-icon" href="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" />
    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/light/loader.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/dark/loader.css') }}" rel="stylesheet"
        type="text/css" />
    <script src="{{ url('public/admin/layouts/vertical-light-menu/loader.js') }}"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="{{ url('public/admin/src/bootstrap/css/bootstrap.rtl.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/light/plugins.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/src/assets/css/light/authentication/auth-cover.css') }}" rel="stylesheet"
        type="text/css" />

    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/dark/plugins.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/src/assets/css/dark/authentication/auth-cover.css') }}" rel="stylesheet"
        type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->

</head>

<body class="form">


    <!-- BEGIN LOADER -->
    <div id="load_screen">
        <div class="loader">
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <!--  END LOADER -->
    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="auth-container d-flex">

            <div class="container mx-auto align-self-center">

                <div class="row">

                    <div
                        class="col-6 d-lg-flex d-none h-100 my-auto top-0 start-0 text-center justify-content-center flex-column">
                        <div class="auth-cover-bg-image"></div>
                        <div class="auth-overlay"></div>

                        <div class="auth-cover">

                            <div class="position-relative">

                                <img src="https://designreset.com/cork/html/rtl/src/assets/img/auth-cover.svg"
                                    alt="auth-img">

                                <h2 class="mt-5 text-white font-weight-bolder px-2">مرحبا بعودتك!</h2>
                                <p class="text-white px-2">تسجيل الدخول إلى حسابك باستخدام البريد الإلكتروني وكلمة
                                    المرور
                                    الخاصة بك</p>
                            </div>

                        </div>

                    </div>


                    <div
                        class="col-xxl-4 col-xl-5 col-lg-5 col-md-8 col-12 d-flex flex-column align-self-center ms-lg-auto me-lg-0 mx-auto">
                        <div class="card">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-12 mb-3">

                                        <h2>تسجيل الدخول</h2>
                                        <p>أدخل بريدك الإلكتروني وكلمة المرور لتسجيل الدخول</p>

                                    </div>
                                    @if (Session::has('error'))
                                        <div class="alert alert-danger" role="alert">
                                            {{ Session::get('error') }}
                                        </div>
                                    @endif
                                    @if (Session::has('success'))
                                        <div class="alert alert-success" role="alert">
                                            {{ Session::get('success') }}
                                        </div>
                                    @endif
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">البريد الإلكتروني</label>
                                            <input type="text" class="form-control" name="email"
                                                placeholder="أدخل البريد الإلكتروني" dir="rtl">
                                            @error('email')
                                                <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label">كلمة المرور</label>
                                            <input type="password" class="form-control" name="password"
                                                placeholder="أدخل كلمة المرور">
                                            @error('password')
                                                <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>

                                    </div>




                                    <div class="col-12">
                                        <div class="mb-4">
                                            <button class="btn btn-secondary w-100">تسجيل الدخول</button>
                                        </div>
                                    </div>


                                </div>

                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
    </form>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ url('public/admin/src/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->


</body>

</html>
