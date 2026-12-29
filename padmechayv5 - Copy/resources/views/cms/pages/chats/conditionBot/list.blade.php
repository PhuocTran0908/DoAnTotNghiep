@extends('cms.pages.chats.layout')
@push('myscript')
@endpush
@section('content')

@push('mystyle')
<script type="text/javascript">
    let urlDelete = '{{route("chats.bot.delete")}}';
    let urlEditSort = '{{route("post.chats.bot.sort")}}';
</script>
@endpush
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head kt-portlet__head--lg">
            <div class="kt-portlet__head-label">
                <span class="kt-portlet__head-icon">
                    <i class="flaticon-symbol"></i>
                </span>
                <h3 class="kt-portlet__head-title">
                    Danh sách từ khóa
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-wrapper">
                    <div class="kt-portlet__head-actions">&nbsp;
                        <a href="{{ route('chats.bot.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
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
                    <th width="300">Mô tả</th>
                    <th>Loại</th>
                    <th width="100">Sắp xếp</th>
                    <td width="130">Thao tác</td>
                </tr>
                </thead>
                <tbody>
                @if(count($list) > 0)
                    @foreach($list as $key => $item)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>
                                {{$item->title}}
                            </td>
                            <td>
                                <p class="two-text-line">{{$item->desc ?? "-"}}</p>
                            </td>
                            <td>
                                @if($item->type == 'keyword') Từ khóa @else Đường dẫn @endif
                            </td>
                            <td class="kt-font-sm" data-id="{{$item->id}}">
                                <input type="number" class="form-control num-sort" style="width: 70px" value="{{$item->sort}}" placeholder="Stt" id="sort-{{$item->id}}">
                            </td>
                            <td class="" style="cursor: pointer">
                                <p>
                                    <a href="{{route('chats.bot.detail', $item->id)}}" class="kt-link" title="Xem chi tiết">Chỉnh sửa</a>
                                    |
                                    <span class="kt-link js-delete text-danger" data-id="{{$item->id}}">Xóa</span>
                                </p>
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
@endsection

