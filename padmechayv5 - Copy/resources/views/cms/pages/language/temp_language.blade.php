@if(count($languages) > 0)
<div class="kt-portlet" data-ktportlet="true">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title font-weight-bold">
                Ngôn ngữ hiện tại: 
                @foreach($languages as $key => $item)
                    @if(!empty($language_current))
                        @if($language_current == $item->id)
                            <img src="{{$item->image}}" height="30" width="30" class="current-lang_img">
                            @php
                            break;
                            @endphp
                        @endif
                    @else
                        @if($item->is_primary == 1)
                            <img src="{{$item->image}}" height="30" width="30" class="current-lang_img">
                            @php
                            break;
                            @endphp
                        @endif
                    @endif
                @endforeach
            </h3>
            <div class="setting-language form-group">
                <select id="language" name="language" class="form-control">
                    @foreach($languages as $key => $item)
                    <option value="{{$item->id}}" data-img="{{$item->image}}" @if(!empty($language_current) && $language_current == $item->id || empty($language_current) && $item->is_primary == 1) selected @endif>{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="kt-portlet__head-toolbar">
            <div class="kt-portlet__head-group">
                <a href="#" data-ktportlet-tool="toggle"
                   class="btn btn-sm btn-icon btn-clean btn-icon-md"
                   aria-describedby="tooltip_mfedwpahsw"><i class="la la-angle-down"></i></a>
            </div>
        </div>
    </div>
    <div class="kt-portlet__body language_diff" style="">
        <div class="kt-section__body">
            <div class="row">
                @php
                $check_lang_diff = null;
                @endphp
                @if(!empty($language_diff))
                    @foreach($language_diff as $keydif => $itemdif)
                        @php
                        $check_lang_diff[] = $itemdif->id_lang;
                        @endphp
                        @foreach($languages as $key => $item)
                            @if($item->id == $itemdif->id_lang)
                            <div class="col-md-6 item-lang item-{{$item->id}}" @if(!empty($language_current) && $language_current == $item->id) style="display: none;" @endif>
                                <div class="form-group">
                                    <label for="product_name">Link tới {{$item->name}}</label>
                                    <input type="checkbox" name="language" value="{{$item->id}}" checked>
                                    <input type="text" name="url_{{$key}}" value="{{$itemdif->url_lang_diff}}" class="form-control url_lang_diff" placeholder="Url chuyển trang">
                                    <div class="error mt-1"></div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @endforeach
                @endif

                @foreach($languages as $key => $item)
                    @if((empty($check_lang_diff)) || !empty($check_lang_diff) && !in_array($item->id, $check_lang_diff))
                    <div class="col-md-6 item-lang item-{{$item->id}}" @if((empty($language_current) && $item->is_primary == 1) || (!empty($language_current) && $language_current == $item->id)) style="display: none;" @endif>
                        <div class="form-group">
                            <label for="product_name">Link tới {{$item->name}}</label>
                            <input type="checkbox" name="language" value="{{$item->id}}">
                            <input type="text" name="url_{{$key}}" class="form-control url_lang_diff" placeholder="Url chuyển trang">
                            <div class="error mt-1"></div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif