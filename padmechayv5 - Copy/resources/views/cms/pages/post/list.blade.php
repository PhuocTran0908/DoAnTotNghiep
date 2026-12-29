@extends('cms.layout')
@push('myscript')
    <script src="{{ asset('assets/cms/vendors/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
    <script>
        $(document).ready(function() {
            $('#list_post').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)",
                    'search': 'Tìm kiếm'
                },
                pageLength: 50,
                order: [
                    [0, 'desc']
                ]
            });
            table
                .columns('.status')
                .order('desc')
                .draw();
        });
    </script>
@endpush
@push('mystyle')
    <link href="{{ asset('assets/cms/vendors/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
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
                            Danh sách bài viết
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">
                                &nbsp;
                                <a href="{{ route('post.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Bài viết mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list_post">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th class="post-title-column">Tiêu đề</th>
                                <th>Tác giả</th>
                                <th style="width: 10rem;">Chuyên mục</th>
                                {{--                            <th>Thẻ</th> --}}
                                <th style="width: 9rem;">Trạng thái</th>
                                <th>Thời gian</th>
                                <th width="70">Ngôn ngữ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($posts))
                                @foreach ($posts as $post)
                                    @php
                                        $status = $post->post_status;
                                        $categories = $post->categories;
                                        $tags = $post->tags;
                                        $id = $post->post_id;
                                    @endphp
                                    <tr>
                                        <td>{{ $post->post_id }}</td>
                                        <td class="post-title-column">
                                            <div class="post-title mb-2">
                                                {{ $post->post_title }}
                                            </div>
                                            <div class="post-more">
                                                <a target="_blank" href="{{ post_link($post->post_id, $post->post_slug) }}"
                                                    class="kt-link">Xem bài viết</a>
                                                <span>|</span>
                                                <a href="{{ route('post.edit', $id) }}" class="kt-link">Chỉnh sửa</a>
                                                <span>|</span>
                                                <span title="Xoá bản ghi"
                                                    class="delete-record kt-font-danger font-weight-bold"
                                                    style="cursor: pointer" data-id="{{ $post->post_id }}"
                                                    data-url="{{ route('post.delete', $post->post_id) }}">Xoá</span>
                                            </div>
                                        </td>
                                        <td>{{ $post->post_author_name }}</td>
                                        <td>
                                            @if (count($categories) > 0)
                                                @foreach ($categories as $key => $category)
                                                    <a class="kt-link" target="_blank"
                                                        href="{{ category_link($category['category_id'], $category['category_slug']) }}">
                                                        @if ($key != 0)
                                                        @endif{{ $category['category_title'] }}
                                                    </a>
                                                @endforeach
                                            @else
                                                Không có danh mục
                                            @endif
                                        </td>
                                        {{--                                    <td> --}}
                                        {{--                                        @if (count($tags) > 0) --}}
                                        {{--                                            @foreach ($tags as $key => $tag) --}}
                                        {{--                                                <a class="kt-link" href="{{tag_link($tag['tag_slug'])}}">@if ($key != 0),@endif{{$tag['tag_title']}}</a> --}}
                                        {{--                                            @endforeach --}}
                                        {{--                                        @else --}}
                                        {{--                                            Không có thẻ --}}
                                        {{--                                        @endif --}}
                                        {{--                                    </td> --}}
                                        <td>
                                            {!! renderStatusCMS($status) !!}
                                        </td>
                                        <td>
                                            <div>
                                                Tạo lúc: {{ timestamp2string($post->created_at) }}
                                            </div>
                                            @if ($post->created_at != $post->updated_at)
                                                <div>Chỉnh sửa lúc: {{ timestamp2string($post->updated_at) }}</div>
                                            @endif
                                        </td>
                                        <td class="kt-font-sm td-language text-center">
                                            @if (!empty($language_primary) && empty($post->language))
                                                <img src="{{ $language_primary->image }}" height="30" width="30"
                                                    alt="{{ $language_primary->name }}"
                                                    title="{{ $language_primary->name }}">
                                            @else
                                                @foreach ($languages as $langItem)
                                                    @if ($post->language == $langItem->id)
                                                        <img src="{{ $langItem->image }}" height="30" width="30">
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
