@extends('admin.main')
@section('title')
    جميع المشرفين
@endsection
@section('page-title')
    <div class="d-flex breadcrumb-content">
        <div class="page-header">
            <div class="page-title"></div>
            <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"></a>جميع المشرفين</li>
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
                        <h4>جميع المشرفين</h4>
                        <a href="{{ route('admin.create') }}" class="btn btn-primary">اضافة مشرف</a>
                    </div>
                </div>
            </div>
            <div class="widget-content widget-content-area">
                <div class="table-responsive">
                    @if (@isset($data) and !@empty($data) and count($data) > 0)
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">الصورة</th>
                                    <th scope="col">الاسم</th>
                                    <th scope="col">الجنس</th>
                                    <th scope="col">البريد الالكتروني</th>
                                    <th scope="col">المدينه</th>
                                    <th scope="col">تاريخ الاضافة</th>
                                    <th scope="col">تاريخ التعديل</th>
                                    <th class="text-center" scope="col">الحالة</th>
                                    <th class="text-center" scope="col">اجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $id = 1;
                                @endphp
                                @foreach ($data as $info)
                                    <tr>
                                        <td>{{ $id++ }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="usr-img-frame mr-2 rounded-circle">
                                                    <img alt="avatar"
                                                        src="{{ url('public/admin/uploaded/' . $info->image) }}"
                                                        class="img-fluid rounded-circle">
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $info->name }}</td>
                                        <td>{{ $info->gender == 1 ? 'ذكر' : 'أنثى' }}</td>
                                        <td>{{ $info->email }}</td>
                                        <td>{{ $info->country ? $info->country->name : 'بدون دولة' }}</td>
                                        <td>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-calendar">
                                                <rect x="3" y="4" width="18" height="18" rx="2"
                                                    ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <span class="table-inner-text">
                                                @if ($info->created_at)
                                                    {{ $info->created_at->format('d m Y - h:i A') }}
                                                @else
                                                    ---
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            @if ($info->updated_at)
                                                {{ $info->updated_at->format('d m Y - h:i A') }}
                                            @else
                                                ---
                                            @endif
                                        </td>
                                        <td>
                                            <a href="#"
                                                style="display: inline-block; background-color: {{ $info->status == 1 ? 'green' : 'red' }};
                                               color: white; padding: 5px 10px; border-radius: 2px; text-decoration: none;
                                               width: 100%; text-align: center;">
                                                {{ $info->status == 1 ? 'مفعل' : 'غير مفعل' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.show', $info->id) }}"
                                                class="btn btn-outline-primary btn-sm">تعديل</a>

                                            <!-- زر الحذف -->
                                            <button type="button" class="btn btn-outline-danger btn-sm delete-btn"
                                                data-id="{{ $info->id }}">حذف</button>

                                            <!-- الفورم المخفي للحذف -->
                                            <form id="delete-form-{{ $info->id }}"
                                                action="{{ route('admin.destroy', $info->id) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p style="text-align: center; color: brown; margin-top: 10px; font-size: 20px;">
                            لا توجد بيانات لعرضها.
                        </p>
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
