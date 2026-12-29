@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @push('mystyle')
        <link rel="stylesheet" href="{{asset('assets/frontend/css/seeding-facebook.css')}}">
    @endpush
    @push('myscript')
        {{--    <script src="{{asset('assets/frontend/js/seeding-facebook.js')}}"></script>--}}
    @endpush
    @php
        $seedings = [];
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
            $ids = collect($metadata[0])->pluck('id')->toArray();
            $seedings = \App\Models\Cms_seeding::getListSeeding($ids);
        }
    @endphp
    @if(!empty($seedings))
        @foreach($seedings as $seeding)
            @php
                $data = json_decode($seeding->seeding_content,false);
                $total_like = $data->total_like;
                $total_comment = $data->total_comment;
                $dataSeeding = json_decode($data->data,false);
            @endphp
            <section class="__seeding-block" data-module="{{$module->module_id}}"
                     @if(!empty($module->module_background_color)) style="background-color: {{$module->module_background_color}} !important;" @endif>
                <div class="container">
                    <div class="col-md-12" id="fbcomment">
                        <div class="button">
                            <div class="like btn-fb">
                                <i class="fa fa-thumbs-o-up" aria-hidden="true"></i>Thích
                            </div>
                            <div class="share btn-fb">
                                Chia sẻ
                            </div>
                            <div class="text">
                                <strong>{{empty($total_like) ? 6326 : $total_like}}</strong> người thích nội dung này
                            </div>
                        </div>
                        <div class="header_comment">
                            <div class="row">
                                <div class="col-md-6 col-6 text-left">
                                    <span class="count_comment">{{empty($total_comment) ? 1232 : $total_comment}} Bình luận</span>
                                </div>
                                <div class="col-md-6 col-6 text-right">
                                    <span class="sort_title">Sắp xếp theo</span>
                                    <select class="sort_by">
                                        <option>Top</option>
                                        <option>Mới nhất</option>
                                        <option>Cũ nhất</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="body_comment">
                            <div class="row">
                                <ul id="list_comment" class="col-md-12">
                                    <!-- Start List Comment 1 -->
                                    @foreach($dataSeeding as $item)
                                        <li class="box_result row">
                                            <div class="avatar_comment col-md-1 col-3">
                                                <img
                                                    src="{{$item->image ?? 'https://static.xx.fbcdn.net/rsrc.php/v1/yi/r/odA9sNLrE86.jpg'}}"
                                                    alt="{{$item->name}}"/>
                                            </div>
                                            <div class="result_comment col-md-11 col-9">
                                                <h4>{{$item->name}}</h4>
                                                <p>{{$item->content}}</p>
                                                <div class="tools_comment">
                                                    <a class="like" href="#">Thích</a>
                                                    <span aria-hidden="true"> · </span>
                                                    <i class="fa fa-thumbs-o-up"></i> <span
                                                        class="count">{{$item->like}}</span>
                                                    <span aria-hidden="true"> · </span>
                                                    <span>{{$item->time}}</span>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    @endif
@endif

