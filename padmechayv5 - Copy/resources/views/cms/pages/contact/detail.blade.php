@extends('cms.layout')
@push('mystyle')
    <script>
        const urlEditContact = "{{route('post.contact.edit',$contact->id)}}";
        const urlListContact = "{{route('contact.list')}}";
    </script>
@endpush
@push('myscript')
    <script src="{{ asset('assets/cms/js/contact.js') }}"></script>
@endpush
@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Chi tiết liên hệ mã ID : {{$contact->id}}
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <a href="{{ url()->previous() }}" class="btn btn-clean kt-margin-r-10">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">Quay lại</span>
                </a>
                <div class="btn-group">
                    <button type="button"
                            class="btn btn-success button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "
                            data-status="published" data-type="edit" data-event="save">
                        <i class="la la-check"></i>Cập nhật
                    </button>
                    <button type="button"
                            class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "
                            data-status="published" data-type="edit" data-event="save-out">
                        <i class="la la-check"></i>Cập nhật & Thoát
                    </button>
                </div>
            </div>
        </div>
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon-symbol"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Thông tin chi tiết
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Họ Tên</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->customer_name}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Số lượng người</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->customer_guest}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Ngày đặt bàn</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->date}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Thời gian đặt bàn</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->time}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Số điện thoại</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->customer_phone}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Email</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->customer_email}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Địa chỉ</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->customer_address ?? "Trống"}}" readonly>
                        </div>
                    </div>
                    {{-- @if($contact->title_contact != '')
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Dịch vụ</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$contact->title_contact ?? "Trống"}}" readonly>
                        </div>
                    </div>
                    @endif --}}
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Ghi chú khách hàng</label>
                        <div class="col-9">
                            <textarea class="form-control" readonly="" rows="5">{{$contact->customer_message ?? "Trống"}}</textarea>
                        </div>
                    </div>

                    {{-- <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Ghi chú Liên hệ cho Admin</label>
                        <div class="col-9">
                            <textarea id="note_admin" class="form-control"
                                      rows="5">{{$contact->note_admin}}</textarea>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>

    </div>
@endsection

