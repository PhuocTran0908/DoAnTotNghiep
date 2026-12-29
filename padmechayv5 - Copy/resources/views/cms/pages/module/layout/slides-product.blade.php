@push('myscript')
    <script>
        const type = "{{$type}}";
    </script>
    <script src="{{ asset('assets/cms/js/module-slides.js') }}"></script>
@endpush
<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">
                Dạng Slide {{$textType}}
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if(isset($metadata) == true && !empty($metadata) == true)
            @if(count($metadata)>0 && count($data) > 0)
                <div class="form-group">
                    <label for="category_id">Danh sách {{$textType}}</label>
                    <select class="form-control kt-select2" id="data_id" name="data_id"
                            multiple="multiple">
                        @foreach($data as $item)
                            @if($type == 'product')
                                @php
                                    $key = array_search($item->product_id, array_column($metadata[0], 'id'));
                                    if(is_numeric($key)){
                                        $check = 'selected';
                                    }else{
                                        $check = "";
                                    }
                                @endphp
                                <option
                                    value="{{$item->product_id}}"
                                    data-name="{{$item->product_name}}" {{$check}}>{{$item->product_name}}</option>
                            @elseif($type == "post")
                                @php
                                    $key = array_search($item->post_id, array_column($metadata[0], 'id'));
                                    if(is_numeric($key)){
                                        $check = 'selected';
                                    }else{
                                        $check = "";
                                    }
                                @endphp
                                <option
                                    value="{{$item->post_id}}"
                                    data-name="{{$item->post_title}}" {{$check}}>{{$item->post_title}}</option>
                            @elseif($type == "gallery")
                                @php
                                    $key = array_search($item->gallery_id, array_column($metadata[0], 'id'));
                                    if(is_numeric($key)){
                                        $check = 'selected';
                                    }else{
                                        $check = "";
                                    }
                                @endphp
                                <option
                                    value="{{$item->gallery_id}}"
                                    data-name="{{$item->gallery_title}}" {{$check}}>{{$item->gallery_title}}
                                    - {{$item->gallery_type}}</option>
                            @elseif($type == "seeding")
                                @php
                                    $key = array_search($item->seeding_id, array_column($metadata[0], 'id'));
                                    if(is_numeric($key)){
                                        $check = 'selected';
                                    }else{
                                        $check = "";
                                    }
                                @endphp
                                <option
                                    value="{{$item->seeding_id}}"
                                    data-name="{{$item->seeding_title}}" {{$check}}>{{$item->seeding_title}}
                                </option>
                            @elseif($type == "category")
                                @php
                                    $check = "";
                                    if (!isset($metadata[0]->item_slide_title)){
                                        $key = array_search($item->category_id, array_column($metadata[0], 'id'));
                                        if(is_numeric($key)){
                                            $check = 'selected';
                                        }
                                    }
                                @endphp
                                <option
                                    value="{{$item->category_id}}"
                                    data-name="{{$item->category_title}}" {{$check}}>{{$item->category_title}}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                @if(!isset($metadata[0]->item_slide_title))
                    <div class="list-item dd">
                        <ol class="dd-list">
                            @foreach($metadata[0] as $item)
                                <li class="dd-item dd3-item" data-id="{{$item->id}}">
                                    <div class="dd-handle dd3-handle">Drag</div>
                                    @if($type === "product")
                                        @if(!empty(\App\Models\Cms_products::getNameProductById($item->id)))
                                            <div
                                                class="dd3-content">{{ \App\Models\Cms_products::getNameProductById($item->id) }}</div>
                                        @endif
                                    @elseif($type === "post")
                                        @if(!empty(\App\Models\Cms_post::getNamePostById($item->id)))
                                            <div
                                                class="dd3-content">{{ \App\Models\Cms_post::getNamePostById($item->id) }}</div>
                                        @endif
                                    @elseif($type === "gallery")
                                        @if(!empty(\App\Models\Cms_gallery::getNameGalleryById($item->id)))
                                            <div
                                                class="dd3-content">{{ \App\Models\Cms_gallery::getNameGalleryById($item->id) }}</div>
                                        @endif
                                    @elseif($type === "seeding")
                                        @if(!empty(\App\Models\Cms_seeding::getNameGalleryById($item->id)))
                                            <div
                                                class="dd3-content">{{ \App\Models\Cms_seeding::getNameGalleryById($item->id) }}</div>
                                        @endif
                                    @elseif($type == "category")
                                        @if(!empty(\App\Models\Cms_category::getNameCategoryById($item->id)))
                                            <div
                                                class="dd3-content">{{ \App\Models\Cms_category::getNameCategoryById($item->id) }}</div>
                                        @endif
                                    @endif
                                    <div class="close-dd position-absolute" data-id="{{$item->id}}"><i
                                            class="fas fa-times"></i></div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    <hr>
                    <div class="list-item-block row">
                        @if($type == 'product')
                            @foreach($metadata[0] as $item)
                                @php
                                    $checkAr = [];
                                    if (!empty($item->badge)){
                                        $checkAr = explode(',',$item->badge);
                                    }
                                @endphp
                                <div class="col-md-3 mt-2">
                                    <div class="block-item-{{$item->id}} border p-3" data-id="{{$item->id}}">
                                        <form id="form-block-item-{{$item->id}}">
                                            <div class="form-group">
                                                <label>Gắn nút cho sản phẩm
                                                    <strong>{{ \App\Models\Cms_products::getNameProductById($item->id) }}</strong></label>
                                                <div class="kt-checkbox-list">
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('new',$checkAr)) checked @endif value="new">Mới
                                                        <span></span>
                                                    </label>
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('hot',$checkAr)) checked @endif value="hot">Hot
                                                        <span></span>
                                                    </label>
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('selling',$checkAr)) checked
                                                               @endif value="selling">Bán chạy
                                                        <span></span>
                                                    </label>
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('highlight',$checkAr)) checked
                                                               @endif value="highlight">Nổi bật
                                                        <span></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        @elseif($type == 'post')
                            @foreach($metadata[0] as $item)
                                @php
                                    $checkAr = [];
                                    if (!empty($item->badge)){
                                        $checkAr = explode(',',$item->badge);
                                    }
                                @endphp
                                <div class="col-md-3 mt-2">
                                    <div class="block-item-{{$item->id}} border p-3" data-id="{{$item->id}}">
                                        <form id="form-block-item-{{$item->id}}">
                                            <div class="form-group">
                                                <label>Gắn nút cho bài viết
                                                    <strong>{{ \App\Models\Cms_post::getNamePostById($item->id) }}</strong></label>
                                                <div class="kt-checkbox-list">
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('new',$checkAr)) checked @endif value="new">Mới
                                                        <span></span>
                                                    </label>
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('hot',$checkAr)) checked @endif value="hot">Xem
                                                        nhiều
                                                        <span></span>
                                                    </label>
                                                    <label class="kt-checkbox kt-checkbox--brand">
                                                        <input type="checkbox" name="badgeItem"
                                                               @if(in_array('highlight',$checkAr)) checked
                                                               @endif value="highlight">Nổi bật
                                                        <span></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endif
            @endif
        @else
            <div class="form-group">
                <label for="category_id">Danh sách {{$textType}}</label>
                <select class="form-control kt-select2" id="data_id" name="data_id"
                        multiple="multiple">
                    @foreach($data as $item)
                        @if($type == 'product')
                            <option
                                value="{{$item->product_id}}"
                                data-name="{{$item->product_name}}">{{$item->product_name}}</option>
                        @elseif($type == "post")
                            <option
                                value="{{$item->post_id}}"
                                data-name="{{$item->post_title}}">{{$item->post_title}}</option>
                        @elseif($type == "gallery")
                            <option
                                value="{{$item->gallery_id}}"
                                data-name="{{$item->gallery_title}}">{{$item->gallery_title}}
                                - {{$item->gallery_type}}</option>
                        @elseif($type == "seeding")
                            <option
                                value="{{$item->seeding_id}}"
                                data-name="{{$item->seeding_title}}">{{$item->seeding_title}}
                            </option>
                        @elseif($type == "category")
                            <option
                                value="{{$item->category_id}}"
                                data-name="{{$item->category_title}}">{{$item->category_title}}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="list-item dd">
                <ol class="dd-list">
                </ol>
            </div>
            <hr>
            <div class="list-item-block row">
            </div>
        @endif
    </div>
