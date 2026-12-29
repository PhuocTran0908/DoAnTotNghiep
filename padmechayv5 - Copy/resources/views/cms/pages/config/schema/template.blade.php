@push('myscript')
@endpush
@push('mystyle')
    <link href="{{asset('assets/cms/codemirror/codemirror.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{ asset('assets/cms/codemirror/codemirror.js') }}"></script>
    
    <style>
        .CodeMirror.cm-s-default {
            height: 700px;
        }
        .cm-s-default .cm-string {
            color: #a11;
        }
        
        #dayOfWeek {
            margin-right: 5px;
        }
        
        .item-open label {
            display: flex;
            align-items: center;
        }
    </style>
@endpush

@php
    $article_type = 'Article Type';
    $post = 'Articles List';
    $product = 'Products List';
    
    $name_call = '';
    $val_name_call = '';
    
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
    
    $offer = 'Offer';
    $currency_code = 'Currency Code';
    $price = 'Price';
    $price_valid_until = 'Price Valid Until';
    $condition = 'Condition';
    $availability = 'Availability';
    
    $aggregate_offer = 'Aggregate Offer';
    $currency_code = 'Currency Code';
    $low_price = 'Low Price';
    $high_price = 'High Price';
    $offer_count = 'Number Of Offers';
    
    $body = 'Body';
    $rating = 'Rating';
    $author = 'Author';
    $publisher = 'Publisher';
    $date = 'Date';
    
    //FAQ
    
    $question = 'question';
    $answer = 'answer';
    $show_all = 'All Article Page';
    $show_page = 'Select Article Page';
    
    //BREADRUM
    
    $type_breadrum = 'Type Breadrum';
    $show_at_page = 'Show at page';
    
    //Website Sitelink
    
    $txt_web = 'Website Name';
    $txt_urlSearch = 'Search URL';
    
    //Video
    
    $video = 'Videos List';
    $thumbnail_video = 'Thumbnail Url';
    $minutes = 'Minutes';
    $second = 'Seconds';
    $content_url = 'Content URL';
    $embed_url = 'Embed URL';
    
@endphp

<!--Temp SCHEMA ARTICLE-->
<template id="temp-schema-article">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group ">
        <label>{{$post}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item" name="id_item">
                <option>-- Selected --</option>
                @foreach($posts as $key => $value)
				<option value="{{$value->post_id}}" data-href="{{post_link($value->post_id, $value->post_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->post_id == $id_item) selected @endif>{{$value->post_title}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="form-group ">
        <label>{{$article_type}}</label>
        <div class="input-group">
            <select class="form-control" id="article_type" name="article_type">
                <option value="Article">Article</option>
				<option value="NewsArticle" @if(!empty($val_article_type) && $val_article_type == 'NewsArticle') selected @endif>News Article</option>
				<option value="BlogPosting" @if(!empty($val_article_type) && $val_article_type == 'BlogPosting') selected @endif>Blog Posting</option>
			</select>
        </div>
    </div>
    <div class="form-group">
        <label for="category_title">{{$url}}</label>
        <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="{{$url}}" value="{{$val_url}}">
    </div>
    <div class="form-group">
        <label for="category_title">{{$headline}}</label>
        <input type="text" id="headline" name="headline" class="form-control" maxlength="255" placeholder="{{$headline}}" value="{{$val_headline}}">
    </div>
    <div class="form-group ">
        <label>{{$description}}</label>
        <div class="input-group">
            <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$image_url}}</label>
        <div class="input-group">
            <input type="text" id="image_url" name="image_url" class="form-control" maxlength="255" placeholder="{{$image_url}}" value="{{$val_image_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$image_width}}</label>
        <div class="input-group">
            <input type="text" id="image_width" name="image_width" class="form-control" maxlength="255" placeholder="{{$image_width}}" value="{{$val_image_width}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$image_height}}</label>
        <div class="input-group">
            <input type="text" id="image_height" name="image_height" class="form-control" maxlength="255" placeholder="{{$image_height}}" value="{{$val_image_height}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$author}}</label>
        <div class="input-group">
            <select class="form-control" id="author" name="author">
                <option value="Person">Person</option>
				<option value="Organization" @if(!empty($val_author_type) && $val_author_type == 'Organization') selected @endif>Organization</option>
			</select>
        </div>
    </div>
    <div class="form-group ">
        <label>{{$author_name}}</label>
        <div class="input-group">
            <input type="text" id="author_name" name="author_name" class="form-control" maxlength="255" placeholder="{{$author_name}}" value="{{$val_author_name}}">
        </div>
    </div>
    
    <div class="form-group ">
        <label>{{$pushlish_name}}</label>
        <div class="input-group">
            <input type="text" id="publisher_name" name="publisher_name" class="form-control" maxlength="255" placeholder="{{$pushlish_name}}" value="{{$val_publisher_name}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_url}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_url" name="publisher_logo_url" class="form-control" maxlength="255" placeholder="{{$pushlish_logo_url}}" value="{{$val_publisher_logo_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_width}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_width" name="publisher_logo_width" class="form-control" maxlength="255" placeholder="<=600px" value="{{$val_publisher_logo_width}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_height}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_height" name="publisher_logo_height" class="form-control" maxlength="255" placeholder="<=60px" value="{{$val_publisher_logo_height}}">
        </div>
    </div>
    
    <div class="form-group ">
        <label>{{$date_pushlish}}</label>
        <div class="input-group">
            <input type="text" id="date_published" name="date_published" class="form-control datepicker" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_published}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$date_modified}}</label>
        <div class="input-group">
            <input type="datetime-picker" id="date_modified" name="date_modified" class="form-control datepicker" data-date-format="d-m-Y" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_modified}}">
        </div>
    </div>
