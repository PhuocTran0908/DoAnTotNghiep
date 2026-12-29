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

        // -----------------------
        $module_name_second = '';
        if(!empty($module->module_name_second)) $module_name_second = $module->module_name_second;
    @endphp
    @if(!empty($posts))
        <style>
          #pu8924 {
              width: 100%;
              display: flex;
              justify-content: space-evenly;
              flex-wrap: wrap;
              margin: 0 auto;
          }

          .item-post {
              flex-basis: 27%;
          }    
          .item-post > .post-thumb {
              height: 250px;
              overflow: hidden;
              border-radius: 10px 10px 0 0;
          }
          .item-post > .post-content {
              z-index: 520;
              position: relative;
              background-color: rgb(255, 255, 255);
              border-radius: 0px 0px 10px 10px;
              padding: 26px;
          }
          .item-post > .post-content > div:first-child {
              margin-top: 0;
          }
          .item-post > .post-content > div, .item-post > .post-content > a {
              margin-top: 10px;
          }
          .post-date{
              min-height: 15px;
              color: rgb(142, 142, 142);
              z-index: 503;
              position: relative;
              background-color: transparent;
          }
          .post-title{
              z-index: 507;
              position: relative;
              background-color: transparent;
              overflow: hidden;
              text-overflow: ellipsis;
              display: -webkit-box;
              -webkit-box-orient: vertical;
              -webkit-line-clamp: 1;
          }
          .post-desc{
              min-height: 72px;
              color: rgb(142, 142, 142);
              z-index: 511;
              position: relative;
              background-color: transparent;
              overflow: hidden;
              text-overflow: ellipsis;
              display: -webkit-box;
              -webkit-box-orient: vertical;
              -webkit-line-clamp: 3;
          }
          .post-url:hover{
              color: rgb(243, 33, 33);
          }
        </style>
        <section class="post-related" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
            <div style="margin-bottom: 26px;" class="h2 clearfix colelem shared_content" id="u8800-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8800-4_content">
                <h2 id="u8800-2">{{ $module_name_second }}</h2>
            </div>
            <div class="colelem shared_content" id="pu8924" data-content-guid="pu8924_content">
              @if (!empty($posts))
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
              <div class="item-post">
                  <div style="background-image: url({{ $image }})!important;" class="post-thumb museBGSize rounded-corners  shared_content"><!-- simple frame --></div>
                  <div class="post-content rounded-corners">
                      <div class="text-4 shared_content post-date">
                          <p>{{ $date }}</p>
                      </div>
                      <div class="h4 shared_content post-title">
                          <h4>{{ $title }}</h4>
                      </div>
                      <div class="text-2 shared_content post-desc">
                        {!! $brief !!}
                      </div>
                      <a title="{{ $title??'Padmechay' }}" href="{{ $url }}" class="nonblock nontext transition button-2 Link-Style-2 shared_content post-url">
                          <p id="u17552-2"><span id="u17552">Xem thêm</span></p>
                      </a>
                  </div>
              </div>
            @endforeach
              @endif
              
            </div>
        </section>
    @endif