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
                            Danh sách Menu
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('menu.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Tạo Menu mới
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
                                <th>Vị trí đặt Menu</th>
                                <th>Trạng thái</th>
                                <th>Tác giả</th>
                                <th>Thời gian</th>
                                <th>Thao tác</th>
                                <th width="50">Ngôn ngữ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($menu) > 0)
                                @foreach ($menu as $key => $item)
                                    <tr>
                                        <td>{{ $item->menu_id }}</td>
                                        <td>
                                            {{ $item->menu_title }}
                                            @if ($item->is_main_menu)
                                                - <span class="kt-badge kt-badge--inline kt-badge--primary">Menu
                                                    Chính</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ menu_postion_array()[$item->menu_position] }}
                                        </td>
                                        <td>{!! renderStatusCMS($item->menu_status) !!}</td>
                                        <td>{{ $item->author_name }}</td>
                                        <td>
                                            <div>
                                                Tạo lúc: {{ timestamp2string($item->created_at) }}
                                            </div>
                                            @if ($item->created_at != $item->updated_at)
                                                <div>Chỉnh sửa lúc: {{ timestamp2string($item->updated_at) }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('menu.edit', $item->menu_id) }}" title="Chỉnh sửa bản ghi"
                                                class="btn btn-sm btn-clean btn-icon btn-icon-md"><i
                                                    class="la la-edit"></i></a>
                                            <span title="Xoá bản ghi"
                                                class="btn btn-sm btn-clean btn-icon btn-icon-md delete-record"
                                                data-id="{{ $item->menu_id }}"
                                                data-url="{{ route('menu.delete', $item->menu_id) }}"><i
                                                    class="la la-trash"></i></span>
                                        </td>
                                        <td class="kt-font-sm td-language">
                                            @if (!empty($language_primary) && empty($item->language))
                                                <img src="{{ $language_primary->image }}" height="30" width="30"
                                                    alt="{{ $language_primary->name }}"
                                                    title="{{ $language_primary->name }}">
                                            @else
                                                @foreach ($languages as $langItem)
                                                    @if ($item->language == $langItem->id)
                                                        <img src="{{ $langItem->image }}" height="30"
                                                            width="30">
                                                    @endif
                                                @endforeach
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
