(function ($) {
    "use strict";
    //Update Header Style and Scroll to Top
    function headerStyle() {
        if($('.main-header').length){
            var windowpos = $(window).scrollTop();
            var siteHeader = $('.main-header');
            var scrollLink = $('.scroll-to-top');
            
            var HeaderHight = $('.main-header').innerHeight();
            var HeaderHight = $('.main-header').innerHeight();
            if (windowpos >= HeaderHight) {
                siteHeader.addClass('fixed-header');
                scrollLink.fadeIn(300);
            } else {
                siteHeader.removeClass('fixed-header');
                scrollLink.fadeOut(300);
                $('.sticky-wrapper').removeAttr('style');
            }
        }
    }
    
    headerStyle();
    
    $(window).on('scroll', function() {
        headerStyle();
    });
})(jQuery);

$(document).ready(function(){
    
    var width_window = $(window).innerWidth();
    let height_window = $(window).innerHeight();
    
    //Submenu Dropdown Toggle
    if($('.main-header li.dropdown ul').length){
        let svg_down = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Layer_1" x="0px" y="0px" viewBox="0 0 512.011 512.011" style="enable-background:new 0 0 512.011 512.011;height: 13px;width: 13px;" xml:space="preserve">
                    <g>
                        <g>
                            <path d="M505.755,123.592c-8.341-8.341-21.824-8.341-30.165,0L256.005,343.176L36.421,123.592c-8.341-8.341-21.824-8.341-30.165,0    s-8.341,21.824,0,30.165l234.667,234.667c4.16,4.16,9.621,6.251,15.083,6.251c5.462,0,10.923-2.091,15.083-6.251l234.667-234.667    C514.096,145.416,514.096,131.933,505.755,123.592z"/>
                        </g>
                    </g>
                    </svg>`;
        $('.main-header li.dropdown').append('<div class="dropdown-btn">'+svg_down+'</div>');
        
        //Dropdown Button
        $('.main-header li.dropdown .dropdown-btn').on('click', function() {
            $(this).prev('ul').slideToggle(500);
        });
        
        //Dropdown Menu / Fullscreen Nav
        $('.fullscreen-menu .navigation li.dropdown > a').on('click', function() {
            $(this).next('ul').slideToggle(500);
        });
        
        //Disable dropdown parent link
        $('.navigation li.dropdown > a').on('click', function(e) {
            e.preventDefault();
        });
        
        //Disable dropdown parent link
        $('.main-header .navigation li.dropdown > a,.hidden-bar .side-menu li.dropdown > a').on('click', function(e) {
            e.preventDefault();
        });
    }
    
    function position_submenu(){
    
        if(width_window > 990)
        {
            let width_nav_outer = $('.nav-outer').innerWidth();
            let width_menu_sub = width_nav_outer / 4;
            
            $('.menu-laptop .list .col-menu-child').css('width', width_menu_sub + 'px');
            
            $('.menu-laptop .dropdown').each(function(){
                let count_child = $(this).find('.list .col-menu-child').length;
                let grid_gap = (count_child - 1) * 20;
                let width_fix = count_child * width_menu_sub + 44 + grid_gap;
                $(this).find('.list').css('width', width_fix + 'px').addClass(' menu_fix_col_'+count_child);
                
                var rect = $(this).offset();
                let left = rect.left + ($(this).innerWidth() / 2);
                let width_list_mid = width_fix / 2;
                let left_list = left - width_list_mid;
                
                $(this).find('.list').css('left', left_list + 'px');
            });
        }
        else{
            $('.sticky-header').removeAttr('style');
        }
    }
    position_submenu();
    
    $(window).resize(function(){
        position_submenu();
    });
    //Mobile Nav Hide Show
    if($('.mobile-menu').length){
        
        // $('.mobile-menu .menu-box').mCustomScrollbar();
        
        var mobileMenuContent = $('.main-header .nav-outer .main-menu').html();
        $('.mobile-menu .menu-box .menu-outer').append(mobileMenuContent);
        $('.sticky-header .main-menu').append(mobileMenuContent);

        $('.mobile-menu .dropdown-btn').on('click', function() {
            let _this = $(this);
            if(_this.hasClass('open') == true)
            {
                _this.prev('ul').slideUp();
                _this.prev('ul').find('.dropdown-btn').removeClass('open');
                _this.removeClass('open');
            }else{
                if(_this.prev('ul').hasClass('child-menu') == true)
                {
                    _this.parents('.list').find('.child-menu').slideUp();
                    _this.parents('.list').find('.dropdown-btn').removeClass('open');
                }
                else{
                    _this.parents('.navigation').find('.list').slideUp();
                    $('.child-menu').slideUp();
                    $('.dropdown-btn').removeClass('open');
                }
                _this.prev('ul').slideDown();
                _this.addClass('open');
            }
        });
        
        //Menu Toggle Btn
        $('.mobile-nav-toggler').on('click', function() {
            $('body').addClass('mobile-menu-visible');
        });

        //Menu Toggle Btn
        $('.mobile-menu .menu-backdrop,.mobile-menu .close-btn').on('click', function() {
            // $('body').removeClass('mobile-menu-visible');
            $('.mobile-menu .menu-backdrop').css({
                '-webkit-transform': 'translateX(101%)',
                'transform': 'translateX(101%)',
                '-webkit-transition': 'all 0.6s ease 350ms',
                'transition': 'all 0.6s ease 350ms'
            });
            $('.mobile-menu .menu-box').css({
                '-webkit-transform' : 'translateX(101%)',
                'transform' : 'translateX(101%)',
                '-webkit-transition': 'all 0.5s ease',
                'transition': 'all 0.5s ease',
                'opacity' : 0
            });
            setTimeout(function(){
                $('body').removeClass('mobile-menu-visible');
                $('.mobile-menu .menu-backdrop').removeAttr('style');
                $('.mobile-menu .menu-box').removeAttr('style');
            }, 1100);
        });
        
    }
})