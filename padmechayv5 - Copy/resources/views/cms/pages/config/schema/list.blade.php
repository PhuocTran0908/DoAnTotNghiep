@extends('cms.layout')
@push('myscript')
    <script type="text/javascript" src="{{asset('assets/cms/js/schema.js')}}"></script>
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}" type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $("#filter_category").select2({
                placeholder: "Chọn"
            })
            $('#list-schema').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)"
                },
                order: [[0, 'desc']],
                pageLength: 50,
                columnDefs: [{
                    targets: [ 6 ],
                    orderData: [ 6, 0 ]
                }]
            });
        });
    </script>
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
                            Danh sách schema
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('config.schema.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Tạo Schema
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                $type = isset($_GET['type']) ? $_GET['type'] : '';
                @endphp
                <div class="kt-portlet__body">
                    <div class="text-danger font-weight-bold">Bộ lọc</div>
                    <form action="" method="get">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-form-label col-lg-3 col-sm-12 text-left">Danh mục</label>
                                    <div class="col-lg-9 col-md-9 col-sm-12 form-group-sub">
                                        <select name="type" class="form-control" id="filter_category">
                                            <option value="-1" disabled selected>Chọn</option>
                                            <option value="cancel_filter">Hủy lọc</option>
                                            <option value="article" @if(!empty($type) && $type == 'article') selected @endif>Article</option>
            								<option value="product" @if(!empty($type) && $type == 'product') selected @endif>Product</option>
            								<option value="localbusiness" @if(!empty($type) && $type == 'localbusiness') selected @endif>Local Business</option>
            								<option value="faq" @if(!empty($type) && $type == 'faq') selected @endif>FAQ</option>
            								<option value="video" @if(!empty($type) && $type == 'video') selected @endif>Video</option>
            								<option value="website_sitelinks" @if(!empty($type) && $type == 'website_sitelinks') selected @endif>Website - Sitelinks Searchbox</option>
            								<option value="breadrum" @if(!empty($type) && $type == 'breadrum') selected @endif>Breadrum</option>
            							</select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group row">
                                    <label class="col-form-label col-lg-4 col-md-4 col-sm-12 text-left">Trạng thái</label>
                                    <div class="col-lg-8 col-md-8 col-sm-12 form-group-sub">
                                        <select name="status" class="form-control" id="filter_status"
                                                >
                                            <option value="1"@if(isset($_GET['status']) && $_GET['status'] == "published") ? selected : '' @endif>Hoạt động</option>
                                            <option value="0"@if(isset($_GET['status']) && $_GET['status'] == "draft") ? selected : '' @endif>Không hoạt động</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group row">
                                    <button type="submit" class="btn btn-danger btn-medium">Lọc</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list-schema">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th style="width: 300px;">Loại</th>
                            <td style="width: 230px;">Thời gian</td>
                            <td>Tắt/Mở kích hoạt</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($schemas)>0)
                            @foreach($schemas as $key => $item)
                                @php
                                    //dd($item);
                                @endphp
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>
                                        <div>{{$item->name}}</div>
                                        <div class="post-more">
                                            <a href="{{route('config.schema.detail', $item->id)}}" class="kt-link">Chỉnh sửa</a>
                                            <span>|</span>
                                            <span title="Xoá bản ghi" class="delete-record js-delete kt-font-danger font-weight-bold" style="cursor: pointer" data-url="{{route('delete.config.schema', $item->id)}}" data-id="{{$item->id}}">Xoá</span>
                                        </div>
                                    </td>
                                    <td>
                                        {{$item->type ?? "Trống"}}
                                        @if(!empty($item->item_name))
                                            @if(!empty($item->item_type_breadrum))
                                            [ {{$item->item_type_breadrum}} ]
                                            @endif
                                            <div>Mục: <a class="kt-link" title="Xem chi tiết" href="@if(!empty($item->item_url)) {{$item->item_url}} @else # @endif" target="_blank">{{$item->item_name}}</a></div>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($item->created_at)}}
                                        </div>
                                        @if($item->created_at != $item->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($item->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        @if($item->status == 1)
                                        <span class="kt-link js-change-status" data-url="{{route('status.config.schema',$item->id)}}" data-key="{{$item->status}}" data-id="{{$item->id}}">Đang hoạt động</span>
                                        @else
                                        <span class="kt-link js-change-status text-danger" data-url="{{route('status.config.schema', $item->id)}}" data-key="{{$item->status}}" data-id="{{$item->id}}">Không hoạt động</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center">Chưa có dữ liệu</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