</template>

<!--Temp SCHEMA BUSSIMESS-->
<template id="temp-schema-localbusiness">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group">
        <label for="category_title">{{$name}}</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="{{$name}}" value="{{$val_name}}">
    </div>
    <div class="form-group ">
        <label>{{$image_url}}</label>
        <div class="input-group">
            <input type="text" id="image_url" name="image_url" class="form-control" maxlength="255" placeholder="{{$image_url}}" value="{{$val_image_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$id}}</label>
        <div class="input-group">
            <input type="text" id="id" name="id" class="form-control" maxlength="255" placeholder="{{$id}}" value="{{$val_id}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$url}}</label>
        <div class="input-group">
            <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="{{$url}}" value="{{$val_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$phone}}</label>
        <div class="input-group">
            <input type="text" id="phone" name="phone" class="form-control" maxlength="255" placeholder="{{$phone}}" value="{{$val_phone}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$price_range}}</label>
        <div class="input-group">
            <input type="text" id="price_range" name="price_range" class="form-control" maxlength="255" placeholder="{{$price_range}}" value="{{$val_price_range}}">
        </div>
    </div>
    
    <div class="form-group ">
        <label>{{$street}}</label>
        <div class="input-group">
            <input type="text" id="street" name="street" class="form-control" maxlength="255" placeholder="{{$street}}" value="{{$val_street}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$city}}</label>
        <div class="input-group">
            <input type="text" id="city" name="city" class="form-control" maxlength="255" placeholder="{{$city}}" value="{{$val_city}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$zip_code}}</label>
        <div class="input-group">
            <input type="text" id="zip_code" name="zip_code" class="form-control" maxlength="255" placeholder="" value="{{$val_zip_code}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$country_code}}</label>
        <div class="input-group">
            <input type="text" id="country_code" name="country_code" class="form-control" maxlength="255" placeholder="" value="{{$val_country_code}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$region_code}}</label>
        <div class="input-group">
            <input type="text" id="region_code" name="region_code" class="form-control" maxlength="255" placeholder="" value="{{$val_region_code}}">
        </div>
    </div>
    <hr/>
    <div class="row box-add-latLng">
        <input class="form-control" type="hidden" name="social_profiles" id="social_profiles" class="" placeholder="" value="">
        <div class="col-md-12">
            <div class="form-group ">
                <label>Social Profiles</label>
                <div class="btn-schema js-add-latLng" data-hintname="smg-copy" >+ Add Profile</div>
            </div>
        </div>
        @if(!empty($arr_social_profiles))
            @foreach($arr_social_profiles as $key => $item)
            <div class="col-md-12 js-root item-latLng mt-3">
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group m-0">
                            <input class="form-control" type="text" name="" class="" placeholder="" value="{{$item}}">
                        </div>
                    </div>
                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
    <hr/>
    <div class="form-group">
        <label><input type="checkbox" value="" id="open_24_7" class="open_24_7" @if($open_24_7 === 'true') checked @endif> Open 24/7</label>
    </div>
    <div class="row box-add-open">
        <input class="form-control" type="hidden" name="opening_hours" id="opening_hours" class="" placeholder="" value="">
        <div class="col-md-12">
            <div class="form-group ">
                <div class="btn-schema js-add-open" data-hintname="smg-copy" >+ Add Opening Hours</div>
            </div>
        </div>
        @if(!empty($arr_opening_hours))
            @foreach($arr_opening_hours as $key => $item)
            @php
                $dayOfWeek = $item->dayOfWeek;
            @endphp
            <div class="col-md-12 js-root item-open mt-3">
                <div class="row mb-2">
                    <div class="col-md-5">
                        <div class="form-group m-0 mt-2">
                            <input class="form-control" type="text" name="opens" id="opens" class="" placeholder="Opens At" value="{{$item->opens}}">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group m-0 mt-2">
                            <input class="form-control" type="text" name="closes" id="closes" class="" placeholder="Closes At" value="{{$item->closes}}">
                        </div>
                    </div>
                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
                <div class="row">
                    @foreach($dayOfWeek_data as $keyD => $itemD)
                        @php
                        
                        $txt_checked = '';
                        
                        if(in_array($itemD, $dayOfWeek))
                        {
                            $txt_checked = 'checked';
                        }
                        $txt_day = '';
                        switch($itemD){
                            case 'Monday':
                                $txt_day = 'Thứ 2';
                                break;
                            case 'Tuesday': $txt_day = 'Thứ 3'; break;
                            case 'Wednesday': $txt_day = 'Thứ 4'; break;
                            case 'Thursday': $txt_day = 'Thứ 5'; break;
                            case 'Friday': $txt_day = 'Thứ 6'; break;
                            case 'Saturday': $txt_day = 'Thứ 7'; break;
                            case 'Sunday': $txt_day = 'Chủ nhật'; break;
                        }
                        @endphp
                        <div class="form-group col-md-3 mb-0 mt-2">
                            <label><input type="checkbox" value="{{$itemD}}" name="dayOfWeek" id="dayOfWeek" class="dayOfWeek" {{$txt_checked}}>{{$txt_day}}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        @endif
    </div>
