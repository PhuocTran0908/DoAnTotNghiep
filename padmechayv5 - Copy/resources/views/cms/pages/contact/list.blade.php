@extends('cms.layout')
@push('myscript')
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}"
            type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $('#list-contact-customer').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)"
                },
                "order": [[ 0, "desc" ]]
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
                            Thông tin liên hệ
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="list-contact-customer">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên khách hàng</th>
                            <th>Số lượng người</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            {{-- <th>Địa chỉ</th> --}}
                            {{-- <td>Dịch vụ</td> --}}
                            {{-- <td>Lời nhắn</td> --}}
                            {{-- <td>Ghi chú Admin</td> --}}
                            <td>Thời gian</td>
                            <td>Thao tác</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($contacts)>0)
                            @foreach($contacts as $key => $contact)
                                <tr>
                                    <td>{{$contact->id}}</td>
                                    <td>{{$contact->customer_name}}</td>
                                    <td>{{$contact->customer_guest ?? "Trống"}}</td>
                                    <td>{{$contact->customer_phone}}</td>
                                    <td>{{$contact->customer_email ?? "Trống"}}</td>
                                    {{-- <td>{{$contact->customer_address ?? "Trống"}}</td> --}}
                                    {{-- <td>
                                        {{$contact->title_contact ?? "Trống"}}
                                    </td> --}}
                                    {{-- <td>
                                        {{$contact->customer_message ?? "Trống"}}
                                    </td> --}}
                                    {{-- <td>{{$contact->note_admin}}</td> --}}
                                    <td>
                                        <div>
                                            Tạo lúc: {{timestamp2string($contact->created_at)}}
                                        </div>
                                        @if($contact->created_at != $contact->updated_at)
                                            <div>Chỉnh sửa lúc: {{timestamp2string($contact->updated_at)}}</div>
                                        @endif
                                    </td>
                                    <td class="">
                                        <a class="kt-link text-danger" href="{{route('contact.detail',$contact->id)}}">Xem chi tiết</a>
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

