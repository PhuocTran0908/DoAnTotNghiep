@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php

        $svg_search = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 451 451" width="20" height="20" style="" class="svg-search_domain" xml:space="preserve">
           <g>
              <path d="M447.05,428l-109.6-109.6c29.4-33.8,47.2-77.9,47.2-126.1C384.65,86.2,298.35,0,192.35,0C86.25,0,0.05,86.3,0.05,192.3   s86.3,192.3,192.3,192.3c48.2,0,92.3-17.8,126.1-47.2L428.05,447c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4   C452.25,441.8,452.25,433.2,447.05,428z M26.95,192.3c0-91.2,74.2-165.3,165.3-165.3c91.2,0,165.3,74.2,165.3,165.3   s-74.1,165.4-165.3,165.4C101.15,357.7,26.95,283.5,26.95,192.3z"></path>
           </g>
        </svg>';

        $metadata = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        }

        $imageconcern = (isset($metadata) && !empty($metadata->imageconcern)) ? json_decode($metadata->imageconcern,true) : [];
        $media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
        $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    @if(!empty($metadata))
        <section class="domain-section domain-section_{{$module->module_id}} background-css ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <div class="row align-items-center justify-content-md-center">
                    <div class="col-md-12 btn-type-search-domain">
                        <div class="btn-search-domain btn-search-one active cursor">
                            Kiểm tra 1 tên miền
                        </div>
                        <div class="btn-search-domain btn-search-multiple cursor">
                            Kiểm tra nhiều tên miền
                        </div>
                    </div>
                    <!-- <div class="tab-content"> -->
                        <div class="active col-md-12 form_one">
                            <form action="{{route('post.domain.domainList')}}" method="post" class="form-domain">
                                @csrf
                                <div class="main-domain checkdomain">
                                    <input name="one_domain" class="form-control text_one_domain" value=""
                                    style="background:none;position:relative;z-index:2;line-height:20px;" placeholder="Mời bạn nhập tên miền cần tìm">
                                    
                                    <select class="list-domains" name="duoi_domain">
                                        @foreach($content_data as $key => $item)
                                            @php
                                                $item_domain = $item->item_domain;
                                            @endphp
                                            <option value="{{$item_domain->domain}}">{{$item_domain->domain}}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-domain-module btn-checkone-domain btn-check-domain">Kiểm tra {{--!!$svg_search!!--}}</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-12 form_multiple">
                            <form action="{{route('post.domain.domainList')}}" method="post" class="form-domain">
                                @csrf
                                <div class="main-domain box-check-mul-domain">
                                    <textarea placeholder="Nhập tên miền từng dòng để kiểm tra nhiều tên miền (Mỗi tên miền chỉ 63 ký tự, có thể đăng ký tối đa 30 tên miền)" required="required" name="text_mul_domain" class="listdomain text_mul_domain" rows="2" col="10" style=""></textarea>
                                    <button type="button" class="btn btn-domain-module btn-check-domain btn-checkmul-domain">Kiểm tra {{--!!$svg_search!!--}}</button>

                                    <input type="hidden" name="duoi_domain" class="list_duoi">
                                    <input type="hidden" name="text_domain" class="text_domain">
                                </div>
                            </form>
                        </div>
                    <!-- </div> -->
                    <div class="col-md-12 animated" data-animate="fadeInLeft" data-delay=".4">
                        <div class="row domain-slider">
                        @foreach($content_data as $key => $item)
                            @php
                                $item_domain = $item->item_domain;
                            @endphp
                            <div class="col-md-12 item-domain">
                                @if(!empty($item->item_slide_image))
                                <span class="ti-face-smile icon-size-md color-secondary mr-4">
                                    <img src="{{$item->item_slide_image}}" alt="$item->item_slide_alt" title="$item->item_slide_title">
                                </span>
                                @else
                                    <h5 class="title-domain">
                                        {{ (!empty($item->item_slide_title)) ? $item->item_slide_title : $item_domain->domain}}
                                    </h5>
                                @endif
                                <div class="icon-text">
                                    <p class="price-domain">
                                        @if($item_domain->sale_off > 0)
                                            <label class="price">{{number_format($item_domain->sale_off)}}đ</label>
                                            <label class="price-old">{{number_format($item_domain->price)}}đ/năm</label>
                                        @else
                                            <label class="price">{{number_format($item_domain->price)}}đ/năm</label>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                        </div>
                    </div>
                </div>
                <div class="btn-active">
                    {!! renderCTAButton($module) !!}
                </div>
            </div>
        </section>
    @endif
@endif