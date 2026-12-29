@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $galleries = [];
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
            $ids = collect($metadata[0])->pluck('id')->toArray();
            $galleries = \App\Models\Cms_gallery::getListGallery($ids);
        }
    @endphp
    @if(!empty($galleries))
        <section class="gallery-section" data-module="{{$module->module_id}}" @if(!empty($module->module_background_color)) style="background-color: {{$module->module_background_color}} !important;" @endif>
            <div class="container">
                <div class="section-title">
                    <h2>{{$module->module_title}}</h2>
                </div>
                <div class="row mb-5">
                    @foreach($galleries as $key => $gallery)
                        {!! renderItemGallery($gallery,$key) !!}
                    @endforeach
                </div>
            </div>
            {!! renderCTAButton($module) !!}
        </section>
    @endif
@endif

