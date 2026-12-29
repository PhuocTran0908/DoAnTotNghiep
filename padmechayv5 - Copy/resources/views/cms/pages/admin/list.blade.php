@extends('cms.layout')
@push('mystyle')
<style type="text/css">
    p{
        margin-bottom: 0;
    }
</style>
@endpush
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
                                <a href="{{ route('admin.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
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
                            <th>Tên thành viên</th>
                            <th>Địa chỉ email</th>
                            <td>Thời gian</td>
                            <td>Tắt/Mở kích hoạt</td>
                            <td>Thao tác</td>
                            <td>Role</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($users)>0)
                            @foreach($users as $key => $user)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>
                                        <a class="kt-link" title="Xem chi tiết" href="@if($user->id == auth()->user()->id) {{route('account.infor')}} @else {{route('admin.detail', $user->id)}} @endif">{{$user->name}}</a>
                                        @if($user->role_name != '')
                                        <b>
                                            <p class="is-name" data-id="{{$user->role_id}}">{{$user->role_name}}</p>
                                        </b>
                                        @endif
                                        <p class="is-name" data-id="{{$user->role_id}}">{{$user->department_name}}</p>
                                    </td>
                                    <td>{{$user->email ?? "Trống"}}</td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($user->created_at)}}
                                        </div>
                                        @if($user->created_at != $user->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($user->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        @if($user->status == 1)
                                        <span class="kt-link js-change-status" data-url="{{route('status.admin.edit',$user->id)}}" data-key="{{$user->status}}" data-id="{{$user->id}}">Đang hoạt động</span>
                                        @else
                                        <span class="kt-link js-change-status text-danger" data-url="{{route('status.admin.edit', $user->id)}}" data-key="{{$user->status}}" data-id="{{$user->id}}">Không hoạt động</span>
                                        @endif
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        <span class="kt-link js-delete text-danger" data-url="{{route('admin.delete', $user->id)}}" data-id="{{$user->id}}">Xóa</span>
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        @if($role)
                                        <select class="js-setRole" data-id="{{$user->id}}" data-url="{{route('post.admin.role', $user->id)}}">
                                            <option value="" disabled>--Role--</option>
                                            <option value="0">Gỡ bỏ chức vụ</option>
                                            @foreach($role as $key => $value)
                                                <option value="{{$value->id}}" @if($user->role_id == $value->id) {{'selected'}} @endif>{{$value->name}}</option>
                                            @endforeach
                                            
                                        </select>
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

