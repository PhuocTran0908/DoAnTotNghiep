@extends('cms.pages.chats.layout')

@section('content');

@push('myscript');
@endpush

@push('mystyle')
<script type="text/javascript">
    const urlEdit = '{{route("post.chats.bot.edit", $item->id)}}';
    const urlList = '{{route("chats.bot")}}';
</script>
@endpush

@php
    $title_page = 'Cập nhật điều kiện và mẫu câu';
    $class_btn = 'btn-condition';
    $url_list = route('chats.bot');
    $type_save = 'edit';
@endphp

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    @include('cms.pages.chats.temp_btn')
    <!-- end:: Subheader -->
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
                            <form class="kt-form" id="form-category" method="POST" action="{{route('post.chats.bot.edit', $item->id)}}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="category_title">Loại</label>
                                            <select class="form-control" name="type_condition" id="type_condition">
                                                <option value="keyword" @if($item->type_condition == 'keyword') selected @endif>Từ khóa nội dung</option>
                                                <option value="url" @if($item->type_condition == 'url') selected @endif>Từ khóa trong Url</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label for="category_title">Từ khóa</label>
                                            <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="Nhập từ khóa" value="{{$item->title ?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-12 url-input" style="@if($item->type_condition == 'keyword') display: none @endif">
                                        <div class="form-group">
                                            <label for="category_title">Url</label>
                                            <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="url" value="{{$item->url ?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="category_title">Mẫu câu</label>
                                            <textarea type="text" id="desc" name="desc" class="form-control" maxlength="255" placeholder="Mẫu câu" value="">{{$item->desc ?? ''}}</textarea>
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
    <!-- end:: Content -->
</div>
@endsection
