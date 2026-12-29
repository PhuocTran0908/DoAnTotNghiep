<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <span class="kt-portlet__head-icon kt-hide">
                <i class="la la-gear"></i>
            </span>
            <h3 class="kt-portlet__head-title font-weight-bold">
                Layout Kêu gọi hành động - Form
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if (isset($metadata) && !empty($metadata))
            @php
                // dd($metadata);
                // $position = $metadata->content_position;
                $media = json_decode($metadata->media_data);
                $show_name = $metadata->show_name ?? false;
                $show_phone = $metadata->show_phone ?? false;
                $show_guests = $metadata->show_guests ?? false;
                $show_date = $metadata->show_date ?? false;
                $show_time = $metadata->show_time ?? false;
                $is_required_name = $metadata->is_required_name ?? false;
                $is_required_phone = $metadata->is_required_phone ?? false;
                $is_required_guests = $metadata->is_required_guests ?? false;
                $is_required_date = $metadata->is_required_date ?? false;
                $is_required_time = $metadata->is_required_time ?? false;

                $is_placeholder_name = $metadata->is_placeholder_name ?? '';
                $is_placeholder_phone = $metadata->is_placeholder_phone ?? '';
                $is_placeholder_guests = $metadata->is_placeholder_guests ?? '';
                $is_placeholder_date = $metadata->is_placeholder_date ?? '';
                $is_placeholder_time = $metadata->is_placeholder_time ?? '';

            @endphp
            <form id="form-cta">
                {{-- <div class="form-group">
                    <label for="content_position">Vị trí biểu mẫu</label>
                    <select class="form-control" name="content_position" id="content_position">
                        <option value="1" @if ($position == 1) selected @endif>Bên trái</option>
                        <option value="2" @if ($position == 2) selected @endif>Bên phải</option>
                    </select>
                </div> --}}
                <div class="form-group">
                    <label for="config_form">Tuỳ chỉnh biểu mẫu</label>
                    <div class="row">
                        <div class="col-md-2 font-weight-bold">Họ và tên</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_name"
                                        @if ($show_name) checked @endif> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_name"
                                        @if ($is_required_name) checked @endif> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_name" value="{{ $is_placeholder_name }}"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Số điện thoại</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_phone"
                                        @if ($show_phone) checked @endif> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_phone"
                                        @if ($is_required_phone) checked @endif> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_phone" value="{{ $is_placeholder_phone }}"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Số lượng khách</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_guests"
                                        @if ($show_guests) checked @endif> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_guests"
                                        @if ($is_required_guests) checked @endif> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_guests" value="{{ $is_placeholder_guests }}"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Ngày</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_date"
                                        @if ($show_date) checked @endif> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_date"
                                        @if ($is_required_date) checked @endif> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_date" value="{{ $is_placeholder_date }}"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Thời gian</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_time"
                                        @if ($show_time) checked @endif> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_time"
                                        @if ($is_required_time) checked @endif> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_time" value="{{ $is_placeholder_time }}"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <h3>Media</h3>
                <div class="row">
                    <div class="col-md-12">
                        <label class="kt-option">
                            <span class="kt-option__control">
                                <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                    <input type="radio" name="media_type" checked
                                          value="image">
                                    <span></span>
                                </span>
                            </span>
                            <div class="kt-option__label">
                                <div class="form-group">
                                    <label for="gallery_content">Ảnh</label>
                                    <div class="input-group mt-3">
                                                   <span class="input-group-btn">
                                                      <a data-input="gallery_content"
                                                         class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                      </a>
                                                   </span>
                                        <input id="gallery_content" class="form-control" type="text"
                                               name="gallery_content"
                                               placeholder="Chọn 1 hoặc nhiều ảnh" disabled value="">
                                    </div>
                                </div>
                                @if (is_array($media) && count($media) > 0)
                                    <div class="row list-image">
                                        @foreach ($media as $key => $item)
                                            @php
                                                if (!isset($item->image) || empty($item->image)) continue;
                                                $image = $item->image;
                                                $alt = $item->alt;
                                                $title = $item->title;
                                                $url = $item->url ?? '';
                                            @endphp
                                            <div class="col-md-4 mt-1 item-image-block" datd-id="{{$key+1}}">
                                                <div class="border p-2">
                                                    <div class="close remove-item-list-image" data-id="{{$key+1}}">
                                                        <i class="fas fa-times"></i>
                                                    </div>
                                                    <div class="form-group">
                                                        <div id="image-{{$key+1}}-preview"
                                                             class="text-center preview-image">
                                                            @if (!empty($image))
                                                                <img src="{{$image}}" alt="{{$alt}}">
                                                            @endif
                                                        </div>
                                                        <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="image-{{$key+1}}"
                                                     data-preview="image-{{$key+1}}-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                            <input id="image-{{$key+1}}" class="form-control"
                                                                   type="text"
                                                                   name="image"
                                                                   placeholder="Ảnh sản phẩm" value="{{$image}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Alt</label>
                                                        <input type="text" id="image-alt-{{$key+1}}"
                                                               name="image_alt"
                                                               class="form-control"
                                                               placeholder="Alt ảnh" value="{{$alt}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Title</label>
                                                        <input type="text" id="image-title-{{$key+1}}"
                                                               name="image_title" class="form-control"
                                                               placeholder="Title ảnh" value="{{$title}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Url</label>
                                                        <input type="text" id="image-url-{{$key+1}}"
                                                               name="image_url" class="form-control"
                                                               placeholder="Đường dẫn" value="{{$url}}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="row list-image d-none">
                                    </div>
                                @endif
                            </div>
                        </label>
                    </div>
                </div> --}}
            </form>
        @else
            <form id="form-cta">
                {{-- <div class="form-group">
                    <label for="content_position">Vị trí biểu mẫu</label>
                    <select class="form-control" name="content_position" id="content_position">
                        <option value="1">Bên trái</option>
                        <option value="2">Bên phải</option>
                    </select>
                </div> --}}
                <div class="form-group">
                    <label for="config_form">Tuỳ chỉnh biểu mẫu</label>
                    <div class="row">
                        <div class="col-md-2 font-weight-bold">Họ và tên</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_name"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_name"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_name"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Số điện thoại</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_phone"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_phone"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_phone"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Số lượng khách</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_guests"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_guests"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_guests"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Ngày</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_date"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_date"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_date"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2 font-weight-bold">Thời gian</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_time"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_time"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <input type="text" name="is_placeholder_time"
                                    placeholder="Tên hiển thị ngoài giao diện" style="width:100%;border-radius:5px;">
                                <span></span>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="col-md-2 font-weight-bold">Email</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_email"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_email"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2 font-weight-bold">Địa chỉ</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_address"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_address"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2 font-weight-bold">Lời nhắn</div>
                        <div class="col-md-2">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="show_note"> Hiển thị
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="kt-checkbox-list">
                                <label class="kt-checkbox">
                                    <input type="checkbox" name="is_required_note"> Bắt buộc nhập
                                    <span></span>
                                </label>
                            </div>
                        </div>
                    </div> --}}
                </div>
                {{-- <h3>Media</h3>
                <div class="row">
                    <div class="col-md-12">
                        <label class="kt-option">
                            <span class="kt-option__control">
                                <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                    <input type="radio" name="media_type" checked value="image">
                                    <span></span>
                                </span>
                            </span>
                            <div class="kt-option__label">
                                <div class="form-group">
                                    <label for="gallery_content">Ảnh</label>
                                    <div class="input-group mt-3">
                                                   <span class="input-group-btn">
                                                      <a data-input="gallery_content"
                                                         class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                      </a>
                                                   </span>
                                        <input id="gallery_content" class="form-control" type="text"
                                               name="gallery_content"
                                               placeholder="Chọn 1 hoặc nhiều ảnh" disabled value="">
                                    </div>
                                </div>
                                <div class="row list-image d-none">
                                </div>
                            </div>
                        </label>
                    </div>
                </div> --}}
            </form>
        @endif
    </div>
</div>
