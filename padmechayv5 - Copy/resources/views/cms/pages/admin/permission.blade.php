@extends('cms.layout')
@section('content');

@push('myscript');
<script type="text/javascript" src="{{asset('assets/cms/js/admin.js')}}"></script>

<script type="templates/javascript" id="role-list">
    @if($role)
        @foreach($role as $key => $value)
            <div class="cursorPointer select-role" data-id="{{$value->name}}">{{$value->name}}</div>
        @endforeach
    @endif
</script>

<script type="templates/javascript" id="temp-addPer">
    <div class="col-md-4 js-box-addPer">
        <div class="form-group" data-name="">
            <b class="js-name-role"></b>
            <span class="select2-container--default">
                <span class="select2-selection--multiple">
                    <ul class="js-root-permission select2-selection__rendered" data-url="" data-role="">
                        
                    </ul>
                </span>
            </span>
        </div>
    </div>
</script>

<script type="text/javascript">
    var urlCreateAdmin = '{{route("post.admin.permission")}}';
</script>
@endpush

@push('mystyle')
<style type="text/css">
.select-per {
    position: relative;
}

.show-roles {
    width: 50px;
    /* height: 50px; */
    background: #000;
    position: absolute;
    left: 0;
    bottom: 0;
    top: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    border-top-left-radius: 8px;
    border-bottom-left-radius: 8px;
}

.show-roles i{
    font-size: 20px;
    color: #fff;
}

.text {
    padding: 5px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 8px;
}

.roles {
    position: absolute;
    /* background: #ccc; */
    z-index: 1;
}

.roles div {
    padding: 5px 10px;
    background: #000000d4;
    border-bottom: 1px solid #fff;
    color: #fff;
    margin-left: 5px;
}
</style>
@endpush

@php

$dashboard_per = 'dashboard';
$dashboard = 'Bảng điều khiển';

$order_per = 'order';
$order = 'Quản lý đơn hàng';

$contact_per = 'contact';
$contact = 'Khách hàng liên hệ';

$product_per = 'view product';
$product = 'Sản phẩm';

$news_per = 'view news';
$news = 'Bài viết';

$galleryImg_per = 'view libimage';
$galleryImg = 'Bộ sưu tập Ảnh';

$galleryVideo_per = 'view libvideo';
$galleryVideo = 'Bộ sưu tập Video';

$category_per = 'view category';
$category = 'Quản lý danh mục';

$landingpage_per = 'view landingpage';
$landingpage = 'Quản lý Landing page';

$contact_page_per = 'config contact';
$contact_page = 'Quản Lý Trang Liên Hệ';

$menu_per = 'view menu';
$menu = 'Quản Lý Menu';

$module_per = 'module';
$module = 'Quản lý Module';

$config_website_per = 'config website';
$config_website = 'Cấu hình website';

$user_per = 'view user';
$user = 'Quản lý User';

$livechat_per = 'livechat';
$livechat = 'Live Chat';

@endphp

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                <b>Phân quyền</b>
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('admin.list')}}" class="btn btn-clean kt-margin-r-10">
                <i class="la la-arrow-left"></i>
                <span class="kt-hidden-mobile">Quay lại</span>
            </a>
            <div class="btn-group">
                <button type="button"
                        class="btn btn-primary perbutton-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-type="edit">
                    <i class="la la-check"></i>Lưu
                </button>
                <button type="button"
                        class="btn btn-danger perbutton-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-event="save-out" data-type="edit">
                    <i class="la la-check"></i>Lưu & thoát
                </button>
            </div>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->

    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-category" method="POST" action="{{route('post.category.create')}}">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Admin
                                </h3>
                            </div>
                        </div>

                        <div class="kt-portlet__body">
                            @if($roleHasPer)
                            <div class="kt-section kt-section--first">
                                <div class="kt-portlet">
                                    <div class="kt-portlet__body">
                                        <div class="row">

                                            <!-- <div class="list-permission"> -->
                                            @foreach($roleHasPer as $key => $value)
                                            <div class="col-md-4">
                                                <div class="form-group" data-name="">
                                                <b>{{$key}}</b>
                                                <span class="select2-container--default">
                                                    <span class="select2-selection--multiple">
                                                        <ul class="root-role select2-selection__rendered" data-url="{{route('remove.admin.permission')}}" data-role="{{$key}}">@foreach($value as $keyI => $item)
                                                        <li class="select2-selection__choice per-item" title="" data-select2-id=""><span class="select2-selection__choice__remove js-remove-per" data-id="{{$keyI}}" role="presentation">×</span>{{$item}}</li> 
                                                        @endforeach
                                                    </ul>
                                                    </span>
                                                </span>
                                                </div>
                                            </div>
                                            @endforeach
                                            <!-- </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="kt-section kt-section--first">
                                    <?php //dd($arrSidebar) ?>

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$dashboard}}" data-name="{{
                                            $dashboard_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{
                                            $dashboard}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$contact}}" data-name="{{$contact_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$contact}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>

                                        <h3>Quản lý nội dung</h3>
                                        <br>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$news}}" data-name="{{$news_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$news}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>

                                        <h3>Quản lý Module</h3>
                                        <br>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$module}}" data-name="{{$module_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$module}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h3>Quản lý website</h3>
                                        <br>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$category}}" data-name="{{$category_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$category}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$landingpage}}" data-name="{{$landingpage_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$landingpage}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$contact_page}}" data-name="{{$contact_page_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$contact_page}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$menu}}" data-name="{{$menu_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$menu}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$config_website}}" data-name="{{$config_website_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$config_website}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                        <div class="form-group parent" data-name="">
                                            <div class="select-per" data-title="{{$user}}" data-name="{{$user_per}}">
                                                <div class="show-roles"><i class="fa fa-cog" aria-hidden="true"></i></div>
                                                <div class="text">{{$user}}</div>
                                                <div class="roles" style="display: none;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row hidden js-addPer">
                                    
                                </div>
                            </div>
                            <!--end::Portlet-->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <!-- end:: Content -->
</div>
@endsection
