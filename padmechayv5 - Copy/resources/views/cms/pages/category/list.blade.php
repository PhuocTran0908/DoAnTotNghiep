@extends('cms.layout')
@push('myscript')
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}"
            type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $('#list_category').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)"
                }
            });
        });
    </script>
@endpush
@push('mystyle')
    <link href="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.css')}}" rel="stylesheet"
          type="text/css"/>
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
                            Danh sách danh mục
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('category.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Danh mục mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list_category">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tiêu đề</th>
                            <th>Loại danh mục</th>
                            <th>Trạng thái</th>
                            <th>Tác giả</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($categories)>0)
                            @foreach($categories as $key => $category)
                                @php
                                    $id = $category->category_id;
                                    $title = $category->category_title;
                                    $slug = $category->category_slug;
                                    $parent = $category->category_parent;
                                    $status = $category->category_status;
                                @endphp
                                <tr>
                                    <td>{{$category->category_id}}</td>
                                    <td class="post-title-column" style="width: 250px;">
                                        <div class="post-title mb-2">
                                            {{$title}}
                                        </div>
                                        <div class="post-more">
                                            <a href="{{category_link($id,$slug)}}" target="_blank" class="kt-link">Xem
                                                danh mục</a>
                                            <span>|</span>
                                            <a href="{{route('category.edit',$id)}}" class="kt-link">Chỉnh sửa</a>
                                            <span>|</span>
                                            <span title="Xoá bản ghi"
                                                  class="delete-record kt-font-danger font-weight-bold"
                                                  style="cursor: pointer"
                                                  data-id="{{$id}}"
                                                  data-url="{{route('category.delete',$id)}}">Xoá</span>
                                        </div>
                                    </td>
                                    <td>{{$category->type_name ?? "Mặc định"}}</td>
                                    <td>
                                        {!! renderStatusCMS($status) !!}
                                    </td>
                                    <td>{{$category->author_name}}</td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($category->created_at)}}
                                        </div>
                                        @if($category->created_at != $category->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($category->updated_at)}}</div>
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
@endsection

