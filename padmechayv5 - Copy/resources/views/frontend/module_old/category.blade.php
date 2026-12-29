@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata);
        $categories = null;
        $description = $module->module_description;
        if (count($metadata) > 0){
            if (!isset($metadata[0]->item_slide_image)){
                $ids = collect($metadata[0])->pluck('id')->toArray();
                $categories = \App\Models\Cms_category::getCategoryById($ids);
            }
        }
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    <section class="category-section" id="category-section-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
            <div class="row justify-content-center">
                @if(!empty($categories) && count($categories) > 0)
                    @php
                        $countBlock = count($categories);
                        $blockText = ($countBlock%3 == 0) ? "col-md-4" : "col-md-3";
                    @endphp
                    @foreach($categories as $category)
                        @php
                            $image = $category->category_thumbnail ?? get_url_no_image('270x270');
                            $alt = $category->category_thumbnail_alt;
                            $title_image = $category->category_thumbnail_title;
                            $desc = strip_tags($category->category_content);
                            $url = category_link($category->category_id,$category->category_slug);
                            $title_url = $category->category_title;
                            $name = $category->category_title;
                        @endphp
                        <div class="{{$blockText}} col-6">
                            <a href="{{$url}}" title="{{$title_url}}" class="highlight-product">
                                <div class="image">
                                    <img src="{{$image}}" alt="{{$alt}}" title="{{$title_image}}">
                                </div>
                                <div class="content mt-2">
                                    <div class="name-product text-center">{{$name}}</div>
                                    {{$desc}}
                                </div>
                            </a>
                        </div>
                    @endforeach
                @elseif(count($metadata) > 0)
                    @php
                        $countBlock = count($metadata);
                        $blockText = ($countBlock%3 == 0) ? "col-md-4" : "col-md-3";
                    @endphp
                    @foreach($metadata as $item)
                        @php
                            $image = $item->item_slide_image ?? get_url_no_image('270x270');
                            $alt = $item->item_slide_image_alt;
                            $title_image = $item->item_slide_image_title;
                            $desc = $item->item_slide_desc;
                            $url = $item->item_slide_url;
                            $title_url = $item->item_slide_title_url;
                            $name =$item->item_slide_title;
                        @endphp
                        <div class="{{$blockText}} col-6">
                            <a href="{{$url}}" title="{{$title_url}}" class="highlight-product">
                                <div class="image">
                                    <img src="{{$image}}" alt="{{$alt}}" title="{{$title_image}}">
                                </div>
                                <div class="content mt-2">
                                    <div class="name-category text-center">{{$name}}</div>
                                    {{$desc}}
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endif

