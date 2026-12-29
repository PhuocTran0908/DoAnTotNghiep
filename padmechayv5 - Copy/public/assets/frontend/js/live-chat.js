$(document).ready(function(){

    var width_window = $(window).innerWidth();
    let height_window = $(window).innerHeight();
    var title_before_change = document.title;
    var title_change = document.title;
    var countMessNew = 0;

    function fancybox_chat(){
        $(".fancybox-thumb-chat").fancybox({
            prevEffect  : 'elastic',
            nextEffect  : 'elastic',
            helpers : {
                title   : {
                    type: 'outside'
                },
                thumbs  : {
                    width   : 50,
                    height  : 50
                }
            }
        });
    }

	function checkEmail(email) {
	    var str = /^[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z0-9]/;
	    return str.test(email);
	}

	function checkPhone(phone) {
	    let arrPhone = ['089', '090', '093', '070', '076', '077', '078', '079', '098', '097', '096', '086', '032', '033', '034', '035', '036', '037', '038', '039', '091', '094', '088', '081', '082', '083', '084', '085', '092', '056', '058', '099', '059'];
        let result = false;
        
        if(/\D/.test(phone) == true)
        {
            
        }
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

    function scrollToBottom(){
        var boxScroll = $(".live-chat-popup .modal-body");
        var objDiv = $(".live-chat-popup .scroll-messages");
        boxScroll.scrollTop(objDiv.height()); 
    }

    function playAudio(countNew){
        var myAudio = new Audio(base_url + '/assets/am-bao-tin.mp3');
        //myAudio.muted = true;
        myAudio.play();
    }

    function stopAudio(){
        var myAudio = new Audio(base_url + '/assets/am-bao-tin.mp3');
        myAudio.pause();
        myAudio.currentTime = 0;
    }

    function updateAudio(countNew){
        let userchat = parseInt($('.box-chat').attr('data-id'));
        $.ajax({
            url: '/message',
            data: {
                userchat: userchat,
                countNew: countNew,
                statusAudio: false
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){
                    //stop audio
                    console.log(result);
                }
            }
        })
    }

    function checkHeightScroll()
    {
        let height_boxmess = 350;//parseInt($('.modal-body').innerHeight());
        let height_messages = parseInt($('.scroll-messages').innerHeight());

        if(height_messages > height_boxmess)
        {
            $('.live-chat-popup').addClass('is-scroll');
        }
        else{
            $('.live-chat-popup').removeClass('is-scroll');
        }
    }

    //checkHeightScroll();
    
    var setTimeout_clickIconChat;

    $('.btn-open-chat').click(function(){
        let _this = $('.icon-chat');
        let svg_chat = `<span class="count-chat" style="display: none"></span><svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512.012 512.012" height="512" viewBox="0 0 512.012 512.012" width="512" class="chat-svg"><g><path d="m333.201 115.038c-28.905-59.021-89.37-98.042-157.193-98.042-97.047 0-176 78.505-176 175 0 26.224 5.63 51.359 16.742 74.794l-16.451 82.265c-2.094 10.472 7.144 19.728 17.618 17.656l83.279-16.465c11.213 5.319 22.813 9.364 34.732 12.151-26.717-126.541 69.199-245.321 197.273-247.359z"/><path d="m495.266 394.79c2.874-6.061 5.373-12.237 7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148 75.486-183.148 174.804 0 96.414 78.361 174.857 174.743 174.997 26.143-.035 51.201-5.663 74.568-16.747 91.207 18.032 84.094 16.75 86.189 16.75 9.479 0 16.56-8.686 14.709-17.941z"/></g></svg>`;
        let svg_close_chat = `<span class="count-chat" style="display: none"></span><svg xmlns="http://www.w3.org/2000/svg" class="close-chat-svg" height="311pt" viewBox="0 0 311 311.07733" width="311pt"><path d="m16.035156 311.078125c-4.097656 0-8.195312-1.558594-11.308594-4.695313-6.25-6.25-6.25-16.382812 0-22.632812l279.0625-279.0625c6.25-6.25 16.382813-6.25 22.632813 0s6.25 16.382812 0 22.636719l-279.058594 279.058593c-3.136719 3.117188-7.234375 4.695313-11.328125 4.695313zm0 0"/><path d="m295.117188 311.078125c-4.097657 0-8.191407-1.558594-11.308594-4.695313l-279.082032-279.058593c-6.25-6.253907-6.25-16.386719 0-22.636719s16.382813-6.25 22.636719 0l279.058594 279.0625c6.25 6.25 6.25 16.382812 0 22.632812-3.136719 3.117188-7.230469 4.695313-11.304687 4.695313zm0 0"/></svg>`;
        
        if(_this.hasClass('open') == true)
        {
            $('.live-chat-popup').fadeOut();
            $(_this).removeClass('open');
            // $(_this).find('.icon').html(svg_chat);
        }else{
            $('.live-chat-popup').fadeIn();
            $(_this).addClass('open');
            // $(_this).find('.icon').html(svg_close_chat);
        }
        
        get_iconChat();
        
        $('.popup-chaomung').remove();
        
        clearTimeout(setTimeout_clickIconChat);

        scrollToBottom();
    });

    $('.popup-push .btn-open-chat-push').click(function(){
        let _this = $('.icon-chat');
        let svg_chat = `<span class="count-chat" style="display: none"></span><svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512.012 512.012" height="512" viewBox="0 0 512.012 512.012" width="512" class="chat-svg"><g><path d="m333.201 115.038c-28.905-59.021-89.37-98.042-157.193-98.042-97.047 0-176 78.505-176 175 0 26.224 5.63 51.359 16.742 74.794l-16.451 82.265c-2.094 10.472 7.144 19.728 17.618 17.656l83.279-16.465c11.213 5.319 22.813 9.364 34.732 12.151-26.717-126.541 69.199-245.321 197.273-247.359z"/><path d="m495.266 394.79c2.874-6.061 5.373-12.237 7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148 75.486-183.148 174.804 0 96.414 78.361 174.857 174.743 174.997 26.143-.035 51.201-5.663 74.568-16.747 91.207 18.032 84.094 16.75 86.189 16.75 9.479 0 16.56-8.686 14.709-17.941z"/></g></svg>`;
        let svg_close_chat = `<span class="count-chat" style="display: none"></span><svg xmlns="http://www.w3.org/2000/svg" class="close-chat-svg" height="311pt" viewBox="0 0 311 311.07733" width="311pt"><path d="m16.035156 311.078125c-4.097656 0-8.195312-1.558594-11.308594-4.695313-6.25-6.25-6.25-16.382812 0-22.632812l279.0625-279.0625c6.25-6.25 16.382813-6.25 22.632813 0s6.25 16.382812 0 22.636719l-279.058594 279.058593c-3.136719 3.117188-7.234375 4.695313-11.328125 4.695313zm0 0"/><path d="m295.117188 311.078125c-4.097657 0-8.191407-1.558594-11.308594-4.695313l-279.082032-279.058593c-6.25-6.253907-6.25-16.386719 0-22.636719s16.382813-6.25 22.636719 0l279.058594 279.0625c6.25 6.25 6.25 16.382812 0 22.632812-3.136719 3.117188-7.230469 4.695313-11.304687 4.695313zm0 0"/></svg>`;
        
        if(_this.hasClass('open') == true)
        {
            $('.live-chat-popup').fadeOut();
            $(_this).removeClass('open');
            // $(_this).find('.icon').html(svg_chat);
        }else{
            $('.live-chat-popup').fadeIn();
            $(_this).addClass('open');
            // $(_this).find('.icon').html(svg_close_chat);
        }
        
        get_iconChat();
        
        let parents = $(this).parents();

        $('.popup-push').fadeOut();
        
        clearTimeout(setTimeout_clickIconChat);

        //scrollToBottom();
    });

    $('.popup-chaomung .close').click(function(){
        $('.popup-chaomung').fadeOut();
    });
    
    function get_iconChat(){
        var width_window = $(window).innerWidth();

        let ob_icon_chat = $('.icon-chat');
        let background_icon = ob_icon_chat.attr('data-background');

        let type_icon_lap = ob_icon_chat.attr('data-type_icon_laptop');
        let height_laptop = ob_icon_chat.attr('data-height_laptop');
        let width_laptop = ob_icon_chat.attr('data-width_laptop');
        let color_laptop = ob_icon_chat.attr('data-color_laptop');
        let icon_chat_lap = ob_icon_chat.attr('data-icon_chat_lap');

        let type_icon_mb = ob_icon_chat.attr('data-type_icon_mobile');
        let height_mobile = ob_icon_chat.attr('data-height_mobile');
        let width_mobile = ob_icon_chat.attr('data-width_mobile');
        let color_mobile = ob_icon_chat.attr('data-color_mobile');
        let icon_chat_mb = ob_icon_chat.attr('data-icon_chat_mb');

        if(width_window > 990)
        {
            let css = {};

            if(height_laptop != '')
            {
                css.height = height_laptop;
            }

            if(width_laptop != '')
            {
                css.width = width_laptop;
            }

            if(color_laptop != '')
            {
                css.color = color_laptop;
            }

            ob_icon_chat.find('.icon').css(css);
            ob_icon_chat.find('.icon').html(icon_chat_lap);
        }
        else{

            let css = {};
            if(height_mobile != '')
            {
                css.height = height_mobile;
            }

            if(width_mobile != '')
            {
                css.width = width_mobile;
            }

            if(color_mobile != '')
            {
                css.color = color_mobile;
            }

            ob_icon_chat.find('.icon').css(css);

            ob_icon_chat.find('.icon').html(icon_chat_mb);
        }
        
        let check_img = ob_icon_chat.find('.icon').html();
        
        if(check_img.includes('<img src="'))
        {
            ob_icon_chat.attr('style','');
        }
        else{
            ob_icon_chat.attr('style', background_icon);
        }
    }

    get_iconChat();

    $(window).resize(function(){
        get_iconChat();
    })
    
    function get_styleForm(){
        
        let ob = $('.live-chat-popup .modal-content');
        let style = '';
        
        if(width_window > 990)
        {
            style = ob.attr('data-style_form_lap');
        }
        else{
            style = ob.attr('data-style_form_mb');
        }
        
        if(style != '')
        {
            ob.attr('style', style);
            let style_icon_chat = $('.icon-chat').attr('style') + ';' + style;
            $('.icon-chat').attr('style', style_icon_chat);
        }
    }
    get_styleForm();

    $('.icon-chat').click(function(){
    	let _this = $(this);
    	let svg_chat = `<span class="count-chat" style="display: none"></span><svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512.012 512.012" height="512" viewBox="0 0 512.012 512.012" width="512" class="chat-svg"><g><path d="m333.201 115.038c-28.905-59.021-89.37-98.042-157.193-98.042-97.047 0-176 78.505-176 175 0 26.224 5.63 51.359 16.742 74.794l-16.451 82.265c-2.094 10.472 7.144 19.728 17.618 17.656l83.279-16.465c11.213 5.319 22.813 9.364 34.732 12.151-26.717-126.541 69.199-245.321 197.273-247.359z"/><path d="m495.266 394.79c2.874-6.061 5.373-12.237 7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148 75.486-183.148 174.804 0 96.414 78.361 174.857 174.743 174.997 26.143-.035 51.201-5.663 74.568-16.747 91.207 18.032 84.094 16.75 86.189 16.75 9.479 0 16.56-8.686 14.709-17.941z"/></g></svg>`;
  		let svg_close_chat = `<span class="count-chat" style="display: none"></span><svg xmlns="http://www.w3.org/2000/svg" class="close-chat-svg" height="311pt" viewBox="0 0 311 311.07733" width="311pt"><path d="m16.035156 311.078125c-4.097656 0-8.195312-1.558594-11.308594-4.695313-6.25-6.25-6.25-16.382812 0-22.632812l279.0625-279.0625c6.25-6.25 16.382813-6.25 22.632813 0s6.25 16.382812 0 22.636719l-279.058594 279.058593c-3.136719 3.117188-7.234375 4.695313-11.328125 4.695313zm0 0"/><path d="m295.117188 311.078125c-4.097657 0-8.191407-1.558594-11.308594-4.695313l-279.082032-279.058593c-6.25-6.253907-6.25-16.386719 0-22.636719s16.382813-6.25 22.636719 0l279.058594 279.0625c6.25 6.25 6.25 16.382812 0 22.632812-3.136719 3.117188-7.230469 4.695313-11.304687 4.695313zm0 0"/></svg>`;
        
        if(_this.hasClass('open') == true)
        {
        	$('.live-chat-popup').fadeOut();
        	$(_this).removeClass('open');
        }else{
        	$('.live-chat-popup').fadeIn();
        	$(_this).addClass('open');
        }
        
        get_iconChat();
        
        clearTimeout(setTimeout_clickIconChat);
        
        checkHeightScroll();

        scrollToBottom();
    });

    $('.close-chat-svg').click(function(){
    	$('.icon-chat').trigger('click');
    });
    
    //var cookieName = 'fist_Visit';
    var cookieName = 'val_time';

    if( document.cookie.indexOf('fist_Visit=') == -1){
        //document.cookie = cookieName + '=false; path=/';
    }
    
    function delCookie(cookieName){
        document.cookie = cookieName + '=false; path=/';
    }
    
    function checkCookie() {
        if (getCookieUse('val_time') != 'false' && getCookieUse('val_time') != undefined) {
            let time_first = getCookieUse('val_time');
            let time_second = getCookieUse('timeClose');
            let get_30p = time_first * 30*60*1000;
            
            if(time_second >= get_30p)
            {
                $('.popup-chaomung .content .text').text('Chào mừng bạn quay trở lại');
                // $('.popup-chaomung').fadeIn();
                    
                /*setTimeout(function(){
                    $('.popup-chaomung .content .text').text('Chào mừng bạn quay trở lại');
                    $('.popup-chaomung').fadeIn();
                },5000);*/
            
                if($('.icon-chat').hasClass('open') == false)
                {
                    setTimeout(function(){
                        $('.icon-chat').trigger('click');
                    },5000);
                }
            }
        } else {
    
            var dt = new Date();
            var time = dt.getTime();
            
            dt.setTime(time + (24*60*60*1000));
            var expires = "expires="+ dt.toUTCString();
            
            document.cookie = cookieName + "=" + time + ";" + expires + "; path=/";
            $('.popup-chaomung').fadeIn();
            /*
            setTimeout(function(){
                $('.popup-push').fadeIn();
            },5000);
            */
            setTimeout_clickIconChat = setTimeout(function(){
                let greeting_txt = $('.greeting-txt').html();
                $('.popup-chaomung').fadeOut();
                //$('.live-chat-popup .modal-body .box-question').before(greeting_txt);
                $('.live-chat-popup .modal-body .scroll-messages').html(greeting_txt);
                $('.icon-chat').trigger('click');
            },10000);
        }
    }
    
    //delCookie('val_time');

    function getCookieUse(name) {
      var value = "; " + document.cookie;
      var parts = value.split("; " + name + "=");
      if (parts.length == 2) return parts.pop().split(";").shift();
    }
    
    checkCookie();
    
    /*window.addEventListener('beforeunload', function (e) {
        var confirmationMessage = '\o/';
        console.log(window.event.clientY );
        (e || window.event).returnValue = confirmationMessage; //Gecko + IE
        return confirmationMessage; //Webkit, Safari, Chrome
    });*/
    
    /*const beforeUnloadListener = (event) => {
      event.preventDefault();
      return event.returnValue = 'Are you sure you want to exit?';
    };
    
    // A function that invokes a callback when the page has unsaved changes.
    function onPageHasUnsavedChanges(){
      addEventListener('beforeunload', beforeUnloadListener, {capture: true});
    }
    
    // A function that invokes a callback when the page's unsaved changes are resolved.
    function onAllChangesSaved(){
      removeEventListener('beforeunload', beforeUnloadListener, {capture: true});
    }
    
    onPageHasUnsavedChanges();*/
    
    var inFormOrLink = false;
    $('a').on('click', function() { inFormOrLink = true; });
    $('form').bind('submit', function() { inFormOrLink = true; });
    
    if(inFormOrLink == false)
    {
        $(window).bind("beforeunload", function() {
            var dt = new Date();
            var time_close = dt.getTime();
            document.cookie = "timeClose=" + time_close + "; path=/";
        });
    }

    $('.service-item').click(function(){
    	let _this = $(this);
        if($(this).hasClass('active'))
        {
            _this.removeClass('active');
        }
        else{
            $('.service-item').removeClass('active');
            _this.addClass('active');
        }
    });

    $('body').on('click', '.show-ul', function(){
        let id = parseInt($(this).attr('data-id'));
        if($(this).hasClass('open') == true)
        {
            $(this).removeClass('open').prop('checked', false);
            $('.list_messageSample-' + id).find('input[type="radio"]').prop('checked', false);
            $('.list_messageSample-' + id).slideUp();
            $('.content').text('');
        }
        else{
            $(this).addClass('open');
            $('.list_messageSample').slideUp();
            $('.list_messageSample-' + id).slideDown();
        }
        
    });

    $('body').on('click', '.messageSample', function(){
        let id = parseInt($(this).prop('checked', true).val());

        $.ajax({
            url: '/messSample',
            data: {
                id: id
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){
                    let data = result.data;
                    $('.emoji-wysiwyg-editor.message').text(data.content);
                }
            }
        });
    });

    $('.btn-start-chat').click(function(){
    	let parent = $('.live-chat-popup');
    	let _this = $(this);
    	let type_chat = _this.attr('data-type');
    	let fullname = $('.fullname');
    	let email = $('.email');
    	let phone = $('.phone');
    	let content = $('.live-chat-popup').find('.content').val();
    	
    // 	let service = $('.service-item.active').data('id');
        
        if(fullname.length > 0)
        {
        	if(fullname.hasClass('required') && fullname.val() == '')
        	{
        		$('.error').text('Bạn chưa nhập tên').insertAfter('.fullname');
        	    $('.fullname').next('.error').fadeIn();
        		return false;
        	}
        	else{
        	    $('.fullname').next('.error').fadeOut();
        	}
        	
        	
        	if(email.hasClass('required') && email.val() == '')
        	{
        	    $mess = 'Bạn chưa nhập email';
        		$('.error').text($mess).insertAfter('.email');
        	    $('.email').next('.error').fadeIn();
        		return false;
    	    }
        	if(email.val() != '' && checkEmail(email.val()) == false)
        	{
        		$mess = 'Email không hợp lệ';
        		$('.error').text($mess).insertAfter('.email');
        	    $('.email').next('.error').fadeIn();
        		return false;
        	}else{
        	    $('.email').next('.error').fadeOut();
        	}
        	
        	let check_phone = checkPhone(phone.val());
        	
        	if(phone.hasClass('required') && phone.val() == '')
        	{
        	    $mess = 'Bạn chưa nhập số điện thoại';
        		$('.error').text($mess).insertAfter('.phone');
        	    $('.phone').next('.error').fadeIn();
        		return false;
    	    }
    	    
    	    if(check_phone == false)
    	    {
    	        $mess = 'Số điện thoại không hợp lệ';
        		$('.error').text($mess).insertAfter('.phone');
        	    $('.phone').next('.error').fadeIn();
        		return false;
    	    }else{
        	    $('.phone').next('.error').fadeOut();
        	}
	    }

    	if(content == '')
    	{
    		if($('.content').next('.error').length == 0)
    		{
    		    $('.error').text('Bạn chưa nhập nội dung').insertAfter('.content');
    		}
    		return false;
    	}
    	
    	$.ajax({
    		url: urlStartChat,
			data: {
				type_chat: type_chat,
				fullname: fullname.val(),
				email: email.val(),
				phone: phone.val(),
				content: content,
				// service: service,
			},
			dataType: 'json',
			method: 'post',
			success: function(result){
				if(result.success == true){
				    
				    if(type_chat == 3)
				    {
    					let temp = $('#is-chat').html();
    					parent.find('.box-chat').html(temp).attr({'data-id': result.userchat, 'data-chat': result.chat});
    					parent.find('.scroll-messages').html(result.message);
    					$('.menu-livechat-js').removeClass('display-none');
    
                        //load emoji
    
                        window.emojiPicker = new EmojiPicker({
                          emojiable_selector: '[data-emojiable=true]',
                          assetsPath: base_url + '/assets/emoji/img',
                          popupButtonClasses: 'fa fa-smile-o'
                        });
                        window.emojiPicker.discover();
                        //end load emoji
				    }
				    else{
				        $('.modal-content').addClass('send-offline');
                    	$('.modal-body').html('<p class="success">Cám ơn bạn đã gửi yêu cầu. Chúng tôi sẽ liên hệ với bạn sớm nhất</p>');
                        $('.modal-footer').remove();
				    }
				}
			}
    	});
    	
    });
    
    let message_to_bot = '';

    let arr_date_send = [];
    let arr_time_send = [];

    function userSendMess(){
        
        let type_bot = $('.live-chat-popup').attr('data-type').trim();
    	let message = $('.emoji-wysiwyg-editor.message').text();
    	let html_message = $('.emoji-wysiwyg-editor.message').html();
    	let message_input = html_message;
        let chatid = $('.box-chat').attr('data-chat');
    	let userchat = $('.box-chat').attr('data-id');
        let total_messages = '';
        let html_images = '';
    	html_message = html_message.replace(/<div>/g, ' ');
    	html_message = html_message.replace(/<\/div>/g, ' ');
        let arr_email = [];
        let arr_phone = [];
        
        let data = {};

        if(message_input != '')
        {
            let arrMess = html_message.split(' ');
            let arrPhone = ['089', '090', '093', '070', '076', '077', '078', '079', '098', '097', '096', '086', '032', '033', '034', '035', '036', '037', '038', '039', '091', '094', '088', '081', '082', '083', '084', '085', '092', '056', '058', '099', '059'];
            let arr_start_end = [];
            let arr_index = [];
            
            $(arrMess).each(function(key, item){
                let email = '';
                let numberphone = '';
                let start_number = -1;
                let between_number = -1;
                
                if(item.includes('@'))
                {
                    if(checkEmail(item) == true)
                    {
                        arr_email.push(item);
                    }
                }
                else{
        
                    if(item != '' && item != '<br>')
                    {
                        
                        $(arrPhone).each(function(keyD, itemDauso){
                            
                            if(item.indexOf(itemDauso) != -1 )
                            {
                                let itemDauso_split = item.split('');
                                let index = {};
                                let count_arr_phone = arr_phone.length;
                                
                                $(itemDauso_split).each(function(keyC, value){
                                    
                                    if(/\d/.test(value) == true)
                                    {
                                        if(start_number == -1)
                                        {
                                            start_number = keyC;
                                            if(arr_index.indexOf(keyC) == -1)
                                            {
                                                index['start'] = keyC;
                                            }
                                        }
                                    }
                                    else{
                                        if(between_number == -1 && start_number != -1)
                                        {
                                            between_number = keyC;
                                            index['end'] = keyC;
                                        }
                                    }
                                    
                                    if(between_number != -1 || (between_number == -1 && keyC == (itemDauso_split.length - 1)))
                                    {
                                        let start = index.start;
                                        
                                        if(start != undefined)
                                        {
                                            let end = index.end;
                                            
                                            if(end == undefined)
                                            {
                                                end = item.length;
                                            }
                                        
                                            let phone = item.substring(start, end);
                                            
                                            if(arr_phone.indexOf(phone) == -1 && phone.length == 10)
                                            {
                                                arr_phone.push(phone);
                                            }
                                        }
                                        
                                        let count_arrIndex_push = arr_phone.length;
                                        
                                        if(count_arrIndex_push > count_arr_phone)
                                        {
                                            start_number = between_number = -1;
                                            index = {};
                                        }
                                    }
                                });
                            }
                        });
                    }
                }
            });
            
            message_input = `<p class="UUU"><label class="item-message isUmess">` + message_input + `</label></p>`;
        }

        if($('input[name="images"]').length > 0)
        {
            html_images = $('input[name="images"]').val();

            message_input += '<div class="images-u">' + html_images + '</div>';
        }

    	if(message_input == '')
    	{
    		$('.error').text('Bạn chưa nhập lời nhắn').insertAfter('.emoji-wysiwyg-editor.message');
    		return false;
    	}
        else{
            $('.error').text('');
        }
        
        let check_img_last = $('.scroll-messages').children().last().find('img');
        let find_A = $('.scroll-messages').find('.box-mess-time.AAA').last().index();
        let length_mess = $('.scroll-messages').children().length;
        
        let count_file = 0;
        let count_mess_U = length_mess - find_A;
        
        if((find_A >= 0 && count_mess_U > 4) || (find_A == -1 && length_mess == 5))
        {
            let show_noti = 'Bạn được phép gửi tối đa 5 tin liên tiếp';
            $('.error').text(show_noti).insertAfter('.live-chat-popup .modal-body');
            return false;
        }
        else{
            
            if(find_A == -1)
            {
                find_A = 0;
            }
            
            for(var i = find_A; i < length_mess; i++)
            {
                let get_child = $('.scroll-messages').children().eq(i).html();
                let check_child_file = $('.scroll-messages').children().eq(i).html().includes('item-img');
                
                if(check_child_file == true)
                {
                    //count_file++;
            
                    if($('.images').length > 0 && $('.images').val() != '')
                    {
                        let show_noti = 'Bạn chỉ có thể gửi tối đa 1 tệp trong 1 lượt gửi tin';
                        $('.error').text(show_noti).insertAfter('.live-chat-popup .modal-body');
                        $('.images').val('');
                        $('.list-images .image').remove();
                        return false;
                    }
                }
            }
        }
        
        if(userchat == undefined)
        {
			data = {
			    register: true,
				message: message_input
			};
        }
        else{
            data = {
				chatid: chatid,
                userchat: userchat,
				message: message_input
			};
        }
        
        let email = null;
        let phone = null;
        
        if(arr_email.length > 0)
        {
            email = JSON.stringify(arr_email);
        }
        
        if(arr_phone.length > 0)
        {
            phone = JSON.stringify(arr_phone);
        }
        
        data.email = arr_email;
        data.phone = arr_phone;
        
    	$.ajax({
    		url: urlSendMessage,
			data: data,
			dataType: 'json',
			method: 'post',
			success: function(result){
				if(result.success == true){
				    
				    let rs_userchat = result.userchat;
				    let rs_chat = result.chat;
				    let rs_message = result.message;
                    let itemMess = '';
				    
                    $('input[name="images"]').val('');
					$('.message').val('');
                    $('.list-images').html('');
                    $('.emoji-wysiwyg-editor').html('');

                    let today = new Date();
                    let day = today.getDate();
                    let month = today.getMonth() + 1;
                    let year = today.getFullYear();
                    let hour = today.getHours();
                    let minutes = today.getMinutes();

                    if(month < 10)
                    {
                        month = '0' + month;
                    }
                    if(day < 10)
                    {
                        day = '0' + day;
                    }
                    if(hour < 10)
                    {
                        hour = '0' + hour;
                    }
                    if(minutes < 10)
                    {
                        minutes = '0' + minutes;
                    }

                    let date_time = year + '-' + month + '-' + day;
                    let h_m = hour + ':' + minutes;

                    if(arr_time_send.indexOf(h_m) == -1)
                    {
                        let classA = '';;
                        if(result.user_reply != null)
                        {
                            classA += ' AAA';
                        }
                        itemMess += '<div class="box-mess-time' + classA + '">';
                        time_mess = h_m;
                        if(arr_date_send.indexOf(date_time) == -1){
                            time_mess += ', ' + day + ' Tháng ' + month + ', ' + year;
                            arr_date_send.push(date_time);
                        }
                        itemMess += '<p class="time">' + time_mess + '</p>';
                    }

                    itemMess += rs_message;

                    if(arr_time_send.indexOf(h_m) == -1)
                    {
                        itemMess += '</div>';
                        arr_time_send.push(h_m);
                    }
                    
                    if(data.register == true && userchat ==  undefined)
                    {

                        if($('.no_login').length == 1)
                        {
                            let data_mess = {
                                userchat: userchat
                            };
                            autoLoadMess(data_mess, true);
                        }

                        $('.live-chat-popup .box-chat').attr({'data-id': rs_userchat, 'data-chat': rs_chat});
    					$('.menu-livechat-js').removeClass('display-none');
    					$('.box-chat .scroll-messages').html(itemMess);
                    }
                    else{
                        $('.box-chat .scroll-messages').append(itemMess);
                    }
                    
                    if(type_bot == 'bot')
                    {
                        postMessageBot(message_input, rs_userchat, rs_chat);
                    }
                    
                    scrollToBottom();
                    checkHeightScroll();
				}
			}
    	})
    }

    function userGetMess(data){

        $.ajax({
            async: false,
            cache: false,
            url: '/message',
            data: data,
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let user = result.user;
                    if(user != null)
                    {
                        let chats = user.chats;

                        let itemMess = '';

                        if(chats != null)
                        {
                            if(chats.messages.length > 0)
                            {

                                let arr_date = [];
                                let arr_time = [];

                                $(chats.messages).each(function(key, item){
                                    let created_at = item.created_at;
                                    let date_time = created_at.split(' ');
                                    let date_split = date_time[0].split('-');
                                    let day = date_split[2];
                                    let month = date_split[1];
                                    let year = date_split[0];
                                    let time = date_time[1].split(':');
                                    let h_m = time[0] + ':' + time[1];

                                    if(arr_time.indexOf(h_m) == -1)
                                    {
                                        let classA = '';;
                                        if(item.user_reply != null)
                                        {
                                            classA += ' AAA';
                                        }
                                        itemMess += '<div class="box-mess-time' + classA + '">';
                                        time_mess = h_m;
                                        if(arr_date.indexOf(date_time[0]) == -1){
                                            time_mess += ', ' + day + ' Tháng ' + month + ', ' + year;
                                            arr_date.push(date_time[0]);
                                            arr_date_send.push(date_time[0]);
                                        }
                                        if(arr_date_send.indexOf(date_time[0]) == -1){
                                            arr_date_send.push(date_time[0]);
                                        }
                                        itemMess += '<p class="time">' + time_mess + '</p>';
                                    }

                                    itemMess += item.message;

                                    if(arr_time.indexOf(h_m) == -1)
                                    {
                                        itemMess += '</div>';
                                        arr_time.push(h_m);
                                    }

                                    if(arr_time_send.indexOf(h_m) == -1)
                                    {
                                        arr_time_send.push(h_m);
                                    }
                                });
                            }
                            $('.box-chat .scroll-messages').html(itemMess);

                            if(user.countMessNew > 0)
                            {
                                countMessNew = user.countMessNew;

                                document.title = title_change;
                            }

                            if(user.startAudio == true)
                            {
                                
                            }
                            else{
                                //stopAudio();
                            }

                            if(user.startAudio == false)
                            {
                                stopAudio = false;
                            }
                            else{
                                playAudio(countMessNew);
                            }

                            //console.log(user.startAudio);

                            checkHeightScroll();
                            fancybox_chat();
                        }
                        else{
                            $('.live-chat-popup .modal-footer').remove();
                            $('.box-chat .scroll-messages').after('<p class="end" style="text-align: center;">Hội thoại kết thúc</p>');
                            $('.box-chat').removeAttr('data-id');
                            $('.box-chat').removeAttr('data-chat');
                            location.reload();
                        }
                    }
                }
                else{
                    toastr.error('Lấy dữ liệu thất bại');
                }
            }
        })
    }
    
    function postMessageBot(message, userchat, chat)
    {
        $.ajax({
            url: '/messagebot',
            data: {
                userchat: userchat,
                message: message,
                chat: chat
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    
				    let rs_message = result.message;
				    
                    $('.box-chat .scroll-messages').append(rs_message);
                    
                    scrollToBottom();
                    checkHeightScroll();
                }
                else{
                    toastr.error('Lấy dữ liệu thất bại');
                }
            }
        })
    }

    function updateStatus(chat, userid){
        $.ajax({
            url: urlUpdateStatusMess,
            data: {
                chat: chat,
                userchat: userid
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                }
            }
        })
    }

    $('body').on('click', '.btn-send-message', function(){
    	let _this = $(this);
    	userSendMess();
    });

    $('body').on('keyup', '.emoji-wysiwyg-editor.message', function(event){
        let _this = $(this);
        if (event.keyCode === 13) {
            userSendMess();
        }
    });

    $('body').on('click', '.emoji-wysiwyg-editor.message', function(event){
        let userchat = $('.box-chat').attr('data-id');
        let chat = $('.box-chat').attr('data-chat');

        countMessNew = 0;

        document.title = title_before_change;
        
        if(chat!= undefined)
        {
            updateStatus(chat, userchat);
        }
    });
    
    //End update status

    $('body').on('click', '.btn-upload-image', function(){

        var route_prefix = '/filemanager';
        var elclick = $(this).data('input');
        var target_preview = $('.list-images');

        window.open(route_prefix + '?type=image', 'FileManager', 'width=900,height=600');

        window.SetUrl = function (items) {
            var file_path = items.map(function (item) {
              return item.url;
            }).join(',');

            let images = '';

            // clear previous preview
            if(target_preview.find('input[name="images"]').length == 0)
            {
                target_preview.append('<input type="hidden" name="images" class="images">');
            }
            else{
                images = $('input[name="images"]').val();
            }
            // set or change the preview image src
            items.forEach(function (item) {
                if(item.is_image == true)
                {
                    let htmlImg = `
                    <div class="image">
                        <div class="close remove-image-chat">
                            <i class="fas fa-times"></i>
                        </div>
                            <img src="` + item.thumb_url + `">
                    </div>`;
                    images += `<div class="item-img"><a class="fancybox-thumb-chat" rel="fancybox-thumb" href="` + item.thumb_url + `"><img src="` + item.thumb_url + `"></a></div>`;
                
                    target_preview.append(htmlImg);
                }
                else{
                    let svg_download = '<svg xmlns="http://www.w3.org/2000/svg" class="download-svg" height="512" viewBox="0 0 512 512" width="512"><g id="Solid"><path d="m239.029 384.97a24 24 0 0 0 33.942 0l90.509-90.509a24 24 0 0 0 0-33.941 24 24 0 0 0 -33.941 0l-49.539 49.539v-262.059a24 24 0 0 0 -48 0v262.059l-49.539-49.539a24 24 0 0 0 -33.941 0 24 24 0 0 0 0 33.941z"/><path d="m464 232a24 24 0 0 0 -24 24v184h-368v-184a24 24 0 0 0 -48 0v192a40 40 0 0 0 40 40h384a40 40 0 0 0 40-40v-192a24 24 0 0 0 -24-24z"/></g></svg>';

                    images = `<div class="fileU">` + `<a href="` + item.url + `" download>` + svg_download + `</a><a href="` + item.url + `" target="_blank">` + item.name + `</a></div>`;
                }
                target_preview.find('input[name="images"]').val(images);
            });

            // trigger change event
            //target_preview.trigger('change');
            //$('.message').trigger('focus');

            var e = $.Event("keyup", { keyCode: 13 } );
            $('.emoji-wysiwyg-editor.message').trigger(e);
        };

        return false;
    });

    $('body').on('click', '.btn-upload-file', function(){

        var route_prefix = '/filemanager';
        var elclick = $(this).data('input');
        var target_preview = $('.list-images');

        window.open(route_prefix + '?type=file', 'FileManager', 'width=900,height=600');

        window.SetUrl = function (items) {
            var file_path = items.map(function (item) {
              return item.url;
            }).join(',');

            // set the value of the desired input to image url
            //target_input.val('').val(file_path).trigger('change');

            let file = '';

            // clear previous preview
            if(target_preview.find('input[name="images"]').length == 0)
            {
                target_preview.append('<input type="hidden" name="images" class="images">');
            }
            else{
                file = $('input[name="images"]').val();
            }
            // set or change the preview image src
            items.forEach(function (item) {
                
                if(item.is_image == true)
                {
                    let htmlImg = `
                    <div class="image">
                        <div class="close remove-image-chat">
                            <i class="fas fa-times"></i>
                        </div>
                            <img src="` + item.thumb_url + `">
                    </div>`;
                    file += `<div class="item-img"><a class="fancybox-thumb-chat" rel="fancybox-thumb" href="` + item.thumb_url + `"><img src="` + item.thumb_url + `"></a></div>`;
                
                    target_preview.append(htmlImg);
                }
                else{
                    let svg_download = '<svg xmlns="http://www.w3.org/2000/svg" class="download-svg" height="512" viewBox="0 0 512 512" width="512"><g id="Solid"><path d="m239.029 384.97a24 24 0 0 0 33.942 0l90.509-90.509a24 24 0 0 0 0-33.941 24 24 0 0 0 -33.941 0l-49.539 49.539v-262.059a24 24 0 0 0 -48 0v262.059l-49.539-49.539a24 24 0 0 0 -33.941 0 24 24 0 0 0 0 33.941z"/><path d="m464 232a24 24 0 0 0 -24 24v184h-368v-184a24 24 0 0 0 -48 0v192a40 40 0 0 0 40 40h384a40 40 0 0 0 40-40v-192a24 24 0 0 0 -24-24z"/></g></svg>';

                    file = `<div class="fileU">` + `<a href="` + item.url + `" download>` + svg_download + `</a><a href="` + item.url + `" target="_blank">` + item.name + `</a></div>`;
                }

                // let svg_download = '<svg xmlns="http://www.w3.org/2000/svg" class="download-svg" height="512" viewBox="0 0 512 512" width="512"><g id="Solid"><path d="m239.029 384.97a24 24 0 0 0 33.942 0l90.509-90.509a24 24 0 0 0 0-33.941 24 24 0 0 0 -33.941 0l-49.539 49.539v-262.059a24 24 0 0 0 -48 0v262.059l-49.539-49.539a24 24 0 0 0 -33.941 0 24 24 0 0 0 0 33.941z"/><path d="m464 232a24 24 0 0 0 -24 24v184h-368v-184a24 24 0 0 0 -48 0v192a40 40 0 0 0 40 40h384a40 40 0 0 0 40-40v-192a24 24 0 0 0 -24-24z"/></g></svg>';

                // file += `<div class="fileU">` + `<a href="` + item.url + `" download>` + svg_download + `</a><a href="` + item.url + `" target="_blank">` + item.name + `</a></div>`;

                // console.log(item);
                // return false;
            });

            target_preview.find('input[name="images"]').val(file);

            var e = $.Event("keyup", { keyCode: 13 } );
            $('.emoji-wysiwyg-editor.message').trigger(e);
        };

        return false;
    });

    $('body').on('click', '.remove-image-chat', function(){
        let _this = $(this);
        _this.parent('.image').remove();

        let images = '';

        $('.list-images .image').each(function(){
            let image = $(this).find('img').attr('src');
            images += '<div class="item-img"><img src="' + image + '"></div>';
        });

        $('.images').val(images);
    });

    //Auto load mess
    if($('.box-chat').length > 0)
    {
        if($('.popup-push').length > 0 && $('.popup-push').attr('style') != '')
        {
            let time_push = $('.popup-push').attr('data-time_push');
            
            if(time_push == '')
            {
                time_push = 5000;
            }
            else{
                time_push = time_push * 1000;
            }
            
            var push = setInterval(function() {
                let userchat = parseInt($('.box-chat').attr('data-id'));
                
                if($('.popup-push').attr('style') == '')
                {
                    clearInterval(push);
                }
                else{
                    setTimeout(function(){
                        $('.popup-push').fadeIn();
                    },1000);
                }
            }, time_push);
        }

        $('.popup-push .close').click(function(){
            $('.popup-push').fadeOut();
            $('.count-chat').text(1).fadeIn();
        });
        
        if($('.box-chat').attr('data-chat') != undefined && $('.live-chat-popup').attr('data-type') == '' && $('.has-admin-online').length > 0)
        {
            var countNew = 0;
            var stopAudio = true;
            let userchat = parseInt($('.box-chat').attr('data-id'));
            let data_mess = {
                userchat: userchat
            };

            autoLoadMess(data_mess, true);
    
            /*setInterval(function() {
    
                
    
                if(userchat != undefined)
                {
                    if(push)
                    {
                        clearInterval(push);
                    }

                    let data_mess = {
                        userchat: userchat,
                        countNew: countNew
                    };

                    userGetMess(data_mess);
                }
            }, 1000);
    
            let countPlay = 0;
            setInterval(function() {
    
                let countMessL1 = countMessNew;
    
                if(countPlay == 1){
                    // stopAudio();
                }
    
                if(countMessNew > 0)
                {
                    // countPlay = 0;
                    // if(countPlay == 0){
                        
                    //     countPlay = 1;
                    // }
    
                    countNew = countMessNew;
                    
                    document.title = ' (' + countMessNew + ' tin nhắn mới)';
    
                    if($('.icon-chat').hasClass('open') == false)
                    {
                        $('.count-chat').text(countMessNew).fadeIn();
                    }
                    else{
                        $('.count-chat').fadeOut().text('');
                    }
                    
                    scrollToBottom();
                }
            }, 2000);*/
        }
    }

    function autoLoadMess(data_mess, load = false){
        if(load == true)
        {
            setInterval(function() {
                userGetMess(data_mess);
            }, 1000);

            setInterval(function() {
                if(countMessNew > 0)
                {
                    document.title = ' (' + countMessNew + ' tin nhắn mới)';
        
                    if($('.icon-chat').hasClass('open') == false)
                    {
                        $('.count-chat').text(countMessNew).fadeIn();
                    }
                    else{
                        $('.count-chat').fadeOut().text('');
                    }
                    
                    scrollToBottom();
                }
            }, 2000);
        }
    }

    //End auto load mess

    $('body').on('click', '.menu-livechat-js', function(){
    	if($(this).hasClass('open'))
    	{
    		$(this).removeClass('open');
    		$('.box-mnlivechat').slideUp();
    	}
    	else{
    		$('.box-mnlivechat').slideDown();
    		$(this).addClass('open');
    	}
    });

    $('body').on('click', '.exit', function(){

    	let userchat = $('.box-chat').attr('data-id');
        let chat = $('.box-chat').attr('data-chat');

    	$.ajax({
    		url: urlExitChat,
			data: {
				chat: chat,
                userchat: userchat
			},
			dataType: 'json',
			method: 'post',
			success: function(result){
				if(result.success == true){
					let temp = $('#start-chat').html();
					$('.box-chat').html(temp).removeAttr('data-id');
                    $('.box-mnlivechat').slideUp();
					$('.menu-livechat-js').addClass('display-none').removeClass('open');
				}
			}
    	})
    });
});