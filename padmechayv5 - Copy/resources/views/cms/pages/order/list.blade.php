@extends('cms.layout')
@push('myscript')
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}"
            type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $('#list_order').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)"
                },
                order: [[0, 'desc']],
                pageLength: 50
            });
        });
    </script>
@endpush
@push('mystyle')
    <link href="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.css')}}" rel="stylesheet"
          type="text/css"/>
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
                            Danh sách đơn hàng
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-form kt-form--label-right kt-margin-b-10">
                        <form action="" method="get">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="col-form-label col-lg-4 col-md-4 col-sm-12 text-left">Trạng thái</label>
                                        <div class="col-lg-8 col-md-8 col-sm-12 form-group-sub">
                                            <select class="form-control" name="order_status" id="order_status">
                                                <option value="">--Chọn loại đơn--</option>
                                                @foreach(payment_status_array() as $key => $value)
                                                    <option value="{{$key}}" @if(isset($_GET['order_status']) && $_GET['order_status'] == $key) selected @endif >{{$value}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="col-form-label col-lg-4 col-md-4 col-sm-12 text-left">Loại đơn</label>
                                        <div class="col-lg-8 col-md-8 col-sm-12 form-group-sub">
                                            <select class="form-control" name="order_type" id="order_type">
                                                <option value="">--Chọn loại đơn--</option>
                                                <option value="1" @if(isset($_GET['order_type']) && $_GET['order_type'] == 1) selected @endif >Đơn hàng sản phẩm</option>
                                                <option value="2" @if(isset($_GET['order_type']) && $_GET['order_type'] == 2) selected @endif >Đơn hàng dịch vụ</option>
                                                <option value="3" @if(isset($_GET['order_type']) && $_GET['order_type'] == 3) selected @endif >Đơn hàng domain</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group row">
                                        <a href="/cms/order">Hủy lọc</a>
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
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list_order">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Mã đơn hàng</th>
                            <th>Tên khách hàng</th>
                            <th>Đơn hàng</th>
                            <th>Trạng thái</th>
                            <th>Ghi chú Admin</th>
                            <th>Thời gian</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($orders)>0)
                            @foreach($orders as $key => $order)
                                <tr>
                                    <td>{{$order->order_id}}</td>
                                    <td>{{$order->order_code}}</td>
                                    <td>{{$order->order_customer}}</td>
                                    <td>
                                        @if($order->order_type == 1)
                                            Đơn hàng sản phẩm
                                        @else
                                            @if($order->order_type == 2)
                                                Đơn hàng dịch vụ
                                            @else
                                                Đơn hàng Domain
                                            @endif
                                        @endif
                                    </td>
                                    <td>{!! renderStatusOrderCMS($order->order_status) !!}</td>
                                    <td>{{$order->order_note_admin}}</td>
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($order->created_at)}}
                                        </div>
                                        @if($order->created_at != $order->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($order->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('order.detail',$order->order_id)}}" class="kt-link text-danger">Xem chi tiết</a>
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