</div>


@if($type == 'category')
    <div class="kt-portlet">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Hoặc nhập thủ công
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="row">
                <div class="col-md-12">
                    <div class="accordion accordion-solid accordion-toggle-plus" id="slides-block">
                        @if(isset($metadata) == true && !empty($metadata) == true && count($metadata)>0 && isset($metadata[0]->item_slide_title))
                            @foreach($metadata as $key => $item)
                                @php
                                    $item_slide_title = $item->item_slide_title ?? '';
                                    $item_slide_desc = $item->item_slide_desc ?? '';
                                    $item_slide_image = $item->item_slide_image ?? '';
                                    $item_slide_image_alt = $item->item_slide_image_alt ?? '';
                                    $item_slide_image_title = $item->item_slide_image_title ?? '';
                                    $item_slide_value = $item->item_slide_value ?? '';
                                    $item_slide_url = $item->item_slide_url ?? '' ;
                                    $item_slide_title_url = $item->item_slide_title_url ?? "";
                                    $item_slide_icon = $item->item_slide_icon ?? "";
                                @endphp
                                <div class="card item-slide-block" id="item-{{$key+1}}">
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
                                                    <circle id="Oval-76" fill="#000000" opacity="0.3" cx="18.5"
                                                            cy="8.5"
                                                            r="1.5"/>
                                                </g>
                                            </svg>
                                            {{$item_slide_title ?? 'Không có tiêu đề'}}
                                            <div class="remove-item-slide">Xoá</div>
                                        </div>
                                    </div>
                                    <div id="item-target-{{$key+1}}" class="collapse"
                                         aria-labelledby="#item-{{$key+1}}"
                                         data-parent="#item-{{$key+1}}"
                                         style="">
                                        <div class="card-body">
                                            <form id="form-item-{{$key+1}}">
                                                <div class="form-group">
                                                    <label>Tiêu đề</label>
                                                    <input type="text" class="form-control" name="item_slide_title"
                                                           placeholder="Title" value="{{$item_slide_title}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="exampleTextarea">Mô tả</label>
                                                    <textarea class="form-control" id="item_slide_desc"
                                                              name="item_slide_desc"
                                                              rows="5">{{$item_slide_desc}}</textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label>Giá trị</label>
                                                    <input type="text" class="form-control" name="item_slide_value"
                                                           placeholder="Giá trị" value="{{$item_slide_value}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="module_description">Đường dẫn ảnh</label>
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
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Đường dẫn</label>
                                                            <input type="text" class="form-control form-control-sm"
                                                                   name="item_slide_url" value="{{$item_slide_url}}"
                                                                   placeholder="Đường dẫn">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Title Đường dẫn</label>
                                                            <input type="text" class="form-control form-control-sm"
                                                                   name="item_slide_title_url"
                                                                   value="{{$item_slide_title_url}}"
                                                                   placeholder="Title Đường dẫn">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Icon</label>
                                                            <input type="text" class="form-control form-control-sm"
                                                                   name="item_slide_icon"
                                                                   value="{{$item_slide_icon}}" placeholder="Icon">
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="card" id="item-1">
                                <div class="card-header">
                                    <div class="card-title font-weight-bold collapsed" data-toggle="collapse"
                                         data-target="#item-target-1"
                                         aria-expanded="true" aria-controls="item-target-1">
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
                                                <polygon id="Path-Copy" fill="#000000" points="11 20 15.5 14 20 20"/>
                                                <circle id="Oval-76" fill="#000000" opacity="0.3" cx="18.5" cy="8.5"
                                                        r="1.5"/>
                                            </g>
                                        </svg>
                                        <span class="item-block-text">Không có tiêu đề</span>
                                    </div>
                                </div>
                                <div id="item-target-1" class="collapse show" aria-labelledby="#item-1"
                                     data-parent="#item-1"
                                     style="">
                                    <div class="card-body">
                                        <form id="form-item-1">
                                            <div class="form-group">
                                                <label>Tiêu đề</label>
                                                <input type="text" class="form-control item-title"
                                                       name="item_slide_title"
                                                       placeholder="Title">
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleTextarea">Mô tả</label>
                                                <textarea class="form-control" id="item_slide_desc"
                                                          name="item_slide_desc"
                                                          rows="5"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Giá trị</label>
                                                <input type="text" class="form-control" name="item_slide_value"
                                                       placeholder="Giá trị">
                                            </div>
                                            <div class="form-group">
                                                <label for="module_description">Đường dẫn ảnh</label>
                                                <div class="input-group select-banner">
                                               <span class="input-group-btn">
                                                  <a data-input="item_slide_image_1"
                                                     class="btn btn-primary lfm-upload-image">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                    <input id="item_slide_image_1" class="form-control" type="text"
                                                           name="item_slide_image" placeholder="Ảnh background">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label>Image Alt</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="item_slide_image_alt" placeholder="Image Alt">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Image Title</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="item_slide_image_title" placeholder="Image Title">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Đường dẫn</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="item_slide_url" placeholder="Đường dẫn">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Title Đường dẫn</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="item_slide_title_url"
                                                               placeholder="Title Đường dẫn">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Icon</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="item_slide_icon" placeholder="Icon">
                                                    </div>
                                                </div>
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
@endif
