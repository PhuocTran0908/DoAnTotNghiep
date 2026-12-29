@push('myscript')
    <script src="{{ asset('assets/cms/js/module-slides.js') }}"></script>
@endpush
@push('mystyle')
    <style>
        .remove-item-slide{
            position: absolute;
            right: 40px;
        }
    </style>
@endpush
@php
$noteUrlImg = '(Tên Ảnh không nên chứa Khoảng trắng)';
$noteUrl = '(Phải chứa http:// hoặc https://)';
$text_value = 'Giá trị';

$show_title = true;
$show_desc = true;
$show_value = true;
$show_sort = true;
$show_role = true;

$hide_img = '';
$show_url = true;
$show_title_url = true;

$show_img = $show_svg = true;
$show_infor = false;
$show_icon = true;

if(isset($_GET['subtype']))
{
    if($_GET['subtype'] == 'customer')
    {
        $text_value = 'Số sao đánh giá';
    }
    
    switch($_GET['subtype']){
        case 'customer':
        case 'partner':
            $show_icon = $show_svg = false;
        break;
        case 'customer_list':
            $show_desc = $show_value = $show_role = false;
            $show_icon = $show_svg = $show_url = $show_title_url = false;
        break;
        case 'history':
            $show_role = false;
        break;
        default: break;
    }
    
    if($_GET['subtype'] == 'personnel' )
    {
        $show_infor = true;
    }
}
@endphp
<div class="kt-portlet @if(isset($_GET['subtype'])) {{ $_GET['subtype'] }}-page @endif">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">
                Dạng Slide
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="accordion accordion-solid accordion-toggle-plus" id="slides-block">
                    @if(isset($metadata) == true && !empty($metadata) == true && count($metadata)>0)
                        @foreach($metadata as $key => $item)
                                @php
                                    $item_slide_title = $item->item_slide_title ?? '';
                                    $item_slide_desc = $item->item_slide_desc ?? '';
                                    $item_slide_image = $item->item_slide_image ?? '';
                                    $item_slide_image_alt = $item->item_slide_image_alt ?? '';
                                    $item_slide_image_title = $item->item_slide_image_title ?? '';
                                    $item_slide_value = (isset($item->item_slide_value)) ? $item->item_slide_value : '';
                                    $item_slide_sort  = $item->item_slide_sort ?? '';
                                    $item_slide_role = $item->item_slide_role ?? '';
                                    $item_slide_url = $item->item_slide_url ?? '' ;
                                    $item_slide_title_url = $item->item_slide_title_url ?? "";
                                    $item_slide_icon = $item->item_slide_icon ?? "";
                                    $imgorsvg  = (!empty($item->imgorsvg)) ? $item->imgorsvg : '';
                                    $item_slide_svg  = (!empty($item->item_slide_svg)) ? $item->item_slide_svg : '';
                                    
                                    $item_slide_zalo = (isset($item->item_slide_zalo)) ? $item->item_slide_zalo : '';
                                    $item_slide_email = (isset($item->item_slide_email)) ? $item->item_slide_email : '';
                                    $item_slide_skype = (isset($item->item_slide_skype)) ? $item->item_slide_skype : '';
                                @endphp
                                <div class="card item-slide-block" id="item-{{$key+1}}" data-id="{{$key+1}}">
                                    <div class="card-header">
                                        <div class="card-title font-weight-bold collapsed" data-toggle="collapse"
                                             data-target="#item-target-{{$key+1}}"
                                             aria-expanded="false" aria-controls="item-target-{{$key+1}}">
                                            <svg style="width: 30px;height: 30px;margin-right: 10px;"
                                                 xmlns="http://www.w3.org/2000/svg"
                                                 xmlns:xlink="http://www.w3.org/1999/xlink"
                                                 width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                                 class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <polygon id="Shape" points="0 0 24 0 24 24 0 24"/>
                                                    <rect id="Rectangle-25" fill="#000000" opacity="0.3" x="2" y="4"
                                                          width="20"
                                                          height="16" rx="2"/>
                                                    <polygon id="Path" fill="#000000" opacity="0.3"
                                                             points="4 20 10.5 11 17 20"/>
                                                    <polygon id="Path-Copy" fill="#000000"
                                                             points="11 20 15.5 14 20 20"/>
                                                    <circle id="Oval-76" fill="#000000" opacity="0.3" cx="18.5" cy="8.5"
                                                            r="1.5"/>
                                                </g>
                                            </svg>
                                            {{$item_slide_title ?? 'Không có tiêu đề'}}
                                            <div class="remove-item-slide">Xoá</div>
                                        </div>
                                    </div>
                                    <div id="item-target-{{$key+1}}" class="collapse" aria-labelledby="#item-{{$key+1}}"
                                         data-parent="#item-{{$key+1}}"
                                         style="">
                                        <div class="card-body">
                                            <form id="form-item-{{$key+1}}">
                                                
                                                @if($show_title == true)
                                                <div class="form-group">
                                                    <label>Tiêu đề</label>
                                                    <input type="text" class="form-control" name="item_slide_title"
                                                           placeholder="Title" value="{{$item_slide_title}}">
                                                </div>
                                                @endif
                                                
                                                @if($show_desc == true)
                                                <div class="form-group">
                                                    <label for="exampleTextarea">Mô tả</label>
                                                    <textarea class="form-control" id="item_slide_desc"
                                                              name="item_slide_desc"
                                                              rows="5">{{$item_slide_desc}}</textarea>
                                                </div>
                                                @endif
                                                
                                                @if($show_value == true)
                                                <div class="form-group">
                                                    <label>{{$text_value}}</label>
                                                    <input type="text" class="form-control" name="item_slide_value"
                                                           placeholder="{{$text_value}}" value="{{$item_slide_value}}">
                                                </div>
                                                @endif
                                                
                                                @if($show_sort == true)
                                                <div class="form-group">
                                                    <label>Thứ tự sắp xếp</label>
                                                    <input type="number" class="form-control" name="item_slide_sort"
                                                           placeholder="Thứ tự sắp xếp" value="{{$item_slide_sort}}" min="1">
                                                </div>
                                                @endif
                                                
                                                @if($show_role == true)
                                                <div class="form-group">
                                                    <label>Chức vụ</label>
                                                    <input type="text" class="form-control" name="item_slide_role" value="{{$item_slide_role}}"
                                                           placeholder="Chức vụ">
                                                </div>
                                                @endif
                                                
                                                @if($show_infor == true)
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Zalo</label>
                                                            <input type="text" class="form-control" name="item_slide_zalo" value="{{$item_slide_zalo}}"
                                                                   placeholder="Tài khoản Zalo">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Skype</label>
                                                            <input type="text" class="form-control" name="item_slide_skype" value="{{$item_slide_skype}}"
                                                                   placeholder="Tài khoản Skype">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Email</label>
                                                            <input type="text" class="form-control" name="item_slide_email" value="{{$item_slide_email}}"
                                                                   placeholder="Tài khoản Email">
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                
                                                @if($show_img == true)
                                                <label class="kt-option">
                                                  <span class="kt-option__control">
                                                      <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                                          <input type="radio" name="imgorsvg" class="imgorsvg" @if($imgorsvg != 'svg') checked @endif value="image">
                                                        <span></span>
                                                      </span>
                                                  </span>
                                                  <div class="kt-option__label">
                                                    <div class="form-group">
                                                      Upload ảnh
                                                    </div>
                                                    <div class="box-image @if($imgorsvg == 'svg') hidden @endif">
                                                      <div class="form-group">
                                                          <label for="module_description">Đường dẫn ảnh <small>{{$noteUrlImg}}</small></label>
                                                          <div class="input-group select-banner">
                                                             <span class="input-group-btn">
                                                                <a data-input="item_slide_image_{{$key+1}}"
                                                                   class="btn btn-primary lfm-upload-image">
                                                                      <i class="flaticon-upload"></i>
                                                                </a>
                                                             </span>
                                                              <input id="item_slide_image_{{$key+1}}" class="form-control"
                                                                     type="text"
                                                                     name="item_slide_image" value="{{$item_slide_image}}"
                                                                     placeholder="Ảnh background">
                                                          </div>
                                                          <small class="error" style="color: red"></small>
                                                      </div>
                                                      <div class="form-group">
                                                          <div class="row">
                                                              <div class="col-md-6">
                                                                  <label>Image Alt</label>
                                                                  <input type="text" class="form-control form-control-sm"
                                                                         name="item_slide_image_alt"
                                                                         value="{{$item_slide_image_alt}}"
                                                                         placeholder="Image Alt">
                                                              </div>
                                                              <div class="col-md-6">
                                                                  <label>Image Title</label>
                                                                  <input type="text" class="form-control form-control-sm"
                                                                         name="item_slide_image_title"
                                                                         value="{{$item_slide_image_title}}"
                                                                         placeholder="Image Title">
                                                              </div>
                                                          </div>
                                                      </div>
                                                    </div>
                                                  </div>
                                                </label>
                                                @endif
                                                
                                                @if($show_svg == true)
                                                <label class="kt-option">
                                                  <span class="kt-option__control">
                                                      <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                                          <input type="radio" name="imgorsvg" class="imgorsvg" @if($imgorsvg == 'svg') checked @endif value="svg">
                                                        <span></span>
                                                      </span>
                                                  </span>
                                                  <div class="kt-option__label">
                                                    <div class="form-group">
                                                      Svg
                                                    </div>
                                                    <div class="box-svg @if($imgorsvg == 'image') hidden @endif" data-key="{{$key+1}}">
                                                      <div class="form-group">
                                                          <div class="row">
                                                              <div class="col-md-12">
                                                                  <label>Đường dẫn Svg</label>
                                                                  <input type="text" class="form-control form-control-sm item_slide_svg"
                                                                         name="item_slide_svg"
                                                                         value="{{$item_slide_svg}}"
                                                                         placeholder="Image Alt">
                                                              </div>
                                                          </div>
                                                          <div class="row mt-3">
                                                            <div class="col-md-3">
                                                                <label>Width svg (px)</label>
                                                                <input type="number" class="form-control form-control-sm item_slide_svg_width"
                                                                       name="item_slide_svg_width" value="{{(!empty($item->item_slide_svg_width)) ? $item->item_slide_svg_width : ''}}"
                                                                       placeholder="Width ảnh svg">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label>Height svg (px)</label>
                                                                <input type="number" class="form-control form-control-sm item_slide_svg_height"
                                                                       name="item_slide_svg_height" value="{{(!empty($item->item_slide_svg_height)) ? $item->item_slide_svg_height : ''}}"
                                                                       placeholder="Height ảnh svg">
                                                            </div>
                                                            <div class="col-md-3 box-color">
                                                              <div class="row">
                                                                <div class="col-md-6">
                                                                  <label>Màu svg</label>
                                                                  <input type="text" class="form-control form-control-sm item_slide_svg_color"
                                                                       name="item_slide_svg_color"
                                                                       value="{{(!empty($item->item_slide_svg_color)) ? $item->item_slide_svg_color : ''}}"
                                                                       placeholder="Màu ảnh svg">
                                                                </div>
                                                                <!--<div class="col-md-6">-->
                                                                <!--  <div class="item-color">-->
                                                                <!--    <div class="sv-map sv-map{{--$key+1--}}">-->
                                                                <!--        <div class="sv-reticule sv-reticule{{--$key+1--}}" style="left: 363px; bottom: 363px;">-->
                                                                <!--        </div>-->
                                                                <!--    </div>-->
                                                                <!--    <div class="hue-map hue-map{{--$key+1--}}">-->
                                                                <!--        <div class="hue-reticule hue-reticule{{--$key+1--}}" style="top: 143.205px;"></div>-->
                                                                <!--    </div>-->
                                                                <!--  </div>-->
                                                                <!--</div>-->
                                                              </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="load-svg">
                                                                  @if(!empty($imgorsvg) && $imgorsvg == 'svg')
                                                                  {!!$item_slide_svg!!}
                                                                  @endif
                                                                </div>
                                                            </div>
                                                          </div>
                                                      </div>
                                                    </div>
                                                  </div>
                                                </label>
                                                @endif
                                                
                                                <div class="row">
                                                    @if($show_url == true)
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Đường dẫn <small>{{$noteUrl}}</small></label>
                                                            <input type="text" class="form-control form-control-sm" name="item_slide_url" value="{{$item_slide_url}}" placeholder="Đường dẫn">
                                                            <small class="error" style="color: red"></small>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @if($show_title_url == true)
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Title Đường dẫn</label>
                                                            <input type="text" class="form-control form-control-sm"
                                                                   name="item_slide_title_url" value="{{$item_slide_title_url}}" placeholder="Title Đường dẫn">
                                                           <small class="error" style="color: red"></small>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @if($show_icon == true)
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Icon</label>
                                                            <input type="text" class="form-control form-control-sm"
                                                                   name="item_slide_icon" value="{{$item_slide_icon}}" placeholder="Icon">
                                                        </div>
                                                    </div>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                    @else
                        <div class="card" id="item-1">
                            <div class="card-header">
                                <div class="card-title font-weight-bold collapsed" data-toggle="collapse" data-target="#item-target-1"
                                     aria-expanded="true" aria-controls="item-target-1">
                                    <svg style="width: 30px;height: 30px;margin-right: 10px;"
                                         xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                         width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                         class="kt-svg-icon">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <polygon id="Shape" points="0 0 24 0 24 24 0 24"/>
                                            <rect id="Rectangle-25" fill="#000000" opacity="0.3" x="2" y="4" width="20"
                                                  height="16" rx="2"/>
                                            <polygon id="Path" fill="#000000" opacity="0.3"
                                                     points="4 20 10.5 11 17 20"/>
                                            <polygon id="Path-Copy" fill="#000000" points="11 20 15.5 14 20 20"/>
                                            <circle id="Oval-76" fill="#000000" opacity="0.3" cx="18.5" cy="8.5"
                                                    r="1.5"/>
                                        </g>
                                    </svg>
                                    <span class="item-block-text">Không có tiêu đề</span>
                                </div>
                            </div>
                            <div id="item-target-1" class="collapse show" aria-labelledby="#item-1" data-parent="#item-1"
                                 style="">
                                <div class="card-body">
                                    <form id="form-item-1">
                                        @if($show_title == true)
                                        <div class="form-group">
                                            <label>Tiêu đề</label>
                                            <input type="text" class="form-control item-title" name="item_slide_title"
                                                   placeholder="Title">
                                        </div>
                                        @endif
                                        
                                        @if($show_desc == true)
                                        <div class="form-group">
                                            <label for="exampleTextarea">Mô tả</label>
                                            <textarea class="form-control" id="item_slide_desc" name="item_slide_desc"
                                                      rows="5"></textarea>
                                        </div>
                                        @endif
                                        
                                        @if($show_value == true)
                                        <div class="form-group">
                                            <label>{{$text_value}}</label>
                                            <input type="text" class="form-control" name="item_slide_value"
                                                   placeholder="{{$text_value}}">
                                        </div>
                                        @endif
                                        
                                        @if($show_sort == true)
                                        <div class="form-group">
                                            <label>Thứ tự sắp xếp</label>
                                            <input type="number" class="form-control" name="item_slide_sort"
                                                   placeholder="Thứ tự sắp xếp" value="">
                                        </div>
                                        @endif
                                        
                                        @if($show_role == true)
                                        <div class="form-group">
                                            <label>Chức vụ</label>
                                            <input type="text" class="form-control" name="item_slide_role"
                                                   placeholder="Chức vụ">
                                        </div>
                                        @endif
                                                
                                        @if($show_infor == true)
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Zalo</label>
                                                    <input type="text" class="form-control" name="item_slide_zalo" value=""
                                                           placeholder="Tài khoản Zalo">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Skype</label>
                                                    <input type="text" class="form-control" name="item_slide_skype" value=""
                                                           placeholder="Tài khoản Skype">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input type="text" class="form-control" name="item_slide_email" value=""
                                                           placeholder="Tài khoản Email">
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        
                                        @if($show_img == true)
                                        <label class="kt-option">
                                          <span class="kt-option__control">
                                              <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                                  <input type="radio" name="imgorsvg" class="imgorsvg" checked="" value="image">
                                                <span></span>
                                              </span>
                                          </span>
                                          <div class="kt-option__label">
                                            <div class="form-group">
                                              Upload ảnh
                                            </div>
                                            <div class="box-image">
                                              <div class="form-group">
                                                  <label for="module_description">Đường dẫn ảnh <small>{{$noteUrlImg}}</small></label>
                                                  <div class="input-group select-banner">
                                                     <span class="input-group-btn">
                                                        <a data-input="item_slide_image_1"
                                                           class="btn btn-primary lfm-upload-image">
                                                              <i class="flaticon-upload"></i>
                                                        </a>
                                                     </span>
                                                      <input id="item_slide_image_1" class="form-control"
                                                             type="text"
                                                             name="item_slide_image" value=""
                                                             placeholder="Ảnh background">
                                                  </div>
                                                  <small class="error" style="color: red"></small>
                                              </div>
                                              <div class="form-group">
                                                  <div class="row">
                                                      <div class="col-md-6">
                                                          <label>Image Alt</label>
                                                          <input type="text" class="form-control form-control-sm"
                                                                 name="item_slide_image_alt"
                                                                 value=""
                                                                 placeholder="Image Alt">
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Image Title</label>
                                                          <input type="text" class="form-control form-control-sm"
                                                                 name="item_slide_image_title"
                                                                 value=""
                                                                 placeholder="Image Title">
                                                      </div>
                                                  </div>
                                              </div>
                                            </div>
                                          </div>
                                        </label>
                                        @endif
                                        
                                        @if($show_svg == true)
                                        <label class="kt-option">
                                          <span class="kt-option__control">
                                              <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                                  <input type="radio" name="imgorsvg" class="imgorsvg" value="svg">
                                                <span></span>
                                              </span>
                                          </span>
                                          <div class="kt-option__label">
                                            <div class="form-group">
                                              Svg
                                            </div>
                                            <div class="box-svg hidden" data-key="1">
                                              <div class="form-group">
                                                <div class="row">
                                                  <div class="col-md-12">
                                                      <label>Đường dẫn Svg</label>
                                                      <input type="text" class="form-control form-control-sm item_slide_svg"
                                                             name="item_slide_svg"
                                                             value=""
                                                             placeholder="Link svg">
                                                  </div>
                                                </div>
                                                <div class="row mt-3">
                                                  <div class="col-md-3">
                                                      <label>Width svg (px)</label>
                                                      <input type="number" class="form-control form-control-sm item_slide_svg_width"
                                                             name="item_slide_svg_width" value=""
                                                             placeholder="Width ảnh svg">
                                                  </div>
                                                  <div class="col-md-3">
                                                      <label>Height svg (px)</label>
                                                      <input type="number" class="form-control form-control-sm item_slide_svg_height"
                                                             name="item_slide_svg_height" value=""
                                                             placeholder="Height ảnh svg">
                                                  </div>
                                                  <div class="col-md-3 box-color">
                                                    <div class="row">
                                                      <div class="col-md-6">
                                                        <label>Màu svg</label>
                                                        <input type="text" class="form-control form-control-sm item_slide_svg_color1"
                                                             name="item_slide_svg_color"
                                                             value=""
                                                             placeholder="Màu ảnh svg">
                                                      </div>
                                                      <!--<div class="col-md-6">-->
                                                      <!--  <div class="item-color">-->
                                                      <!--    <div class="sv-map sv-map1">-->
                                                      <!--        <div class="sv-reticule sv-reticule1" style="left: 363px; bottom: 363px;">-->
                                                      <!--        </div>-->
                                                      <!--    </div>-->
                                                      <!--    <div class="hue-map hue-map1">-->
                                                      <!--        <div class="hue-reticule hue-reticule1" style="top: 143.205px;"></div>-->
                                                      <!--    </div>-->
                                                      <!--  </div>-->
                                                      <!--</div>-->
                                                    </div>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <div class="load-svg">
                                                      </div>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </label>
                                        @endif
                                        
                                        <div class="row">
                                            @if($show_url == true)
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Đường dẫn <small>{{$noteUrl}}</small></label>
                                                    <input type="text" class="form-control form-control-sm" name="item_slide_url" placeholder="Đường dẫn">
                                                    <small class="error" style="color: red"></small>
                                                </div>
                                            </div>
                                            @endif
                                            
                                            @if($show_title_url == true)
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Title Đường dẫn</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                           name="item_slide_title_url" placeholder="Title Đường dẫn">
                                                   <small class="error" style="color: red"></small>
                                                </div>
                                            </div>
                                            @endif
                                            
                                            @if($show_icon == true)
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Icon</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                           name="item_slide_icon" placeholder="Icon">
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="button mt-3">
                    <button type="button" class="w-100 btn btn-danger btn-wide btn-add-item">Thêm</button>
                </div>
            </div>
        </div>
    </div>
