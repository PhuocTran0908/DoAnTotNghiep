@extends('cms.layout')

@push('mystyle')
    <link href="{{asset('assets/cta/style.css')}}" rel="stylesheet" type="text/css"/>
    <script>
        const urlList = "{{route('cms')}}";
        const urlConversions = "{{route('post.cta.conversions', 8)}}";
    </script>
@endpush

@push('myscript')
<script type="text/javascript">
    const clickSocial = '{{route("cta.clickSocial")}}';
    const urlSort = '{{route("post.cta.sort")}}';
    const statusCtaSocialLap = '{{route("post.cta.showLap")}}';
    const statusCtaSocialMb = '{{route("post.cta.showMb")}}';
    const delSocial = '{{route("post.cta.delete")}}';
    const urlPost = '{{route("post.cta.add")}}';
    const urlList = '{{route("cta.list")}}';
</script>
<script src="{{asset('assets/cta/style.js')}}" type="text/javascript"></script>
@endpush

@section('content')

@php
    $show_tempbtn = true;
@endphp

    @if($show_tempbtn == true)
    <div class="web-use-cta"></div>
    @endif

    <div class="detail-social kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor conversions-page">
@php
$conversions = explode(',', $item->metadata);
$aw_conversion_id = $conversions[0];
$conversion_label = $conversions[1];

$title = 'Chỉnh sửa';
$url_exit = route('cta.list');
$save_draft = false;
//$is_submit = true;
@endphp
@include('cms.temp-btn')
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-post" method="POST">
            @csrf
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon kt-hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Conversions Phone
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section__body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="aw_conversion_id" class="form-control" placeholder="aw_conversion_id" value="{{$aw_conversion_id ?? ''}}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="conversion_label" class="form-control" placeholder="conversion_label" value="{{$conversion_label ?? ''}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection