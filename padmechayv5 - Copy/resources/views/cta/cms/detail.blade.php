@extends('cms.layout')

@push('mystyle')
<link href="{{asset('assets/cta/style.css')}}" rel="stylesheet" type="text/css"/>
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
$svg_messenger = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" color="#ffffff" version="1.1" x="0px" y="0px" viewBox="0 0 512.2 512.2" style="enable-background:new 0 0 512.2 512.2;" xml:space="preserve" width="25" height="25"> <g> <path d="M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54 c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2 c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5 c0.298-0.3,0.298-0.3,0.298-0.3c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501 c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798C322.301,240.1,311.8,245.8,301.601,251.2z M256.3,0.1 C96.7,0.1,0,121.9,0,239.499C0,304,31.3,362.2,91.3,412.3c0,118.621-0.3,18.027-0.3,84.8c0,5.4,2.701,10.199,7.5,12.9 c3.906,2.789,10.481,2.709,14.7,0.3c44.274-24.352,56.106-36.052,76.201-46.101c22.798,5.101,45.298,7.5,66.899,7.5 c139.499,0,255.9-105.899,255.9-235.8C512.2,90.1,378.1,0.1,256.3,0.1z M416.8,190.299L294.401,318.7 c-3.001,2.999-6.901,4.499-10.801,4.499c-3.6,0-7.5-1.199-10.199-3.898l-16.201-14.702c-13.799-12.299-27.9-24.899-41.1-38.399 c-30.3,17.1-100.499,54-103.799,55.499c-6.301,3.3-14.401,1.201-18.6-4.499c-4.2-6-3.9-14.101,1.199-19.2 c37.345-38.971,77.082-82.46,122.699-130.8c5.7-5.7,15-6,21-0.601l58.2,53.101c19.456-10.538,70.404-35.548,102.001-53.101 c6.599-3.3,14.7-1.8,19.2,4.2C422.5,176.8,421.901,184.899,416.8,190.299z M284.2,249.1L229.3,198.7 c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 c-10.8,5.4-21.301,11.1-31.5,16.5C295.901,254.199,288.999,253.6,284.2,249.1z M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1 L229.3,198.7c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7 c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7 c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7 c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7 c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 C322.301,240.1,311.8,245.8,301.601,251.2z M301.601,251.2c-5.7,2.999-12.601,2.401-17.401-2.1L229.3,198.7 c-16.8,17.699-33.6,35.7-50.7,54c12.9-6.899,23.701-13.2,29.401-16.5c0.298-0.3,0.298-0.3,0.298-0.3 c3.001-2.701,6.601-3.9,10.201-3.9c3.9,0,7.8,1.5,10.499,4.501c13.837,14.944,30.152,29.824,53.701,50.999l50.4-52.798 C322.301,240.1,311.8,245.8,301.601,251.2z"></path> </g></svg>';
$svg_zalo = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 460.1 436.6" color="#ffffff" width="25" height="25" style="fill: currentColor; "><style>.st0{fill:#fdfefe}.st1{fill:#fff}.st2{fill:#fff}.st3{fill:none;stroke:#0180c7;stroke-width:2;stroke-miterlimit:10}</style><title>logo-zalo-vector</title><path class="st0" d="M82.6 380.9c-1.8-.8-3.1-1.7-1-3.5 1.3-1 2.7-1.9 4.1-2.8 13.1-8.5 25.4-17.8 33.5-31.5 6.8-11.4 5.7-18.1-2.8-26.5C69 269.2 48.2 212.5 58.6 145.5 64.5 107.7 81.8 75 107 46.6c15.2-17.2 33.3-31.1 53.1-42.7 1.2-.7 2.9-.9 3.1-2.7-.4-1-1.1-.7-1.7-.7-33.7 0-67.4-.7-101 .2C28.3 1.7.5 26.6.6 62.3c.2 104.3 0 208.6 0 313 0 32.4 24.7 59.5 57 60.7 27.3 1.1 54.6.2 82 .1 2 .1 4 .2 6 .2H290c36 0 72 .2 108 0 33.4 0 60.5-27 60.5-60.3v-.6-58.5c0-1.4.5-2.9-.4-4.4-1.8.1-2.5 1.6-3.5 2.6-19.4 19.5-42.3 35.2-67.4 46.3-61.5 27.1-124.1 29-187.6 7.2-5.5-2-11.5-2.2-17.2-.8-8.4 2.1-16.7 4.6-25 7.1-24.4 7.6-49.3 11-74.8 6zm72.5-168.5c1.7-2.2 2.6-3.5 3.6-4.8 13.1-16.6 26.2-33.2 39.3-49.9 3.8-4.8 7.6-9.7 10-15.5 2.8-6.6-.2-12.8-7-15.2-3-.9-6.2-1.3-9.4-1.1-17.8-.1-35.7-.1-53.5 0-2.5 0-5 .3-7.4.9-5.6 1.4-9 7.1-7.6 12.8 1 3.8 4 6.8 7.8 7.7 2.4.6 4.9.9 7.4.8 10.8.1 21.7 0 32.5.1 1.2 0 2.7-.8 3.6 1-.9 1.2-1.8 2.4-2.7 3.5-15.5 19.6-30.9 39.3-46.4 58.9-3.8 4.9-5.8 10.3-3 16.3s8.5 7.1 14.3 7.5c4.6.3 9.3.1 14 .1 16.2 0 32.3.1 48.5-.1 8.6-.1 13.2-5.3 12.3-13.3-.7-6.3-5-9.6-13-9.7-14.1-.1-28.2 0-43.3 0zm116-52.6c-12.5-10.9-26.3-11.6-39.8-3.6-16.4 9.6-22.4 25.3-20.4 43.5 1.9 17 9.3 30.9 27.1 36.6 11.1 3.6 21.4 2.3 30.5-5.1 2.4-1.9 3.1-1.5 4.8.6 3.3 4.2 9 5.8 14 3.9 5-1.5 8.3-6.1 8.3-11.3.1-20 .2-40 0-60-.1-8-7.6-13.1-15.4-11.5-4.3.9-6.7 3.8-9.1 6.9zm69.3 37.1c-.4 25 20.3 43.9 46.3 41.3 23.9-2.4 39.4-20.3 38.6-45.6-.8-25-19.4-42.1-44.9-41.3-23.9.7-40.8 19.9-40 45.6zm-8.8-19.9c0-15.7.1-31.3 0-47 0-8-5.1-13-12.7-12.9-7.4.1-12.3 5.1-12.4 12.8-.1 4.7 0 9.3 0 14v79.5c0 6.2 3.8 11.6 8.8 12.9 6.9 1.9 14-2.2 15.8-9.1.3-1.2.5-2.4.4-3.7.2-15.5.1-31 .1-46.5z"></path><path class="st1" d="M139.5 436.2c-27.3 0-54.7.9-82-.1-32.3-1.3-57-28.4-57-60.7 0-104.3.2-208.6 0-313C.5 26.7 28.4 1.8 60.5.9c33.6-.9 67.3-.2 101-.2.6 0 1.4-.3 1.7.7-.2 1.8-2 2-3.1 2.7-19.8 11.6-37.9 25.5-53.1 42.7-25.1 28.4-42.5 61-48.4 98.9-10.4 66.9 10.5 123.7 57.8 171.1 8.4 8.5 9.5 15.1 2.8 26.5-8.1 13.7-20.4 23-33.5 31.5-1.4.8-2.8 1.8-4.2 2.7-2.1 1.8-.8 2.7 1 3.5.4.9.9 1.7 1.5 2.5 11.5 10.2 22.4 21.1 33.7 31.5 5.3 4.9 10.6 10 15.7 15.1 2.1 1.9 5.6 2.5 6.1 6.1z"></path><path class="st2" d="M139.5 436.2c-.5-3.5-4-4.1-6.1-6.2-5.1-5.2-10.4-10.2-15.7-15.1-11.3-10.4-22.2-21.3-33.7-31.5-.6-.8-1.1-1.6-1.5-2.5 25.5 5 50.4 1.6 74.9-5.9 8.3-2.5 16.6-5 25-7.1 5.7-1.5 11.7-1.2 17.2.8 63.4 21.8 126 19.8 187.6-7.2 25.1-11.1 48-26.7 67.4-46.2 1-1 1.7-2.5 3.5-2.6.9 1.4.4 2.9.4 4.4v58.5c.2 33.4-26.6 60.6-60 60.9h-.5c-36 .2-72 0-108 0H145.5c-2-.2-4-.3-6-.3z"></path><path class="st1" d="M155.1 212.4c15.1 0 29.3-.1 43.4 0 7.9.1 12.2 3.4 13 9.7.9 7.9-3.7 13.2-12.3 13.3-16.2.2-32.3.1-48.5.1-4.7 0-9.3.2-14-.1-5.8-.3-11.5-1.5-14.3-7.5s-.8-11.4 3-16.3c15.4-19.6 30.9-39.3 46.4-58.9.9-1.2 1.8-2.4 2.7-3.5-1-1.7-2.4-.9-3.6-1-10.8-.1-21.7 0-32.5-.1-2.5 0-5-.3-7.4-.8-5.7-1.3-9.2-7-7.9-12.6.9-3.8 3.9-6.9 7.7-7.8 2.4-.6 4.9-.9 7.4-.9 17.8-.1 35.7-.1 53.5 0 3.2-.1 6.3.3 9.4 1.1 6.8 2.3 9.7 8.6 7 15.2-2.4 5.7-6.2 10.6-10 15.5-13.1 16.7-26.2 33.3-39.3 49.8-1.1 1.3-2.1 2.6-3.7 4.8z"></path><path class="st1" d="M271.1 159.8c2.4-3.1 4.9-6 9-6.8 7.9-1.6 15.3 3.5 15.4 11.5.3 20 .2 40 0 60 0 5.2-3.4 9.8-8.3 11.3-5 1.9-10.7.4-14-3.9-1.7-2.1-2.4-2.5-4.8-.6-9.1 7.4-19.4 8.7-30.5 5.1-17.8-5.8-25.1-19.7-27.1-36.6-2.1-18.3 4-33.9 20.4-43.5 13.6-8.1 27.4-7.4 39.9 3.5zm-35.4 36.5c.2 4.4 1.6 8.6 4.2 12.1 5.4 7.2 15.7 8.7 23 3.3 1.2-.9 2.3-2 3.3-3.3 5.6-7.6 5.6-20.1 0-27.7-2.8-3.9-7.2-6.2-11.9-6.3-11-.7-18.7 7.8-18.6 21.9zM340.4 196.9c-.8-25.7 16.1-44.9 40.1-45.6 25.5-.8 44.1 16.3 44.9 41.3.8 25.3-14.7 43.2-38.6 45.6-26.1 2.6-46.8-16.3-46.4-41.3zm25.1-2.4c-.2 5 1.3 9.9 4.3 14 5.5 7.2 15.8 8.6 23 3 1.1-.8 2-1.8 2.9-2.8 5.8-7.6 5.8-20.4.1-28-2.8-3.8-7.2-6.2-11.9-6.3-10.8-.6-18.4 7.6-18.4 20.1zM331.6 177c0 15.5.1 31 0 46.5.1 7.1-5.5 13-12.6 13.2-1.2 0-2.5-.1-3.7-.4-5-1.3-8.8-6.6-8.8-12.9v-79.5c0-4.7-.1-9.3 0-14 .1-7.7 5-12.7 12.4-12.7 7.6-.1 12.7 4.9 12.7 12.9.1 15.6 0 31.3 0 46.9z"></path><path class="st0" d="M235.7 196.3c-.1-14.1 7.6-22.6 18.5-22 4.7.2 9.1 2.5 11.9 6.4 5.6 7.5 5.6 20.1 0 27.7-5.4 7.2-15.7 8.7-23 3.3-1.2-.9-2.3-2-3.3-3.3-2.5-3.5-3.9-7.7-4.1-12.1zM365.5 194.5c0-12.4 7.6-20.7 18.4-20.1 4.7.1 9.1 2.5 11.9 6.3 5.7 7.6 5.7 20.5-.1 28-5.6 7.1-16 8.3-23.1 2.7-1.1-.8-2-1.8-2.8-2.9-3-4.1-4.4-9-4.3-14z"></path><path class="st3" d="M66 1h328.1c35.9 0 65 29.1 65 65v303c0 35.9-29.1 65-65 65H66c-35.9 0-65-29.1-65-65V66C1 30.1 30.1 1 66 1z"></path></svg>';
$svg_face = '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" color="#ffffff" height="25" width="25" viewBox="0 0 24 24"><path d="m15.997 3.985h2.191v-3.816c-.378-.052-1.678-.169-3.192-.169-3.159 0-5.323 1.987-5.323 5.639v3.361h-3.486v4.266h3.486v10.734h4.274v-10.733h3.345l.531-4.266h-3.877v-2.939c.001-1.233.333-2.077 2.051-2.077z"></path></svg>';
$svg_call = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 480.56 480.56" style="enable-background:new 0 0 480.56 480.56;" xml:space="preserve" height="25" width="25" color="#ffffff"> <g> <g> <path d="M365.354,317.9c-15.7-15.5-35.3-15.5-50.9,0c-11.9,11.8-23.8,23.6-35.5,35.6c-3.2,3.3-5.9,4-9.8,1.8 c-7.7-4.2-15.9-7.6-23.3-12.2c-34.5-21.7-63.4-49.6-89-81c-12.7-15.6-24-32.3-31.9-51.1c-1.6-3.8-1.3-6.3,1.8-9.4 c11.9-11.5,23.5-23.3,35.2-35.1c16.3-16.4,16.3-35.6-0.1-52.1c-9.3-9.4-18.6-18.6-27.9-28c-9.6-9.6-19.1-19.3-28.8-28.8 c-15.7-15.3-35.3-15.3-50.9,0.1c-12,11.8-23.5,23.9-35.7,35.5c-11.3,10.7-17,23.8-18.2,39.1c-1.9,24.9,4.2,48.4,12.8,71.3 c17.6,47.4,44.4,89.5,76.9,128.1c43.9,52.2,96.3,93.5,157.6,123.3c27.6,13.4,56.2,23.7,87.3,25.4c21.4,1.2,40-4.2,54.9-20.9 c10.2-11.4,21.7-21.8,32.5-32.7c16-16.2,16.1-35.8,0.2-51.8C403.554,355.9,384.454,336.9,365.354,317.9z"/> <path d="M346.254,238.2l36.9-6.3c-5.8-33.9-21.8-64.6-46.1-89c-25.7-25.7-58.2-41.9-94-46.9l-5.2,37.1 c27.7,3.9,52.9,16.4,72.8,36.3C329.454,188.2,341.754,212,346.254,238.2z"/> <path d="M403.954,77.8c-42.6-42.6-96.5-69.5-156-77.8l-5.2,37.1c51.4,7.2,98,30.5,134.8,67.2c34.9,34.9,57.8,79,66.1,127.5 l36.9-6.3C470.854,169.3,444.354,118.3,403.954,77.8z"/> </g> </g> </svg>';
$svg_contact = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve" color="#ffffff" height="25" width="25"> <g> <g> <path d="M467,61H45c-6.927,0-13.412,1.703-19.279,4.51L255,294.789l51.389-49.387c0,0,0.004-0.005,0.005-0.007 c0.001-0.002,0.005-0.004,0.005-0.004L486.286,65.514C480.418,62.705,473.929,61,467,61z"></path> </g> </g> <g> <g> <path d="M507.496,86.728L338.213,256.002L507.49,425.279c2.807-5.867,4.51-12.352,4.51-19.279V106 C512,99.077,510.301,92.593,507.496,86.728z"></path> </g> </g> <g> <g> <path d="M4.51,86.721C1.703,92.588,0,99.073,0,106v300c0,6.923,1.701,13.409,4.506,19.274L173.789,256L4.51,86.721z"></path> </g> </g> <g> <g> <path d="M317.002,277.213l-51.396,49.393c-2.93,2.93-6.768,4.395-10.605,4.395s-7.676-1.465-10.605-4.395L195,277.211 L25.714,446.486C31.582,449.295,38.071,451,45,451h422c6.927,0,13.412-1.703,19.279-4.51L317.002,277.213z"></path> </g> </g> </svg>';
$svg_map = '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512 512" color="#ffffff" height="25" width="25" viewBox="0 0 512 512" class="svg-pin"><g><path d="m407.579 87.677c-31.073-53.624-86.265-86.385-147.64-87.637-2.62-.054-5.257-.054-7.878 0-61.374 1.252-116.566 34.013-147.64 87.637-31.762 54.812-32.631 120.652-2.325 176.123l126.963 232.387c.057.103.114.206.173.308 5.586 9.709 15.593 15.505 26.77 15.505 11.176 0 21.183-5.797 26.768-15.505.059-.102.116-.205.173-.308l126.963-232.387c30.304-55.471 29.435-121.311-2.327-176.123zm-151.579 144.323c-39.701 0-72-32.299-72-72s32.299-72 72-72 72 32.299 72 72-32.298 72-72 72z"></path></g></svg>';
    
