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
        
        .item-profile {
            display: block !important;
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
    
    $arr_social_profiles = null;
    $dayOfWeek_data = [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ];
    $arr_opening_hours = null;
    $open_24_7 = 0;
    
    $val_name = $val_image_url = $val_id = $val_url = $val_phone = $val_price_range = null;
    $val_street = $val_city = $val_zip_code = $val_country_code = $val_region_code = null;
    $val_social_profiles = $val_opening_hours = null;
    $val_id = url('/');
    
    if(!empty($company))
    {
        $val_image_url = $company->logo_header ?? null;
    }
    
    if(!empty($data)){
        $val_name = $raw->company_name ?? null;
        $val_phone = $raw->phone_number ?? '';
        $val_street = $raw->address ?? '';
    }
    
    $metadata = '';
    
    if(isset($schema_bussiness))
    {
        
        $metadata = json_decode($schema_bussiness->metadata, false);
    
        $val_name = $metadata->url ?? '';
        $val_image_url = $metadata->image_url ?? '';
        $val_id = $metadata->id ?? url('/');
        $val_url = $metadata->url ?? url('/');
        $val_phone = $metadata->phone ?? '';
        $val_price_range = $metadata->price_range ?? '';
        $val_street = $metadata->street ?? '';
        $val_city = $metadata->city ?? '';
        $val_zip_code = $metadata->zip_code ?? '';
        $val_country_code = $metadata->country_code ?? '';
        $val_region_code = $metadata->region_code ?? '';
        $val_social_profiles = $metadata->social_profiles ?? null;
        $val_opening_hours = $metadata->opening_hours ?? null;
        
        $open_24_7 = $metadata->open_24_7 ?? 0;
        
        if(!empty($metadata->social_profiles))
        {
            $arr_social_profiles = json_decode($metadata->social_profiles, false);
        }
        
        if(!empty($metadata->opening_hours))
        {
            $arr_opening_hours = json_decode($metadata->opening_hours, false);
        }
    }
    //dd($metadata);
@endphp

<div class="error_msg"></div>

<!--Temp SCHEMA BUSSIMESS-->
<template id="temp-schema-localbusiness">
            
    <input type="hidden" id="dataSchema_localbusiness" name="dataSchema_localbusiness" class="form-control" maxlength="255" placeholder="" value="">
    <input type="hidden" id="dataSchema_breadrum" name="dataSchema_breadrum" class="form-control" maxlength="255" placeholder="" value="">
    <div class="form-group" style="display: none">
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
    <div class="row box-add-profile">
        <input class="form-control" type="hidden" name="social_profiles" id="social_profiles" class="" placeholder="" value="{{$val_social_profiles}}">
        <div class="col-md-12">
            <div class="form-group ">
                <label>Social Profiles</label>
                <div class="btn-schema js-add-latLng" data-hintname="smg-copy" >+ Add Profile</div>
            </div>
        </div>
        @if(!empty($arr_social_profiles))
            @foreach($arr_social_profiles as $key => $item)
            <div class="col-md-12 js-root item-profile mt-3">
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
        <label><input type="checkbox" value="1" id="open_24_7" name="open_24_7" class="open_24_7" @if($open_24_7 == 1) checked @endif> Open 24/7</label>
    </div>
    <div class="row box-add-open" style="@if($open_24_7 == 1) display: none @endif">
        <input class="form-control" type="hidden" name="opening_hours" id="opening_hours" class="" placeholder="" value="{{$val_opening_hours}}">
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
    <div class="col-md-12 js-root item-profile mt-3">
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
