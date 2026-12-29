@php

    if(!isset($title_page))
    {
        $title_page = '';
    }
    
    if(!isset($class_btn))
    {
        $class_btn = '';
    }
    
    if(!isset($url_list))
    {
        $url_list = '#';
    }
    
    if(!isset($type_save))
    {
        $type_save = '';
    }
    
@endphp

<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-subheader__main">
        <h3 class="kt-subheader__title">
            {{$title_page}}
        </h3>
        <span class="kt-subheader__separator kt-hidden"></span>
    </div>
    <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
        <a href="{{$url_list}}" class="btn btn-clean kt-margin-r-10">
            <i class="la la-arrow-left"></i>
            <span class="kt-hidden-mobile">Quay lại</span>
        </a>
        <div class="btn-group">
            <button type="button"
                    class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand {{$class_btn}}"
                    data-status="published" data-type="{{$type_save}}">
                <i class="la la-check"></i>Lưu
            </button>
        </div>
    </div>
</div>