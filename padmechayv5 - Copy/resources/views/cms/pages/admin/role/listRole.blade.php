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
                </div>
                <div class="kt-portlet__body">
                    @csrf
                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Chức vụ</th>
                            <td>Thời gian</td>
                            <td>Trạng thái</td>
                            <td>Thao tác</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($roles)>0)
                            @foreach($roles as $key => $role)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>
                                        <a class="kt-link" title="Xem chi tiết" href="{{route('detail.admin.role', $role->id)}}">{{$role->name}}</a>
                                        <b>
                                            <p>{{$role->role_name}}</p>
                                        </b>
                                    </td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($role->created_at)}}
                                        </div>
                                        @if($role->created_at != $role->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($role->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        @if($role->status == 1)
                                        <span class="kt-link js-change-status" data-url="{{route('status.admin.role',$role->id)}}" data-key="{{$role->status}}" data-id="{{$role->id}}">Hoạt động</span>
                                        @else
                                        <span class="kt-link js-change-status text-danger" data-url="{{route('status.admin.role', $role->id)}}" data-key="{{$role->status}}" data-id="{{$role->id}}">Không hoạt động</span>
                                        @endif
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        <a class="kt-link" title="Xem chi tiết" href="{{route('detail.admin.role', $role->id)}}">
                                        Sửa</a>
                                        |
                                        <span class="kt-link js-delete-role text-danger" data-url="{{route('delete.admin.role')}}" data-id="{{$role->id}}">Xóa</span>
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