//Template Chat

$url_back = '/wp-admin/admin.php?page=social-list';

$color_gradient = array(
    'background: linear-gradient(315deg, rgb(0, 10, 204) 15.28%, rgb(2, 120, 255) 84.72%);',
    'background: linear-gradient(315deg, rgb(245, 61, 87) 0%, rgb(247, 133, 108) 100%);',
    'background: linear-gradient(315deg, rgb(51, 191, 204) 0%, rgb(66, 204, 51) 100%);', 
    'background: linear-gradient(135deg, rgb(13, 223, 169) 0%, rgb(41, 183, 248) 100%);',
    'background: linear-gradient(315deg, rgb(243, 78, 139) 0%, rgb(255, 213, 0) 100%);',
    'background: linear-gradient(315deg, rgb(97, 5, 189) 0%, rgb(80, 46, 250) 100%);',
    'background: linear-gradient(135deg, rgb(249, 191, 102) 0%, rgb(249, 92, 129) 100%);',
    'background: linear-gradient(315deg, rgb(239, 95, 15) 0%, rgb(246, 63, 183) 100%);',
    'background: linear-gradient(315deg, rgb(255, 0, 22) 0%, rgb(167, 2, 27) 100%);',
    'background: linear-gradient(315deg, rgb(128, 134, 255) 0%, rgb(179, 208, 255) 100%);',
    'background: linear-gradient(315deg, rgb(250, 158, 171) 0%, rgb(254, 246, 231) 100%);',
    'background: linear-gradient(315deg, rgb(153, 229, 196) 0%, rgb(251, 252, 219) 100%);',
    'background: linear-gradient(315deg, rgb(172, 224, 249) 0%, rgb(255, 241, 235) 100%);'
);

