@extends('cms.layout')
@push('myscript')
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}"
            type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $('#list_module').DataTable({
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
    @php
        $uri = '';
        if(isset($_GET['layout']))
        {
            $uri = '?layout='.$_GET['layout'];
            if(isset($_GET['type']))
            {
                $uri .= '&type=' . $_GET['type'];
            }else{
                if($_GET['layout'] == 'slides')
                    $uri .= '&type=normal';
            }
            if(isset($_GET['subtype']))
            {
                $uri .= '&subtype='.$_GET['subtype'];
            }
        }

        $layout = Request::get('layout');
        $type = Request::get('type');
        $subtype = Request::get('subtype');
        $paramCreate = [
            'layout' => $layout,
            'subtype' => $subtype
        ];
        if(isset($_GET['type']) && $_GET['type'] != 'normal')
        {
            $paramCreate['type'] = $type;
        }
    @endphp
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon-symbol"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Danh sách Module
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('module.create',$paramCreate) }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Tạo Module mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <!--begin: Datatable -->
                    @if(!empty(session('message')))
                        @php
                            $text = session('message')['message'];
                            $status = (session('message')['sucess']) ? "alert-success" : "alert-danger";
                            $icon = (session('message')['sucess']) ? '<i class="flaticon2-checkmark"></i>' : '<i class="flaticon-warning"></i>'
                        @endphp
                        <div class="alert {{$status}} fade show" role="alert">
                            <div class="alert-icon">{!! $icon !!}</div>
                            <div class="alert-text">{{$text}}</div>
                            <div class="alert-close">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true"><i class="la la-close"></i></span>
                                </button>
                            </div>
                        </div>
                    @endif
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list_module">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Module</th>
                            <th>Loại</th>
                            <th>Tác giả</th>
                            <th>Trạng thái</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($list) > 0)
                            @foreach($list as $module)
                                @php
                                    $status = $module->module_status;
                                    $module_type = $module->module_type;
                                    $module_data_type = $module->module_data_type;
                                    $module_subtype = $module->module_subtype;
                                    $module_data_type_text = 'Không xác định';
                                    if ($module_type == 'slides' && $module_data_type == 'product'){
                                        $module_data_type_text = 'Module Sản Phẩm';
                                    }elseif ($module_type == 'slides' && $module_data_type == 'post'){
                                        $module_data_type_text = 'Module Bài Viết';
                                    }elseif ($module_type == 'slides' && $module_data_type == 'gallery'){
                                        $module_data_type_text = 'Module Bộ sưu tập';
                                    }elseif ($module_type == 'slides' && $module_data_type == 'category'){
                                        $module_data_type_text = 'Module Danh mục';
                                    }elseif ($module_type == 'intro'){
                                        $module_data_type_text = 'Module 2 cột Media & Nội dung';
                                    }elseif ($module_type == 'cta'){
                                        $module_data_type_text = 'Module Chi tiết Sản phẩm';
                                    }elseif ($module_type == 'cta_form'){
                                        $module_data_type_text = 'Module Kêu gọi hành động';
                                    }
                                    
                                    switch($module_subtype){
                                        case 'product':
                                            $module_data_type_text = 'Module Sản phẩm Mới | Hot | Bán Chạy | Nổi Bật';
                                            break;
                                        case 'post':
                                            $module_data_type_text = 'Module Bài viết Mới | Xem Nhiều | Nổi Bật';
                                            break;
                                        case 'gallery':
                                            $module_data_type_text = 'Module Bộ sưu tập Mới | Nổi Bật | Yêu Thích';
                                            break;
                                        case 'intro_editor':
                                            $module_data_type_text = 'Module Media Giới thiệu';
                                            break;
                                        case 'intro':
                                            $module_data_type_text = 'Module Media Nổi bật';
                                            break;
                                        case 'domain':
                                            $module_data_type_text = 'Module Domain';
                                            break;
                                        case 'banner':
                                            $module_data_type_text = 'Module Banner';
                                            break;
                                        case 'banner-category':
                                            $module_data_type_text = 'Module Banner Danh mục';
                                            break;
                                        case 'price':
                                            $module_data_type_text = 'Module Bảng giá';
                                            break;
                                        case "commit":
                                            $module_data_type_text = 'Module Cam kết';
                                            break;
                                        case 'history':
                                            $module_data_type_text = 'Module Lịch sử hình thành';
                                            break;
                                        case 'benefits':
                                            $module_data_type_text = 'Module Lợi ích';
                                            break;
                                        case 'features':
                                            $module_data_type_text = 'Module Đặc điểm nổi bật';
                                            break;
                                        case 'cores_value':
                                            $module_data_type_text = 'Module Giá trị cốt lõi';
                                            break;
                                        case 'warranty':
                                            $module_data_type_text = 'Module Chế độ hậu mãi';
                                            break;
                                        case 'mission':
                                            $module_data_type_text = 'Module Sứ mệnh';
                                            break;
                                        case 'thanks':
                                            $module_data_type_text = 'Module Lời cảm ơn';
                                            break;
                                        case 'statistic':
                                            $module_data_type_text = 'Module Thống kê';
                                            break;
                                        case 'partner':
                                            $module_data_type_text = 'Module Đối tác';
                                            break;
                                        case 'customer_list':
                                            $module_data_type_text = 'Module Danh sách khách hàng';
                                            break;
                                        case 'customer':
                                            $module_data_type_text = 'Module Cảm nhận khách hàng';
                                            break;
                                        case 'personnel':
                                            $module_data_type_text = 'Module nhân sự';
                                            break;
                                        case 'procedure':
                                            $module_data_type_text = 'Module quy trình';
                                            break;
                                        case 'showcase':
                                            $module_data_type_text = 'Module Showcase';
                                            break;
                                        case 'category':
                                            $module_data_type_text = 'Module Danh mục nổi bật';
                                            break;
                                        case 'cta':
                                            $module_data_type_text = 'Module Chi tiết sản phẩm';
                                            break;
                                        case 'cta_form':
                                            $module_data_type_text = 'Module Kêu gọi hành động';
                                            break;
                                        case 'seeding':
                                            $module_data_type_text = 'Module Seeding';
                                            break;
                                    }
                                    
                                @endphp
                                <tr>
                                    <td>{{$module->module_id}}</td>
                                    <td class="post-title-column">
                                        <div class="post-title mb-2">
                                            {{$module->module_name}}
                                        </div>
                                        <div class="post-more">
                                            @if($module->module_root == -1)
                                                <a href="{{route('module.duplicate',$module->module_id).$uri}}"
                                                   class="kt-link">Duplicate</a>
                                                <span>|</span>
                                            @endif
                                            <a href="{{route('module.edit',$module->module_id).$uri}}" class="kt-link">Chỉnh
                                                sửa</a>
                                            <span>|</span>
                                            <span title="Xoá bản ghi"
                                                  class="delete-record kt-font-danger font-weight-bold"
                                                  style="cursor: pointer"
                                                  data-id="{{$module->module_id}}"
                                                  data-url="{{route('module.delete',$module->module_id)}}">Xoá</span>
                                        </div>
                                    </td>
                                    <td class="text-capitalize">{{$module_data_type_text}}</td>
                                    <td>
                                        {{$module->author_name}}
                                    </td>
                                    <td>
                                        {!! renderStatusCMS($module->module_status) !!}
                                    </td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($module->created_at)}}
                                        </div>
                                        @if($module->created_at != $module->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($module->updated_at)}}</div>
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

