@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        }
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    @if(!empty($metadata))
        <section class="module-after-sale" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <section class="services after-sale-module section-block d-none-mb" data-module="{{$module->module_id}}">
                    <div class="_head">
                        <h2 class="h2 text-uppercase font-weight-bold">{{$module->module_title}}</h2>
                        <div class="desc">
                            {!! $module->module_description !!}
                        </div>
                    </div>
                    <div class="_body">
                        <div class="container">
                            <div class="row">
                                @foreach($metadata as $item)
                                    <div class="col-md-4 col-12">
                                        <div class="item mt-3">
                                            <div class="icon text-center p-3">
                                                {!! $item->item_slide_icon !!}
                                            </div>
                                            <div class="content">
                                                <div class="title">
                                                    <a title="{{$item->item_slide_title_url}}"
                                                       href="{{$item->item_slide_url}}">{{$item->item_slide_title}}</a>
                                                </div>
                                                <div class="desc">
                                                    {{$item->item_slide_desc}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    {!! renderCTAButton($module) !!}
                </section>
            </div>
        </section>
    @endif
@endif

