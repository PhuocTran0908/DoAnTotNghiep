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
                            Danh sách Seeding Bình luận Facebook
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('seeding-facebook.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Thêm seeding mới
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
                            <th>Tiêu đề Seeding</th>
                            <th>Trạng thái</th>
                            <th>Thời gian</th>
                            <th>Thao tác</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($seedings)>0)
                            @foreach($seedings as $key => $seeding)
                                <tr>
                                    <td>{{$seeding->seeding_id}}</td>
                                    <td>{{$seeding->seeding_title}}</td>
                                    <td>
                                        {!! renderStatusCMS($seeding->seeding_status) !!}
                                    </td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($seeding->created_at)}}
                                        </div>
                                        @if($seeding->created_at != $seeding->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($seeding->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('seeding-facebook.edit',$seeding->seeding_id)}}"
                                           title="Chỉnh sửa bản ghi"
                                           class="btn btn-sm btn-clean btn-icon btn-icon-md"><i
                                                class="la la-edit"></i></a>
                                        <span title="Xoá bản ghi"
                                              class="btn btn-sm btn-clean btn-icon btn-icon-md delete-record"
                                              data-id="{{$seeding->seeding_id}}"
                                              data-url="{{route('seeding-facebook.delete',$seeding->seeding_id)}}"><i
                                                class="la la-trash"></i></span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center">Chưa có dữ liệu</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

