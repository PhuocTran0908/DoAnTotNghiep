@extends('cms.pages.chats.layout')
@section('content');
@push('myscript')
        
@endpush
@push('mystyle')
    <script>
    const urlCreate = '{{route("post.chats.bot.create")}}';
    const urlList = '{{route("chats.bot")}}';
    </script>
@endpush

@php
    $title_page = 'Tạo mới điều kiện và mẫu câu';
    $class_btn = 'btn-condition';
    $url_list = route('chats.bot');
@endphp

@include('cms.pages.chats.temp_btn')

<!-- begin:: Content -->
<div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first">
                        <form class="kt-form" id="form-category" method="POST" action="{{route('post.chats.bot.create')}}">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="category_title">Loại</label>
                                        <select class="form-control" name="type_condition" id="type_condition">
                                                <option value="keyword">Từ khóa nội dung</option>
                                                <option value="url">Từ khóa trong Url</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <label for="category_title">Từ khóa</label>
                                        <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="Nhập từ khóa" value="">
                                    </div>
                                </div>
                                <div class="col-md-10 url-input" style="display: none">
                                    <div class="form-group">
                                        <label for="category_title">Url</label>
                                        <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="url" value="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="category_title">Mẫu câu</label>
                                        <textarea type="text" id="desc" name="desc" class="form-control" maxlength="255" placeholder="Mẫu câu" value=""></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12" style="display: none">
                                    <div class="form-group">
                                        <label for="category_title"><br/></label>
                                        <div class="btn-add-sidedishes" data-input="">
                                          <label class="btn btn-primary">Thêm</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form id="list_item">
                            <div class="row row-root">
                                    
                            </div>
                        </form>
                    </div>
                </div>
                <!--end::Portlet-->
            </div>
        </div>
    </div>
</div>
<!-- end:: Content -->

@endsection