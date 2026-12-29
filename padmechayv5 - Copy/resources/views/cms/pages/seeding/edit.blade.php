@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/seeding.js') }}"></script>
@endpush
@php
    $content = json_decode($seeding->seeding_content,false);
@endphp
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <script>
        const urlEditSeeding = "{{route('post.seeding.edit',$seeding->seeding_id)}}";
        const urlListSeeding = "{{route('seeding.list')}}";
        const isEditPage = true;
        var counterItem = {{count($content)}};
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Chỉnh sửa Seeding : {{$seeding->seeding_title}}
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="#" class="btn btn-clean kt-margin-r-10">
                <i class="la la-arrow-left"></i>
                <span class="kt-hidden-mobile">Quay lại</span>
            </a>
            <div class="btn-group">
                <button type="button"
                        class="btn btn-secondary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="draft" data-type="edit">
                    <i class="la la-cloud"></i>Lưu nháp
                </button>
                <button type="button"
                        class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-type="edit">
                    <i class="la la-check"></i>Lưu
                </button>
                <button type="button"
                        class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-event="save-out" data-type="edit">
                    <i class="la la-check"></i>Lưu & thoát
                </button>
            </div>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->

    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-post" method="POST" action="{{route('post.seeding.edit',$seeding->seeding_id)}}">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="kt-section">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="seeding_title">Tiêu đề</label>
                                                <input type="text" id="seeding_title" name="seeding_title"
                                                       class="form-control"
                                                       placeholder="Tiêu đề" value="{{$seeding->seeding_title}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                                <div class="row list-image">
                                    @if(!empty($content) && count($content) > 0)
                                        @foreach($content as $key => $item)
                                            <div class="col-md-4 mt-1 item-image-block" datd-id="{{$key+1}}">
                                                <div class="border p-2">
                                                    <div class="close remove-item-list-image" data-id="{{$key+1}}">
                                                        <i class="fas fa-times"></i>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tên</label>
                                                        <input type="text" id="name-{{$key+1}}" rows="4"
                                                               name="name" class="form-control"
                                                               placeholder="Tên" value="{{$item->name}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <div id="image-{{$key+1}}-preview"
                                                             class="text-center preview-image">
                                                            @if(!empty($item->image))
                                                                <img src="{{$item->image}}" alt="{{$item->alt ?? ''}}">
                                                            @endif
                                                        </div>
                                                        <div class="input-group">
                                                           <span class="input-group-btn">
                                                              <a data-input="image-{{$key+1}}"
                                                                 data-preview="image-{{$key+1}}-preview"
                                                                 class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                              </a>
                                                           </span>
                                                            <input id="image-{{$key+1}}" class="form-control"
                                                                   type="text"
                                                                   name="image"
                                                                   placeholder="Hình ảnh đại diện" value="{{$item->image}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tiêu đề ảnh đại diện</label>

                                                        <input type="text" id="title-image-{{$key+1}}" rows="4"
                                                               name="title-image" class="form-control"
                                                               placeholder="Tiêu đề ảnh đại diện" value="{{$item->titleImage}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Alt ảnh đại diện</label>

                                                        <input type="text" id="image-alt-{{$key+1}}" rows="4"
                                                               name="image-alt" class="form-control"
                                                               placeholder="Alt ảnh đại diện" value="{{$item->altImage}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Họ tên khách hàng</label>

                                                        <input type="text" id="fullname-{{$key+1}}" rows="4"
                                                               name="fullname" class="form-control"
                                                               placeholder="Họ tên khách hàng" value="{{$item->fullName}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Thông tin khách hàng</label>
                                                        <input type="text" id="info-{{$key+1}}"
                                                               name="info" class="form-control"
                                                               placeholder="Thông tin khách hàng" value="{{$item->info}}">
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Nội dung mua hàng</label>

                                                        <input type="text" id="content-{{$key+1}}"
                                                               name="content" class="form-control"
                                                               placeholder="nội dung" value="{{$item->content}}">
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Thời gian mua</label>
                                                        <input type="text" id="time-buy-{{$key+1}}"
                                                               name="time-buy" class="form-control"
                                                               placeholder="Thời gian" value="{{$item->timeBuy}}">
                                                    </div>

                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="col-md-4 mt-1 item-image-block" datd-id="1">
                                            <div class="border p-2">
                                                <div class="close remove-item-list-image" data-id="1">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tên</label>
                                                    <input type="text" id="name-1" rows="4"
                                                           name="name" class="form-control"
                                                           placeholder="Tên">
                                                </div>
                                                <div class="form-group">
                                                    <div class="text-center preview-image"></div>
                                                    <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a
                                                            class="btn lfm-upload-image btn-primary">
                                                                <i class="flaticon-upload"></i>
                                                        </a>
                                                    </span>
                                                        <input id="image-1" class="form-control" type="text"
                                                               name="image"
                                                               placeholder="Hình ảnh đại diện">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tiêu đề ảnh đại diện</label>

                                                    <input type="text" id="title-image-1" rows="4"
                                                           name="title-image" class="form-control"
                                                           placeholder="Tiêu đề ảnh đại diện">
                                                </div>
                                                <div class="form-group">
                                                    <label>Alt ảnh đại diện</label>

                                                    <input type="text" id="image-alt-1" rows="4"
                                                           name="image-alt" class="form-control"
                                                           placeholder="Alt ảnh đại diện">
                                                </div>
                                                <div class="form-group">
                                                    <label>Họ tên khách hàng</label>

                                                    <input type="text" id="fullname-1" rows="4"
                                                           name="fullname" class="form-control"
                                                           placeholder="Họ tên khách hàng">
                                                </div>
                                                <div class="form-group">
                                                    <label>Thông tin khách hàng</label>

                                                    <input type="text" id="info-1" rows="4"
                                                           name="info" class="form-control"
                                                           placeholder="Thông tin khách hàng">
                                                </div>

                                                <div class="form-group">
                                                    <label>Nội dung mua hàng</label>

                                                    <input type="text" id="content-1" rows="4"
                                                           name="content" class="form-control"
                                                           placeholder="nội dung">
                                                </div>

                                                <div class="form-group">
                                                    <label>Thời gian mua</label>
                                                    <input type="text" id="time-buy-1"
                                                           name="time-buy" class="form-control"
                                                           placeholder="Thời gian">
                                                </div>

                                            </div>
                                        </div>
                                    @endif

                                    <div class="col-md-4 mt-1" style="display: grid">
                                        <button type="button"
                                                class="btn btn-secondary add-block-seeding btn-square btn-font-lg">Thêm
                                            seeding
                                        </button>
                                    </div>
                                </div>

                                <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>

                            </div>
                        </div>
                    </div>
                    <!--end::Portlet-->
                </div>
            </div>
        </form>

    </div>
    <!-- end:: Content -->
</div>
@endsection
