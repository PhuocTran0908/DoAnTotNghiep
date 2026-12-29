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

    $id_item = null;
    if(isset($product))
    {
        $id_item = $product->product_id;
    }
    
    $article_type = 'Article Type';
    $post = 'Articles List';
    $product = 'Products List';
    
    $name_call = '';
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
    
    $val_faq = null;
    
    if(isset($schema_faq))
    {
        $val_faq = $schema_faq->metadata;
    }
    
@endphp
<div class="error_msg"></div>
<!--Temp SCHEMA PRODUCT-->

<template id="temp-schema-product">
    
    <div class="form-group" style="display: none">
        <label for="category_title">{{$name}}</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="{{$name}}" value="{{$val_name}}" disabled>
    </div>
    <div class="form-group " style="display: none">
        <label>{{$image_url}}</label>
        <div class="input-group">
            <input type="text" id="image_url" name="image_url" class="form-control" maxlength="255" placeholder="{{$image_url}}" value="{{$val_image_url}}" disabled>
        </div>
    </div>
    <div class="form-group">
        <label for="category_title">{{$brand}}</label>
        <input type="text" id="brand" name="brand" class="form-control" maxlength="255" placeholder="{{$brand}}" value="{{$val_brand}}">
    </div>
    <div class="form-group" style="display: none">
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
                <input class="form-control" type="text" name="sku" id="sku" class="" placeholder="" value="{{$val_sku}}" disabled>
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
                <input class="form-control" type="text" name="currency_code" id="currency_code" class="" placeholder="" value="{{$val_currency_code ?? 'vnđ'}}">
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
    <div class="row box-add-faq">
        <input class="form-control" type="hidden" name="faq" id="faq" class="" placeholder="" value="{{$val_faq}}">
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
