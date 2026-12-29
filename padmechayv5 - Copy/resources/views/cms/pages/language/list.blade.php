@extends('cms.layout')
@push('mystyle')

    <style type="text/css">
        p{
            margin-bottom: 0;
        }
    </style>
    
    <script>
        const urlCreate = "{{route('post.language.create')}}";
        const urlList = "{{route('language.list')}}";
        const urlStatus = "{{route('status.language.edit')}}";
    </script>
    
@endpush

@push('myscript')

<script type="text/javascript" src="{{asset('assets/cms/js/language.js')}}"></script>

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
                            Danh sách
                        </h3>
                    </div>
                    
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('language.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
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
                            <th>Ngôn ngữ</th>
                            <th>Hình ảnh</th>
                            <td>Hiển thị</td>
                            <td>Ngôn ngữ chính</td>
                            <td>Thao tác</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($languages)>0)
                            @foreach($languages as $key => $item)
                                <tr class="item-tr" data-id="{{$item->id}}">
                                    <td>{{++$key}}</td>
                                    <td>
                                        {{$item->name}}
                                    </td>
                                    <td>
                                        @if(!empty($item->image))
                                            <img src="{{$item->image}}" width="50">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td style="cursor: pointer">
                                        <label class="switch js-change-status text-success"  data-url="{{route('status.language.edit')}}" data-key="{{$item->status}}" data-id="{{$item->id}}">
                                              <input type="checkbox" @if($item->status == 1) checked @endif id="switch_hide_social-8" name="switch_hide_social">
                                              <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td style="cursor: pointer">
                                        <input type="radio" name="language_primary" data-url="{{route('status.language.edit')}}" value="1" @if($item->is_primary == 1) checked @endif>
                                    </td>
                                    <td style="cursor: pointer">
                                        <a href="{{route('language.detail', $item->id)}}" class="kt-link" title="Xem chi tiết">Chỉnh sửa</a>
                                        |
                                        <span class="kt-link js-delete text-danger" data-url="{{route('language.delete', $item->id)}}" data-id="{{$item->id}}">Xóa</span>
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

