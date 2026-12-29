@if(isset($related_image_gallery) && count($related_image_gallery) > 0)
    <section class="related related-image">
        <div class="container">
            <div class="row">
                <div class="col-12 title-related">
                    <h2>Bộ sưu tập Ảnh liên quan</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 list-related">
                    <div class="row show-nav animated" data-animate="fadeInUp" data-relay="0" data-duration="1">
                    <!--<div class="show-nav width-90per js-carousel-3 owl-carousel owl-theme">-->
                    @foreach($related_image_gallery as $key => $gallery)
                        <div class="col-md-4 col-sm-6 col-12">
                        {!! renderItemGallery($gallery,$key) !!}
                        </div>
                    @endforeach
                    <!--</div>-->
                    </div>
                </div>
            </div> 
        </div>
    </section>
@endif

@if(isset($related_video_gallery) && count($related_video_gallery) > 0)
    <section class="related related-video">
        <div class="container">
            <!-- Sec Title -->
            <div class="row">
                <div class="col-12 title-related">
                    <h2>Bộ sưu tập Video liên quan</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 list-related">
                    <div class="row show-nav animated" data-animate="fadeInUp" data-relay="0" data-duration="1">
                        <!--<div class="show-nav width-90per js-carousel-3 owl-carousel owl-theme">  three-item-carousel-->
                        @foreach($related_video_gallery as $key => $gallery)
                            <div class="col-md-4 col-sm-6 col-12">
                            {!! renderItemGallery($gallery,$key) !!}
                            </div>
                        @endforeach
                    <!--</div>-->
                    </div>
                </div>
            </div> 
        </div>
    </section>
@endif