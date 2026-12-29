@php
$module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
@php
$metadata = null;
if (!empty($module->module_metadata)){
$metadata = json_decode($module->module_metadata,false);
}

$imageconcern = (isset($metadata) && !empty($metadata->imageconcern)) ? json_decode($metadata->imageconcern,true) : [];
$media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
$content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;

$back_color = $back_img = '';

if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background .
')!important;';
if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;

$db = false;

$class_col = 'col-lg-4 col-xl-4';

if(!empty($content_data) && count($content_data) > 3)
{
$class_col = 'col-lg-6 col-xl-3';
}


// -------------------------------
$module_name_second = '';
if(isset($module->module_name_second)) $module_name_second = $module->module_name_second;

@endphp
@if(!empty($metadata))

<style>
    .special-menu_section .box {
        width: 100%;
        height: auto;
        border-radius: 70px;
        padding: 20px 50px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        align-items: center;
        box-sizing: border-box;
        background-size: cover;
    }

    .special-menu_section .wrapper {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        box-sizing: border-box;
    }

    .special-menu_section .title {
        margin: 0;
        font-family: '__Merienda_5';
        font-size: 37px;
        font-weight: 700;
        line-height: 46px;
        padding: 0px;
    }

    .special-menu_section .product-title,
    .special-menu_section .price {
        font-family: '__Source Sans Pro_5';
        font-size: 21px;
        font-weight: 600;
        line-height: 26px;
        padding: 0px;
    }

    .special-menu_section .main-item,
    .special-menu_section .sub-item {
        font-family: '__Source Sans Pro_5';
        font-size: 18px;
        font-weight: 400;
        line-height: 24px;
        padding: 0px;
        color: #8E8E8E;
    }

    .special-menu_section .box-item {
        width: calc(50% - 1rem);
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 1rem;
    }

    .special-menu_section .item {
        display: flex;
        justify-content: space-between;
    }

    .special-menu_section .main-item {
        flex-grow: 1;
    }

    .special-menu_section .sub-item {
        flex-basis: 35%;
        text-align: right;
    }

    .special-menu_section .product-title {
        flex-basis: auto;
        flex-grow: 0;
    }

    .special-menu_section .my-space {
        height: auto;
        margin: 0 10px;
        flex-basis: 10%;
        flex-grow: 1;
        border-bottom: 2px dotted #000;
    }

    .special-menu_section .price {
        flex-basis: auto;
        flex-grow: 0;
        text-align: right;
    }

    /* Mobile */
    @media only screen and (max-width: 600px) {
        .special-menu_section .box-item {
            width: calc(100% - 1rem);
        }
        .special-menu_section .box-item .item:first-child{
            align-items: center;
        }
    }

    /* Tablet */
    @media only screen and (min-width: 601px) and (max-width: 900px) {
        .special-menu_section .box-item {
            width: calc(50% - 1rem);
        }
    }

    /* Desktop */
    @media only screen and (min-width: 901px) {}
</style>

<section class="special-menu_section" data-module="{{$module->module_id}}" >
    <div class="box" style="{{$back_img}}{{$back_color}}">
        <h3 class='title'>{{ $module->module_name_second }}</h3>
        <div class="wrapper">
            @foreach ($content_data as $item)
            @php
                $imgorsvg = $item->imgorsvg ?? '';
                $image = $item->item_slide_image ?? '';
                $svg = $item->item_slide_svg ?? '';
                $title = $item->item_slide_title ?? '';
                $price = $item->item_slide_value ?? '';
                $gram = $item->item_slide_role ?? '';
                $alt = $item->item_slide_alt ?? '';
                $desc = $item->item_slide_desc ?? '';
                $title_url = $item->item_slide_title_url ?? '';
                $url = $item->item_slide_url ?? '';
                $icon = $item->item_slide_icon ?? '';
            @endphp
            <div class="box-item">
                <div class="item">
                    <span class="child product-title">{{ $title }}</span>
                    <div class="child my-space"></div>
                    <span class='child price'>{{ $price }}</span>
                </div>
                <div class="item">
                    <span class='main-item'>{{ $desc }}</span>
                    
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

@endif
@endif
