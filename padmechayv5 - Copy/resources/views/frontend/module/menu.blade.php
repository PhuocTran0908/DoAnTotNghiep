@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if (!empty($module))
    @php
        $metadata = null;
        if (!empty($module->module_metadata)) {
            $metadata = json_decode($module->module_metadata, false);
        }

        $imageconcern =
            isset($metadata) && !empty($metadata->imageconcern) ? json_decode($metadata->imageconcern, true) : [];
        $media_data = isset($metadata) && !empty($metadata) ? json_decode($metadata->media_data, false) : [];
        $content_data = isset($metadata) && !empty($metadata) ? $metadata->content_data : null;

        $back_color = $back_img = '';

        if (!empty($module->module_background)) {
            $back_img = 'background-image: url(' . $module->module_background . ');';
        }
        if (!empty($module->module_background_color)) {
            $back_color = 'background-color: ' . $module->module_background_color;
        }

        $db = false;

        $class_col = 'col-lg-4 col-xl-4';

        if (!empty($content_data) && count($content_data) > 3) {
            $class_col = 'col-lg-6 col-xl-3';
        }

        // -------------------------------
        $module_name_second = $module_title_button = $module_url_button = $module_title_url_button = $module_button_color = $module_icon_button = $module_icon_button_color = $module_icon_button_size =
            '';
        if (isset($module->module_name_second)) {
            $module_name_second = $module->module_name_second;
        }

        if (isset($module->module_title_button)) {
            $module_title_button = $module->module_title_button;
        }
        if (isset($module->module_url_button)) {
            $module_url_button = $module->module_url_button;
        }
        if (isset($module->module_title_url_button)) {
            $module_title_url_button = $module->module_title_url_button;
        }
        if (isset($module->module_button_color)) {
            $module_button_color = 'background-color: ' . $module->module_button_color . '!important;';
        }

        if (isset($module->module_icon_button)) {
            $module_icon_button = $module->module_icon_button;
        }
        if (isset($module->module_icon_button_color)) {
            $module_icon_button_color = $module->module_icon_button_color;
        }
        if (isset($module->module_icon_button_size)) {
            $module_icon_button_size = $module->module_icon_button_size;
        }
    @endphp
    @if (!empty($metadata))


        <style>
            section.menu_section .box {
                width: 92%;
                height: auto;
                background-color: #fff;
                border-radius: 70px;
                display: flex;
                flex-direction: column;
                gap: 20px;
                box-sizing: border-box;
                padding: 30px 50px 30px 50px;
                margin: 0 auto;
            }

            section.menu_section .wrapper {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                box-sizing: border-box;
            }

            section.menu_section .title {
                margin: 0;
                font-family: '__Merienda_5';
                font-size: 28px;
                font-weight: 700;
                line-height: 36px;
                padding: 0px;

            }

            section.menu_section .title:hover {
                text-decoration: none;
                color: #F32121;
            }

            section.menu_section .title:visited {
                text-decoration: none;
                color: #F32121;
            }

            section.menu_section .card {
                width: calc(33.33% - 1rem);
                height: auto;
                display: flex;
                flex-direction: column;
                gap: 20px;
                box-sizing: border-box;
                text-decoration: none;
                color: #2f2f2f;
                /* margin-bottom: 30px; */
            }

            section.menu_section .card-image {
                width: 100%;
                height: auto;
                max-height: 268px;
                background-size: cover;
            }

            section.menu_section .card-image>img {
                width: 100%;
                max-height: 268px;
                min-height: 250px;
                border-radius: 20px;
            }

            section.menu_section .card-content {

                flex-direction: column;
                gap: 12px;
            }

            section.menu_section .card-title,
            section.menu_section .card-price {
                font-family: '__Source Sans Pro_5';
                font-size: 21px;
                font-weight: 600;
                line-height: 26px;
                padding: 0px;
            }

            section.menu_section .card-dot {
                border-bottom: 2px dotted #000;
                flex-grow: 1;
                margin: 0 10px;
            }

            section.menu_section .card-description,
            section.menu_section .card-gram {
                font-family: '__Source Sans Pro_5';
                font-size: 18px;
                font-weight: 400;
                line-height: 24px;
                padding: 0px;
                color: #8E8E8E;
            }

            section.menu_section .col-flex {
                display: flex;
                justify-content: space-between;
            }

            @media (min-width: 768px) and (max-width: 1200px) {
                section.menu_section .card {
                    width: calc(50% - 1rem) !important;
                }
            }

            @media (min-width: 540px) and (max-width: 767px) {
                section.menu_section .box {
                    padding: 30px 24px 30px 24px;
                }

                section.menu_section .card {
                    flex-direction: row;
                    gap: 10px;
                    width: 100%;
                    padding: 0 8px 0 0;
                }

                section.menu_section .card-image {
                    width: 100%;
                    height: auto;
                    /* max-width: calc(50% - 10px);
            max-height: calc(50% - 10px); */
                }

                section.menu_section .card-content {
                    width: 100%;
                    justify-content: center;
                    flex-grow: 1;
                    margin-bottom: 0;
                }
            }

            @media (max-width: 540px) {
                section.menu_section .box {
                    padding: 30px 20px 30px 20px;
                }

                section.menu_section .card {
                    width: 100%;
                }
            }
        </style>

        <section class="menu_section myGallery" data-module="{{ $module->module_id }}"
            style="{{ $back_img }}{{ $back_color }}">
            <div class="box">
                <a href="{{ $module_url_button }}" title="{{ $module_name_second }}"
                    class='title'>{{ $module_name_second }}</a>
                <div class="wrapper">
                    @foreach ($content_data as $item)
                        @php
                            $image = $item->item_slide_image ?? '';
                            $image_title = $item->item_slide_image_title ?? '';
                            $image_alt = $item->item_slide_image_alt ?? '';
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
                        <a href="{{ $image }}" title="{{ $image_title ?? 'Padmechay' }}" class="card"
                            style="display: block;">
                            <div class="card-image">
                                <img width="272px" height="204px" loading="lazy" src="{{ $image }}"
                                    alt="{{ $image_alt }}" title="{{ $image_title }}">
                            </div>
                            @if (!empty($title) or !empty($url) or !empty($price))
                                <div class="card-content">
                                    <div class="col-flex">
                                        {{-- <div href="{{$url}}" title="{{ $title_url }}" class="col-flex"> --}}
                                        @if (!empty($title))
                                            <span class="card-title">{{ $title }}</span>
                                        @endif
                                        @if (!empty($price))
                                            <span class="card-price">{{ $price }}</span>
                                        @endif
                                    </div>
                                    {{-- <div class="col-flex">
                        <span class="card-description">{{ $desc }}</span>
                        <span class="card-gram">{{ $gram }}</span>
                    </div> --}}
                                </div>
                            @endif
                        </a>
                    @endforeach

                </div>
                @if (!empty($module_title_button))
                    @if (!empty($module_icon_button))
                        <style>
                            .button-has-icon>svg,
                            .button-has-icon>i {
                                width: {{ $module_icon_button_size }}px !important;
                                height: {{ $module_icon_button_size }}px !important;
                                margin-right: 5px !important;
                                display: inline-block;
                                color: {{ $module_icon_button_color }} !important;
                                fill: {{ $module_icon_button_color }} !important;
                            }
                        </style>
                    @endif
                    <a href="{{ $module_url_button }}" title="{{ $module_title_url_button }}"
                        style="{{ $module_button_color }}background-image:unset!important; border-radius: 9999px!important; margin: 0 auto!important"
                        class="nonblock nontext anim_swing transition museBGSize clearfix colelem shared_content"
                        id="u4804-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft"
                        data-content-guid="u4804-4_content">
                        <p class="button-1 button-has-icon" id="u4804-2"
                            style="display: flex!important; justify-content: center!important; align-items: center!important;">
                            {!! $module_icon_button !!}
                            {{ $module_title_button }}
                        </p>
                    </a>
                @endif

            </div>
        </section>
    @endif
@endif
