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
                            Danh sách thẻ
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('tag.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Thẻ mới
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
                            <th>Thẻ</th>
                            <th>Thời gian</th>
                            <th>Thao tác</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($tags)>0)
                            @foreach($tags as $key => $tag)
                                <tr>
                                    <td>{{$tag->tag_id}}</td>
                                    <td>{{$tag->tag_title}}</td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($tag->created_at)}}
                                        </div>
                                        @if($tag->created_at != $tag->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($tag->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('tag.edit',$tag->tag_id)}}"
                                           title="Chỉnh sửa bản ghi"
                                           class="btn btn-sm btn-clean btn-icon btn-icon-md"><i
                                                class="la la-edit"></i></a>
                                        <span title="Xoá bản ghi"
                                              class="btn btn-sm btn-clean btn-icon btn-icon-md delete-record"
                                              data-id="{{$tag->tag_id}}"
                                              data-url="{{route('tag.delete',$tag->tag_id)}}"><i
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

