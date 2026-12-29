@extends('cms.layout')
@push('myscript')
    <script>
        const urlCreateAttribute = "{{route('post.attribute.create')}}";
    </script>
    <script src="{{ asset('assets/cms/js/underscore.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/underscore-observe.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/attribute.js') }}"></script>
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
                            Danh sách thuộc tính sản phẩm
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <button type="button" class="btn btn-bold btn-label-brand" data-toggle="modal"
                                        data-target="#create"><i class="la la-plus"></i>Tạo thuộc tính mới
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
                            <th>Tên thuộc tính</th>
                            <th>Thao tác</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($attributes)>0)
                            @foreach($attributes as $attribute)
                                @php
                                    $id = $attribute->attribute_id;
                                    $name = $attribute->attribute_name;
                                @endphp
                                <tr>
                                    <td>{{$id}}</td>
                                    <td>{{$name}}</td>
                                    <td>
                                        <span data-url="{{route('attribute.update',$id)}}" data-name="{{$name}}"
                                           title="Chỉnh sửa bản ghi"
                                           class="btn btn-sm btn-clean btn-icon btn-icon-md btn-edit-attribute"><i
                                                class="la la-edit"></i></span>
                                        <span title="Xoá bản ghi"
                                              class="btn btn-sm btn-clean btn-icon btn-icon-md delete-record"
                                              data-id="{{$id}}"
                                              data-url="{{route('attribute.delete',$id)}}"><i
                                                class="la la-trash"></i></span>
                                    </td>
                                </tr>

                            @endforeach
                        @else
                            <tr>
                                <td colspan="2" class="text-center">Chưa có dữ liệu</td>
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
                    <h5 class="modal-title" id="exampleModalLabel">Tạo thuộc tính mới</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type_name">Tên thuộc tính</label>
                        <input type="text" class="form-control" id="name_attribute" name="name_attribute" placeholder="Tên thuộc tính">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-create-attribute-page">Tạo</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Chỉnh sửa thuộc tính</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type_name">Tên thuộc tính</label>
                        <input type="text" class="form-control" id="name_attribute_edit" name="name_attribute_edit" placeholder="Tên thuộc tính" required="">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-save-attribute" data-type="edit">Cập nhật</button>
                </div>
            </div>
        </div>
    </div>
    <!--end::Modal-->
@endsection

