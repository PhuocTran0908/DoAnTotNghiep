$(document).ready(function (){

  function clickOutside(boxObj, obj){
    var $win = $(window); // or $box parent container
    var $box = $(boxObj);//$(".header-menu");
    $win.on("click.Bst", function(event){
        if ($box.has(event.target).length == 0 && !$box.is(event.target)){
           $(obj).slideUp().removeClass('open');//$('.header-menu ul.open').slideUp().removeClass('open');
        }
    });
  }
	
  let width_window = $(window).innerWidth();
  let height_window = $(window).innerHeight();

  function checkEmail(email) {
      var str = /^[a-zA-Z0-9.]+@[a-zA-Z0-9]+\.[a-zA-Z0-9]/;
      return str.test(email);
  }

  function checkPhone(phone) {
      let arrPhone = ['089', '090', '093', '070', '076', '077', '078', '079', '098', '097', '096', '086', '032', '033', '034', '035', '036', '037', '038', '039', '091', '094', '088', '081', '082', '083', '084', '085', '092', '056', '058', '099', '059'];
      let result = false;
      
      if(/\D/.test(phone) == true)
      {}
      else{
          $(arrPhone).each(function(keyD, itemDauso){
              if(phone.indexOf(itemDauso) == 0)
              {
                  if(phone.length == 10)
                  {
                      result = true;
                  }
              }
          });
      }
      
      return result;
  }
  
  clickOutside('.mini-cart__dropdown-menu', '.mini-cart__dropdown-menu');
	
	//Search Popup
	if($('#search-popup').length){
		
		//Show Popup
		$('.search-btn').on('click', function() {
			$('#search-popup').addClass('popup-visible');
		});
		$(document).keydown(function(e){
	        if(e.keyCode == 27) {
	            $('#search-popup').removeClass('popup-visible');
	        }
	    });
		//Hide Popup
		$('.close-search,.search-popup .overlay-layer').on('click', function() {
			$('#search-popup').removeClass('popup-visible');
		});
	}
	
	var $win = $(window); // or $box parent container
	var $box = $(".header-menu");
	$win.on("click.Bst", function(event){
	    if ($box.has(event.target).length == 0 && !$box.is(event.target)){
	       $('.header-menu ul.open').slideUp().removeClass('open');
	    }
	});
	
	$('#menu-button').click(function(){
	    let svg_close = `<svg class="menu-list-svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 512.001 512.001" style="enable-background:new 0 0 512.001 512.001;" xml:space="preserve">
            <g>
            	<g>
            		<path d="M284.286,256.002L506.143,34.144c7.811-7.811,7.811-20.475,0-28.285c-7.811-7.81-20.475-7.811-28.285,0L256,227.717    L34.143,5.859c-7.811-7.811-20.475-7.811-28.285,0c-7.81,7.811-7.811,20.475,0,28.285l221.857,221.857L5.858,477.859    c-7.811,7.811-7.811,20.475,0,28.285c3.905,3.905,9.024,5.857,14.143,5.857c5.119,0,10.237-1.952,14.143-5.857L256,284.287    l221.857,221.857c3.905,3.905,9.024,5.857,14.143,5.857s10.237-1.952,14.143-5.857c7.811-7.811,7.811-20.475,0-28.285    L284.286,256.002z"/>
            	</g>
            </g>
            </svg>`;
	   // $(this).find('svg').remove();
	   // $(this).before(svg_close);
	});

	if($('#adminbar').length > 0 && width_window > 1024)
	{
		$('.sticky-header').addClass('mt-20');
		var height_ = $('#adminbar').innerHeight();
		$('.main-header').css('margin-top', height_ + 'px');
		$('.sticky-header').css('margin-top', height_ + 'px');
	}
	
	if($('.child-product-hover').length > 0){
        $('body').on('mousemove', '.child-product-hover img', function(){
            let src = $(this).attr('src');
            $(this).parents('.mirora-product').find('.primary-image').attr('src', src);
        });
    }
	
	if($('.price-section').length > 0){
        $('.price-section .price-item').mousemove(function(){
            $('.price-section .price-item').removeClass('active');
        }).mouseleave(function(){
            $('.price-section .price-item').eq(0).addClass('active');
        });
    }
    
	var btn_slide_next = '>';
	var btn_slide_prev = '<';

  var nextArrow = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-next" height="20" width="20" x="0px" y="0px" viewBox="0 0 240.823 240.823" style="enable-background:new 0 0 240.823 240.823;" xml:space="preserve">
<g>
  <path id="Chevron_Right_1_" d="M183.189,111.816L74.892,3.555c-4.752-4.74-12.451-4.74-17.215,0c-4.752,4.74-4.752,12.439,0,17.179   l99.707,99.671l-99.695,99.671c-4.752,4.74-4.752,12.439,0,17.191c4.752,4.74,12.463,4.74,17.215,0l108.297-108.261   C187.881,124.315,187.881,116.495,183.189,111.816z"/>
</g>
</svg>`;
  var prevArrow = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-prev" height="20" width="20" x="0px" y="0px" viewBox="0 0 240.823 240.823" style="enable-background:new 0 0 240.823 240.823;" xml:space="preserve">
<g>
  <path id="Chevron_Right" d="M57.633,129.007L165.93,237.268c4.752,4.74,12.451,4.74,17.215,0c4.752-4.74,4.752-12.439,0-17.179   l-99.707-99.671l99.695-99.671c4.752-4.74,4.752-12.439,0-17.191c-4.752-4.74-12.463-4.74-17.215,0L57.621,111.816   C52.942,116.507,52.942,124.327,57.633,129.007z"/>
</g>
</svg>`;

	if($('.one-sliders').length > 0 && $('.one-sliders.slick-initialized.slick-slider').length == 0)
	{
        $('.one-sliders').slick({
            autoplay: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            dots: true,
            arrow: false,
            infinite: true,
            nextArrow: '',
            prevArrow: '',
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 1,
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 1,
                }
              }
            ]
        });
	}
  if($('.banner-slider').length > 0 && $('.banner-slider.slick-initialized.slick-slider').length == 0)
  {
    $('.banner-slider').slick({
        autoplay: false,
        slidesToShow: 1,
        slidesToScroll: 1,
        dots: true,
        arrow: false,
        infinite: true,
        nextArrow: '',
        prevArrow: '',
        responsive: [
          {
            breakpoint: 1200,
            settings: {
              slidesToShow: 1,
            }
          },
          {
            breakpoint: 768,
            settings: {
              slidesToShow: 1,
            }
          }
        ]
    });
  
    $(".banner-slider").on('beforeChange', function(event, slick, currentSlide){
      let _this = $(this);
      $('.slick-current .image-list img').each(function(key, item){
        let class_ = $(this).data('primary');
        $(this).attr('class', class_);
      });
    });
  
    $(".banner-slider").on('afterChange', function(event, slick, currentSlide){
      let _this = $(this);
      $('.slick-current .image-list img').each(function(key, item){
        let isclass = $(this).data('primary');
        let class_ = $(this).data('name') + ' ' + isclass;
        if(class_ != undefined)
        {
          $(this).attr('class', class_);
        }
      })
    });
  }
  
	if($('.sliders-banner').length > 0 && $('.sliders-banner.slick-initialized.slick-slider').length == 0)
	{
        $('.sliders-banner').slick({
            autoplay: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            dots: false,
            arrow: false,
            infinite: true,
            nextArrow: '',
            prevArrow: '',
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 1,
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 1,
                  variableWidth: false,
                  centerMode: false,
                }
              }
            ]
        });
	}
	
	if($('.three-sliders').length > 0 && $('.three-sliders.slick-initialized.slick-slider').length == 0)
	{
        $('.three-sliders').slick({
            autoplay: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            dots: true,
		    arrows: false,
            infinite: true,
            nextArrow: '',
            prevArrow: '',
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 2,
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 1,
                }
              }
            ]
        });
	}
	
	if($('.four-sliders').length > 0 && $('.four-sliders.slick-initialized.slick-slider').length == 0)
	{
        $('.four-sliders').slick({
            autoplay: false,
            slidesToShow: 4,
            slidesToScroll: 1,
            dots: true,
		    arrows: false,
            infinite: true,
            nextArrow: '',
            prevArrow: '',
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 4,
                }
              },
              {
                breakpoint: 1024,
                settings: {
                  slidesToShow: 3,
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 2,
                }
              }
            ]
        });
	}
  
  if($('.five-sliders').length > 0 && $('.five-sliders.slick-initialized.slick-slider').length == 0)
  {
        $('.five-sliders').slick({
            autoplay: false,
            slidesToShow: 5,
            slidesToScroll: 1,
            dots: true,
            arrows: false,
            infinite: true,
            nextArrow: '',
            prevArrow: '',
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 5,
                }
              },
              {
                breakpoint: 1024,
                settings: {
                  slidesToShow: 3,
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 1,
                }
              }
            ]
        });
  }
	
	if($('.six-slider').length > 0 && $('.six-slider.slick-initialized.slick-slider').length == 0)
	{
        $('.six-slider').slick({
            autoplay: false,
            slidesToShow: 6,
            slidesToScroll: 5,
            dots: true,
            infinite: true,
            arrows: false,
            nextArrow: '',
            prevArrow: '',
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 5,
                  slidesToScroll: 5,
                }
              },
              {
                breakpoint: 990,
                settings: {
                  slidesToShow: 3,
                  slidesToShow: 3,
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 3,
                  slidesToScroll: 3,
                }
              },
              {
                breakpoint: 567,
                settings: {
                  slidesToShow: 2,
                  slidesToScroll: 2,
                }
              }
            ]
        });
	}
  
  if($('.domain-slider').length > 0 && $('.domain-slider.slick-initialized.slick-slider').length == 0)
  {
        $('.domain-slider').slick({
            autoplay: true,
            slidesToShow: 6,
            slidesToScroll: 5,
            dots: false,
            infinite: true,
            arrows: true,
            nextArrow: nextArrow,
            prevArrow: prevArrow,
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 5,
                    slidesToScroll: 5
                }
              },
              {
                breakpoint: 990,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 4
                }
              },
              {
                breakpoint: 768,
                settings: {
                    slidesToShow:2,
                    slidesToScroll: 2
                }
              },
              {
                breakpoint: 567,
                settings: {
                    slidesToShow:1,
                    slidesToScroll: 1
                }
              }
            ]
        });
  }
	
	$('.has-sub ul li').mouseover(function(){
	    
	    if(width_window > 990)
	    {
	        let height_header = $('.main-header').innerHeight();
    	    let height_this = $(this).innerHeight();
    	    let height_UlP = $(this).parent().innerHeight();
    	    let width_UlP = $(this).parent().innerWidth();
    	    let height_Ul_Child = $(this).find('ul').innerHeight();
    	    let width_Ul_Child = $(this).find('ul').innerWidth();
    	    let offset_left = $(this).offset().left;
    	    let check_width = width_UlP + width_Ul_Child + offset_left;
    	    
    	    let top_ul = height_UlP - height_this-height_header;//height_Ul_Child/2;
    	    let top_ul_before = top_ul;
    	    if(height_Ul_Child > height_UlP)
    	    {
    	        $(this).find('ul').css({'top' : -top_ul + 'px', 'display' : 'block'});
    	    }
    	    
    	    if(check_width > width_window)
    	    {
    	        $(this).find('ul').addClass('before-top-mid');
    	        $(this).find('ul').css({'left' : (-width_Ul_Child-7) + 'px'});
    	    }
	    }
	});



  $('.js-popup_infor').click(function(){
    let html = $('#js-temp_popup_contact').html();

    $('.modal').addClass('popup-contact-price');
    $('.modal.popup-contact-price .modal-body').html(html);
    $('.popup-contact-price .modal-title').text('Tư vấn dịch vụ');
    $('.popup-contact-price .btn-primary').text('Gửi yêu cầu');
    $('.modal').modal('show');

    let title = $(this).attr('data-title');
    $('.popup-contact-price .btn-primary').attr('data-title', title);
  });

  $('body').on('click', '.popup-contact-price .btn-primary', function(){

    let title_contact = $(this).attr('data-title');
    let customer_name = $('.popup-contact-price #customer_name').val();
    let customer_phone = $('.popup-contact-price #customer_phone').val();
    let customer_email = $('.popup-contact-price #customer_email').val();
    let customer_message = $('.popup-contact-price #customer_message').val();

    if(customer_name == '' || customer_phone == '')
    {
      alert('Bạn vui lòng nhập trường có dấu *');
      return false;
    }

    if(checkEmail(customer_email) == false)
    {
      alert('Email không hợp lệ');
      return false;
    }

    if(checkPhone(customer_phone) == false)
    {
      alert('Số điện thoại không hợp lệ');
      return false;
    }

    let data = {
      title_contact : title_contact,
      customer_name : customer_name,
      customer_phone : customer_phone,
      customer_email : customer_email,
      customer_message : customer_message
    }

    let url = $('#form_price_contact').attr('action');

    $.ajax({
      url: url,
      data: data,
      dataType: 'json',
      method: 'post',
      success: function(result){
        if(result.success == 1)
        {
          let success = '<p class="text-success text-center"><b>Gửi yêu cầu thành công</b></p>';
          $('.popup-contact-price .btn-primary').remove();
          $('.modal.popup-contact-price .modal-body').html(success);
        }
        else{
          alert('Thất bại');
        }
      }
    });

  });

  $('body').on('hide.bs.modal', '.modal.popup-contact-price', function(){
    let html = $('#js-temp_modal').html();
    $('.popup-contact-price').html(html);
    $('.modal').removeClass('popup-contact-price');
  });
	
	$('.submenu-button').click(function(){
	    let height_header = $('.main-header').innerHeight();
	    let height_ul = $('.menu-opened').next('ul').innerHeight();//height_window - height_header;
	    
	    let height_UlP = $(this).parent().innerHeight();
	    let height_Ul_Child = $(this).parent('.has-sub').find('ul').innerHeight();
	    let id = $(this).parent('.has-sub').data('id');
	    
	    if($(this).hasClass('submenu-opened') == false){
	        $(this).parent().find('ul').slideUp();
    	    $('.submenu-button').removeClass('submenu-opened');
	    }
	    else{
    	    $(this).addClass('submenu-opened');
	        if($(this).parent('.has-sub').hasClass('has-children'))
    	    {
    	        $('.child-menu').slideUp();
    	        $('.child-'+id).slideDown();
    	    }
    	    else{
    	        $('.list').slideUp();
    	        $('.list-'+id).slideDown();
    	    }
	    }
	    
	    if(width_window < 1000)
	    {
    	    if(height_ul > height_window)
    	    {
    	        let height_ul = height_window - height_header;
    	        $('.menu-opened').next('ul').css({'height' : height_ul + 'px'});
    	    }
    	    else{
    	        $('.menu-opened').next('ul').css({'max-height' : 'unset'});
    	    }
	    }
	});

  var id = 0;
  var arr = [];

  function getImg(id){
    $.ajax({
      async: false,
      url: urlRotate,
      data: {id: id},
      dataType: 'json',
      method: 'post',
      success: function(result){
        let data = result.data;
        arr = result.data;
      }
    })
    return arr;
  }

  var i = 0;
  var stop = false;
  var Ox = 0;

  $('.rotate-360').click(function(){
    id = $(this).data('id');
    let data = getImg(id);
    let html = '<div class="box-img-rotate relative"><img src="' + data[0].image + '" class="img360"></div>';
    $('.modal .modal-body').html(html);
    $('.modal').modal('show');
  });

  $('body').on('shown.bs.modal', '.modal.img.img360', function(){
    let max = arr.length;
    loadimg360();
  }).on('hide.bs.modal', '.modal.img.img360', function(){
    clearInterval(timer);
    $('.modal .modal-body').html('');
    stop = false;
    i = 0;
  });

  const lastPoint = {x: null, y: null};

  $('body').on('click', '.box-img-rotate', function(){
    if(stop == true)
    {
      stop = false;
      loadimg360();
    }
    else{
      stop = true;
    }
  }).on('mousewheel', '.box-img-rotate', function(e){
    if(stop == false)
    {
        stop = true;
    }
    if( e.originalEvent.detail < 0 || e.originalEvent.wheelDelta > 0) {
        i--;
        if(i == 0)
        {
          i = arr.length - 1;
        }
        img = arr[i].image;
        $('.modal img.img360').attr('src', img);
     }else {
        i++;
        if(i == arr.length)
        {
          i = 0;
        }
        img = arr[i].image;
        $('.modal img.img360').attr('src', img);
     }
  }).on('mousemove', '.box-img-rotate', function(e){
    // console.log(e.which);
    if(e.which == 1) {

    const leftOrRight = (
      e.clientX > lastPoint.x ? 'right'
      : e.clientX < lastPoint.x ? 'left'
      : 'none'
    )
    // console.log(e.clientX);
    // console.log(lastPoint);
    if(e.clientX < lastPoint.x) {
        //scroll up
        console.log('LEft');
        i--;
        if(i == 0)
        {
          i = arr.length - 1;
        }
        img = arr[i].image;
        $('.modal img.img360').attr('src', img);
     }else {
        //scroll down
        // console.log('Right');
        i++;
        if(i == arr.length)
        {
          i = 0;
        }
        img = arr[i].image;
        $('.modal img.img360').attr('src', img);
     }
   }

    lastPoint.x = e.clientX;
  });

  function loadimg360(){
    var max = arr.length;
    var img = '';

    timer = setInterval(function(){
      img = arr[i].image;
      $('.modal img.img360').attr('src', img);

      i++;

      if(i == max)
      {
        i = 0;
      }

      if(stop == true)
      {
        clearInterval(timer);
      }
    }, 100);
  }
  
  if($('.list-attribute').length > 0)
  {
      $('.list-attribute').find('.item').eq(0).trigger('click');
  }
  
  if($('.product-details-thumbnail').length > 0)
  {
      $('#thumbmenu-horizontal').change(function(){
          var length = $('.product-details-thumbnail .slick-active').length;
          var src = $('.product-details-thumbnail .slick-active').eq(length-1).find('img').attr('src');
      });
  }

  // Contact page
  
    function setCookie(cookieName, value){
        var dt = new Date();
        var time = dt.getTime();
        
        dt.setTime(24*60*60*1000);
        var expires = "expires="+ dt.toUTCString();
        
        document.cookie = cookieName + "=" + value + ";" + expires + "; path=/";
    }

    function getCookie(name) {
      var value = "; " + document.cookie;
      var parts = value.split("; " + name + "=");
      if (parts.length == 2) return parts.pop().split(";").shift();
    }
  
  var count_send = parseInt(getCookie('count_send_contact'));

    $('.contact-form button').click(function(){
        let form = $(this).parents('.contact-form');
        let customer_name = form.find('input[name="customer_name"]').val();
        let title_contact = form.find('input[name="title_contact"]');
        let customer_email = form.find('input[name="customer_email"]').val();
        let customer_phone = form.find('input[name="customer_phone"]').val();
        let customer_message = form.find('#customer_message').val();
        
        let type = $(this).data('type');
        let url = $(this).data('url');
        let data = {
            customer_name: customer_name,
            customer_email: customer_email,
            customer_phone: customer_phone,
            customer_message: customer_message
        };
        
        if(customer_name == '')
        {
          $('input[name="customer_name"]').focus();
          return false;
        }
        
        if(customer_email == '')
        {
          $('input[name="customer_email"]').focus();
          return false;
        }
        else
          if(checkEmail(customer_email) == false)
          {
            alert('Email không hợp lệ');
            return false;
          }
    
        if(title_contact.length > 0)
        {
            if(title_contact.val() == '')
            {
              $('input[name="title_contact"]').focus();
              return false;
            }
            else{
                data.title_contact = title_contact.val();
            }
        }
    
        if(customer_phone == '')
        {
          $('input[name="customer_phone"]').focus();
          return false;
        }
        else
          if(checkPhone(customer_phone) == false)
          {
            alert('Số điện thoại không hợp lệ');
            return false;
          }
    
        if(customer_message == '')
        {
          $('#customer_message').focus();
          return false;
        }
        
        if (count_send == 3) {
            $('.g-recaptcha').fadeIn();
        }
        
        if($('.g-recaptcha').attr('style') == '')
        {
            if(grecaptcha && grecaptcha.getResponse().length > 0)
            {
                $('#loader').fadeIn();
                if(type == 'ajax')
                {
                    ajaxPostContact(url, data);
                }
                else
                {
                    $(this).attr('type', 'submit');
                    location.reload();
                }
            }
            else
            {
                alert('Bạn chưa check recaptcha');
                return false;
            }
        }
        else{
            $('#loader').fadeIn();
            if(type == 'ajax')
            {
                ajaxPostContact(url, data);
            }
            else
            {
                $(this).attr('type', 'submit');
                location.reload();
            }
            
            count_send++;
            setCookie('count_send_contact', count_send);
        }
    });
  
    function ajaxPostContact(url, data){
      $.ajax({
            url: url,
            data: data,
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true)
                {
                    $('#loader').fadeOut();
                    $('.contact-form').html(`<div class="box-text-success"><p class="text-success">Cám ơn bạn đã gửi yêu cầu. Chúng tôi sẽ liên hệ với bạn sớm nhất.</p></div>`);
                }
            }
        })
    }
    
    //Add CSS ITEM
    function setSizePercent(){
        let width = $(window).innerWidth();
        let height = $(window).innerHeight();
        if(width < 1200)
        {
            $('.pie-chart.appeared').attr('data-size', 130);
        }
        else{
            $('.pie-chart.appeared').attr('data-size', 110);
        }
    }
    $(window).resize(function(){
        //setSizePercent()
    });
    //setSizePercent();
});