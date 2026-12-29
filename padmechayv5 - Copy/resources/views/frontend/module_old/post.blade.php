@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $posts = [];
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
            $ids = collect($metadata[0])->pluck('id')->toArray();
            $badges = collect($metadata[0])->pluck('badge')->toArray();
            $posts = \App\Models\Cms_post::getListPost($ids,['post_status' => 'published']);
        }
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    @if(!empty($posts))
        <section class="background-css post-section" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}" >
            @if($back_color != '' && $back_img != '')
                <div class="background-over" style="{{$back_color}}"></div>
            @endif
            <div class="container">
                <div class="row animated" data-animate="fadeInRight" data-delay="1" data-duration="2">
                    @if(!empty($module->module_name_second) || !empty($module->module_title))
                    <div class="col-lg-6">
                      <div class="tm-sc-section-title section-title mb-3">
                        <div class="title-wrapper">
                            @if(!empty($module->module_name_second))
                            <h6 class="title-icon-left text-theme-colored1 m-0">
                                {{$module->module_name_second ?? ''}}
                            </h6>
                            @endif
                            @if(!empty($module->module_title))
                            <h2 class="mt-0 mb-0 relative animated" data-animate="fadeInDown" data-delay=".1">
                                {{$module->module_title ?? ''}}
                            </h2>
                            @endif
                        </div>
                      </div>
                    </div>
                    @endif
                          
                    @if(!empty($module->module_description))
                    <div class="col-lg-12">
                      <div class="tm-sc-section-title section-title mb-0">
                        <div class="title-wrapper">
                            <div class="desc-section animated" data-animate="fadeInRight" data-delay=".2" data-duration="1">
                                {!! $module->module_description !!}
                            </div>
                        </div>
                      </div>
                    </div>
                    @endif
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="three-sliders">
                            @foreach($posts as $post)

                            @php
                              $title = $post->post_title ?? '';
                              $id = $post->post_id;
                              $slug = $post->post_slug;
                              $url = post_link($id, $slug);
                              $image = $post->post_thumbnail ?? get_url_no_image('200x150');
                              $alt = $post->post_thumbnail_alt ?? '';
                              $title_image = $post->post_thumbnail_title ?? '';
                              $view = $post->post_view ?? '';
                              $brief = strip_tags($post->post_brief) ?? '';
                              $date = timestamp2string($post->updated_at, 'd-m-Y') ?? '';
                              
                              $badges = $metadata[0];
                            @endphp

                              @if(!empty($post))
                              <div class="blog-style1-current-theme mb-lg-30">
                                <article class="post">
                                  @if(!empty($image))
                                  <div class="entry-header">
                                    <div class="post-thumb">
                                      <div class="thumb">

                                        @if(isset($badges) && !empty($badges))
                                            @php
                                            $badge = $badges[array_search($id, array_column($badges, 'id'))]->badge;
                                            @endphp
                    
                                            @if(!empty($badge))
                                                <div class='list-badge'>
                                                @php
                                                    $arrayBadge = explode(',', $badge);
                                                @endphp
                                                @foreach ($arrayBadge as $item_badge)
                                                    <span class='badge'>
                                                        {{badge_array('post')[$item_badge]}}
                                                    </span>
                                                @endforeach
                                                </div>
                                            @endif
                                        @endif
                                        <img class="w-100" src="{{$image}}" alt="{{$title}}">
                                      </div>
                                    </div>
                                  </div>
                                  @endif

                                  @if(!empty($title))
                                  <div class="entry-content">

                                    @if(!empty($date) || !empty($view))
                                    <div class="entry-meta">
                                      @if(!empty($date))
                                      <span class="admin-type mr-10">
                                        <i class="far fa-calendar-alt mr-10 text-theme-colored1"></i>
                                      {{$date}}
                                      </span>
                                      @endif
                                      @if(!empty($view))
                                      <span class="comments-type">
                                        <i class="far fa-eye mr-10 text-theme-colored1"></i>
                                        {{$view}} <span class="show-lg hidden-sm view">Lượt xem</span>
                                      </span>
                                      @endif
                                    </div>
                                    @endif

                                    <h4 class="entry-title mb-30">
                                      @if(!empty($url))
                                      <a href="{{$url}}" title="{{$title}}" rel="bookmark" class="two-text-line">
                                      @endif

                                        {{$title}}

                                      @if(!empty($url))
                                      </a>
                                      @endif
                                    </h4>

                                    @if(!empty($url))
                                    <a href="{{$url}}" title="{{$title}}" class="blog-link-btn">
                                    @endif
                                    
                                      <i class="fas fa-arrow-right"></i>

                                    @if(!empty($url))
                                    </a>
                                    @endif
                                    <div class="clearfix"></div>
                                  </div>
                                  @endif
                                </article>
                              </div>
                              @endif
                                {{--!! renderItemPost($post,$metadata[0]) !!--}}
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            {!! renderCTAButton($module) !!}
        </section>
    @endif
@endif