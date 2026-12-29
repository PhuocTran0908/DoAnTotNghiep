@if(auth()->user()->status == 1)
<div id="adminbar">
    <ul class="function">
        <li class="name-website">
            <a href="{{route('cms')}}" title="">{{$nameWebsite}}</a>
        </li>
        @if($routeName == 'homepage')
            @php
                $homepage = \App\Models\Cms_page::getHomePage();
                if (!empty($homepage)){
                    $id = $homepage->page_id;
                }
            @endphp
            @if(!empty($id))
                <li><a href="{{route('page.edit',$id)}}">Chỉnh sửa trang chủ</a></li>
            @endif
        @elseif($routeName == 'ui.post')
            @if(!empty($id))
                <li><a href="{{route('post.edit',$id)}}">Chỉnh sửa bài viết</a></li>
            @endif
        @elseif($routeName == 'ui.category')
            @if(!empty($id))
                <li><a href="{{route('category.edit',$id)}}">Chỉnh sửa danh mục</a></li>
            @endif
        @elseif($routeName == 'ui.page')
            @if(!empty($id))
                <li><a href="{{route('page.edit',$id)}}">Chỉnh sửa trang</a></li>
            @endif
        @elseif($routeName == 'ui.gallery')
            @if(!empty($id))
                <li><a href="{{route('gallery.edit',$id)}}">Chỉnh sửa trang</a></li>
            @endif

        @elseif($routeName == 'ui.product')
            @if(!empty($id))
                <li><a href="{{route('product.edit',$id)}}">Chỉnh sửa sản phẩm</a></li>
            @endif
        @elseif($routeName == 'contact')
            <li><a href="{{route('config.contact')}}">Chỉnh sửa thông tin liên hệ</a></li>
        @endif
        <li>
            <a href="{{route('post.create')}}">
                <svg class="" enable-background="new 0 0 512 512" version="1.1" viewBox="0 0 512 512"
                     xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
                    <g xmlns="http://www.w3.org/2000/svg">
                        <path class=""
                              d="m256 0c-141.17 0-256 114.83-256 256s114.83 256 256 256 256-114.85 256-256-114.83-256-256-256zm0 472.34c-119.28 0-216.34-97.046-216.34-216.34s97.066-216.34 216.34-216.34 216.34 97.046 216.34 216.34-97.046 216.34-216.34 216.34z"
                              fill="#fff" style="" data-original="#000000"/>
                    </g>
                    <g xmlns="http://www.w3.org/2000/svg">
                        <path class=""
                              d="m355.15 234.39h-79.318v-79.318c0-10.946-8.864-19.83-19.83-19.83s-19.83 8.884-19.83 19.83v79.318h-79.318c-10.966 0-19.83 8.884-19.83 19.83s8.864 19.83 19.83 19.83h79.318v79.318c0 10.946 8.864 19.83 19.83 19.83s19.83-8.884 19.83-19.83v-79.318h79.318c10.966 0 19.83-8.884 19.83-19.83s-8.864-19.83-19.83-19.83z"
                              fill="#fff" style="" data-original="#000000"/>
                    </g>
                </svg>
                Bài viết mới
            </a>
        </li>
    </ul>
    <ul class="user">
        <li>Tốc độ load: {{ round(microtime(true) - LARAVEL_START, 3) }}s</li>
        <li>
            <a href="#">Xin chào, {{ $user->name }}</a>
        </li>
    </ul>
</div>
@endif
