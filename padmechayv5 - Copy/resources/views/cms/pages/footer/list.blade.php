@extends('cms.layout')
@push('myscript')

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
                            Danh sách Footer
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('footer.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Tạo Footer mới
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
                            <th>ID</th>
                            <th>Tiêu đề</th>
                            <th>Trạng thái</th>
                            <th>Tác giả</th>
                            <th>Thời gian</th>
                            <th>Thao tác</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($footers)>0)
                            @foreach($footers as $key => $item)
                                <tr>
                                    <td>{{$item->footer_id}}</td>
                                    <td>
                                        {{$item->footer_title}}
                                        @if($item->is_main_footer)
                                            - <span class="kt-badge kt-badge--inline kt-badge--primary">Footer Chính</span>
                                        @endif
                                    </td>
                                    <td>{!! renderStatusCMS($item->footer_status) !!}</td>
                                    <td>{{$item->author_name}}</td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($item->created_at)}}
                                        </div>
                                        @if($item->created_at != $item->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($item->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('footer.edit',$item->footer_id)}}"
                                           title="Chỉnh sửa bản ghi"
                                           class="btn btn-sm btn-clean btn-icon btn-icon-md"><i
                                                class="la la-edit"></i></a>
                                        <span title="Xoá bản ghi"
                                              class="btn btn-sm btn-clean btn-icon btn-icon-md delete-record"
                                              data-id="{{$item->footer_id}}"
                                              data-url="{{route('footer.delete',$item->footer_id)}}"><i
                                                class="la la-trash"></i></span>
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

