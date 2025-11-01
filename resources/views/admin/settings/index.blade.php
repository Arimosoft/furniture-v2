@extends('admin.main')
@section('title')
    اعدادت الموقع
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <div class="page-title"></div>
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>اعدادت الموقع</li>
                    <li class="breadcrumb-item active" aria-current="page">الرئيسية</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection
@section('content')
    <div id="tableHover" class="col-lg-12 col-12 layout-spacing">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12"
                        style="display: flex; justify-content: space-between; align-items: center;">
                        <h4>اعدادت الموقع</h4>
                        <a href="{{ route('settings.show') }}" class="btn btn-primary">تعديل الاعدادات</a>
                    </div>
                </div>
            </div>
            <div class="widget-content widget-content-area">
                <div class="table-responsive">
                    @if (isset($data) && !empty($data))
                        <table class="table table-hover table-bordered mb-4">
                            <tbody>
                                <tr>
                                    <th scope="col">#</th>
                                    <td>{{ $data->id }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">اسم الموقع</th>
                                    <td>{{ $data->meta_title }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">البريد الإلكتروني</th>
                                    <td>{{ $data->email }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">الهاتف</th>
                                    <td>{{ $data->phone }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">عنوان الموقع</th>
                                    <td>{{ $data->og_title ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">وصف الموقع</th>
                                    <td>{{ $data->meta_description ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">وصف OG</th>
                                    <td>{{ $data->og_description ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">الكلمات الدلالية</th>
                                    <td>{{ $data->meta_keywords ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">صورة الشعار</th>
                                    <td>
                                        @if (!empty($data->logo) && file_exists(public_path('admin/uploaded/' . $data->logo)))
                                            <img src="{{ url('public/admin/uploaded/'.$data->logo) }}" alt="Logo"
                                                style="max-width: 120px; border-radius: 10px; border: 1px solid #ddd; padding: 4px; object-fit: contain;">
                                        @else
                                            <span class="text-muted">لا توجد صورة</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="col">صورة الفافيكون</th>
                                    <td>
                                        @if (!empty($data->favicon) && file_exists(public_path('admin/uploaded/' . $data->favicon)))
                                            <img src="{{ asset('public/admin/uploaded/' . $data->favicon) }}" alt="Favicon"
                                                style="max-width: 50px; border-radius: 10px; border: 1px solid #ddd; padding: 4px; object-fit: contain;">
                                        @else
                                            <span class="text-muted">لا توجد صورة</span>
                                        @endif
                                    </td>
                                </tr>


                                <tr>
                                    <th scope="col">رابط فيسبوك</th>
                                    <td>{{ $data->facebook ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">رابط تويتر</th>
                                    <td>{{ $data->twitter ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">رابط لينكدإن</th>
                                    <td>{{ $data->linkedin ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">رابط انستجرام</th>
                                    <td>{{ $data->instagram ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">رابط يوتيوب</th>
                                    <td>{{ $data->youtube ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">حالة الموقع</th>
                                    <td>
                                        @if ($data->status == 1)
                                            <span class="badge bg-success">مفعل</span>
                                        @else
                                            <span class="badge bg-danger">غير مفعل</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="col">تاريخ التعديل</th>

                                    <td>{{ $data->updated_at ? date('d m Y - h:i A', strtotime($data->updated_at)) : '—' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <p class="text-center text-danger mt-3 fs-5">لا توجد بيانات لعرضها.</p>
                    @endif
                </div>
            </div>




        </div>
    </div>


@endsection
@section('script')
    <script>
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');

                // جلب الصف اللي فيه الزر
                const row = this.closest('tr');

                // جلب اسم المشرف من العمود التالت (index 2)
                const adminName = row.querySelectorAll('td')[2].innerText.trim();

                Swal.fire({
                    title: `هل أنت متأكد من حذف "${adminName}"؟`,
                    text: "لن تستطيع التراجع عن هذا!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'نعم، احذف!',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            });
        });
    </script>
@endsection
