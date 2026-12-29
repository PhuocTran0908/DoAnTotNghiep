@extends('cms.layout')
@push('myscript')
<script type="text/javascript" src="{{asset('assets/cms/js/admin.js')}}"></script>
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
                            Thông tin liên hệ
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('menu_cat.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Thêm mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th>Mô tả</th>
                            <td>Thao tác</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($list_menuCat)>0)
                            @foreach($list_menuCat as $key => $item)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>
                                        <a class="kt-link" title="Xem chi tiết" href="{{route('menu_cat.edit', $item->id)}}">{{$item->name}}</a>
                                    </td>
                                    <td>{{$item->desc ?? "Trống"}}</td>
                                    <td class="" style="cursor: pointer">
                                        <span class="kt-link js-delete text-danger" data-url="{{route('menu_cat.delete', $item->id)}}" data-id="{{$item->id}}">Xóa</span>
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