</template>

<template id="temp-add-js">
    <div class="col-md-12 js-root item-latLng mt-3">
        <div class="row">
            <div class="col-md-10">
                <div class="form-group m-0">
                    <input class="form-control" type="text" name="" class="" placeholder="">
                </div>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
        </div>
    </div>
</template>

<template id="temp-add-open-js">
    <div class="col-md-12 js-root item-open mt-3">
        <div class="row">
            <div class="col-md-5">
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="opens" id="opens" class="" placeholder="Opens At">
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="closes" id="closes" class="" placeholder="Closes At">
                </div>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
        </div>
        <div class="row">
            @foreach($dayOfWeek_data as $keyD => $itemD)
                @php
                
                $txt_day = '';
                switch($itemD){
                    case 'Monday':
                        $txt_day = 'Thứ 2';
                        break;
                    case 'Tuesday': $txt_day = 'Thứ 3'; break;
                    case 'Wednesday': $txt_day = 'Thứ 4'; break;
                    case 'Thursday': $txt_day = 'Thứ 5'; break;
                    case 'Friday': $txt_day = 'Thứ 6'; break;
                    case 'Saturday': $txt_day = 'Thứ 7'; break;
                    case 'Sunday': $txt_day = 'Chủ nhật'; break;
                }
                @endphp
                <div class="form-group col-md-3 mb-0 mt-2">
                    <label><input type="checkbox" value="{{$itemD}}" name="dayOfWeek" id="dayOfWeek" class="dayOfWeek">{{$txt_day}}</label>
                </div>
            @endforeach
        </div>
    </div>
</template>

<!--Temp SCHEMA PRODUCT-->

