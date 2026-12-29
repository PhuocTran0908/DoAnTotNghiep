@extends('cms.layout')
@push('myscript')
    <script>
        const urlCreateType = "{{route('post.category.type.create')}}";
    </script>
    <script src="{{ asset('assets/cms/js/category.js') }}"></script>
@endpush
@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon-symbol"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Loại danh mục
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <button type="button" class="btn btn-bold btn-label-brand" data-toggle="modal"
                                        data-target="#create"><i class="la la-plus"></i>Loại danh mục mới
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Loại danh mục</th>
                            <th>Trạng thái</th>
                            <th>Tác giả</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($types)>0)
                            @foreach($types as $type)
                            @php
                                $id = $type->type_id;
                                $name = $type->type_name;
                                $status = $type->type_status;
                                $created_at = $type->created_at;
                                $updated_at = $type->updated_at;
                                $author = $type->type_author;
                            @endphp
                            <tr>
                                <td>{{$id}}</td>
                                <td>{{$name}}</td>
                                <td>
                                    {!! renderStatusCMS($status) !!}
                                </td>
                                <td>{{$author}}</td>
                                <td>
                                    <div>
                                        Tạo lúc: {{timestamp2string($created_at)}}
                                    </div>
                                    @if($created_at != $updated_at)
                                        <div>Chỉnh sửa lúc: {{timestamp2string($updated_at)}}</div>
                                    @endif
                                </td>
                            </tr>

                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center">Chưa có dữ liệu</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--begin::Modal-->
    <div class="modal fade" id="create" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tạo loại danh mục</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type_name">Tên loại danh mục</label>
                        <input type="text" class="form-control" id="type_name" name="type_name" placeholder="Tên loại danh mục">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-create-type">Tạo</button>
                </div>
            </div>
        </div>
    </div>

    <!--end::Modal-->
@endsection

