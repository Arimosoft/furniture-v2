@extends('admin.main')
@section('title')
    اعدادت اتصل بنا
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <div class="page-title"></div>
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>اعدادت اتصل بنا</li>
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
                        <h4>اعدادت اتصل بنا</h4>
                        <a href="{{ route('contacts.show', $data->id) }}" class="btn btn-primary">تعديل الاعدادات</a>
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
                                    <th scope="col">البريد الالكتروني</th>
                                    <td>{{ $data->email }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">رقم الهاتف</th>
                                    <td>{{ $data->phone }}</td>
                                </tr>
                                <tr>
                                    <th scope="col">العنوان</th>
                                    <td>{{ $data->titleLocation }}</td>
                                </tr>

                                <tr>
                                    <th scope="col">الموقع على الخريطة</th>
                                    <td>
                                        <iframe
                                            src="{{ $data->location }}"
                                            width="100%" height="450" style="border:0;" allowfullscreen=""
                                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
