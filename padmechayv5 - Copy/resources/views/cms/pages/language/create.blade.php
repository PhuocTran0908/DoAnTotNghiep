@extends('cms.layout')
@section('content');
@push('myscript')
        <script src="{{ asset('assets/cms/js/language.js') }}"></script>
@endpush
@push('mystyle')
    <script>
        const urlCreate = "{{route('post.language.create')}}";
        const urlList = "{{route('language.list')}}";
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor post-page">
    <!-- begin:: Subheader -->
    @php
    $title = 'Ngôn ngữ';
    $url_exit = route('language.list');
    $save_draft = false;
    @endphp
    @include('cms.temp-btn')
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="row">
            <div class="col-lg-12">
                <!--begin::Portlet-->
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Cài đặt ngôn ngữ
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <form class="kt-form" id="list_item">
                                @csrf
                                <div class="row row-root">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_title">Ngôn ngữ</label>
                                            <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="Nhập ngôn ngữ" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="image" data-preview="image-preview" class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                <input id="image" class="form-control" type="text" name="image" placeholder="Ảnh đại diện" value="{{$item->image ?? ''}}" style="display: none;">
                                                <div id="image-preview" class="text-center preview-image" style="width: 5rem; padding-top: 0">
                                                    @if(!empty($item->image))
                                                        <img src="{{$item->image ?? ''}}" alt="avatar">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--end::Portlet-->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
