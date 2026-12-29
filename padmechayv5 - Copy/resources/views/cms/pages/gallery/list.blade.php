@extends('cms.layout')
@push('myscript')
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}"
            type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $('#list_gallery').DataTable({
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
    <style>
        .gallery-title {
            font-size: 15px;
            font-weight: bold;
        }

        #list_gallery tr {
            height: 66.5px;
        }

        #list_gallery td.gallery-title-column {
            width: 319px;
        }

        tr:hover .gallery-more {
            display: block !important;
        }
    </style>
    
    @endpush
    @section('content')
    @php
     $uri = (isset($_GET['type'])) ? '?type='.$_GET['type'] : '';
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
                            Danh sách bộ sưu tập
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">
                                {{--                                <div class="dropdown dropdown-inline">--}}
                                {{--                                    <button type="button" class="btn btn-default btn-icon-sm dropdown-toggle"--}}
                                {{--                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
                                {{--                                        <i class="la la-download"></i> Export--}}
                                {{--                                    </button>--}}
                                {{--                                    <div class="dropdown-menu dropdown-menu-right">--}}
                                {{--                                        <ul class="kt-nav">--}}
                                {{--                                            <li class="kt-nav__section kt-nav__section--first">--}}
                                {{--                                                <span class="kt-nav__section-text">Choose an option</span>--}}
                                {{--                                            </li>--}}
                                {{--                                            <li class="kt-nav__item">--}}
                                {{--                                                <a href="#" class="kt-nav__link">--}}
                                {{--                                                    <i class="kt-nav__link-icon la la-print"></i>--}}
                                {{--                                                    <span class="kt-nav__link-text">Print</span>--}}
                                {{--                                                </a>--}}
                                {{--                                            </li>--}}
                                {{--                                            <li class="kt-nav__item">--}}
                                {{--                                                <a href="#" class="kt-nav__link">--}}
                                {{--                                                    <i class="kt-nav__link-icon la la-copy"></i>--}}
                                {{--                                                    <span class="kt-nav__link-text">Copy</span>--}}
                                {{--                                                </a>--}}
                                {{--                                            </li>--}}
                                {{--                                            <li class="kt-nav__item">--}}
                                {{--                                                <a href="#" class="kt-nav__link">--}}
                                {{--                                                    <i class="kt-nav__link-icon la la-file-excel-o"></i>--}}
                                {{--                                                    <span class="kt-nav__link-text">Excel</span>--}}
                                {{--                                                </a>--}}
                                {{--                                            </li>--}}
                                {{--                                            <li class="kt-nav__item">--}}
                                {{--                                                <a href="#" class="kt-nav__link">--}}
                                {{--                                                    <i class="kt-nav__link-icon la la-file-text-o"></i>--}}
                                {{--                                                    <span class="kt-nav__link-text">CSV</span>--}}
                                {{--                                                </a>--}}
                                {{--                                            </li>--}}
                                {{--                                            <li class="kt-nav__item">--}}
                                {{--                                                <a href="#" class="kt-nav__link">--}}
                                {{--                                                    <i class="kt-nav__link-icon la la-file-pdf-o"></i>--}}
                                {{--                                                    <span class="kt-nav__link-text">PDF</span>--}}
                                {{--                                                </a>--}}
                                {{--                                            </li>--}}
                                {{--                                        </ul>--}}
                                {{--                                    </div>--}}
                                {{--                                </div>--}}
                                &nbsp;@php
                                    $urlCreate = route('gallery.select');
                                    if (!empty($type)){
                                       $urlCreate =  route('gallery.create','type='.$type);
                                    }
                                @endphp
                                <a href="{{ $urlCreate }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Bộ sưu tập mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list_gallery">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th class="gallery-title-column">Tên bộ sưu tập</th>
                            <th>Loại</th>
                            <th style="width: 9rem;">Trạng thái</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($galleries))
                            @foreach($galleries as $gallery)
                                @php
                                    $status = $gallery->gallery_status;
                                    $id = $gallery->gallery_id;
                                @endphp
                                <tr>
                                    <td>{{$gallery->gallery_id}}</td>
                                    <td class="gallery-title-column">
                                        <div class="gallery-title mb-2">
                                            {{$gallery->gallery_title}}
                                        </div>
                                        <div class="gallery-more">
                                            <a target="_blank"
                                               href="{{gallery_link($gallery->gallery_id,$gallery->gallery_slug)}}"
                                               class="kt-link">Xem bộ sưu tập</a>
                                            <span>|</span>
                                            <a href="{{route('gallery.edit',$id) . $uri}}" class="kt-link">Chỉnh sửa</a>
                                            <span>|</span>
                                            <span title="Xoá bản ghi"
                                                  class="delete-record kt-font-danger font-weight-bold"
                                                  style="cursor: pointer"
                                                  data-id="{{$gallery->gallery_id}}"
                                                  data-url="{{route('gallery.delete',$gallery->gallery_id)}}">Xoá</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($gallery->gallery_type == 'image')
                                            Bộ sưu tập ảnh
                                        @else
                                            Bộ sưu tập Video
                                        @endif

                                    </td>
                                    <td>
                                        {!! renderStatusCMS($status) !!}
                                    </td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($gallery->created_at)}}
                                        </div>
                                        @if($gallery->created_at != $gallery->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($gallery->updated_at)}}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center">Chưa có dữ liệu</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

