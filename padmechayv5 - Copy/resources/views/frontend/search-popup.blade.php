<!--Search Popup-->
<div id="search-popup" class="search-popup">
    <div class="close-search">
        <svg class="svg-close" height="30" width="30" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 409.806 409.806" style="enable-background:new 0 0 409.806 409.806;" xml:space="preserve">
        <g>
        	<g>
        		<path d="M228.929,205.01L404.596,29.343c6.78-6.548,6.968-17.352,0.42-24.132c-6.548-6.78-17.352-6.968-24.132-0.42    c-0.142,0.137-0.282,0.277-0.42,0.42L204.796,180.878L29.129,5.21c-6.78-6.548-17.584-6.36-24.132,0.42    c-6.388,6.614-6.388,17.099,0,23.713L180.664,205.01L4.997,380.677c-6.663,6.664-6.663,17.468,0,24.132    c6.664,6.662,17.468,6.662,24.132,0l175.667-175.667l175.667,175.667c6.78,6.548,17.584,6.36,24.132-0.42    c6.387-6.614,6.387-17.099,0-23.712L228.929,205.01z"/>
        	</g>
        </g>
        </svg>
    </div>
    <div class="popup-inner">
        <div class="overlay-layer"></div>

        <div class="search-form-wrapper">
            <form action="{{route('search')}}" class="search-form flex">
                <input type="text" name="q" id="search" class="search-form__input" placeholder="Nhập thông tin cần tìm...">
                <div class="search-box-btn">
                    <button type="submit" class="search-form__submit">
                        {!!$svg_search!!}
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</div>