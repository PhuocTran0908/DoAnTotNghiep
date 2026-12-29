@extends('cms.layout')
@push('myscript')
    <script src="{{ asset('assets/cms/vendors/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/product.js') }}" type="text/javascript"></script>
    <script>
        $(document).ready(function() {
            $("#filter_category").select2({
                placeholder: "Chọn"
            })
            $('#list-product').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)"
                },
                order: [
                    [0, 'desc']
                ],
                pageLength: 50,
                columnDefs: [{
                    targets: [6],
                    orderData: [6, 0]
                }]
            });
        });
    </script>
@endpush
@push('mystyle')
    <link href="{{ asset('assets/cms/vendors/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .product-thumbnail {
            width: 100px;
        }
    </style>
    <script>
        const urlEditProductSort = "{{ route('post.product.editSort') }}";
    </script>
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
                            Danh sách sản phẩm
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('product.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Sản phẩm mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-form kt-form--label-right kt-margin-b-10">
                        <div class="text-danger font-weight-bold">Bộ lọc</div>
                        <form action="" method="get">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <label class="col-form-label col-lg-3 col-sm-12 text-left">Danh mục</label>
                                        <div class="col-lg-9 col-md-9 col-sm-12 form-group-sub">
                                            <select name="filter_category" class="form-control" id="filter_category">
                                                <option value="-1" disabled selected>Chọn</option>
                                                @foreach ($categories as $category)
                                                    <option
                                                        value="{{ $category->category_id }}"@if (isset($_GET['filter_category']) && $_GET['filter_category'] == $category->category_id) ? selected : '' @endif>
                                                        {{ $category->category_title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="col-form-label col-lg-4 col-md-4 col-sm-12 text-left">Trạng
                                            thái</label>
                                        <div class="col-lg-8 col-md-8 col-sm-12 form-group-sub">
                                            <select name="filter_status" class="form-control" id="filter_status">
                                                <option
                                                    value="published"@if (isset($_GET['filter_status']) && $_GET['filter_status'] == 'published') ? selected : '' @endif>
                                                    Công khai</option>
                                                <option
                                                    value="draft"@if (isset($_GET['filter_status']) && $_GET['filter_status'] == 'draft') ? selected : '' @endif>
                                                    Bản nháp</option>
                                                <option
                                                    value="deleted"@if (isset($_GET['filter_status']) && $_GET['filter_status'] == 'deleted') ? selected : '' @endif>
                                                    Đã xoá</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group row">
                                        <button type="submit" class="btn btn-danger btn-medium">Lọc</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list-product">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ảnh sản phẩm</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Trạng thái</th>
                                <th>Thời gian</th>
                                <th>Sắp xếp</th>
                                <th></th>
                                <th>Ngôn ngữ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($products) > 0)
                                @foreach ($products as $key => $product)
                                    @php
                                        $id = $product->product_id;
                                        $status = $product->product_status;
                                        $categories = $product->categories;
                                        $tags = $product->tags;
                                    @endphp
                                    <tr style="height: 100px">
                                        <td width="100">{{ $id }}</td>
                                        <td width="200" class="text-center">
                                         @php
                                            $thumbnail = json_decode($product->product_thumbnail,false)[0]->thumbnail_pc;
                                        @endphp
                                        @if (!empty($thumbnail))
                                            <img src="{{$thumbnail}}" class="product-thumbnail"
                                                 alt="{{$product->product_name}}">
                                        @else
                                            Không có ảnh
                                        @endif
                                        </td>
                                        <td class="post-title-column">
                                            <div class="post-title mb-2">
                                                {{ $product->product_name }}
                                            </div>
                                            <div class="post-more">
                                                <a target="_blank" href="{{ product_link($id, $product->product_slug) }}"
                                                    class="kt-link">Xem sản phẩm</a>
                                                <span>|</span>
                                                <a href="{{ route('product.edit', $id) }}" class="kt-link">Chỉnh sửa</a>
                                                <span>|</span>
                                                <span title="Xoá bản ghi"
                                                    class="delete-record kt-font-danger font-weight-bold"
                                                    style="cursor: pointer" data-id="{{ $id }}"
                                                    data-url="{{ route('product.delete', $id) }}">Xoá</span>
                                            </div>
                                            <div class="price-text mt-2">
                                                @if (!empty($product->product_price_sale))
                                                    Giá bán: <span
                                                        class="text-danger kt-font-lg font-weight-bold">{{ number_format($product->product_price_sale) }}đ</span>
                                                    <div class="price-sale text-muted">
                                                        Giá gốc:
                                                        <del
                                                            class="">{{ number_format($product->product_price) }}đ</del>
                                                    </div>
                                                @else
                                                    Giá bán: <span
                                                        class="text-danger kt-font-lg font-weight-bold">{{ number_format($product->product_price) }}đ</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td width="150">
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

                                        <td width="200">
                                            @if ($status === 'published')
                                                <span class="kt-badge kt-badge--success kt-badge--inline">Đã xut bản</span>
                                            @elseif($status === 'draft')
                                                <span class="kt-badge kt-badge--brand kt-badge--inline">Bản nháp</span>
                                            @endif
                                        </td>
                                        {{--                                    <td>{{$product->product_author_name}}</td> --}}
                                        <td class="kt-font-sm" width="100">
                                            <div>
                                                Tạo lúc: {{ timestamp2string($product->created_at) }}
                                            </div>
                                            @if ($product->created_at != $product->updated_at)
                                                <div>Chỉnh sửa lúc: {{ timestamp2string($product->updated_at) }}</div>
                                            @endif
                                        </td>
                                        <td class="kt-font-sm" data-id="{{ $id }}">
                                            {{ $product->product_sort }}
                                        </td>
                                        <td class="kt-font-sm" data-id="{{ $id }}">
                                            <input type="number" class="form-control num-sort"
                                                value="{{ $product->product_sort }}" placeholder="Nhập giá trị sp xếp"
                                                id="sort-{{ $id }}">
                                            {{-- <button class="btn btn-success save-stt">Lưu</button> --}}
                                        </td>

                                        <td class="kt-font-sm td-language">
                                            @if (!empty($language_primary) && empty($product->language))
                                                <img src="{{ $language_primary->image }}" height="30" width="30"
                                                    alt="{{ $language_primary->name }}"
                                                    title="{{ $language_primary->name }}">
                                            @else
                                                @foreach ($languages as $langItem)
                                                    @if ($product->language == $langItem->id)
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
