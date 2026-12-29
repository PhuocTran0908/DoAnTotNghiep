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
                            Nhật kí hệ thống
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nội dung</th>
                            <th>User</th>
                            <td>Note</td>
                            <th>Trạng thái</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($logs)>0)
                            @foreach($logs as $key => $log)
                                @php
                                    $id = $log->log_id;
                                    $method = $log->log_method;
                                    $type = $log->log_type;
                                    $item = $log->log_item;
                                    $id_item = $log->log_id_item;
                                    $note = $log->log_note;
                                    $textItem = content_array()[$item];
                                    $urlItem = $textMethod = $nameItem = "";
                                    switch ($item){
                                        case "post":
                                            $urlItem = route('post.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_post::getNamePostById($id_item);
                                            break;
                                        case "product":
                                            $urlItem = route('product.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_products::getNameProductById($id_item);
                                            break;
                                        case "category":
                                            $urlItem = route('category.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_category::getNameCategoryById($id_item);
                                            break;
                                        case "gallery":
                                            $urlItem = route('gallery.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_gallery::getNameGalleryById($id_item);
                                            break;
                                        case "module":
                                            $urlItem = route('module.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_module::getNameModuleById($id_item);
                                            break;
                                        case "page":
                                            $urlItem = route('page.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_page::getNamePageById($id_item);
                                            break;
                                        case "menu":
                                            $urlItem = route('menu.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_menu::getNameMenuById($id_item);
                                            break;
                                        case "footer":
                                            $urlItem = route('footer.list','id='.$id_item);
                                            $nameItem = \App\Models\Cms_footers::getNameMenuById($id_item);
                                            break;
                                        case "contact":
                                            $urlItem = route('contact.list','id='.$id_item);
                                            $nameItem = 'ID '.$id_item;
                                            break;
                                    }
                                    switch ($method){
                                        case "update":
                                            $textMethod = "Cập nhật ";
                                            break;
                                        case "create" :
                                            $textMethod = "Tạo mới ";
                                            break;
                                        case "delete":
                                            $textMethod = "Xoá ";
                                            break;
                                        case "read":
                                            $textMethod = "Xem ";
                                            break;
                                    }
                                    $fullText = $textMethod . $textItem . "<a class='kt_link font-weight-bold' href=$urlItem target='_blank'> ".$nameItem."</a>"
                                @endphp
                                <tr>
                                    <td>{{$id}}</td>
                                    <td>{!! $fullText !!}</td>
                                    <td>{{$log->user_name}}</td>
                                    <td>
                                        {{$note}}
                                    </td>
                                    <td>{{$type}}</td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($log->created_at)}}
                                        </div>
                                        @if($log->created_at != $log->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($log->updated_at)}}</div>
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

