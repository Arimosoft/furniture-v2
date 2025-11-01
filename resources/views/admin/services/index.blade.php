@extends('admin.main')

@section('title')
    جميع الخدمات
@endsection

@section('page-title')
<div class="d-flex breadcrumb-content">
    <div class="page-header">
        <nav class="breadcrumb-style-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">الخدمات</a></li>
                <li class="breadcrumb-item active" aria-current="page">جميع الخدمات</li>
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
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4>جميع الخدمات</h4>
                    <a href="{{ route('services.create') }}" class="btn btn-primary">➕ إضافة خدمة جديدة</a>
                </div>
            </div>
        </div>

        <div class="widget-content widget-content-area">
            <div class="table-responsive">
                @if(isset($dataServices) && count($dataServices) > 0)
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>العنوان</th>
                                <th>الصورة</th>
                                <th>الأيقونة</th>
                                <th>الوصف</th>
                                <th>واتساب</th>
                                <th>تاريخ الإضافة</th>
                                <th>تاريخ التعديل</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($dataServices as $service)
                            <tr>
                                <td>{{ $service->title }}</td>

                                <td class="text-center">
                                    @if($service->image)
                                        <img src="{{ url('public/admin/uploaded/'.$service->image) }}" 
                                             alt="{{ $service->title }}" 
                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($service->image_icon)
                                        <img src="{{ url('public/admin/uploaded/'.$service->image_icon) }}" 
                                             alt="icon" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>{!! Str::limit(strip_tags($service->description), 60) !!}</td>
                                

                                <td class="text-center">
                                    <a href="https://wa.me/{{ $service->whatsapp_number }}?text={{ urlencode('مرحبا، أنا مهتم بخدمة: '.$service->title) }}" 
                                       target="_blank" class="btn btn-success btn-sm">
                                        واتساب
                                    </a>
                                </td>

                                <td>{{ $service->created_at->format('d/m/Y - h:i A') }}</td>
                                <td>{{ $service->updated_at->format('d/m/Y - h:i A') }}</td>

                                <td class="text-center">
                                    <a href="{{ route('services.show',$service->id) }}" class="btn btn-outline-primary btn-sm">
                                        تعديل
                                    </a>

                                    <button type="button" class="btn btn-outline-danger btn-sm delete-btn" data-id="{{ $service->id }}">
                                        حذف
                                    </button>

                                    <form id="delete-form-{{ $service->id }}" action="{{ route('services.destroy', $service->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center mt-3 text-danger fs-5">⚠️ لا توجد خدمات مضافة حالياً.</p>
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
            const id = this.dataset.id;
            const serviceName = this.closest('tr').querySelector('td').innerText;

            Swal.fire({
                title: `هل أنت متأكد من حذف "${serviceName}"؟`,
                text: "لن يمكنك التراجع بعد الحذف!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "نعم، احذف",
                cancelButtonText: "إلغاء",
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });
    });
</script>
@endsection