$color_single = array(
    'background: rgb(2, 101, 255);', 'background: rgb(245, 61, 87);', 'background: rgb(46, 184, 78);', 'background: rgb(15, 220, 174);', 
    'background: rgb(245, 171, 61);', 'background: rgb(31, 18, 175);', 'background: rgb(20, 123, 148);', 'background: rgb(224, 31, 111);',
    'background: rgb(179, 195, 255);', 'background: rgb(251, 182, 192);', 'background: rgb(173, 235, 198);'
);

    $title_online = null;
    $title_offline = null;

    $background_form = null;
    
    $show_btn_chat_laptop = 1;
    $type_icon = null;
    $icon_chat_laptop = null;
    $index_laptop = null;
    $margin_lr_laptop = null;
    $margin_bottom_laptop = null;
    
    $show_btn_chat_mobile = 1;
    $type_icon_mobile = null;
    $icon_chat_mobile = null;
    $index_mobile = null;
    $margin_lr_mobile = null;
    $margin_bottom_mobile = null;
    
    //Data Form

    $arrDayWeek = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    
    $check_type = null;
    $timeworks = null;
    $data_timeworks = null;
    $dayweeks_timework = null;
    
    $text = '';
    $name = 'Họ và tên';
    $email = 'Email';
    $phone = 'Điện thoại';
    
    $require_name = $require_email = $require_phone = true;
    $type_box_chat = 1;
    
    if(!empty($form_chat))
    {
        if($form_chat->status == 1)
        {
            $type_box_chat = 2;
        }
        
        $metadata = json_decode($form_chat->metadata, false);
        
        $template_chat = $metadata->temp_chat;

        $title_online = $template_chat->title_online ?? '';
        $title_offline = $template_chat->title_offline ?? '';
        
        $background_form = $template_chat->color;
        
        $laptop = $template_chat->laptop;
        $show_btn_chat_laptop = $laptop->show_btn;

        $icon_chat = $laptop->icon_chat;

        $type_icon = $icon_chat->type;
        if($type_icon == 'image')
        {
            $icon_chat_laptop = $icon_chat->image;
            $image_height_laptop = $icon_chat->height;
            $image_width_laptop = $icon_chat->width;
        }
        else{
            $icon_chat_laptop = $icon_chat->svg;
            $svg_color_laptop = $icon_chat->color_svg;
            $svg_height_laptop = $icon_chat->height_svg;
            $svg_width_laptop = $icon_chat->width_svg;
        }

        $index_laptop = $laptop->index;
        $margin_lr_laptop = $laptop->margin_lr;
        $margin_bottom_laptop = $laptop->margin_bottom;
        
        $mobile = $template_chat->mobile;
        $show_btn_chat_mobile = $mobile->show_btn;
        $icon_chat_mobile = $mobile->icon_chat;

        $icon_chat_mb = $mobile->icon_chat;

        $type_icon_mobile = $icon_chat_mb->type;

        if($type_icon_mobile == 'image')
        {
            $icon_chat_mobile = $icon_chat_mb->image;
            $image_height_mobile = $icon_chat_mb->height;
            $image_width_mobile = $icon_chat_mb->width;
        }
        else{
            $icon_chat_mobile = $icon_chat_mb->svg;
            $svg_color_mobile = $icon_chat_mb->color_svg;
            $svg_height_mobile = $icon_chat_mb->height_svg;
            $svg_width_mobile = $icon_chat_mb->width_svg;
        }

        $index_mobile = $mobile->index;
        $margin_lr_mobile = $mobile->margin_lr;
        $margin_bottom_mobile = $mobile->margin_bottom;
        
        $data_form = $metadata->data;
        
        $check_type = $data_form->type_form;
        
        if(isset($data_form->timeworks))
        {
            $timeworks = json_decode($data_form->timeworks, false);
            $data_timeworks = $data_form->timeworks;
        }
        
        $text = $data_form->text;
        $name = $data_form->name;
        $email = $data_form->email;
        $phone = $data_form->phone;
        
        $require_name = $data_form->name_required;
        $require_email = $data_form->name_required;
        $require_phone = $data_form->name_required;
        
    }
    
    if(isset($_GET['db_formchat']))
    {
        //dd($data_form);
    }
