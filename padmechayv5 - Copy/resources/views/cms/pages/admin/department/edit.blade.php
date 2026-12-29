@extends('cms.layout')
@section('content');

@push('myscript');
<script type="text/javascript" src="{{asset('assets/cms/js/admin.js')}}"></script>
@endpush

@push('mystyle')
<script type="text/javascript">
    const urlEditAdmin = '{{route("post.admin.updateDepartment", $item->id)}}';
    const urlListAdmin = '{{route("admin.listDepartment")}}';
</script>
@endpush

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Chỉnh sửa chức vụ: <b>{{$item->name}}</b>
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('admin.listDepartment')}}" class="btn btn-clean kt-margin-r-10">
                <i class="la la-arrow-left"></i>
                <span class="kt-hidden-mobile">Quay lại</span>
            </a>
            <div class="btn-group">
                <button type="button"
                        class="btn btn-primary btn-submit-department kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-type="edit">
                    <i class="la la-check"></i>Lưu
                </button>
                <button type="button"
                        class="btn btn-danger btn-submit-department kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-event="save-out" data-type="edit">
                    <i class="la la-check"></i>Lưu & thoát
                </button>
            </div>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-category" method="POST" action="">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Chỉnh sửa thông tin
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group">
                                    <label for="category_title">Bộ phận</label>
                                    <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="Nhập chức vụ" value="{{$item->name}}">
                                </div>
                                <div class="form-group">
                                    <label for="category_title">Trạng thái: </label>
                                    @if($item->status == 1)
                                        <span class="kt-link js-change-status cursorPointer" data-url="{{route('status.admin.Department',$item->id)}}" data-key="{{$item->status}}" data-id="{{$item->id}}" title="Chuyển trạng thái">Hoạt động</span>
                                    @else
                                        <span class="kt-link js-change-status text-danger cursorPointer" data-url="{{route('status.admin.Department', $item->id)}}" data-key="{{$item->status}}" data-id="{{$item->id}}" title="Chuyển trạng thái">Tắt</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!--end::Portlet-->
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>
@endsection
