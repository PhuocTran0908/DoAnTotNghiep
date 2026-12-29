@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        }
        
        $imageconcern = (isset($metadata) && !empty($metadata->imageconcern)) ? json_decode($metadata->imageconcern,true) : [];
        $media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
        $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;

        $db = false;
    @endphp
    @if(!empty($metadata))
        <section class="background-css staff-section" id="staff-block-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
            @if($back_color != '' && $back_img != '')
                <div class="background-over" style="{{$back_color}}"></div>
            @endif
            <div class="container">
                @if($db == true)
                @include('frontend.components.title_des_module')
                <div class="swiper-container staff-slide-{{$module->module_id}} animated" data-animate="fadeInLeft" data-delay=".6" data-duration="2">
                    <div class="staff-slider three-sliders swiper-wrapper">
                        @foreach($content_data as $item)
                            @php
                                $title = $item->item_slide_title;
                                $desc = $item->item_slide_desc ?? '';
                                $role = $item->item_slide_role;
                                $position = $item->item_slide_value;
                                $image = $item->item_slide_image ?? get_url_no_image('320x320');
                                $alt = $item->item_slide_image_alt;
                                $image_title = $item->item_slide_image_title;
                                $item_slide_zalo = $item->item_slide_zalo;
                                $item_slide_skype = $item->item_slide_skype;
                                $item_slide_email = $item->item_slide_email;
                            @endphp
                            <div class="swiper-slider item-team-member">
                                <div class="image">
                                    <img src="{{$image}}"
                                         alt="{{$alt}}" title="{{$image_title}}">
                                </div>
                                <div class="team_icons_wrapper">
                                    <div class="team-icons flex-center display-none">
                                        @if($item_slide_zalo != '')
                                        <div class="social-svg">
                                            <a href="{{$item_slide_zalo}}" title="{{$title}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-white" fill="#fff" viewBox="0 0 50 50" width="50px" height="50px"><path d="M 9 4 C 6.2504839 4 4 6.2504839 4 9 L 4 41 C 4 43.749516 6.2504839 46 9 46 L 41 46 C 43.749516 46 46 43.749516 46 41 L 46 9 C 46 6.2504839 43.749516 4 41 4 L 9 4 z M 9 6 L 15.576172 6 C 12.118043 9.5981082 10 14.323627 10 19.5 C 10 24.861353 12.268148 29.748596 15.949219 33.388672 C 15.815412 33.261195 15.988635 33.48288 16.005859 33.875 C 16.023639 34.279773 15.962689 34.835916 15.798828 35.386719 C 15.471108 36.488324 14.785653 37.503741 13.683594 37.871094 A 1.0001 1.0001 0 0 0 13.804688 39.800781 C 16.564391 40.352722 18.51646 39.521812 19.955078 38.861328 C 21.393696 38.200845 22.171033 37.756375 23.625 38.34375 A 1.0001 1.0001 0 0 0 23.636719 38.347656 C 26.359037 39.41176 29.356235 40 32.5 40 C 36.69732 40 40.631169 38.95117 44 37.123047 L 44 41 C 44 42.668484 42.668484 44 41 44 L 9 44 C 7.3315161 44 6 42.668484 6 41 L 6 9 C 6 7.3315161 7.3315161 6 9 6 z M 18.496094 6 L 41 6 C 42.668484 6 44 7.3315161 44 9 L 44 34.804688 C 40.72689 36.812719 36.774644 38 32.5 38 C 29.610147 38 26.863646 37.459407 24.375 36.488281 C 22.261967 35.634656 20.540725 36.391201 19.121094 37.042969 C 18.352251 37.395952 17.593707 37.689389 16.736328 37.851562 C 17.160501 37.246758 17.523335 36.600775 17.714844 35.957031 C 17.941109 35.196459 18.033096 34.45168 18.003906 33.787109 C 17.974816 33.12484 17.916946 32.518297 17.357422 31.96875 L 17.355469 31.966797 C 14.016928 28.665356 12 24.298743 12 19.5 C 12 14.177406 14.48618 9.3876296 18.496094 6 z M 32.984375 14.986328 A 1.0001 1.0001 0 0 0 32 16 L 32 25 A 1.0001 1.0001 0 1 0 34 25 L 34 16 A 1.0001 1.0001 0 0 0 32.984375 14.986328 z M 18 16 A 1.0001 1.0001 0 1 0 18 18 L 21.197266 18 L 17.152344 24.470703 A 1.0001 1.0001 0 0 0 18 26 L 23 26 A 1.0001 1.0001 0 1 0 23 24 L 19.802734 24 L 23.847656 17.529297 A 1.0001 1.0001 0 0 0 23 16 L 18 16 z M 29.984375 18.986328 A 1.0001 1.0001 0 0 0 29.162109 19.443359 C 28.664523 19.170123 28.103459 19 27.5 19 C 25.578848 19 24 20.578848 24 22.5 C 24 24.421152 25.578848 26 27.5 26 C 28.10285 26 28.662926 25.829365 29.160156 25.556641 A 1.0001 1.0001 0 0 0 31 25 L 31 22.5 L 31 20 A 1.0001 1.0001 0 0 0 29.984375 18.986328 z M 38.5 19 C 36.578848 19 35 20.578848 35 22.5 C 35 24.421152 36.578848 26 38.5 26 C 40.421152 26 42 24.421152 42 22.5 C 42 20.578848 40.421152 19 38.5 19 z M 27.5 21 C 28.340272 21 29 21.659728 29 22.5 C 29 23.340272 28.340272 24 27.5 24 C 26.659728 24 26 23.340272 26 22.5 C 26 21.659728 26.659728 21 27.5 21 z M 38.5 21 C 39.340272 21 40 21.659728 40 22.5 C 40 23.340272 39.340272 24 38.5 24 C 37.659728 24 37 23.340272 37 22.5 C 37 21.659728 37.659728 21 38.5 21 z"/></svg>
                                            </a>
                                        </div>
                                        @endif
                                        
                                        @if($item_slide_email != '')
                                        <div class="social-svg">
                                            <a href="{{$item_slide_email}}" title="{{$title}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-white" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                                <g>
                                                    <g>
                                                        <path d="M410.272,243.145c-3.63-4.486-10.211-5.179-14.695-1.548l-3.636,2.942c-4.485,3.631-5.177,10.211-1.546,14.696    c2.066,2.551,5.083,3.875,8.128,3.875c2.309,0,4.634-0.762,6.568-2.328l3.635-2.942    C413.21,254.209,413.903,247.63,410.272,243.145z"></path>
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <path d="M380.363,267.357c-3.63-4.486-10.211-5.179-14.695-1.549l-74.708,59.674c-4.485,3.631-5.177,10.21-1.546,14.695    c2.064,2.551,5.082,3.875,8.127,3.875c2.309,0,4.634-0.762,6.568-2.327l74.708-59.674    C383.301,278.421,383.994,271.843,380.363,267.357z"></path>
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <path d="M449.742,62.685H62.258C27.929,62.685,0,90.614,0,124.942v262.117c0,34.329,27.929,62.257,62.258,62.257h387.484    c34.33,0,62.258-27.928,62.258-62.257V124.942C512,90.614,484.072,62.685,449.742,62.685z M419.912,83.582L255.859,216.19    L91.806,83.582H419.912z M428.126,428.418H83.592V184.382l165.712,133.49c3.826,3.082,9.284,3.082,13.11,0l165.711-133.49V428.418    z M491.102,387.058c0,22.806-18.554,41.359-41.36,41.359h-0.717v-265.87c0-4.023-2.309-7.688-5.939-9.425    c-3.632-1.738-7.934-1.235-11.065,1.288L255.859,296.318L79.697,154.41c-3.134-2.523-7.438-3.026-11.065-1.288    c-3.63,1.737-5.939,5.402-5.939,9.425v265.87h-0.436c-22.805,0.001-41.359-18.553-41.359-41.358V124.942    c0-21.626,16.688-39.418,37.861-41.2l190.532,154.012c1.915,1.549,4.242,2.323,6.568,2.323c2.327,0,4.653-0.774,6.568-2.323    L452.983,83.721c21.295,1.66,38.119,19.507,38.119,41.22V387.058z"></path>
                                                    </g>
                                                </g>
                                            </svg>
                                            </a>
                                        </div>
                                        @endif
                                        
                                        @if($item_slide_skype != '')
                                        <div class="social-svg">
                                            <a href="{{$item_slide_skype}}" title="{{$title}}">
                                            <svg class="skype-svg text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 49.195 49.195" style="enable-background:new 0 0 49.195 49.195;" xml:space="preserve">
                                            <g>
                                                <g>
                                                    <path d="M30.757,21.106l-0.1-0.023c-5.739-1.025-9.104-2.565-9.113-2.565c0,0,0,0,0,0c-0.559-0.317-1.235-0.815-1.287-1.384    c-0.047-0.518,0.425-1.079,0.668-1.309c5.583-2.843,8.056,0.639,8.16,0.79c1.567,2.316,3.169,3.584,4.761,3.77    c1.384,0.16,2.221-0.568,2.293-0.635c1.15-1.009,1.734-2.19,1.736-3.508c0.004-2.557-2.28-4.605-2.357-4.673    c-6.688-6.234-17.094-2.658-17.518-2.506c-8.427,2.831-6.673,10.743-6.655,10.822l0.033,0.111    c2.495,6.903,13.004,7.799,13.45,7.834c5.022,0.397,5.234,2.798,5.243,2.933c0.181,2.528-4.259,3.277-4.884,3.37    c-4.383-0.244-5.414-1.952-5.415-1.952c0,0,0,0,0,0l-0.102-0.167c-2.292-3.032-3.185-4.084-5.142-4.134    c-1.64-0.054-2.598,0.614-3.117,1.174c-1.311,1.413-1.142,3.5-1.119,3.733l0.023,0.131c1.931,8.077,12.548,7.991,12.926,7.985    c0.62,0.038,1.215,0.056,1.788,0.056c13.295,0,14.206-9.661,14.212-9.745C39.816,25.307,33.943,22.019,30.757,21.106z     M37.251,31.042c-0.027,0.354-0.832,8.66-13.964,7.865c-0.096-0.003-9.392,0.065-11.006-6.374    c-0.012-0.264-0.027-1.444,0.598-2.117c0.352-0.379,0.877-0.56,1.599-0.535c0.909,0.023,1.29,0.291,3.556,3.284    c0.329,0.565,1.915,2.708,7.146,2.971l0.082,0.004l0.081-0.009c2.623-0.298,6.99-1.793,6.727-5.455    c-0.003-0.175-0.148-4.292-7.084-4.84c-0.096-0.007-9.599-0.812-11.704-6.461c-0.136-0.648-1.108-6.245,5.371-8.421    c0.097-0.034,9.693-3.338,15.521,2.095c0.476,0.425,1.71,1.829,1.704,3.197c-0.003,0.727-0.349,1.382-1.074,2.019    c-0.002,0.001-0.278,0.185-0.725,0.136c-0.556-0.065-1.729-0.528-3.331-2.896c-0.035-0.052-3.555-5.189-10.852-1.396l-0.17,0.112    c-0.165,0.134-1.605,1.361-1.461,3.078c0.098,1.157,0.869,2.153,2.362,2.997c0.145,0.067,3.596,1.665,9.621,2.747    C30.863,23.233,37.786,25.525,37.251,31.042z"/>
                                                    <path d="M47.97,28.878c0.351-1.937,1.819-12.481-6.029-20.194c-0.628-0.735-7.77-8.683-20.948-6.888    C19.237,0.884,10.867-2.865,3.798,4.288C3.732,4.356-2.653,11.174,1.67,19.956c-0.312,1.398-1.109,6.262,1.17,12.228    c0.123,0.442,3.143,10.861,14.564,14.266c0.207,0.079,5.072,1.904,11.366,1.34c0.838,0.373,3.446,1.404,6.637,1.404    c3.031,0,6.586-0.93,9.651-4.24C45.486,44.52,51.376,38.296,47.97,28.878z M43.626,43.559l-0.025,0.026    c-5.923,6.412-13.864,2.467-14.199,2.295l-0.264-0.135l-0.292,0.029c-5.934,0.591-10.682-1.175-10.798-1.217    C7.64,41.453,4.794,31.744,4.738,31.56C2.306,25.183,3.677,20.16,3.691,20.112l0.111-0.384l-0.185-0.354    c-3.988-7.652,1.396-13.46,1.615-13.691c6.765-6.848,14.721-2.195,15.056-1.995l0.308,0.187l0.356-0.053    c12.581-1.857,19.212,5.854,19.487,6.182l0.07,0.076c7.725,7.557,5.473,18.561,5.449,18.671l-0.062,0.289l0.104,0.275    C49.202,37.788,43.856,43.327,43.626,43.559z"/>
                                                </g>
                                            </g>
                                            </svg>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="content">
                                    <div class="title color-primary">
                                        <strong>{{$title}}</strong> {{$role}}
                                        @if(!empty($position))
                                            <div class="personnel-position">{{$position}}</div>
                                        @endif
                                    </div>
                                    <div class="hr"></div>
                                    <div class="desc">
                                        {{$desc}}
                                    </div>
                                </div>
                            </div>
                        
                            @if(!empty($image) || !empty($role) || !empty($title))
                            <div class="col-md-6 col-xl-3">
                              <div class="tm-sc-staff staff-current-theme mb-30">
                                <div class="tm-staff">
                                    @if(!empty($image))
                                  <div class="thumb">
                                    <img class="w-100" src="{{$image}}" alt="Image">
                                  </div>
                                    @endif

                                    @if(!empty($title) || !empty($role))
                                    <div class="details text-center">
                                    @if(!empty($title))
                                    <h4 class="title text-white mt-0 mb-0">
                                        {{$title}}
                                    </h4>
                                    @endif
                                    @if(!empty($role))
                                    <h6 class="designation text-white font-weight-400 mt-0">{{$role}}</h6>
                                    @endif
                                    </div>
                                    @endif
                                </div>
                              </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination staff-slide-{{$module->module_id}}-pagination"></div>
                @endif
                <div class="section-title">
                  <div class="row">
                    <div class="col-lg-5">
                      <div class="tm-sc-section-title section-title mb-md-30">
                        <div class="title-wrapper">
                          <h6 class="subtitle text-theme-colored1 mb-10">Our Team Members</h6>
                          <h2 class="title text-white">Meet the Best Team Of Industrial Company</h2>
                        </div>
                      </div>
                    </div>
                    <div class="col"></div>
                    <div class="col-lg-5">
                      <p class="text-white mb-md-60">Lorem ipsum dolor sit am adipi we help you ensure everyone is in the right jobs sicing elit, sed do consulting firms Et leggings across the nation tempor.</p>
                    </div>
                  </div>
                </div>
                <div class="section-content">
                  <div class="row">
                    @for($i = 0; $i < 4; $i++)
                    @endfor
                  </div>
                </div>
            </div>

        </section>
        @push('myscript')
            <script>
                var personnel_{{$module->module_id}} = new Swiper('.staff-slide-{{$module->module_id}}', {
                    loop: true,
                    autoplay: {
                        delay: 5000
                    },
                    autoHeight: true,
                    pagination: {
                        el: '.personnel-slide-{{$module->module_id}}-pagination',
                    },
                    spaceBetween: 20,
                    breakpoints: {
                        320: {
                            slidesPerView: 1,
                        },
                        // when window width is >= 480px
                        400: {
                            slidesPerView: 2,
                        },
                        // when window width is >= 640px
                        640: {
                            slidesPerView: 3,
                        },
                        1024: {
                            slidesPerView: 3,
                        }
                    }
                })
            </script>
        @endpush
    @endif
@endif