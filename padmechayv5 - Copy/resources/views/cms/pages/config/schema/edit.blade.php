@extends('cms.layout')
@section('content')

@push('myscript');
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.32.0/codemirror.min.js"></script>-->
    <script src="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.js')}}" type="text/javascript"></script>
    <script type="text/javascript" src="{{asset('assets/cms/js/schema.js')}}"></script>
@endpush

@push('mystyle')
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.32.0/codemirror.min.css" />-->
    <link href="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker.css')}}" rel="stylesheet" type="text/css"/>
    <script type="text/javascript">
        const urlEdit = '{{route("post.config.schema.update", $item->id)}}';
        const urlList = '{{route("config.schema")}}';
    </script>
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
    
    $class_template_schema = 'template-article';
    $val_name_call = $type = $data = $metadata = null;
    $id_item = null;
    
    $name_call = 'Schema Name';
    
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
    
    //FAQ
    
    $arr_faq = null;
    
    //BREADRUM
    
    $arr_breadrum = null;
    $val_at_page = null;
    
    //WEBSITE SITELINK
    
    $val_website_name = $val_url_search = null;
    
    //VIDEO
    
    $val_ipname = null;
    $arr_thumbnail = null;
    $val_minutes = $val_second = $val_content_url = $val_embed_url = null;
    
    if(isset($item))
    {
        $val_name_call = $item->name;
        $type = $item->type;
        $id_item = $item->id_item;
        
        if($type != null)
        {
            $class_template_schema = 'template-'. $type;
        }
    
        $data = json_decode($item->data, false);
        $metadata = json_decode($item->metadata, false);
        
        //ARTICLE
        
        $val_article_type = $metadata->article_type ?? '';
        $val_url = $metadata->url ?? '';
        $val_headline = $metadata->headline ?? '';
        $val_description = $metadata->description ?? '';
        $val_image_url = $metadata->image_url ?? '';
        $val_image_width = $metadata->image_width ?? '';
        $val_image_height = $metadata->image_height ?? '';
        $val_author_type = $metadata->author_type ?? '';
        $val_author_name = $metadata->author_name ?? '';
        $val_publisher_name = $metadata->publisher_name ?? '';
        $val_publisher_logo_url = $metadata->publisher_logo_url ?? '';
        $val_publisher_logo_width = $metadata->publisher_logo_width ?? '';
        $val_publisher_logo_height = $metadata->publisher_logo_height ?? '';
        $val_date_published = $metadata->date_published ?? '';
        $val_date_modified = $metadata->date_modified ?? '';
        
        //BUSSINESS
        
        $val_name = $metadata->url ?? '';
        $val_image_url = $metadata->image_url ?? '';
        $val_id = $metadata->id ?? '';
        $val_url = $metadata->url ?? '';
        $val_phone = $metadata->phone ?? '';
        $val_price_range = $metadata->price_range ?? '';
        $val_street = $metadata->street ?? '';
        $val_city = $metadata->city ?? '';
        $val_zip_code = $metadata->zip_code ?? '';
        $val_country_code = $metadata->country_code ?? '';
        $val_region_code = $metadata->region_code ?? '';
        
        //PRODUCT
        $val_brand = $metadata->brand ?? '';
        $val_sku = $metadata->sku ?? '';
        $val_gtin8 = $metadata->gtin8 ?? '';
        $val_gtin13 = $metadata->gtin13 ?? '';
        $val_gtin14 = $metadata->gtin14 ?? '';
        $val_mpn = $metadata->mpn ?? '';
        $val_rating_value = $metadata->rating_value ?? '';
        $val_rating_number = $metadata->rating_number ?? '';
        $val_allowed_highest = $metadata->allowed_highest ?? '';
        $val_offer_type = $metadata->offer_type ?? '';
        $val_allowed_lowest = $metadata->allowed_lowest ?? '';
        $val_currency_code = $metadata->currency_code ?? '';
        $val_price = $metadata->price ?? '';
        $val_date_published = $metadata->date_published ?? '';
        $val_condition = $metadata->condition ?? '';
        $val_availability = $metadata->availability ?? '';
        
        $val_low_price = $metadata->low_price ?? '';
        $val_high_price = $metadata->high_price ?? '';
        $val_offer_count = $metadata->offer_count ?? '';
        
        if(!empty($metadata->reviews))
        {
            $arr_reviews = json_decode($metadata->reviews, false);
        }
        
        if(!empty($metadata->social_profiles))
        {
            $arr_social_profiles = json_decode($metadata->social_profiles, false);
        }
        
        if(!empty($metadata->opening_hours))
        {
            $arr_opening_hours = json_decode($metadata->opening_hours, false);
        }
        
        if(!empty($metadata->open_24_7))
        {
            $open_24_7 = true;
        }
        
        //FAQ
        
        if(!empty($metadata->faq))
        {
            $arr_faq = json_decode($metadata->faq, false);
        }
        
        //BREADRUM
        
        $val_at_page = $item->show_at_page ?? '';
        
        if(!empty($metadata->breadrum))
        {
            $arr_breadrum = json_decode($metadata->breadrum, false);
        }
        
        //VIDEO
        
        $val_ipname = $metadata->name ?? '';
        $val_minutes = $metadata->minutes ?? '';
        $val_second = $metadata->second ?? '';
        $val_content_url = $metadata->content_url ?? '';
        $val_embed_url = $metadata->embed_url ?? '';
        
        if(!empty($metadata->thumbnail))
        {
            $arr_thumbnail = json_decode($metadata->thumbnail, false);
        }
        
        //WEBSITE SITELINK
        
        $val_website_name = $metadata->website_name ?? '';
        $val_url_search = $metadata->url_search ?? '';
    }
@endphp

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Chỉnh sửa thông tin Schema: <b>{{$item->name}}</b>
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
        <form class="kt-form" id="form-category" method="POST" action="{{route('post.config.schema.update', $item->id)}}">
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
                                    <div class="col-lg-7 template-schema {{$class_template_schema}}"></div>
                                    <div class="col-lg-5">
                                        <div class="row" style="display: none;">
                                            <div class="col-lg-12">
                                                <div class="copy_script btn-schema" data-hintname="smg-copy" >Copy</div>
                                            </div>
                                        </div>
                                        <textarea id="schema" class="schema" style="display: none;">{{$data}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="error_msg"></div>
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
