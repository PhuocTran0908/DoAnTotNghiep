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
                            Danh sách Trang
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('page.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Tạo Trang mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên Trang</th>
                                <th>Module Sử dụng</th>
                                <th>Trạng thái</th>
                                <th>Thời gian</th>
                                <th width="50">Ngôn ngữ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($pages) > 0)
                                @foreach ($pages as $page)
                                    @php
                                        $status = $page->page_status;
                                        $id = $page->page_id;
                                        $countModule = count(explode(',', $page->page_modules));
                                    @endphp
                                    <tr>
                                        <td>{{ $page->page_id }}</td>
                                        <td class="post-title-column">
                                            <div class="post-title mb-2">
                                                {{ $page->page_name }}
                                                @if ($page->is_homepage)
                                                    - <span
                                                        class="kt-badge kt-badge--info kt-badge--inline kt-badge--pill kt-badge--rounded">Trang
                                                        chủ</span>
                                                @endif
                                            </div>
                                            <div class="post-more">
                                                @if ($page->is_homepage)
                                                    <a target="_blank" href="{{ route('homepage') }}" class="kt-link">Xem
                                                        trang chủ</a>
                                                    <span>|</span>
                                                @else
                                                    <a target="_blank" href="{{ landing_link($id, $page->page_slug) }}"
                                                        class="kt-link">Xem trang</a>
                                                    <span>|</span>
                                                @endif
                                                <a href="{{ route('page.edit', $id) }}" class="kt-link">Chỉnh sửa</a>
                                                <span>|</span>
                                                <span title="Xoá bản ghi"
                                                    class="delete-record kt-font-danger font-weight-bold"
                                                    style="cursor: pointer" data-id="{{ $id }}"
                                                    data-url="{{ route('page.delete', $id) }}">Xoá</span>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $countModule }}
                                        </td>
                                        <td>
                                            {!! renderStatusCMS($status) !!}
                                        </td>
                                        <td>
                                            <div>
                                                Tạo lúc: {{ timestamp2string($page->created_at) }}
                                            </div>
                                            @if ($page->created_at != $page->updated_at)
                                                <div>Chỉnh sửa lúc: {{ timestamp2string($page->updated_at) }}</div>
                                            @endif
                                        </td>
                                        <td width="" class="kt-font-sm td-language">
                                            @if (!empty($language_primary) && empty($page->language))
                                                <img src="{{ $language_primary->image }}" height="30" width="30"
                                                    alt="{{ $language_primary->name }}"
                                                    title="{{ $language_primary->name }}">
                                            @else
                                                <img src="{{ $page->language->image }}" height="30" width="30">
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