@endphp

<?php

$script_head = null;
$script_body = null;
$title = $title_background = '';
$url = $url_type = $url_title = $url_alt = '';
$image = $image_alt = $image_title = '';
$left_r = $mr_lr = $mr_b = '';

// $metadata = $type_icon = $icon_chat_laptop = $svg_color_laptop = $svg_height_laptop = $svg_width_laptop = '';
$meta = '';

$svg = $svg_face;
$background_svg = $color_gradient[0];

$metajson = null;

$title_page = 'Thêm mới mục';
$type_save = 'add';
$urlPost = route('cta.add');
$input_id = '';

if(isset($item) && !empty($item))
{
    $id_post = $item->id;
    
    $title_lap = $item->title_lap;
    $title_background_lap = $item->title_background_lap ?? '';
    $title_color_lap = $item->title_color_lap ?? '';
    
    $title_mb = $item->title_mb;
    $title_background_mb = $item->title_background_mb ?? '';
    $title_color_mb = $item->title_color_mb ?? '';

    $url = $item->url;
    $url_type = $item->url_type;
    $url_title = $item->url_title;
    $url_alt = $item->url_alt;
    
    $left_r = $item->left_r;
    $mr_lr = $item->mr_lr;
    $mr_b = $item->mr_b;
        
    $script_head = $item->script_head;
    $script_body = $item->script_body;
        
    $check_http = explode('https://', $item->image);
    
    if(count($check_http) > 1)
    {
        $image = $item->image;
    }else{
        $image = url('/') . $item->image;
    }
    
    $image_alt = $item->image_alt;
    $image_title = $item->image_title;

    $type_icon = $item->type_icon;

    $meta = $item->metadata;

    if(!empty($meta))
    {
        $metajson = $meta;
        $metadata = json_decode($meta, true);

        $svg = $metadata['svg'];
        $svg_color_laptop = $metadata['svg_color'];
        $svg_height_laptop = $metadata['svg_height'];
        $svg_width_laptop = $metadata['svg_width'];
        $background_svg = $metadata['svg_background'];

        //dd($metadata);
        
        if($type_icon == 'image' || $type_icon == '')
        {
            switch($url_type){
                case 'messenger':
                    $svg = $svg_messenger;
                    break;
                case 'zalo':
                    $svg = $svg_zalo;
                    break;
                case 'hotline':
                    $svg = $svg_call;
                    break;
                case 'contact':
                    $svg = $svg_contact;
                    break;
                case 'map':
                    $svg = $svg_map;
                    break;
                default:
                    $svg = $svg_face;
                    break;
            }
        }
    }

    $urlPost = route('cta.detail', $item->id);

    $title_page = 'Cập nhật mục';
    $type_save = 'edit';
    $input_id = '<input type="hidden" name="id" value="' . $id_post. '">';
}