</div>

<template id="temp_slides">
    <div class="card" id="item-_KEY_">
        <div class="card-header">
            <div class="card-title font-weight-bold collapsed" data-toggle="collapse" data-target="#item-target-_KEY_"
                 aria-expanded="true" aria-controls="item-target-_KEY_">
                <svg style="width: 30px;height: 30px;margin-right: 10px;"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                     width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                     class="kt-svg-icon">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon id="Shape" points="0 0 24 0 24 24 0 24"/>
                        <rect id="Rectangle-25" fill="#000000" opacity="0.3" x="2" y="4" width="20"
                              height="16" rx="2"/>
                        <polygon id="Path" fill="#000000" opacity="0.3"
                                 points="4 20 10.5 11 17 20"/>
                        <polygon id="Path-Copy" fill="#000000" points="11 20 15.5 14 20 20"/>
                        <circle id="Oval-76" fill="#000000" opacity="0.3" cx="18.5" cy="8.5"
                                r="1.5"/>
                    </g>
                </svg>
                <span class="item-block-text">Không có tiêu đề</span>
            </div>
        </div>
        <div id="item-target-_KEY_" class="collapse show" aria-labelledby="#item-_KEY_" data-parent="#item-_KEY_"
             style="">
            <div class="card-body">
                <form id="form-item-_KEY_">
                    @if($show_title == true)
                    <div class="form-group">
                        <label>Tiêu đề</label>
                        <input type="text" class="form-control item-title" name="item_slide_title"
                               placeholder="Title">
                    </div>
                    @endif
                    
                    @if($show_desc == true)
                    <div class="form-group">
                        <label for="exampleTextarea">Mô tả</label>
                        <textarea class="form-control" id="item_slide_desc" name="item_slide_desc"
                                  rows="5"></textarea>
                    </div>
                    @endif
                    
                    @if($show_value == true)
                    <div class="form-group">
                        <label>{{$text_value}}</label>
                        <input type="text" class="form-control" name="item_slide_value"
                               placeholder="{{$text_value}}">
                    </div>
                    @endif
                    
                    @if($show_sort == true)
                    <div class="form-group">
                        <label>Thứ tự sắp xếp</label>
                        <input type="number" class="form-control" name="item_slide_sort"
                               placeholder="Thứ tự sắp xếp" value="">
                    </div>
                    @endif
                    
                    @if($show_role == true)
                    <div class="form-group">
                        <label>Chức vụ</label>
                        <input type="text" class="form-control" name="item_slide_role"
                               placeholder="Chức vụ">
                    </div>
                    @endif
                            
                    @if($show_infor == true)
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Zalo</label>
                                <input type="text" class="form-control" name="item_slide_zalo" value=""
                                       placeholder="Tài khoản Zalo">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Skype</label>
                                <input type="text" class="form-control" name="item_slide_skype" value=""
                                       placeholder="Tài khoản Skype">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" class="form-control" name="item_slide_email" value=""
                                       placeholder="Tài khoản Email">
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if($show_img == true)
                    <label class="kt-option">
                      <span class="kt-option__control">
                          <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                              <input type="radio" name="imgorsvg" class="imgorsvg" checked="" value="image">
                            <span></span>
                          </span>
                      </span>
                      <div class="kt-option__label">
                        <div class="form-group">
                          Upload ảnh
                        </div>
                        <div class="box-image">
                          <div class="form-group">
                              <label for="module_description">Đường dẫn ảnh <small>{{$noteUrlImg}}</small></label>
                              <div class="input-group select-banner">
                                 <span class="input-group-btn">
                                    <a data-input="item_slide_image__KEY_"
                                       class="btn btn-primary lfm-upload-image">
                                          <i class="flaticon-upload"></i>
                                    </a>
                                 </span>
                                  <input id="item_slide_image__KEY_" class="form-control"
                                         type="text"
                                         name="item_slide_image" value=""
                                         placeholder="Ảnh background">
                              </div>
                              <small class="error" style="color: red"></small>
                          </div>
                          <div class="form-group">
                              <div class="row">
                                  <div class="col-md-6">
                                      <label>Image Alt</label>
                                      <input type="text" class="form-control form-control-sm"
                                             name="item_slide_image_alt"
                                             value=""
                                             placeholder="Image Alt">
                                  </div>
                                  <div class="col-md-6">
                                      <label>Image Title</label>
                                      <input type="text" class="form-control form-control-sm"
                                             name="item_slide_image_title"
                                             value=""
                                             placeholder="Image Title">
                                  </div>
                              </div>
                          </div>
                        </div>
                      </div>
                    </label>
                    @endif
                    
                    @if($show_svg == true)
                    <label class="kt-option">
                      <span class="kt-option__control">
                          <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                              <input type="radio" name="imgorsvg" class="imgorsvg" value="svg">
                            <span></span>
                          </span>
                      </span>
                      <div class="kt-option__label">
                        <div class="form-group">
                          Svg
                        </div>
                        <div class="box-svg hidden" data-key="_KEY_">
                          <div class="form-group">
                            <div class="row">
                              <div class="col-md-12">
                                  <label>Đường dẫn Svg</label>
                                  <input type="text" class="form-control form-control-sm item_slide_svg"
                                         name="item_slide_svg"
                                         value=""
                                         placeholder="Link svg">
                              </div>
                            </div>
                            <div class="row mt-3">
                              <div class="col-md-3">
                                  <label>Width svg (px)</label>
                                  <input type="number" class="form-control form-control-sm item_slide_svg_width"
                                         name="item_slide_svg_width" value=""
                                         placeholder="Width ảnh svg">
                              </div>
                              <div class="col-md-3">
                                  <label>Height svg (px)</label>
                                  <input type="number" class="form-control form-control-sm item_slide_svg_height"
                                         name="item_slide_svg_height" value=""
                                         placeholder="Height ảnh svg">
                              </div>
                              <div class="col-md-3 box-color">
                                <div class="row">
                                  <div class="col-md-6">
                                    <label>Màu svg</label>
                                    <input type="text" class="form-control form-control-sm item_slide_svg_color1"
                                         name="item_slide_svg_color"
                                         value=""
                                         placeholder="Màu ảnh svg">
                                  </div>
                                  <!--<div class="col-md-6">-->
                                  <!--  <div class="item-color">-->
                                  <!--    <div class="sv-map sv-map1">-->
                                  <!--        <div class="sv-reticule sv-reticule1" style="left: 363px; bottom: 363px;">-->
                                  <!--        </div>-->
                                  <!--    </div>-->
                                  <!--    <div class="hue-map hue-map1">-->
                                  <!--        <div class="hue-reticule hue-reticule1" style="top: 143.205px;"></div>-->
                                  <!--    </div>-->
                                  <!--  </div>-->
                                  <!--</div>-->
                                </div>
                              </div>
                              <div class="col-md-3">
                                  <div class="load-svg">
                                  </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </label>
                    @endif
                    
                    <div class="row">
                        @if($show_url == true)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Đường dẫn <small>{{$noteUrl}}</small></label>
                                <input type="text" class="form-control form-control-sm" name="item_slide_url" placeholder="Đường dẫn">
                               <small class="error" style="color: red"></small>
                            </div>
                        </div>
                        @endif
                        
                        @if($show_title_url == true)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Title Đường dẫn</label>
                                <input type="text" class="form-control form-control-sm"
                                       name="item_slide_title_url" placeholder="Title Đường dẫn">
                            </div>
                        </div>
                        @endif
                        
                        @if($show_icon == true)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Icon</label>
                                <input type="text" class="form-control form-control-sm"
                                       name="item_slide_icon" placeholder="Icon">
                            </div>
                        </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

