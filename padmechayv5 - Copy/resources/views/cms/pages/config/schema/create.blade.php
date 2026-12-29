@extends('cms.layout')
@section('content')
@push('myscript')
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.32.0/codemirror.min.js"></script>-->
    
    <script src="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.js')}}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/schema.js') }}"></script>
@endpush
@push('mystyle')
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.32.0/codemirror.min.css" />-->
    <script>
        const urlCreate = "{{route('post.config.schema.create')}}";
        const urlList = "{{route('config.schema')}}";
    </script>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker.css')}}" rel="stylesheet" type="text/css"/>
@endpush
                        
@php
    $article_type = 'Article Type';
    
    $url = 'Url';
    $headline = 'Article Headline';
    $description = 'Description';
    
    $image_url = 'Image URL';
    $image_width = 'Image Width';
    $image_height = 'Image Height';
    
    $author = 'Author Type';
    $author_name = 'Author Name';
    $pushlish_name = 'Publisher Name';
    $pushlish_logo_url = 'Publisher Logo URL';
    $pushlish_logo_width = 'Publisher Logo Width';
    $pushlish_logo_height = 'Publisher Logo Height';
    
    $date_pushlish = 'Date Published';
    $date_modified = 'Date Modified';
    
    //Bussiness
    $name = 'Name';
    $id = 'Id (URL)';
    $phone = 'Phone';
    $price_range = 'Price Range';
    $street = 'Street';
    $city = 'City';
    $zip_code = 'Zip Code';
    $country_code = 'Country Code';
    $region_code = 'Region Code';
    
    //Product
    $brand = 'Brand';
    $properties = 'ID Properties';
    $sku = 'sku';
    $gtin8 = 'gtin8';
    $gtin13 = 'gtin13';
    $gtin14 = 'gtin14';
    $mpn = 'mpn';
    $rating_value = 'Aggregate rating value';
    $rating_number = 'Number of ratings';
    $allowed_highest = 'Highest value allowed';
    $allowed_lowest = 'Lowest value allowed';
    $offer_type = 'Offer Type';
    
    $currency_code = 'Currency Code';
    $price = 'Price';
    $price_valid_until = 'Price Valid Until';
    $condition = 'Condition';
    $availability = 'Availability';
    
    $body = 'Body';
    $rating = 'Rating';
    $author = 'Author';
    $publisher = 'Publisher';
    $date = 'Date';
    
    $data = $metadata = $type = null;
    $name_call = 'Schema Name';
    $val_name_call = null;
    
    //ARTICLE
    
    $val_article_type = $val_url = $val_headline = $val_description = $val_image_url = $val_image_width = $val_image_height = null;
    $val_author_type = $val_author_name = $val_publisher_name = null;
    $val_publisher_logo_url = $val_publisher_logo_width = $val_publisher_logo_height = null;
    $val_date_published = $val_date_modified = $val_publisher_logo_width = null;
    
    //BUSSINESS
    
    $val_name = $val_image_url = $val_id = $val_url = $val_phone = $val_price_range = null;
    $val_street = $val_city = $val_zip_code = $val_country_code = $val_region_code = null;
    
    //PRODUCT
    
    $val_brand = $val_sku = $val_gtin8 = $val_gtin13 = $val_gtin14 = $val_mpn = null;
    $val_rating_value = $val_rating_number = $val_offer_type = $val_allowed_highest = $val_allowed_lowest = $val_currency_code = null;
    $val_price = $val_condition = $val_availability = $val_low_price = $val_high_price = $val_offer_count = null;
    $arr_reviews = null;
    $arr_social_profiles = null;
    $dayOfWeek_data = [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ];
    $arr_opening_hours = null;
    
    $open_24_7 = false;
    
    //BREADRUM
    
    $val_at_page = null;
    $id_item = null;
    
    //FAQ
    
    $arr_faq = null;
    
    //WEBSITE SITELINK
    
    $val_website_name = $val_url_search = null;
    
    //VIDEO
    
    $val_ipname = null;
    $arr_thumbnail = null;
    $val_minutes = $val_second = $val_content_url = $val_embed_url = null;
    
@endphp
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Tạo Schema
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('config.schema')}}" class="btn btn-clean kt-margin-r-10">
                <i class="la la-arrow-left"></i>
                <span class="kt-hidden-mobile">Quay lại</span>
            </a>
            <div class="btn-group">
                <button type="button"
                        class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published">
                    <i class="la la-check"></i>Lưu
                </button>
                <button type="button"
                        class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-event="save-out">
                    <i class="la la-check"></i>Lưu & thoát
                </button>
            </div>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->
    
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-category" method="POST" action="{{route('post.config.schema.create')}}">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Schema
                                </h3>
                            </div>
                        </div>
                        
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <select class="form-control" id="select_ovast" name="select_ovast">
                                                    <option value="article" @if(!empty($type) && $type == 'article') selected @endif>Article</option>
                    								<option value="product" @if(!empty($type) && $type == 'product') selected @endif>Product</option>
                    								<option value="localbusiness" @if(!empty($type) && $type == 'localbusiness') selected @endif>Local Business</option>
                    								<option value="faq" @if(!empty($type) && $type == 'faq') selected @endif>FAQ</option>
                    								<option value="video" @if(!empty($type) && $type == 'video') selected @endif>Video</option>
                    								<option value="website_sitelinks" @if(!empty($type) && $type == 'website_sitelinks') selected @endif>Website - Sitelinks Searchbox</option>
                    								<option value="breadrum" @if(!empty($type) && $type == 'breadrum') selected @endif>Breadrum</option>
                								</select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row box-schema" id="box_schema">
                                    <div class="col-lg-7 template-schema template-article"></div>
                                    <div class="col-lg-5">
                                        <div class="row" style="display: none;">
                                            <div class="col-lg-12">
                                                <div class="copy_script btn-schema" data-hintname="smg-copy" >Copy</div>
                                            </div>
                                        </div>
                                        <textarea id="schema" class="schema" style="display: none;">
                                        </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="error_msg"></div>
                        <!--end::Portlet-->
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>

<!--Temp SCHEMA-->
@include('cms.pages.config.schema.template')

@endsection