?>

@php
$title = 'Chỉnh sửa';
$url_exit = route('cta.list');
$save_draft = false;
if($type_save == 'edit')
{
   $is_edit = true; 
}

//$is_submit = true;
@endphp
@include('cms.temp-btn')

<div class="box-socials-cl detail-social kt-content kt-grid__item kt-grid__item--fluid">
    <div class="content-page">
        <?php
        if(!empty($success))
        {
        ?>
        <div class="box-text-success">Lưu dữ liệu thành công</div>
        <?php
        }
        ?>
        <form method="post" action="{{$urlPost}}" enctype="multipart/form-data">
            @csrf
            {!!$input_id!!}
            <div class="row box-alia-temp">
                <div class="alia-desk col-lg-6">
                    <label><b>Laptop</b></label>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group mb-0">
                                <label>Tiêu đề</label>
                                <input type="text" class="form-control" name="title_lap" placeholder="Nhập Tiêu đề" value="<?php echo $title_lap ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group mb-0">
                                <label>Màu chữ tiêu đề</label>
                                <input type="text" class="form-control" name="title_color_lap" placeholder="Nhập Màu chữ tiêu đề" value="<?php echo $title_color_lap ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group mb-0">
                                <label>Màu nền nút</label>
                                <input type="text" class="form-control" name="title_background_lap" placeholder="Nhập Màu nền nút" value="<?php echo $title_background_lap ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alia-mb col-lg-6">
                    <label><b>Mobile</b></label>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group mb-0">
                                <label>Tiêu đề</label>
                                <input type="text" class="form-control" name="title_mb" placeholder="Nhập Tiêu đề" value="<?php echo $title_mb ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group mb-0">
                                <label>Màu chữ tiêu đề</label>
                                <input type="text" class="form-control" name="title_color_mb" placeholder="Nhập Màu chữ tiêu đề" value="<?php echo $title_color_mb ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group mb-0">
                                <label>Màu nền nút</label>
                                <input type="text" class="form-control" name="title_background_mb" placeholder="Nhập Màu nền nút" value="<?php echo $title_background_mb ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-3 pb-3 border" style="border-top: none !important; border-bottom: none !important">
                <div class="col-lg-4">
                    <div class="form-group mb-0">
                        <label>Chọn loại Url</label>
                        <select name="url_type" class="url_type form-control">
                            <option data-icon='<?php echo $svg_face; ?>' value="facebook" <?php if($url_type == 'facebook' || $url_type == '') echo 'selected';?>>Facebook ( nhập liên kết Facebook vào ô "Url" )</option>
                            <option data-icon='<?php echo $svg_messenger; ?>' value="messenger" <?php if($url_type == 'messenger') echo 'selected';?>>Messenger ( nhập Url Messenger vào ô "Url" )</option>
                            <option data-icon='<?php echo $svg_zalo; ?>' value="zalo" <?php if($url_type == 'zalo') echo 'selected';?>>Zalo ( nhập số điện thoại vào ô "Url" )</option>
                            <option data-icon='<?php echo $svg_call; ?>' value="hotline" <?php if($url_type == 'hotline') echo 'selected';?>>Số Hotline ( nhập số hotline vào ô "Url")</option>
                            <option data-icon='<?php echo $svg_contact; ?>' value="contact" <?php if($url_type == 'contact') echo 'selected';?>>Liên hệ ( nhập Url vào ô "Url")</option>
                            <option data-icon='<?php echo $svg_map; ?>' value="map" <?php if($url_type == 'map') echo 'selected';?>>Google Map ( nhập link map vào ô "Url" )</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group mb-0">
                        <label>Url (*)</label>
                        <input value="<?php echo $url; ?>" type="text" class="form-control" name="url" placeholder="Nhập Url trỏ đến" required>
                        
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group mb-0">
                        <label>Title đường dẫn (*): </label>
                        <input value="<?php echo $url_title; ?>" type="text" class="form-control" name="url_title" placeholder="Nhập title đường dẫn" required>
                    </div>
                </div>
            </div>
            <div class="row icon-laptop">
                <div class="col-lg-12">
                    <label><b>Cấu hình nút</b></label>
                </div>

                <div class="col-md-4 icon-laptop">
                    <label for="category_title">Vị trí</label>
                    <div class="form-group">
                        <select class="form-control form-control-sm" name="left_r">
                            <option value="left" <?php if($left_r == 'left') echo 'selected'; ?>>Bên trái</option>
                            <option value="right" <?php if($left_r == 'right') echo 'selected'; ?>>Bên phải</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 icon-laptop">
                    <label for="category_title">Cách lề trái/phải (px) <small>(Chỉ nhập số)</small></label>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-sm" name="mr_lr" placeholder="đơn vị px" value="<?php echo $mr_lr; ?>">
                    </div>
                </div>
                
                <div class="col-md-4 icon-laptop">
                    <label for="category_title">Cách chân (px) <small>(Chỉ nhập số)</small></label>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-sm" name="mr_b" placeholder="đơn vị px" value="<?php echo $mr_b; ?>">
                    </div>
                </div>
                
                <div class="col-lg-12 mb-3">
                    <label>
                        <input type="radio" name="type_icon" value="image" <?php if($type_icon == 'image' || $type_icon == '') echo 'checked'; ?>> Ảnh
                    </label>
                </div>
                <div class="col-md-12 value_type_image mb-3" style="<?php if($type_icon == 'svg') echo 'display: none'; ?>">

                    <div class="grid grid-3">
                        <div class="item-grid">
                            <div class="form-group mb-0">
                                <?php

                                $required_img = '';

                                if(($type_icon == 'image' || $type_icon == '') && empty($image))
                                {
                                    $required_img = ' required';
                                }
                                ?>
                                
                                <div class="input-group">
                                   <span class="input-group-btn">
                                      <a data-input="image" data-preview="image-preview" class="btn lfm-upload-image btn-primary">
                                            <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                    <input id="image" class="form-control" type="text" name="image" placeholder="Ảnh đại diện" value="{{$image ?? ''}}" <?php echo $required_img; ?>>
                                    <div id="image-preview" class="text-center preview-image mt-3" style="width: 5rem; padding: 0">
                                        @if(!empty($image))
                                            <img src="{{$image ?? ''}}" alt="<?php echo $image_alt ?>" title="<?php echo $image_title ?>" height="50">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item-grid">
                            <div class="form-group mb-0">
                                <input value="<?php echo $image_title; ?>" type="text" class="form-control" name="image_title" placeholder="Nhập title ảnh">
                                
                            </div>
                        </div>
                        <div class="item-grid">
                            <div class="form-group mb-0">
                                <input value="<?php echo $image_alt ?>" type="text" class="form-control" name="image_alt" placeholder="Nhập alt ảnh">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mb-3">
                    <label>
                        <input type="radio" name="type_icon" value="svg" <?php if($type_icon == 'svg') echo 'checked'; ?>> Svg
                    </label>
                </div>
                <div class="col-md-12 value_type_svg box-svg mb-3" style="<?php if($type_icon == 'image' || $type_icon == null) echo 'display: none'; ?>">

                    <div class="row">

                        <input class="form-control mb-0" type="hidden" name="metadata" placeholder="" value='<?php echo $metajson; ?>'>
                        <div class="col-md-12 url-input mb-3">
                            <div class="form-group mb-0">
                                <label for="category_title"><b>Màu nền icon</b></label>
                            </div>
                        </div>
                        <div class="col-md-2 url-input">
                            <div class="form-group mb-0">
                                <label for="category_title">Màu gradient</label>
                            </div>
                        </div>
                        <div class="col-md-10 mb-3">
                            <div class="form-group mb-0">
                                <div class="color_picker__colors">
                                    <?php
                                    foreach($color_gradient as $key => $background)
                                    {
                                    ?>
                                       <div class="color_picker__color" style="<?php echo $background;?>">
                                          <svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" style="<?php echo ($background_svg == $background) ? 'opacity: 1' : '';?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check color_picker__icon">
                                             <polyline points="20 6 9 17 4 12"></polyline>
                                          </svg>
                                       </div>
                                   <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2 url-input">
                            <div class="form-group mb-0">
                                <label for="category_title">Màu đơn</label>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="form-group mb-0">
                                <div class="color_picker__colors">
                                    <?php
                                    foreach($color_single as $key => $background)
                                    {
                                    ?>
                                       <div class="color_picker__color" style="<?php echo $background;?>">
                                          <svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" style="<?php echo ($background_svg == $background) ? 'opacity: 1' : '';?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check color_picker__icon">
                                             <polyline points="20 6 9 17 4 12"></polyline>
                                          </svg>
                                       </div>
                                   <?php
                                    }
                                    ?>
                                   <div class="form-group">
                                        <input class="" type="color" name="background_svg" id="color_formchat">Chọn
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <input id="image_laptop" class="form-control" type="text" name="svg" placeholder="link svg" value='<?php echo $svg; ?>'>
                            </div>
                        </div>
                
                        <div class="col-md-3">
                            <div class="form-group">
                                <input id="image_laptop" class="form-control" type="text" name="color_svg" placeholder="màu svg" value="<?php echo (!empty($svg_color_laptop)) ? $svg_color_laptop : '#ffffff'; ?>">
                            </div>
                        </div>
                
                        <div class="col-md-3">
                            <div class="form-group">
                                <input id="image_laptop" class="form-control" type="text" name="height_svg" placeholder="height svg" value="<?php echo (!empty($svg_height_laptop)) ? $svg_height_laptop : 25; ?>">
                            </div>
                        </div>
                
                        <div class="col-md-3">
                            <div class="form-group">
                                <input id="image_laptop" class="form-control" type="text" name="width_svg" placeholder="width svg" value="<?php echo (!empty($svg_width_laptop)) ? $svg_width_laptop : 25; ?>">
                            </div>
                        </div>
                
                        <div class="col-md-3">
                            <label class="load-svg" style="<?php echo $background_svg; ?>">
                                <?php echo $svg; ?>
                            </label>
                        </div>
                
                        <div class="col-md-12">
                            <div class="form-group">
                                <input id="image_laptop" class="form-control background_svg" type="text" name="background_svg" placeholder="màu nền nút" value="<?php echo $background_svg; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="row">
                <div class="col-md-12">
                    <label for="category_title">Script head</label>
                    <div class="form-group">
                        <textarea id="script_head" style="width: 100%;border-color: #dcdcdc;height: 100px;"><?php echo $script_head; ?></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <label for="category_title">Script body</label>
                    <div class="form-group">
                        <textarea id="script_body" style="width: 100%;border-color: #dcdcdc;height: 100px;"><?php echo $script_body; ?></textarea>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection