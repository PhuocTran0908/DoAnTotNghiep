@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@push('mystyle')
<style type="text/css">
    .section-commit {
        background-size: cover;
        background-repeat: no-repeat;
    }

    .section-commit .content {
        padding: 20px 0;
        color: #fff;
        width: 80%;
        margin: auto;
    }

    .section-commit .desc p {
        color: #fff;
    }

    .image-bottom {
        text-align: right;
        height: 5em;
        margin-top: 15px;
    }

    .image-bottom img {
        max-width: 100%;
        max-height: 100%;
    }
</style>
@endpush
@if(!empty($module))
    @php
        $metadata = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        }
        $background = (!empty($module->module_background)) ? $module->module_background : '';
        $content = (!empty($metadata->content_data)) ? $metadata->content_data : '';
        $image = (!empty($metadata->image)) ? $metadata->image : asset('assets/cms/media/no-image.png');
        $image_alt = (!empty($metadata->image_alt)) ? $metadata->image_alt : '';
        $image_title = (!empty($metadata->image_title)) ? $metadata->image_title : '';
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    @if(!empty($metadata))
        <section class="background-css section-commit" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <!-- <div class="_body"> -->
                    <div class="content animated" data-animate="zoomIn" data-delay=".5" data-duration="2">
                        <div class="desc">
                            {!! $content !!}
                        </div>
                        <div class="image-bottom">
                            <img src="{{$image}}" alt="{{$image_alt}}" title="{{$image_title}}">
                        </div>
                    </div>
                <!-- </div> -->
            </div>
        </section>
    @endif
@endif