<template id="temp-schema-product">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group ">
        <label>{{$product}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item" name="id_item">
                <option>-- Selected --</option>
                @foreach($products as $key => $value)
				<option value="{{$value->product_id}}" data-href="{{product_link($value->product_id, $value->product_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->product_id == $id_item) selected @endif>{{$value->product_name}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="form-group">
        <label for="category_title">{{$name}}</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="{{$name}}" value="{{$val_name}}">
    </div>
    <div class="form-group ">
        <label>{{$image_url}}</label>
        <div class="input-group">
            <input type="text" id="image_url" name="image_url" class="form-control" maxlength="255" placeholder="{{$image_url}}" value="{{$val_image_url}}">
        </div>
    </div>
    <div class="form-group">
        <label for="category_title">{{$brand}}</label>
        <input type="text" id="brand" name="brand" class="form-control" maxlength="255" placeholder="{{$brand}}" value="{{$val_brand}}">
    </div>
    <div class="form-group ">
        <label>{{$description}}</label>
        <div class="input-group">
            <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <label>{{$properties}}</label>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-0 mt-2">
                <label>{{$sku}}</label>
                <input class="form-control" type="text" name="sku" id="sku" class="" placeholder="" value="{{$val_sku}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$gtin8}}</label>
                <input class="form-control" type="text" name="gtin8" id="gtin8" class="" placeholder="" value="{{$val_gtin8}}">
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$gtin13}}</label>
                <input class="form-control" type="text" name="gtin13" id="gtin13" class="" placeholder="" value="{{$val_gtin13}}">
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$gtin14}}</label>
                <input class="form-control" type="text" name="gtin14" id="gtin14" class="" placeholder="" value="{{$val_gtin14}}">
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$mpn}}</label>
                <input class="form-control" type="text" name="mpn" id="mpn" class="" placeholder="" value="{{$val_mpn}}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group m-0 mt-2">
                <label>{{$rating_value}}</label>
                <input class="form-control" type="number" name="rating_value" id="rating_value" class="" min="1" max="5" placeholder="<=5" value="{{$val_rating_value ?? 5}}">
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$rating_number}}</label>
                <input class="form-control" type="number" name="rating_number" id="rating_number" class="" min="1" max="5" placeholder="<=5" value="{{$val_rating_number ?? 5}}">
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$allowed_highest}}</label>
                <input class="form-control" type="number" name="allowed_highest" id="allowed_highest" class="" min="1" max="5" placeholder="<= {{$rating_value}}" value="{{$val_allowed_highest ?? 5}}">
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$allowed_lowest}}</label>
                <input class="form-control" type="number" name="allowed_lowest" id="allowed_lowest" class="" min="0" max="5" placeholder="<= {{$rating_value}}" value="{{$val_allowed_lowest ?? 5}}">
            </div>
        </div>
    </div>
    <div class="form-group mt-2 mb-0">
        <hr/>
        <label>{{$offer_type}}</label>
        <div class="input-group">
            <select class="form-control" id="offer_type" name="offer_type">
				<option value="Offer" @if(empty($val_offer_type) || $val_offer_type == 'Offer') selected @endif>Offer</option>
				<option value="AggregateOffer" @if(!empty($val_offer_type) && $val_offer_type == 'AggregateOffer') selected @endif>Aggregate Offer</option>
			</select>
        </div>
    </div>
    
    <div class="row box-offer" style="@if(empty($val_offer_type) || $val_offer_type == 'Offer') display: block; @else display: none; @endif">
        <div class="col-md-12">
            <hr/>
            <h4>{{$offer}}</h4>
            <div class="form-group mb-0 mt-2">
                <label>{{$url}}</label>
                <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$val_url}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$currency_code}}</label>
                <input class="form-control" type="text" name="currency_code" id="currency_code" class="" placeholder="" value="{{$val_currency_code}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$price}}</label>
                <input class="form-control" type="number" name="price" id="price" class="" placeholder="" value="{{$val_price}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$price_valid_until}}</label>
                <input class="form-control" type="text" name="date_published" id="date_published" class="" placeholder="" value="{{$val_date_published}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$condition}}</label>
                <select class="form-control" id="condition" name="condition">
                    <option value="">Not Specified</option>
    				<option value="https://schema.org/NewCondition" @if(!empty($val_condition) && $val_condition == 'https://schema.org/NewCondition') selected @endif>New</option>
    				<option value="https://schema.org/UsedCondition" @if(!empty($val_condition) && $val_condition == 'https://schema.org/UsedCondition') selected @endif>Used</option>
    			</select>
            </div>
            <div class="form-group m-0 mt-2">
                <label>{{$availability}}</label>
                <select class="form-control" id="availability" name="availability">
    				<option value="https://schema.org/InStock" @if(empty($val_availability) || $val_availability == 'https://schema.org/InStock') selected @endif>In Stock</option>
    				<option value="https://schema.org/OutOfStock" @if(!empty($val_availability) && $val_availability == 'https://schema.org/OutOfStock') selected @endif>Out Of Stock</option>
    				<option value="https://schema.org/OnlineOnly" @if(!empty($val_availability) && $val_availability == 'https://schema.org/OnlineOnly') selected @endif>Online Only</option>
    				<option value="https://schema.org/InStoreOnly" @if(!empty($val_availability) && $val_availability == 'https://schema.org/InStoreOnly') selected @endif>In Store Only</option>
    				<option value="https://schema.org/PreOrder" @if(!empty($val_availability) && $val_availability == 'https://schema.org/PreOrder') selected @endif>Pre Order</option>
    				<option value="https://schema.org/PreSale" @if(!empty($val_availability) && $val_availability == 'https://schema.org/PreSale') selected @endif>Pre Sale</option>
    				<option value="https://schema.org/LimitedAvailability" @if(!empty($val_availability) && $val_availability == 'https://schema.org/LimitedAvailability') selected @endif>Limited Availability</option>
    				<option value="https://schema.org/SoldOut" @if(!empty($val_availability) && $val_availability == 'https://schema.org/SoldOut') selected @endif>Sold Out</option>
    				<option value="https://schema.org/Discontinued" @if(!empty($val_availability) && $val_availability == 'https://schema.org/Discontinued') selected @endif>Discontinued</option>
    			</select>
            </div>
        </div>
    </div>
    <div class="row box-aggregate_offer" style="@if(!empty($val_offer_type) && $val_offer_type == 'AggregateOffer') display: block; @else display: none; @endif">
        <div class="col-md-12">
            <hr/>
            <h4>{{$aggregate_offer}}</h4>
            <div class="form-group mb-0 mt-2">
                <label>{{$url}}</label>
                <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$val_url}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$currency_code}}</label>
                <input class="form-control" type="text" name="currency_code" id="currency_code" class="" placeholder="" value="{{$val_currency_code}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$low_price}}</label>
                <input class="form-control" type="number" name="low_price" id="low_price" class="" placeholder="" value="{{$val_low_price}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$high_price}}</label>
                <input class="form-control" type="number" name="high_price" id="high_price" class="" placeholder="" value="{{$val_high_price}}">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$offer_count}}</label>
                <input class="form-control" type="number" name="offer_count" id="offer_count" class="" placeholder="" value="{{$val_offer_count}}">
            </div>
        </div>
    </div>
    
    <div class="row box-add-review" style="">
        <div class="col-md-12">
            <input class="form-control" type="hidden" name="reviews" id="reviews" class="" placeholder="" value="">
            <hr/>
            <div class="form-group">
                <div class="btn-schema mb-0 js-add-review" data-hintname="smg-copy">+ Add Review</div>
            </div>
        </div>
        @if(!empty($arr_reviews))
        <div class="col-md-12">
            @foreach($arr_reviews as $key => $item)
            <div class="row js-root item-review mt-3">
                <div class="col-md-11">
                    <h4>Review {{$key+1}}</h4>
                </div>
                <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                    <i class="fas fa-times"></i>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-0 mt-2">
                        <label>{{$name}}</label>
                        <input class="form-control" type="text" name="name" id="name" class="" placeholder="" value="{{$item->name ?? ''}}">
                    </div>
                    <div class="form-group mb-0 mt-2">
                        <label>{{$body}}</label>
                        <input class="form-control" type="text" name="body" id="body" class="" placeholder="" value="{{$item->reviewBody ?? ''}}">
                    </div>
                    <div class="form-group mb-0 mt-2">
                        <label>{{$rating}}</label>
                        <input class="form-control" type="text" name="rating" id="rating" class="" placeholder="" value="{{$item->reviewRating->ratingValue ?? ''}}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-0 mt-2">
                        <label>{{$author}}</label>
                        <input class="form-control" type="text" name="author" id="author" class="" placeholder="" value="{{$item->author->name ?? ''}}">
                    </div>
                    <div class="form-group mb-0 mt-2">
                        <label>{{$publisher}}</label>
                        <input class="form-control" type="text" name="publisher" id="publisher" class="" placeholder="" value="{{$item->publisher->name ?? ''}}">
                    </div>
                    <div class="form-group mb-0 mt-2">
                        <label>{{$date}}</label>
                        <input class="form-control" type="text" name="date_published" id="date_published" class="" placeholder="" value="{{$item->datePublished ?? ''}}">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</template>

