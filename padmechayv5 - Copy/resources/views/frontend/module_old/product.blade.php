@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $products = [];
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
            $ids = collect($metadata[0])->pluck('id')->toArray();
            $badges = collect($metadata[0])->pluck('badge')->toArray();
            $products = \App\Models\Cms_products::getListProductInModuleBlade($ids);
        }
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    @if(!empty($products))
        <section class="background-css mostviewed-product-area module-product-{{$module->module_id}} border-bottom pt--80 pb--60 pt-md--60 pb-md--50" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
            @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
            @endif
            <div class="container">
                @include('frontend.components.title_des_module')
                <div class="row no-gutters">
                    <div class="col-12">
                        <div class="product-carousel nav-top js-product-carousel-2">
                            @foreach($products as $product)
                                {!! renderItemProduct($product,$metadata[0]) !!}
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex-center mt-5 btn-active">
                {!! renderCTAButton($module) !!}
            </div>
        </section>
    @endif
@endif

