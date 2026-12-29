@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata,false);
        $arrData = json_decode($metadata,false);
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    <section class="background-css price-section mt-sm--30" id="about-block-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
            <div class="row no-gutters align-items-center animated" data-animate="zoomIn" data-delay=".6" data-duration="2">
                @foreach($arrData as $key => $item)
                @php
                    $arrData_Column = json_decode($item->data_column,false);
                    if(isset($_GET['db_price']))
                    {
                        dd($item);
                    }
                    $unit_price = $item->icon_price ?? '';
                @endphp
                <div class="col-md-4 col-sm-6 col-12 mt-4">
                    <div class="price-item w-80 text-center @if($key == 0) active @endif">
                        @if(!empty($item->url_link))
                        <a href="{{$item->url_link}}" title="{{(!empty($item->url_title)) ? $item->url_title : ''}}" alt="{{(!empty($item->url_alt)) ? $item->url_alt : ''}}">
                        @endif

                            @php

                            $style_image_big = '';
                            if(!empty($item->background)){
                                $style_image_big .= 'background: '.$item->background . ';';
                            }
                            if(!empty($item->color_name)){
                                $style_image_big .= 'color: '.$item->color_name . ';';
                            }
                            if(!empty($item->size_name)){
                                $style_image_big .= 'font-size: '.$item->size_name . 'px;';
                            }

                            @endphp

                            @if(!empty($item->price_avatar))
                            <div class="price-image-big" style="{{$style_image_big}}">
                                <img src="{{$item->price_avatar}}" title="{{(!empty($item->name)) ? $item->name : ''}}" alt="{{(!empty($item->name)) ? $item->name : ''}}">
                            </div>
                            @endif
                            @if(!empty($item->name))
                            <div class="title title-price" style="{{$style_image_big}}">
                                {{$item->name}}
                            </div>
                            @endif
                            <div class="content">
                            @if(isset($arrData_Column) && !empty($arrData_Column))
                                @foreach($arrData_Column as $keyItem => $value)

                                    @php

                                    $style_background = '';

                                    if(!empty($value->background_row)){
                                        $style_background .= 'background-color: ' . $value->background_row . ';';
                                    }

                                    @endphp

                                    <div class="row-data" style="{{$style_background}}">
                                        @if(!empty($value->icon))

                                            @php

                                            $style_icon = '';

                                            if(!empty($value->color_icon)){
                                                $style_icon .= 'color: ' . $value->color_icon . ';';
                                            }
                                            if(!empty($value->size_icon)){
                                                $style_icon .= 'width: '.$value->size_icon . 'px;';
                                                $style_icon .= 'height: '.$value->size_icon . 'px;';
                                            }

                                            @endphp
                                        <div class="icon" style="{{$style_icon}}">
                                            {!! (!empty($value->icon)) ? $value->icon : '' !!}
                                        </div>
                                        @endif
                                        @if(!empty($value->image))
                                            <img src="{{$value->image}}" title="{{$value->image_title}}" alt="{{$value->image_alt}}" style="height: 5rem">
                                        @endif
                                        @if(!empty($value->text))

                                            @php

                                            $style_text = '';

                                            if(!empty($value->color_text)){
                                                $style_text .= 'color: ' . $value->color_text . ';';
                                            }
                                            if(!empty($value->size_text)){
                                                $style_text .= 'font-size: '.$value->size_text . 'px;';
                                            }

                                            @endphp
                                        <label class="text" style="{{$style_text}}">
                                            {!!(!empty($value->value)) ? '<b class="mb-0">' . $value->value . '</b>' : ''!!}
                                            {{(!empty($value->text)) ? $value->text : ''}}
                                        </label>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                            @if(!empty($item->image))
                                <div class="row-data">
                                    <img src="{{$item->image}}" style="height: 5rem;" title="{{(!empty($item->image_title)) ? number_format($item->image_title) : ''}}" alt="{{(!empty($item->image_alt)) ? number_format($item->image_alt) : ''}}">
                                </div>
                            @endif
                            </div>
                        @if(!empty($item->url_link))
                        </a>
                        @endif

                        @php

                        //Nút icon giá

                        $style_title = '';

                        if(!empty($item->background)){
                            $style_title .= 'background: ' . $item->background . ';';
                        }
                        if(!empty($item->size_price)){
                            $style_title .= 'font-size: '.$item->size_price . 'px;';
                        }

                        //Nút icon giá

                        $style_icon_price = '';
                        if(!empty($item->color_icon_price)){
                            $style_icon_price .= 'color: '.$item->color_icon_price . ';';
                        }
                        if(!empty($item->size_icon_price)){
                            $style_icon_price .= 'font-size: '.$item->size_icon_price . 'px;';
                        }

                        //Nút giá bán
                        $style_price = '';
                        if(!empty($item->color_price)){
                            $style_price .= 'color: '.$item->color_price . ';';
                        }
                        if(!empty($item->size_price)){
                            $style_price .= 'font-size: '.$item->size_price . 'px;';
                        }

                        //Nút giá giảm
                        $style_price_sale = '';
                        if(!empty($item->color_price)){
                            $style_price_sale .= 'color: '.$item->color_price_sale . ';';
                        }
                        if(!empty($item->size_price)){
                            $style_price_sale .= 'font-size: '.$item->size_price_sale . 'px;';
                        }

                        //Nút mua ngay
                        $style_btn_buy_border = '';
                        if(!empty($item->btn_buy_border)){
                            $style_btn_buy_border .= 'border: ' . $item->btn_buy_border . ';';
                        }
                        if(!empty($item->btn_buy_background)){
                            $style_btn_buy_border .= 'background: '.$item->btn_buy_background . ';';
                        }
                        if(!empty($item->btn_buy_color)){
                            $style_btn_buy_border .= 'color: '.$item->btn_buy_color . ';';
                        }

                        $class_form = 'btn-select-price';

                        if(!empty($item->type_price) && $item->type_price == 'service')
                        {
                            $class_form = 'js-popup_infor';
                        }

                        @endphp

                        <div class="title" style="{{$style_title}}">
                            @if(!empty($item->url_link))
                                <a href="{{$item->url_link}}" title="{{(!empty($item->url_title)) ? $item->url_title : ''}}" alt="{{(!empty($item->url_alt)) ? $item->url_alt : ''}}">
                            @endif
                                    <p>
                                        <span style="{{$style_icon_price}}">
                                            {!! (!empty($item->icon_price)) ? $item->icon_price : '' !!}
                                        </span>
                                        <label class="price" style="{{$style_price}}">
                                            {{(!empty($item->price)) ? number_format($item->price) : ''}}
                                        </label>
                                        @if(!empty($item->price_sale))
                                        <label class="price-old" style="{{$style_price_sale}}">{{(!empty($item->price_sale)) ? number_format($item->price_sale) . ' ' . $unit_price  : ''}}</label>
                                        </label>
                                        @endif
                                    </p>
                            @if(!empty($item->url_link))
                                </a>
                            @endif
                            <p>
                                @if(!empty($item->show_btn) && $item->show_btn == 1)
                                <button class="{{$class_form}} cursor" data-id="{{$key}}" data-title="{{$item->name}}" style="{{$style_btn_buy_border}}">
                                    {{(!empty($item->btn_buy_text)) ? $item->btn_buy_text : 'Mua ngay'}}
                                </button>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endif