<template id="temp-add-review-js">
    <div class="col-md-12 js-root item-review">
        <div class="row mt-3">
        <div class="col-md-11">
            <h4>Review _KEY_</h4>
        </div>
        <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
            <i class="fas fa-times"></i>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-0 mt-2">
                <label>{{$name}}</label>
                <input class="form-control" type="text" name="name" id="name" class="" placeholder="">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$body}}</label>
                <input class="form-control" type="text" name="body" id="body" class="" placeholder="">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$rating}}</label>
                <input class="form-control" type="text" name="rating" id="rating" class="" placeholder="">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-0 mt-2">
                <label>{{$author}}</label>
                <input class="form-control" type="text" name="author" id="author" class="" placeholder="">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$publisher}}</label>
                <input class="form-control" type="text" name="publisher" id="publisher" class="" placeholder="">
            </div>
            <div class="form-group mb-0 mt-2">
                <label>{{$date}}</label>
                <input class="form-control" type="text" name="date_published" id="date_published" class="" placeholder="">
            </div>
        </div>
    </div>
    </div>
</template>

<!--Temp SCHEMA FAQ-->
<template id="temp-schema-faq">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group mb-2">
        <label class="row-input-center">
            <input type="radio" id="show_article" name="show_article" maxlength="255" placeholder="" value="all_article" @if(empty($id_item) || $id_item == 0) checked @endif>{{$show_all}}
        </label>
        <label class="row-input-center">
            <input type="radio" id="show_article" name="show_article" maxlength="255" placeholder="" value="page_article" @if(!empty($id_item) || $id_item != 0) checked @endif>{{$show_page}}
        </label>
    </div>
    <div class="form-group select-post" style="@if(empty($id_item) || $id_item == 0) display: none @endif">
        <label>{{$post}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item" name="id_item">
                @foreach($posts as $key => $value)
				<option value="{{$value->post_id}}" data-href="{{post_link($value->post_id, $value->post_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->post_id == $id_item) selected @endif>{{$value->post_title}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="row box-add-faq">
        <input class="form-control" type="hidden" name="faq" id="faq" class="" placeholder="" value="">
        <div class="col-md-12">
            <div class="form-group ">
                <div class="btn-schema js-add-faq" data-hintname="smg-copy" >+ Add Question</div>
            </div>
        </div>
        @if(!empty($arr_faq))
            @foreach($arr_faq as $key => $item)
            <div class="col-md-12 js-root item-faq mt-3">
                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                        <h4>#{{$key + 1}}</h4>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group m-0 mt-2">
                            <input class="form-control" type="text" name="question" id="question" class="" placeholder="" value="{{$item->name}}">
                        </div>
                    </div>
                    <div class="col-md-11">
                        <div class="form-group m-0 mt-2">
                            <input class="form-control" type="text" name="answer" id="answer" class="" placeholder="" value="{{$item->acceptedAnswer->text}}">
                        </div>
                    </div>
                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</template>

<template id="temp-add-faq-js">
    <div class="col-md-12 js-root item-faq mt-3">
        <div class="row">
            <div class="col-md-12">
                <hr/>
                <h4>#_KEY_</h4>
            </div>
            <div class="col-md-12 mb-2">
                <label>{{$question}} _KEY_</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="question" id="question" class="" placeholder="" value="">
                </div>
            </div>
            <div class="col-md-11">
                <label>{{$answer}} _KEY_</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="answer" id="answer" class="" placeholder="" value="">
                </div>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
        </div>
    </div>
</template>

<!--Temp SCHEMA Breadrum-->

<template id="temp-schema-breadrum">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group">
        <label for="category_title">{{$type_breadrum}}</label>
        <select class="form-control" id="show_at_page" name="show_at_page">
            <option value="category-page" @if(!empty($val_at_page) && $val_at_page == 'category-page') selected @endif>Danh mục</option>
            <option value="landing-page" @if(!empty($val_at_page) && $val_at_page == 'landing-page') selected @endif>Landing Page</option>
            <option value="contact-page" @if(!empty($val_at_page) && $val_at_page == 'contact-page') selected @endif>Liên hệ</option>
            <option value="post-page" @if(!empty($val_at_page) && $val_at_page == 'post-page') selected @endif>Chi tiết bài viết</option>
            <option value="product-page" @if(!empty($val_at_page) && $val_at_page == 'product-page') selected @endif>Chi tiết sản phẩm</option>
            <option value="gallery-page" @if(!empty($val_at_page) && $val_at_page == 'gallery-page') selected @endif>Chi tiết Bộ sưu tập</option>
		</select>
    </div>
    <div class="form-group select-category" style="@if(!empty($val_at_page) && $val_at_page == 'category-page') display: block @else display: none @endif">
        <label for="category_title">{{$show_at_page}}</label>
        <div class="input-group">
            <select id="id_item_select" class="form-control" placeholder="Danh mục cha">
                @foreach ($categories as $category)
                    @php
                        $id = $category->category_id;
                        $title = $category->category_title;
                        $slug = $category->category_slug;
                        $check_url = url('/') . category_link($id,$slug);
                    @endphp
                    <option value="{{$category->category_id}}" data-name="{{$category->category_title}}" data-href="{{category_link($id,$slug)}}" @if(!empty($item->item) && $item->item == $check_url) selected @endif>{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-group select-landing" style="@if(!empty($val_at_page) && $val_at_page == 'landing-page') display: block @else display: none @endif">
        <label for="category_title">{{$show_at_page}}</label>
        <div class="input-group">
            <select id="id_item_select" class="form-control" placeholder="Danh mục cha">
                @foreach ($pages as $page)
                    @php
                        $id = $page->page_id;
                        $check_url = url('/') . landing_link($id,$page->page_slug);
                    @endphp
                    <option value="{{$id}}" @if(!empty($item->item) && $item->item == $check_url) selected @endif>{{$page->page_name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-group select-product" style="@if(!empty($val_at_page) && $val_at_page == 'product-page') display: block @else display: none @endif">
        <label for="category_title">{{$show_at_page}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item_select" name="id_item">
                @foreach($products as $key => $value)
				<option value="{{$value->product_id}}" data-href="{{product_link($value->product_id, $value->product_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->product_id == $id_item) selected @endif>{{$value->product_name}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="form-group select-post" style="@if(!empty($val_at_page) && $val_at_page == 'post-page') display: block @else display: none @endif">
        <label for="category_title">{{$show_at_page}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item_select" name="id_item">
                @foreach($posts as $key => $value)
				<option value="{{$value->post_id}}" data-href="{{post_link($value->post_id, $value->post_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->post_id == $id_item) selected @endif>{{$value->post_title}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="form-group select-video" style="@if(!empty($val_at_page) && $val_at_page == 'gallery-page') display: block @else display: none @endif">
        <label for="category_title">{{$show_at_page}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item_select" name="id_item">
                <option>-- Selected --</option>
                @foreach($gallery_videos as $key => $value)
				<option value="{{$value->gallery_id}}" data-href="{{gallery_link($value->gallery_id, $value->gallery_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->gallery_id == $id_item) selected @endif>{{$value->gallery_title}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="row box-add-breadrum">
        <input class="form-control" type="hidden" name="breadrum_data" id="breadrum_data" class="" placeholder="" value="">
        <div class="col-md-12">
            <div class="form-group ">
                <div class="btn-schema js-add-box-breadrum" data-hintname="smg-copy" >+ Add Breadrum</div>
            </div>
        </div>
        @if(!empty($arr_breadrum))
            @foreach($arr_breadrum as $keys => $items)
            @php
                $itemListElement = $items->itemListElement;
            @endphp
            <div class="box-alia col-md-12 js-root item-box-breadrum mt-3">
                <div class="row">
                    <div class="col-md-10 mt-3 mb-0">
                        <h4 class="m-0">Breadrum {{$keys+1}}</h4>
                    </div>
                    <div class="col-md-2 mt-2">
                        <div class="btn-schema remove-box-breadrum float-right m-0" data-id="" style="float: left; margin-right: 10px">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row box-item-breadrum">
                            @foreach($itemListElement as $key => $item)
                            <div class="col-md-12 js-root item-breadrum mt-3">
                                <div class="row">
                                    <div class="col-md-11">
                                        <hr/>
                                        <h5>#{{$key+1}}</h5>
                                    </div>
                                    <div class="close remove-item-breadrum" data-id="" style="float: left; margin-right: 10px">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <select name="parent_category" id="parent_category" class="form-control" placeholder="Danh mục cha">
                                            <option value="-1" selected>Chọn danh mục cha</option>
                                            @foreach ($categories as $category)
                                                @php
                                                    $id = $category->category_id;
                                                    $title = $category->category_title;
                                                    $slug = $category->category_slug;
                                                    $check_url = url('/') . category_link($id,$slug);
                                                @endphp
                                                <option value="{{$category->category_id}}" data-name="{{$category->category_title}}" data-href="{{category_link($id,$slug)}}" @if(!empty($item->item) && $item->item == $check_url) selected @endif>{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label>{{$name}}</label>
                                        <div class="form-group m-0 mt-2">
                                            <input class="form-control" type="text" name="name" id="name" class="" placeholder="" value="{{$item->name ?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label>{{$url}}</label>
                                        <div class="form-group m-0 mt-2">
                                            <input class="form-control" type="text" name="item" id="item" class="" placeholder="" value="{{$item->item ?? ''}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <div class="btn-schema js-add-breadrum" data-hintname="smg-copy" >+ Add Item Breadrum</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</template>

<template id="temp-add-box-breadrum-js">
    <div class="box-alia col-md-12 js-root item-box-breadrum mt-3">
        <div class="row">
            <div class="col-md-10 mt-3 mb-0">
                <h4 class="m-0">Breadrum _KEY_</h4>
            </div>
            <div class="col-md-2 mt-2">
                <div class="btn-schema remove-box-breadrum float-right m-0" data-id="" style="float: left; margin-right: 10px">
                    <i class="fas fa-times"></i>
                </div>
            </div>
            <div class="col-md-12">
                <div class="row box-item-breadrum">
                    <div class="col-md-12 js-root item-breadrum mt-3">
                        <div class="row">
                            <div class="col-md-11">
                                <hr/>
                                <h5>#1</h5>
                            </div>
                            <div class="close remove-item-breadrum" data-id="" style="float: left; margin-right: 10px">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="col-md-12 mb-2">
                                <select name="parent_category" id="parent_category" class="form-control" placeholder="Danh mục cha">
                                    <option value="-1" selected>Chọn danh mục cha</option>
                                    @foreach ($categories as $category)
                                        @php
                                            $id = $category->category_id;
                                            $title = $category->category_title;
                                            $slug = $category->category_slug;
                                        @endphp
                                        <option value="{{$category->category_id}}" data-name="{{$category->category_title}}" data-href="{{category_link($id,$slug)}}">{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label>{{$name}}</label>
                                <div class="form-group m-0 mt-2">
                                    <input class="form-control" type="text" name="name" id="name" class="" placeholder="" value="">
                                </div>
                            </div>
                            <div class="col-md-11">
                                <label>{{$url}}</label>
                                <div class="form-group m-0 mt-2">
                                    <input class="form-control" type="text" name="item" id="item" class="" placeholder="" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-2">
                <div class="form-group">
                    <div class="btn-schema js-add-breadrum" data-hintname="smg-copy" >+ Add Item Breadrum</div>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="temp-add-breadrum-js">
    <div class="col-md-12 js-root item-breadrum mt-3">
        <div class="row">
            <div class="col-md-11">
                <hr/>
                <h5>#_KEY_</h5>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
            <div class="col-md-12 mb-2">
                <select name="parent_category" id="parent_category" class="form-control" placeholder="Danh mục cha">
                    <option value="-1" selected>Chọn danh mục cha</option>
                    @foreach ($categories as $category)
                        @php
                            $id = $category->category_id;
                            $title = $category->category_title;
                            $slug = $category->category_slug;
                        @endphp
                        <option value="{{$category->category_id}}" data-name="{{$category->category_title}}" data-href="{{category_link($id,$slug)}}">{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 mb-2">
                <label>{{$name}}</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="name" id="name" class="" placeholder="" value="">
                </div>
            </div>
            <div class="col-md-11">
                <label>{{$url}}</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="item" id="item" class="" placeholder="" value="">
                </div>
            </div>
        </div>
    </div>
</template>

<!--Temp SCHEMA Website_SITE Link-->

<template id="temp-schema-website_sitelinks">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group mb-0 mt-2">
        <label>{{$txt_web}}</label>
        <input class="form-control" type="text" name="website_name" id="website_name" class="" placeholder="" value="{{$val_website_name}}">
    </div>
    <div class="form-group mb-0 mt-2">
        <label>{{$url}}</label>
        <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$val_url}}">
    </div>
    <div class="form-group mb-0 mt-2">
        <label>{{$txt_urlSearch}}</label>
        <input class="form-control" type="text" name="url_search" id="url_search" class="" placeholder="https://example.com/search?q=" value="{{$val_url_search}}">
    </div>
</template>

<!--Temp SCHEMA VIDEO-->

<template id="temp-schema-video">
    <div class="form-group">
        <label for="category_title">{{$name_call}}</label>
        <input type="text" id="name_call" name="name_call" class="form-control" maxlength="255" placeholder="" value="{{$val_name_call}}">
    </div>
    <div class="form-group ">
        <label>{{$video}}</label>
        <div class="input-group">
            <select class="form-control" id="id_item" name="id_item">
                <option>-- Selected --</option>
                @foreach($gallery_videos as $key => $value)
				<option value="{{$value->gallery_id}}" data-href="{{gallery_link($value->gallery_id, $value->gallery_slug)}}" data-all="{{json_encode($value)}}" @if(!empty($id_item) && $value->gallery_id == $id_item) selected @endif>{{$value->gallery_title}}</option>
				@endforeach
			</select>
        </div>
    </div>
    <div class="form-group">
        <label for="category_title">{{$name}}</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="" value="{{$val_ipname}}">
    </div>
    <div class="form-group ">
        <label>{{$description}}</label>
        <div class="input-group">
            <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$date_pushlish}}</label>
        <div class="input-group">
            <input type="text" id="date_published" name="date_published" class="form-control datepicker" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_published}}">
        </div>
    </div>
    
    <div class="form-group">
        <div class="row">
            <div class="col-md-6">
                <label>{{$minutes}}</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="minutes" id="minutes" class="" placeholder="" value="{{$val_minutes}}">
                </div>
            </div>
            <div class="col-md-6">
                <label>{{$second}}</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="second" id="second" class="" placeholder="" value="{{$val_second}}">
                </div>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <hr/>
        <div class="row">
            <div class="col-md-12">
                <h4>{{$thumbnail_video}}</h4>
            </div>
        </div>
        <div class="row box-add-thumbnail" style="">
            <div class="col-md-12">
                <input class="form-control" type="hidden" name="thumbnail" id="thumbnail" class="" placeholder="" value="">
                <div class="form-group">
                    <div class="btn-schema mb-0 js-add-thumbnail" data-hintname="smg-copy">+ Add Thumbnail Url</div>
                </div>
            </div>
            @if(!empty($arr_thumbnail))
                @foreach($arr_thumbnail as $key => $item)
                <div class="col-md-12 js-root item-thumbnail mt-3">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="form-group m-0 mt-2">
                                <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$item}}">
                            </div>
                        </div>
                        <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
    
    <div class="form-group ">
        <hr/>
        <label>{{$content_url}}</label>
        <div class="input-group">
            <input type="text" id="content_url" name="content_url" class="form-control" maxlength="255" placeholder="" value="{{$val_content_url}}">
        </div>
    </div>
    
    <div class="form-group">
        <label for="category_title">{{$embed_url}}</label>
        <input type="text" id="embed_url" name="embed_url" class="form-control" maxlength="255" placeholder="" value="{{$val_embed_url}}">
    </div>
    <div class="form-group ">
        <label>{{$publisher}}</label>
        <div class="input-group">
            <input type="text" id="publisher_name" name="publisher_name" class="form-control" maxlength="255" placeholder="" value="{{$val_publisher_name}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_url}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_url" name="publisher_logo_url" class="form-control" maxlength="255" placeholder="{{$pushlish_logo_url}}" value="{{$val_publisher_logo_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_width}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_width" name="publisher_logo_width" class="form-control" maxlength="255" placeholder="<=600px" value="{{$val_publisher_logo_width}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_height}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_height" name="publisher_logo_height" class="form-control" maxlength="255" placeholder="<=60px" value="{{$val_publisher_logo_height}}">
        </div>
    </div>
</template>

<template id="temp-add-thumbnail-js">
    <div class="col-md-12 js-root item-thumbnail mt-3">
        <div class="row">
            <div class="col-md-11">
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="">
                </div>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
        </div>
    </div>
</template>
