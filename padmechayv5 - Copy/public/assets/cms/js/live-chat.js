function clickOutside(boxObj, obj){
    var $win = $(window); // or $box parent container
    var $box = $(boxObj);//$(".header-menu");
    $win.on("click.Bst", function(event){
        if ($box.has(event.target).length == 0 && !$box.is(event.target)){
           $(obj).slideUp().removeClass('open');//$('.header-menu ul.open').slideUp().removeClass('open');
        }
    });
}

$(document).ready(function(){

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
    
    $('body').on('click', '.remove-box',function(){
        $(this).parents('.js-root-box').remove();
    });
    
    $('body').on('click', '.remove-item',function(){
        $(this).parents('.js-root-item').remove();
    });
    
    function setCookie(cookieName, value, expires){
        let cookie = cookieName + "=" + value + ";";
        if(expires != null)
        {
            cookie += expires + ';';
        }
        document.cookie = cookie + "path=/";
    }

    function getCookie(cookieName) {
      var value = "; " + document.cookie;
      var parts = value.split("; " + cookieName + "=");
      if (parts.length == 2) return parts.pop().split(";").shift();
    }

    var auth = parseInt($('.auth').data('aut'));

    $('body').on('click', '.remove-notify-chat', function(){
        $('#notify-block').css('right', '-100%');
        setCookie('cache_countNew', getCookie('countNew'));
        setCookie('countNew', 0);
        stopAudio();
        
        let data = {
            del_countAll : true
        };
        
        getChats(data);
    });

    $('body').on('click', '.time-close.slideUp', function(){
        $(this).removeClass('slideUp').addClass('slideDown');
        $(this).find('small').text('(Hiển thị)');
        $(this).next().slideUp();
    });
    
    function checkHeightScroll_ListUsers()
    {
        let height_window = $(window).innerHeight();
        let height_listUsers = 0;
        
        $('.list-users .user-info').each(function(){
            let height_user = $(this).innerHeight();
            height_listUsers += height_user;
        });
        
        let height_headerUsers = $('.header-user').innerHeight();
        let height_logo = $('#kt_aside_brand').innerHeight();
        let height_Users = height_logo + height_headerUsers + height_listUsers;
        let height_over = height_window - (height_logo + height_headerUsers) - 52;
    
        if(height_Users > height_window)
        {
            $('.list-users').css({'overflow-y' : 'scroll', 'height' : height_over + 'px'});
        }
        else{
            $('.list-users').removeAttr('style');
        }
    }
    
    checkHeightScroll_ListUsers();
    
    // Status Online

    $('body').on('change', '#status_online', function(){
        let status = $(this).val();
        
        if($(this).prop('checked') == true)
        {
            status = 1;
        }
        else{
            status = 0;
        }
        
        $.ajax({
            url: base_url + '/cms/statusOnline',
            data: {
                status: status
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Chuyển trạng thái thành công');
                    location.reload();
                }
                else{
                    toastr.error('Chuyển trạng thái thất bại');
                }
            }
        })
        
    });
    
    // Status Chat
    
    var status_chat = 'open';
    var data_status = {};
    
    $('.btn-chat').click(function(){
        
        $('.btn-chat').removeClass('btn-chat-active');
        $(this).addClass('btn-chat-active');
        
        status_chat = $(this).attr('data-value');
        
        data_status = {
            status_chat: status_chat
        }
        
        getChats(data_status);
        
    });
    
    // End Status Chat

    $('body').on('click', '.time-close.slideDown', function(){
        $(this).removeClass('slideDown').addClass('slideUp');
        $(this).find('small').text('(Thu gọn)');
        $(this).next().slideDown();
    });

    $('body').on('click', '.menu-user-chat', function(){
        $('.menuChat').slideDown();
    });

    $('.hover-btn').hover(function(){
        let title = $(this).attr('alt');
        $('.tooltip-inner').text(title);
        $('.tooltip').appendTo($(this)).css('display', 'block');
    }).mouseleave(function(){
        $(this).find('.tooltip').css('display', 'none');
    });

    clickOutside(".menu-user-chat", '.menuChat');

    clickOutside(".result-product", '.result-product');
    clickOutside(".result-sample", '.result-sample');

    clickOutside(".setting", '.ul-menu-setting');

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

    fancybox_chat();

    function scrollToBottom(){
        var boxScroll = $(".list-messages");
        var objDiv = $(".scroll-messages");
        boxScroll.scrollTop(objDiv.height()); 
    }

    function playAudio(){
        var myAudio = new Audio(base_url + '/public/assets/am-bao-tin.mp3');
        myAudio.play();
    }

    function stopAudio(){
        var myAudio = new Audio(base_url + '/public/assets/am-bao-tin.mp3');
        myAudio.pause();
        myAudio.currentTime = 0;
    }

    function checkHeightScroll()
    {
        let height_messages = parseInt($('.scroll-messages').height());

        if(height_messages > 500)
        {
            $('.list-messages').addClass('is-scroll');
        }
        else{
            $('.list-messages').removeClass('is-scroll');
        }
    }

    checkHeightScroll();
    
    var data = {};

    $('body').on('click', '.search', function(){
        let input_search = $('.search-input .name').val();

        if(input_search == '')
        {
            swal.fire('Bạn chưa nhập user cần tìm', "", "error");
            return false;
        }
        
        data = {
            datasearch: {
                'username': input_search
            }
        };
        
        getChats(data);
        
        $('.user-info').eq(0).trigger('click');
    });

    // Search Message
    
    var keywordMessage = '';

    $('body').on('click', '.search-in-message', function(){
        keywordMessage = $('.input-search-message').val();
    });
    
    function searchMessage(){
        if(keywordMessage != '')
        {
            $( ".scroll-messages" ).find( ":contains('" + keywordMessage + "')" ).css({
                "font-style": "italic",
                "font-weight": "bolder",
                "color" : "#000",
                "background-color" : "yellow"
            });
        }
    }

    $('body').on('click', '.search-mesage', function(){
        $('.box-search-mess').slideDown();
    });

    $('body').on('click', '.hide-popup-search-message', function(){
        $('.box-search-mess').slideUp();
    });
    
    //js get, send mess chat

    let arr_date_send = [];
    let arr_time_send = [];

    function sendMess(){

        let chat = $('.box-chats').attr('data-chatid');
        let userid = $('.box-chats').attr('data-userid');
        let message = $('.emoji-wysiwyg-editor.message').html();
        let data_message = '';
        let auth_avatar = '';
        
        if($('.auth-avatar').length > 0)
        {
            auth_avatar = `<span class="A_avatar">` + $('.auth-avatar').html() + '</span>';
        }
        
        if(message != '')
        {
            data_message = `<p class="AAA">`;
            data_message += auth_avatar;
            data_message += `<label class="item-message isAmess">` + message + `</label>`;
            data_message += `</p>`;

            if($('input[name="images"]').length > 0)
            {
                images = $('input[name="images"]').val();
                
                data_message += '<div class="images-a">' + images + '</div>';
            }
        }
        else{
            if($('input[name="images"]').length > 0)
            {
                images = $('input[name="images"]').val();
                
                data_message += '<div class="images-a">' + auth_avatar + images + '</div>';
            }
        }

        if(data_message == '')
        {
            $('.error').text('Bạn chưa nhập lời nhắn').insertAfter('.emoji-wysiwyg-editor.message');
            return false;
        }
        
        $.ajax({
            url: urlReplyChat,
            data: {
                chat: chat,
                userchat: userid,
                message: data_message
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    
                    $('input[name="images"]').val('');
                    $('.message').val('');
                    $('.list-images').html('');
                    $('.emoji-wysiwyg-editor').html('');

                    let message = result.message;
                    let itemMess = '';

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
                        itemMess += '<div class="box-mess-time">';
                        time_mess = h_m;
                        if(arr_date_send.indexOf(date_time) == -1){
                            time_mess += ', ' + day + ' Tháng ' + month + ', ' + year;
                            arr_date_send.push(date_time);
                        }
                        itemMess += '<p class="time">' + time_mess + '</p>';
                    }

                    itemMess += message;

                    if(arr_time_send.indexOf(h_m) == -1)
                    {
                        itemMess += '</div>';
                        arr_time_send.push(h_m);
                    }

                    $('.box-chats .scroll-messages').append(itemMess);
                    scrollToBottom();
                    fancybox_chat();
                }
                else{
                    swal.fire(result.message, "", "error");
                }
            }
        });
        
    }

    function updateStatusMess(chat, userid){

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
                    $('.user-info-' + userid).find('.status-new').remove();
                }
            }
        })
    }
    
    var countMessageAll = 0;
    
    function getChats(data){
        
        countMessageAll = 0;

        $.ajax({
            cache:false,
            async: false,
            url: '/cms/chats',
            data: data,
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let users = result.users;
                    let htmlUsers = '';

                    let userchat = parseInt($('body').find('.box-chats').attr('data-userid'));
                    
                    countMessageAll = result.countMessageAll;
                    
                    if(users != null)
                    {
                        $(users).each(function(key, item){
                            
                            //countMessageAll += item.countMessNew;
                            
                            if($('.box-user-chat').length > 0)
                            {

                                let classActive = '';
                                let ismess = '';
                                let htmlMessNew = '';
                                let phone = '';
                                let isOnline = '';
    
                                if(userchat === item.userchat_id)
                                {
                                    ismess = ' ismess';
                                }
    
                                if(item.countMessNew > 0)
                                {
                                    htmlMessNew += '<span class="status-new">' + item.countMessNew + '</span>';
                                }
                                
                                if($('.user-info-' + userActive).length == 0)
                                {
                                    $('.user-info').eq(0).trigger('click');
                                    userActive = parseInt($('.user-info').eq(0).attr('data-id'));
                                }
    
                                if(userActive === item.id)
                                {
                                    classActive = 'active';
    
                                    //set header chat
                                    $('.header').find('.txt_fullname').text(item.name);
    
                                    let statusOnline = '(Offline)';
    
                                    if(item.status_online === 1)
                                    {
                                        statusOnline = '(Online)';
                                        $('.header').find('.status-chat').addClass('online');
                                        $('.header').find('.status-chat').removeClass('offline');
                                    }
                                    else{
                                        $('.header').find('.status-chat').removeClass('online');
                                        $('.header').find('.status-chat').addClass('offline');
                                    }
                                    $('.header').find('.text-status').text(statusOnline);
                                }
    
                                if(item.phone != null)
                                {
                                    phone = `<p class="phone">` + item.phone + `</p>`;
                                }
    
                                if(item.status_online === 1)
                                {
                                    isOnline = `<span class="status-chat online"></span>`;
                                }
                                else{
                                    isOnline = `<span class="status-chat offline"></span>`;
                                }
    
                                htmlUsers += `
                                <div class="row user-info user-info-` + item.id + ` cursor ` + classActive + `" data-id="` + item.id + `">
                                    <div class="col-lg-3 avatar">
                                          <img src="/assets/frontend/image/avatar.png" style="max-width: 100%">
                                    </div>
                                    <div class="col-lg-9 fullname">
                                        ` + isOnline + `
                                        ` + htmlMessNew + `
                                        <p class="txt_fullname">` + item.name + `</p>
                                        ` + phone + `
                                        </div>
                                </div>`;
    
                                if(item.id === userchat)
                                {
                                    let htmlChat = '';
    
                                    let orders = item.orders;
                                    let chats = item.chats;
                                    let itemMess = '';
                                    // let get_img = '';
                                    // let get_file = '';
    
                                    if(chats.length > 0)
                                    {
                                        $(chats).each(function(keyC, itemC){

                                            let arr_date = [];
                                            let arr_time = [];

                                            $(itemC.messages).each(function(key, item){
                                                let message = item.message;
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
                                                    itemMess += '<div class="box-mess-time">';
                                                    time_mess = h_m;
                                                    if(arr_date.indexOf(date_time[0]) == -1){
                                                        time_mess += ', ' + day + ' Tháng ' + month + ', ' + year;
                                                        arr_date.push(date_time[0]);
                                                    }
                                                    if(arr_date_send.indexOf(date_time[0]) == -1){
                                                        arr_date_send.push(date_time[0]);
                                                    }
                                                    itemMess += '<p class="time">' + time_mess + '</p>';
                                                }

                                                itemMess += message;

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
    
                                            if(itemC.status == 'new')
                                            {
                                                $('.header').find('.btn-finish').attr('data-id', itemC.id).css('display', 'block');
                                            }
                                            else{
    
                                                if(itemC.status == 'share')
                                                {
                                                    itemMess += '<p class="isShare">----- Hội thoại được chuyển tiếp tới <b>' + itemC.shareTo.name + '</b> ------</p>';
                                                    $('.btn-share').addClass('hidden');
                                                }
    
                                                if(itemC.status == 'close' || itemC.status == 'share'){
                                                    $('.footer-start').addClass('hidden');
                                                    $('.footer-send').addClass('hidden');
                                                    $('.box-sample').addClass('hidden');
                                                    $('.user-info-' + itemC.userchat_id).find('.status-new').remove();
                                                }
    
                                                $('.header').find('.btn-finish').css('display', 'none');
                                            }
                                            $('.temp-chats').find('.box-chats').attr({'data-chatid': itemC.id, 'data-userid': userchat});
                                        });
                                    }
                                    /*
                                    $('.box-list-order').fadeOut();

                                    if(orders.length > 0)
                                    {
                                        let temp_order = '';
                                        $(orders).each(function(key, order){
                                            temp_order += `
                                                <p class="item-order">
                                                    <b>` + order.order_code + `</b>
                                                    <a href="` + base_url + `/cms/order/detail/` + order.order_id + `" target="_blank">Xem chi tiết</a>
                                                </p>
                                                `;
                                        });
                                        $('.list-order').html(temp_order);
                                        $('.box-list-order').fadeIn();
                                    }
                                    */
                                    if($('.images-list').height() >= 300)
                                    {
                                        $('.images-list').addClass('scroll');
                                    }
                                    else{
                                        $('.images-list').removeClass('scroll');
                                    }
                                    
                                    if($('.files-list').height() >= 300)
                                    {
                                        $('.files-list').addClass('scroll');
                                    }
                                    else{
                                        $('.files-list').removeClass('scroll');
                                    }
                                    
                                    $('.temp-chats').find('.box-chats').find('.scroll-messages').html(itemMess);
    
                                    fancybox_chat();
                                    
                                    searchMessage();
                                }
                            }
                        });
                    }
                    else{
                        htmlUsers = '<p class="text-white text-center">Không có dữ liệu</p>';
                    }
                    
                    if($('.box-user-chat').length > 0){
                        $('.list-users').html(htmlUsers);
                    }

                    $('.count-message').text(countMessageAll);
                    checkHeightScroll_ListUsers();
                }
                else{
                    toastr.error('Lấy dữ liệu thất bại');
                }
            }
        });
        
        let cookie_countNew = getCookie('countNew');
        let cache_countNew = getCookie('cache_countNew');
        
        if(cookie_countNew == undefined)
        {
            setCookie('countNew', countMessageAll);
        }else{
            if(cache_countNew != countMessageAll && cookie_countNew != 0)
            {
                setCookie('countNew', countMessageAll);
            }
        }
    }

    function getMess(userid){

        $.ajax({
            url: '/cms/chat',
            data: {
                userchat: userid
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){
                    let sample = result.sample;
                    let user = result.user;
                    let chats = user.chats;
                    let location = chats.location;
                    let footerchats = '';
                    let listImages = '';
                    let itemMess = '';
                    
                    getFullName(user);
                    
                    let name = user.name;
                    let email = user.email;
                    let phone = user.phone;

                    let orders = user.orders;
                    
                    if(name.includes('livechat_'))
                    {
                        name = '';
                    }
                    
                    $('.name_customer').val(name);
                    $('.phone_customer').val(phone);
                    $('.email_customer').val(email);

                    $('.box-list-order').fadeOut();

                    if(orders.length > 0)
                    {
                        let temp_order = '';
                        $(orders).each(function(key, item){
                            temp_order += `
                                <p class="item-order">
                                    <b>` + item.order_code + `</b>
                                    <a href="` + base_url + `/cms/order/detail/` + item.order_id + `" target="_blank">Xem chi tiết</a>
                                </p>
                                `;
                        });
                        $('.list-order').html(temp_order);
                        $('.box-list-order').fadeIn();
                    }

                    if(chats.status == 'new' && chats.user_reply === null)
                    {
                        $('.btn-isReply').attr({'data-id': user.id, 'data-chatid': chats.id});
                        $('.footer-start').removeClass('hidden');
                        $('.footer-send').addClass('hidden');
                        $('.box-sample').addClass('hidden');
                    }
                    else
                    {
                        if(chats.status != 'close'){
                            $('.footer-start').addClass('hidden');
                            $('.footer-send').removeClass('hidden');
                            $('.box-sample').removeClass('hidden');
                        }
                    }

                    $('.btn-share').removeClass('hidden');

                    listImages = '<div class="list-images"></div>';
                    
                    if($('.box-sample').length > 0)
                    {
                        let sample_html = '';
                        let sample_tab = '';
                        
                        if(sample == null)
                        {
                            $('.nav.nav-tabs').html('Không có tin mẫu');
                            $('.group-sample').html('');
                        }
                        else{
                            $(sample).each(function(key, item){
                                let metadata_new = item.metadata_new;
                                let metadata_old = item.metadata_old;
                                let active = '';
                                let message_samples_new = '';
                                let name_new = item.name_group;
                                let message_new = null;
                                
                                if(key == 0)
                                {
                                     active = 'active';
                                }
                                
                                if(metadata_new != null)
                                {
                                    message_new = metadata_new['message_sample'];
                                    
                                    sample_tab += `<li class="nav-item cursor nav-item-` + item.id + `" data-id="` + item.id + `">
                                        <span class="nav-link ` + active + `" data-toggle="tab" href="#tab` + item.id + `">` + name_new + `</span>
                                    </li>`;
                                
                                    sample_html += `<div class="tab-pane ` + active + `" id="tab` + item.id + `" data-length="6">`;
                                    
                                    $(message_new).each(function(keyM, itemM){
                                    
                                        sample_html += `
                                            <div class="list_messageSample list_messageSample-` + keyM + `" style="">
                                                <p class="select-sample messageSample-` + keyM + `">
                                                    <label class="cursor flex align-items-center">
                                                        <input type="radio" name="messageSample" class="messageSample" value="` + itemM + `">` + itemM + `
                                                    </label>
                                                    <span class="btn-schema btn-send_from_sample" data-value="` + itemM + `">Gửi</span>
                                                </p>
                                            </div>
                                        `;
                                        
                                    });
                                }
                                else{
                                    sample_html += `Chưa nhập câu trả lời`;
                                }
                                
                                sample_html += `</div>`;
                            });
                            
                            $('.nav.nav-tabs').html(sample_tab);
                            
                            $('.group-sample').html(sample_html);
                        }
                    }

                    if(chats.id > 0)
                    {
                        let html = '';

                        $(chats).each(function(keyC, itemC){

                            let html_boxChat = '';
                            let listMess = '';
                            let svg_check = '<svg xmlns="http://www.w3.org/2000/svg" class="check-svg" height="512pt" viewBox="0 0 512 512" width="512pt"><path d="m256 0c-141.164062 0-256 114.835938-256 256s114.835938 256 256 256 256-114.835938 256-256-114.835938-256-256-256zm129.75 201.75-138.667969 138.664062c-4.160156 4.160157-9.621093 6.253907-15.082031 6.253907s-10.921875-2.09375-15.082031-6.253907l-69.332031-69.332031c-8.34375-8.339843-8.34375-21.824219 0-30.164062 8.339843-8.34375 21.820312-8.34375 30.164062 0l54.25 54.25 123.585938-123.582031c8.339843-8.34375 21.820312-8.34375 30.164062 0 8.339844 8.339843 8.339844 21.820312 0 30.164062zm0 0"/></svg>';
                            let class_Close = '';
                            
                            let get_img = '';
                            let get_file = '';

                            if(itemC.messages.length > 0)
                            {
                                if(itemC.status == 'new')
                                {
                                    $('.header').find('.btn-finish').attr('data-id', itemC.id).css('display', 'block');
                                    $('.header').find('.btn-block').attr('data-user_id', userid).css('display', 'block');
                                }
                                else{
                                    $('.header').find('.menu-user-chat').css('display', 'none');
                                }

                                let arr_date = [];
                                let arr_time = [];

                                $(itemC.messages).each(function(key, item){

                                    let ismess = '';
                                    let message = item.message;
                                    let created_at = item.created_at;
                                    let date_time = created_at.split(' ');
                                    let date_split = date_time[0].split('-');
                                    let day = date_split[2];
                                    let month = date_split[1];
                                    let year = date_split[0];
                                    let time = date_time[1].split(':');
                                    let h_m = time[0] + ':' + time[1];

                                    if(message.includes('class="item-img"') == true && message.includes('<img src') == true)
                                    {
                                        get_img += message
                                    }
                                    
                                    if(message.includes('class="download-svg"') == true)
                                    {
                                        get_file += message
                                    }

                                    if(auth === item.user_reply  && item.user_reply !== null)
                                    {
                                        ismess = ' ismess';
                                    }

                                    if(arr_time.indexOf(h_m) == -1)
                                    {
                                        itemMess += '<div class="box-mess-time">';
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

                                    itemMess += message;

                                    if(arr_time.indexOf(h_m) == -1)
                                    {
                                        itemMess += '</div>';
                                        arr_time.push(h_m);
                                    }

                                    if(arr_time_send.indexOf(h_m) == -1)
                                    {
                                        arr_time_send.push(h_m);
                                    }

                                    if(item.status == 'seen')
                                    {
                                        // itemMess += `<div class="isSeen"></div>`;
                                    }
                                });
                                
                                //hoi thoai dong
                                if(itemC.status == 'close')
                                {
                                    let userFinish = '';
    
                                    if(itemC.userFinish != undefined)
                                    {
                                        userFinish = 'Hội thoại hoàn thành bởi <b>' + itemC.userFinish.name + '</b> ';
                                    }
                                    else{
                                        userFinish = 'User đã đóng hội thoại ';
                                    }
    
                                    itemMess += '<p class="time-close slideDown cursor">' + userFinish + itemC.updated_at + '</p>';
                                    class_Close = '';//'isClose';
                                }

                                let statusMess = '';
                                listMess += `
                                    <div class="list-messages ` + statusMess + `">
                                        <div class="scroll-messages">` + itemMess + `</div>
                                    </div>`;
                            }
                            
                            if(get_img == '')
                            {
                                get_img = 'Không có dữ liệu';
                            }
                            
                            if(get_file == '')
                            {
                                get_file = 'Không có dữ liệu';
                            }
                            
                            $('.right-gallery .content-gallery .images-list').html(get_img);
                            $('.right-gallery .content-gallery .files-list').html(get_file);

                            if(itemC.status == 'close' || itemC.status == 'share'){
                                $('.footer-start').addClass('hidden');
                                $('.footer-send').addClass('hidden');
                                $('.box-sample').addClass('hidden');
                            }

                            html_boxChat += `<div class="box-chats ` + class_Close + `" data-chatid="` + itemC.id + `" data-userid="` + userid + `">
                                ` + listMess + `
                                ` + listImages + `</div>`;

                            html += html_boxChat;
                            
                        });
                        
                        let get_history = '';
                        
                        if(location != null)
                        {
                            let arrLocation = location.split(',');
                            
                            $(arrLocation).each(function(key, item){
                                let content_url = item.split(base_url);
                                if(content_url.length > 1)
                                {
                                    get_history += '<p><a href="' + item + '" target="_blank">' + content_url[1].trim('/') + '</a></p>';
                                }
                            });
                        }
                            
                        $('.right-gallery .content-gallery .history-list').html(get_history);

                        fancybox_chat();

                        $('.temp-chats .body').html(html);
                    }
                    else{

                        let html = '';

                        html += `<div class="box-chats" data-userid="` + userid + `">`;
                            html += `<div class="list-messages">Hội thoại đã đóng</div>`;
                        html += `</div>`;
                        $('.temp-chats .body').html(html);
                        $('.footer-start').addClass('hidden');
                        $('.footer-send').addClass('hidden');
                        $('.box-sample').addClass('hidden');
                    }
                    checkHeightScroll();
                    scrollToBottom();
                }
                else{
                    toastr.error('Lấy dữ liệu thất bại');
                }
            }
        });
    }

    var userActive = parseInt($('.user-info.active').attr('data-id'));
    
    if($('.list-users').attr('data-detail') != '')
    {
        userActive = parseInt($('.list-users').attr('data-detail'));
        
        let params = new URLSearchParams(window.location.search);
        
        const location = window.location.href;
        let chat_active = location.split('#id_chat')[1];
        
        if(chat_active != undefined)
        {
            window.location.href = base_url + '/cms/chats?id=' + chat_active;
        }
    }

    $('body').on('click', '.btn-send-message', function(){
        sendMess();
    });

    $('body').on('click', '.btn-send_from_sample', function(){
        let val = $(this).attr('data-value');
        $(this).parents('.select-sample').find('.messageSample').prop('checked', true);
        $('.emoji-wysiwyg-editor.message').html(val);
        sendMess();
    });

    $('body').on('click', '.btn-upload-image', function(){

        var route_prefix = '/filemanager';
        var elclick = $(this).data('input');
        var target_preview = $('.list-images');

        window.open(route_prefix + '?type=image', 'FileManager', 'width=900,height=600');

        window.SetUrl = function (items) {
            var file_path = items.map(function (item) {
              return item.url;
            }).join(',');

            // set the value of the desired input to image url
            //target_input.val('').val(file_path).trigger('change');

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
                    file += `<div class="item-img"><a class="fancybox-thumb-chat" rel="fancybox-thumb" href="` + item.thumb_url + `"><img src="` + item.thumb_url + `"></a></div>`;
                
                    target_preview.append(htmlImg);
                }
                else{
                    let svg_download = '<svg xmlns="http://www.w3.org/2000/svg" class="download-svg" height="512" viewBox="0 0 512 512" width="512"><g id="Solid"><path d="m239.029 384.97a24 24 0 0 0 33.942 0l90.509-90.509a24 24 0 0 0 0-33.941 24 24 0 0 0 -33.941 0l-49.539 49.539v-262.059a24 24 0 0 0 -48 0v262.059l-49.539-49.539a24 24 0 0 0 -33.941 0 24 24 0 0 0 0 33.941z"/><path d="m464 232a24 24 0 0 0 -24 24v184h-368v-184a24 24 0 0 0 -48 0v192a40 40 0 0 0 40 40h384a40 40 0 0 0 40-40v-192a24 24 0 0 0 -24-24z"/></g></svg>';

                    file = `<div class="fileA">` + `<a href="` + item.url + `" download>` + svg_download + `</a><a href="` + item.url + `" target="_blank">` + item.name + `</a></div>`;
                }
                target_preview.find('input[name="images"]').val(file);
            });

            // trigger change event
            target_preview.trigger('change');
            $('.message').trigger('focus');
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

                    file = `<div class="fileA">` + `<a href="` + item.url + `" download>` + svg_download + `</a><a href="` + item.url + `" target="_blank">` + item.name + `</a></div>`;
                }
                target_preview.find('input[name="images"]').val(file);
            });

            var e = $.Event("keyup", { keyCode: 13 } );
            $('.emoji-wysiwyg-editor.message').trigger(e);
        };

        return false;
    });

    $('body').on('click', '.btn-message-sample', function(){
        let temp_sample = $('#show-sample').html();
        $('.modal .modal-title').text('Chọn tin nhắn mẫu');
        $('.modal .modal-body').html(temp_sample);
        $('.modal .btn-primary').text('Chọn');
        $('.modal').addClass('popup-list-sample popup-show-sample-send-message').modal('show');
    });
    
    $('body').on('click', '.messageSample', function(){
        $('.emoji-wysiwyg-editor.message').text($(this).val());
    });

    $('body').on('click', '.popup-show-sample-send-message .btn-primary', function(){
        let content = $('.show-content .content').text();
        $('.message').text(content);
        $('.emoji-wysiwyg-editor.message').trigger('focus');
        $('.popup-show-sample-send-message').modal('hide');
    });

    $('.btn-isReply').click(function(){
        let _this = $(this);
        let userchat = _this.attr('data-id');
        let chatid = _this.attr('data-chatid');

        $.ajax({
            url: urlReply,
            data: {
                id: userchat,
                chatid: chatid
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    $('.footer-start').addClass('hidden');
                    $('.footer-send').removeClass('hidden');
                    $('.box-sample').removeClass('hidden');
                }
                else{
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    });

    $('.btn-finish').click(function(){
        let _this = $(this);
        let userchat = $('.box-chats').attr('data-id');
        let chatid = $('.box-chats').attr('data-chatid');

        $.ajax({
            url: urlFinish,
            data: {
                id: userchat,
                chatid: chatid
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    location.reload();
                }
                else{
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    });
    
    $('body').on('click', '.btn-block', function(){
        let _this = $(this);
        let userchat = $('.box-chats').attr('data-userid');
        let chatid = $('.box-chats').attr('data-chatid');

        $.ajax({
            url: urlBlock,
            data: {
                id: userchat,
                chatid: chatid
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    location.reload();
                }
                else{
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    });

    $('.btn-share').click(function(){
        let temp_sample = $('#share-chat').html();
        $('.modal .modal-title').text('Chuyển tiếp tin');
        $('.modal .modal-body').html(temp_sample);
        $('.modal .btn-primary').text('Chuyển tiếp');
        $('.modal').addClass('popup-list-sample popup-share-message').modal('show');
    });

    $('body').on('click', '.popup-share-message .btn-primary', function(){
        let permission_seen = $('input[name="permission_seen"]:checked').val();
        let user_share = $('input[name="user_share"]:checked').val();
        let chatid = $('.box-chats').attr('data-chatid');

        $.ajax({
            url: '/cms/share-chat',
            data: {
                seen: permission_seen,
                user_share: user_share,
                chatid: chatid
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    $('.popup-share-message').modal('hide');
                    toastr.success('Chuyển tiếp thành công');
                }
                else{
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    });

    $('body').on('click', '.btn-continue-chat', function(){
        let _this = $(this);
        sendMess();
    });

    $('body').on('click', '.emoji-wysiwyg-editor.message', function(){
        let chat = $('.box-chats').attr('data-chatid');
        let userid = $('.box-chats').attr('data-userid');
        updateStatusMess(chat, userid);
    });

    $('body').on('keyup', '.emoji-wysiwyg-editor.message', function(event){
        let _this = $(this);
        if (event.keyCode == 13) {
            sendMess();
        }
    });
    
    if($('.box-user-chat').length > 0)
    {
        if($('.user-info').length > 0)
        {
            const queryString = window.location.search;
            const urlParams = new URLSearchParams(queryString);
            const id = urlParams.get('id');
            let userActive = id;
            if(userActive == '')
            {
                userActive = $('.user-info').eq(0).attr('data-id');
                $('.user-info').eq(0).trigger('click');
            }
            getMess(userActive);
            getChats(null);
            $('.customers-box').fadeIn();
        }
        else{
            $('.customers-box').fadeOut();
        }
    }
    
    function getFullName(data){
        
        let userfullname = data.name;//_this.find('.txt_fullname').text();
        let userstatusOnline = data.status_online;//_this.find('.status-chat');

        $('.header').find('.txt_fullname').text(userfullname);

        let statusOnline = '(Offline)';
        $('.header').find('.status-chat').attr('class', 'status-chat offline');

        if(userstatusOnline === 1)
        {
            statusOnline = '(Online)';
            $('.header').find('.status-chat').attr('class', 'status-chat online');
        }
        
        $('.header').find('.text-status').text(statusOnline);
    }

    $('body').on('click', '.user-info.active', function(){
        let _this = $(this);
        let userchat = _this.attr('data-id');
        
        // getFullName(_this);
        //let chat = _this.attr('data-chat');
        // getMess(userchat, chat);
        // getMess(userchat);
    });

    $('body').on('click', '.user-info', function(){
        let _this = $(this);
        let userchat = parseInt(_this.attr('data-id'));

        userActive = userchat;
        
        $('.list-users').attr('data-detail', userActive);
        
        const queryString = window.location.search;
        const urlParams = new URLSearchParams(queryString);
        const id = urlParams.get('id');
        let location = base_url + '/cms/chats?id=' + id;
        
        window.location.href = location + '#id_chat' + userActive;

        $('.user-info').removeClass('active');
        _this.addClass('active');
        getMess(userchat);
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

    // Setting chat

    $('body').on('click', '.setting', function(){
        $('.ul-menu-setting').slideDown();
    });

    function saveGreeting(){
        
        let content = CKEDITOR.instances['content_greeting'].getData();
        
        $.ajax({
            url: '/cms/addGreeting',
            data: {
                content: content
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Lưu dữ liệu thành công');
                    $('.popup-post-greeting').modal('hide');
                }
                else{
                    toastr.error('Thêm dữ liệu thất bại');
                }
            }
        })
    }
    
    function getGroupSample(){

        $.ajax({
            url: '/cms/listGroupSample',
            data: {},
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let tr = '';
                    let active = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="edit-svg cursor" height="512pt" viewBox="0 0 512 511" width="512pt"><path d="m405.332031 256.484375c-11.796875 0-21.332031 9.558594-21.332031 21.332031v170.667969c0 11.753906-9.558594 21.332031-21.332031 21.332031h-298.667969c-11.777344 0-21.332031-9.578125-21.332031-21.332031v-298.667969c0-11.753906 9.554687-21.332031 21.332031-21.332031h170.667969c11.796875 0 21.332031-9.558594 21.332031-21.332031 0-11.777344-9.535156-21.335938-21.332031-21.335938h-170.667969c-35.285156 0-64 28.714844-64 64v298.667969c0 35.285156 28.714844 64 64 64h298.667969c35.285156 0 64-28.714844 64-64v-170.667969c0-11.796875-9.539063-21.332031-21.335938-21.332031zm0 0"/><path d="m200.019531 237.050781c-1.492187 1.492188-2.496093 3.390625-2.921875 5.4375l-15.082031 75.4375c-.703125 3.496094.40625 7.101563 2.921875 9.640625 2.027344 2.027344 4.757812 3.113282 7.554688 3.113282.679687 0 1.386718-.0625 2.089843-.210938l75.414063-15.082031c2.089844-.429688 3.988281-1.429688 5.460937-2.925781l168.789063-168.789063-75.414063-75.410156zm0 0"/><path d="m496.382812 16.101562c-20.796874-20.800781-54.632812-20.800781-75.414062 0l-29.523438 29.523438 75.414063 75.414062 29.523437-29.527343c10.070313-10.046875 15.617188-23.445313 15.617188-37.695313s-5.546875-27.648437-15.617188-37.714844zm0 0"/></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="delete-svg cursor" enable-background="new 0 0 512 512" height="512" viewBox="0 0 512 512" width="512"><g><path d="m424 64h-88v-16c0-26.467-21.533-48-48-48h-64c-26.467 0-48 21.533-48 48v16h-88c-22.056 0-40 17.944-40 40v56c0 8.836 7.164 16 16 16h8.744l13.823 290.283c1.221 25.636 22.281 45.717 47.945 45.717h242.976c25.665 0 46.725-20.081 47.945-45.717l13.823-290.283h8.744c8.836 0 16-7.164 16-16v-56c0-22.056-17.944-40-40-40zm-216-16c0-8.822 7.178-16 16-16h64c8.822 0 16 7.178 16 16v16h-96zm-128 56c0-4.411 3.589-8 8-8h336c4.411 0 8 3.589 8 8v40c-4.931 0-331.567 0-352 0zm313.469 360.761c-.407 8.545-7.427 15.239-15.981 15.239h-242.976c-8.555 0-15.575-6.694-15.981-15.239l-13.751-288.761h302.44z"/><path d="m256 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m336 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m176 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/></g></svg>
                    `;

                    if(result.groupSample.length > 0)
                    {
                        $(result.groupSample).each(function(key, item){
                            
                            let checked = '';
                            
                            if(item.show == 1)
                            {
                                checked = 'checked';
                            }
                            tr += '<tr class="row-' + item.id + '">';
                                tr += '<td>' + item.title + '</td>';
                                tr += '<td>' + item.permission + '</td>';
                                tr += '<td><label><input type="checkbox" class="show_popupchat" value="' + item.id + '" ' + checked + '></label></td>';
                                tr += '<td data-id="' + item.id + '">' + active + '</td>';
                            tr += '</tr>';
                        });
                    }
                    else{
                        tr = '<tr><td>Chưa có dữ liệu</td></tr>';
                    }

                    $('.list_sample_table tbody').html(tr);
                }
                else{

                }
            }
        })
    }

    function groupSample(id){

        $.ajax({
            url: '/cms/groupSample',
            data: {
                id: id
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let data = result.data;

                    $('.popup-edit-groupSample .quyen option').each(function(){

                        let per = $(this).val();

                        if(per == data.permission)
                        {
                            $(this).prop('selected', true);
                        }
                    });

                    $('.popup-edit-groupSample').find('.title').val(data.title);
                }
                else{

                }
            }
        })
    }

    function saveGroupSample(id){

        let quyen = $('.quyen option:selected').val();
        let title = $('.title').val();

        if(title == '')
        {
            swal.fire("Bạn phải nhập Tiêu để Nhóm tin mẫu", "", "error");
            return false;
        }

        $.ajax({
            url: '/cms/saveGroupSample',
            data: {
                id: id,
                quyen: quyen,
                title: title,
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){

                    let tr = '';
                    let active = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="edit-svg cursor" height="512pt" viewBox="0 0 512 511" width="512pt"><path d="m405.332031 256.484375c-11.796875 0-21.332031 9.558594-21.332031 21.332031v170.667969c0 11.753906-9.558594 21.332031-21.332031 21.332031h-298.667969c-11.777344 0-21.332031-9.578125-21.332031-21.332031v-298.667969c0-11.753906 9.554687-21.332031 21.332031-21.332031h170.667969c11.796875 0 21.332031-9.558594 21.332031-21.332031 0-11.777344-9.535156-21.335938-21.332031-21.335938h-170.667969c-35.285156 0-64 28.714844-64 64v298.667969c0 35.285156 28.714844 64 64 64h298.667969c35.285156 0 64-28.714844 64-64v-170.667969c0-11.796875-9.539063-21.332031-21.335938-21.332031zm0 0"/><path d="m200.019531 237.050781c-1.492187 1.492188-2.496093 3.390625-2.921875 5.4375l-15.082031 75.4375c-.703125 3.496094.40625 7.101563 2.921875 9.640625 2.027344 2.027344 4.757812 3.113282 7.554688 3.113282.679687 0 1.386718-.0625 2.089843-.210938l75.414063-15.082031c2.089844-.429688 3.988281-1.429688 5.460937-2.925781l168.789063-168.789063-75.414063-75.410156zm0 0"/><path d="m496.382812 16.101562c-20.796874-20.800781-54.632812-20.800781-75.414062 0l-29.523438 29.523438 75.414063 75.414062 29.523437-29.527343c10.070313-10.046875 15.617188-23.445313 15.617188-37.695313s-5.546875-27.648437-15.617188-37.714844zm0 0"/></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="delete-svg cursor" enable-background="new 0 0 512 512" height="512" viewBox="0 0 512 512" width="512"><g><path d="m424 64h-88v-16c0-26.467-21.533-48-48-48h-64c-26.467 0-48 21.533-48 48v16h-88c-22.056 0-40 17.944-40 40v56c0 8.836 7.164 16 16 16h8.744l13.823 290.283c1.221 25.636 22.281 45.717 47.945 45.717h242.976c25.665 0 46.725-20.081 47.945-45.717l13.823-290.283h8.744c8.836 0 16-7.164 16-16v-56c0-22.056-17.944-40-40-40zm-216-16c0-8.822 7.178-16 16-16h64c8.822 0 16 7.178 16 16v16h-96zm-128 56c0-4.411 3.589-8 8-8h336c4.411 0 8 3.589 8 8v40c-4.931 0-331.567 0-352 0zm313.469 360.761c-.407 8.545-7.427 15.239-15.981 15.239h-242.976c-8.555 0-15.575-6.694-15.981-15.239l-13.751-288.761h302.44z"/><path d="m256 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m336 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m176 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/></g></svg>
                    `;

                    tr += '<td>' + title + '</td>';
                    tr += '<td>' + quyen + '</td>';
                    tr += '<td data-id="' + result.id + '">' + active + '</td>';

                    if(id != undefined)//edit
                    {
                        $('.row-' + id).html(tr);
                    }
                    else{
                        tr_tag = '<tr class="row-' + result.id + '">' + tr + '</tr>';
                        $('.list_sample_table tbody').append(tr_tag);
                    }

                    toastr.success('Thêm dữ liệu thành công');
                }
                else{
                    toastr.error('Thêm dữ liệu thất bại');
                }
            }
        });

        $('.popup-add-groupSample').modal('hide');
        $('.popup-edit-groupSample').modal('hide');
    }

    function checkGroupSample(id){

        $.ajax({
            url: '/cms/checkboxGroup',
            data: {
                id: id
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Cập nhật thành công');
                }
                else{
                    toastr.error('Cập nhật thất bại');
                }
            }
        })
    }
    
    function deleteGroupSample(id){

        $.ajax({
            url: '/cms/deleteGroup',
            data: {
                id: id
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Xóa thành công');
                    $('.row-' + id).remove();
                }
            }
        })
    }

    $('body').on('click', '.greeting', function(){

        if($('.popup-edit-greeting').length == 0)
        {
            $('.modal').insertAfter('.modal').addClass('popup-list-sample popup-post-greeting');
        }

        let temp_greeting = $('#js-greeting').html();

        let modal_ = $('.popup-post-greeting');

        modal_.modal('show');
        modal_.find('.modal-body').html(temp_greeting);

        //getGreeting();
        
        modal_.find('.btn-secondary').fadeOut();
    });

    $('body').on('click', '.popup-post-greeting .btn-primary', function(){
        saveGreeting();
    });
    
    $('body').on('click', '.groupSample', function(){

        if($('.popup-edit-groupSample').length == 0)
        {
            $('.modal').insertAfter('.modal').addClass('popup-list-sample popup-list-groupSample');
        }

        let temp_groupSample = $('#js-list-groupSample').html();
        let svg_add = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="add-svg" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
            <g>
                <g>
                    <path d="M256,0C114.833,0,0,114.833,0,256s114.833,256,256,256s256-114.853,256-256S397.167,0,256,0z M256,472.341    c-119.275,0-216.341-97.046-216.341-216.341S136.725,39.659,256,39.659S472.341,136.705,472.341,256S375.295,472.341,256,472.341z    "/>
                </g>
            </g>
            <g>
                <g>
                    <path d="M355.148,234.386H275.83v-79.318c0-10.946-8.864-19.83-19.83-19.83s-19.83,8.884-19.83,19.83v79.318h-79.318    c-10.966,0-19.83,8.884-19.83,19.83s8.864,19.83,19.83,19.83h79.318v79.318c0,10.946,8.864,19.83,19.83,19.83    s19.83-8.884,19.83-19.83v-79.318h79.318c10.966,0,19.83-8.884,19.83-19.83S366.114,234.386,355.148,234.386z"/>
                </g>
            </g>
            </svg>`;

        let modal_ = $('.popup-list-groupSample');

        modal_.modal('show');
        modal_.find('.modal-body').html(temp_groupSample);

        getGroupSample();

        modal_.find('.btn-primary').html(svg_add + ' Tạo nhóm tin nhắn mẫu');
        modal_.find('.btn-secondary').fadeOut();
    });
    
    $('body').on('click', '.popup-list-groupSample .btn-primary', function(){

        let html = '' + $('.modal').html() + '';
        let temp_add = $('#add-groupSample').html();

        if($('.popup-add-groupSample').length == 0)
        {
            $(html).insertAfter('.popup-list-groupSample').wrap('<div class="modal"></div>');
            $('.popup-list-groupSample').next().addClass('popup-add-sample popup-add-groupSample');
        }

        let modal_ = $('.popup-add-groupSample');
        modal_.find('.modal-body').html(temp_add);
        modal_.find('.btn-primary').html('Lưu');
        modal_.modal('show');
    });

    $('body').on('click', '.popup-add-groupSample .btn-primary', function(){
        saveGroupSample();
    });

    $('body').on('click', '.popup-list-groupSample .edit-svg', function(){

        let html = $('.modal').html();
        let temp_add = $('#add-groupSample').html();

        if($('.popup-edit-groupSample').length == 0)
        {
            $(html).insertAfter('.popup-list-groupSample').wrap('<div class="modal"></div>');
            $('.popup-list-groupSample').next().addClass('popup-edit-sample popup-edit-groupSample');
        }

        let modal_ = $('.popup-edit-groupSample');
        let id = parseInt($(this).parent('td').attr('data-id'));
        
        modal_.find('.modal-body').html(temp_add);
        modal_.find('.btn-primary').text('Lưu').attr('data-id', id);
        modal_.modal('show');

        groupSample(id);
    });

    $('body').on('click', '.popup-edit-groupSample .btn-primary', function(){
        let id = parseInt($(this).attr('data-id'));
        saveGroupSample(id);
    });

    $('body').on('change', '.show_popupchat', function(){
        let id = parseInt($(this).val());
        checkGroupSample(id);
    });

    $('body').on('click', '.popup-list-groupSample .delete-svg', function(){
        let id = parseInt($(this).parent('td').attr('data-id'));
        deleteGroupSample(id);
    });

    // -------

    function getMessageSample(){

        $.ajax({
            url: '/cms/listSample',
            data: {},
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let tr = '';
                    let active = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="edit-svg cursor" height="512pt" viewBox="0 0 512 511" width="512pt"><path d="m405.332031 256.484375c-11.796875 0-21.332031 9.558594-21.332031 21.332031v170.667969c0 11.753906-9.558594 21.332031-21.332031 21.332031h-298.667969c-11.777344 0-21.332031-9.578125-21.332031-21.332031v-298.667969c0-11.753906 9.554687-21.332031 21.332031-21.332031h170.667969c11.796875 0 21.332031-9.558594 21.332031-21.332031 0-11.777344-9.535156-21.335938-21.332031-21.335938h-170.667969c-35.285156 0-64 28.714844-64 64v298.667969c0 35.285156 28.714844 64 64 64h298.667969c35.285156 0 64-28.714844 64-64v-170.667969c0-11.796875-9.539063-21.332031-21.335938-21.332031zm0 0"/><path d="m200.019531 237.050781c-1.492187 1.492188-2.496093 3.390625-2.921875 5.4375l-15.082031 75.4375c-.703125 3.496094.40625 7.101563 2.921875 9.640625 2.027344 2.027344 4.757812 3.113282 7.554688 3.113282.679687 0 1.386718-.0625 2.089843-.210938l75.414063-15.082031c2.089844-.429688 3.988281-1.429688 5.460937-2.925781l168.789063-168.789063-75.414063-75.410156zm0 0"/><path d="m496.382812 16.101562c-20.796874-20.800781-54.632812-20.800781-75.414062 0l-29.523438 29.523438 75.414063 75.414062 29.523437-29.527343c10.070313-10.046875 15.617188-23.445313 15.617188-37.695313s-5.546875-27.648437-15.617188-37.714844zm0 0"/></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="delete-svg cursor" enable-background="new 0 0 512 512" height="512" viewBox="0 0 512 512" width="512"><g><path d="m424 64h-88v-16c0-26.467-21.533-48-48-48h-64c-26.467 0-48 21.533-48 48v16h-88c-22.056 0-40 17.944-40 40v56c0 8.836 7.164 16 16 16h8.744l13.823 290.283c1.221 25.636 22.281 45.717 47.945 45.717h242.976c25.665 0 46.725-20.081 47.945-45.717l13.823-290.283h8.744c8.836 0 16-7.164 16-16v-56c0-22.056-17.944-40-40-40zm-216-16c0-8.822 7.178-16 16-16h64c8.822 0 16 7.178 16 16v16h-96zm-128 56c0-4.411 3.589-8 8-8h336c4.411 0 8 3.589 8 8v40c-4.931 0-331.567 0-352 0zm313.469 360.761c-.407 8.545-7.427 15.239-15.981 15.239h-242.976c-8.555 0-15.575-6.694-15.981-15.239l-13.751-288.761h302.44z"/><path d="m256 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m336 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m176 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/></g></svg>
                    `;

                    if(result.messageSample.length > 0)
                    {
                        $(result.messageSample).each(function(key, item){

                            let group_title = 'Trống';

                            if(item.group != null)
                            {
                                group_title = item.group.title;
                            }

                            tr += '<tr class="row-' + item.id + '">';
                                tr += '<td>' + item.title + '</td>';
                                tr += '<td class="td-content"><p class="two-text-line">' + item.content + '</p></td>';
                                tr += '<td>' + group_title + '</td>';
                                tr += '<td>' + item.permission + '</td>';
                                tr += '<td data-id="' + item.id + '">' + active + '</td>';
                            tr += '</tr>';
                        });
                    }
                    else{
                        tr = '<tr><td>Chưa có dữ liệu</td></tr>';
                    }

                    $('.list_sample_table tbody').html(tr);
                }
                else{

                }
            }
        })
    }

    function messSample(id){

        $.ajax({
            url: '/cms/messSample',
            data: {
                id: id
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let data = result.data;

                    $('.popup-edit-tinmau .group option').each(function(){

                        let per = $(this).val();

                        if(per == data.group)
                        {
                            $(this).prop('selected', true);
                        }
                    });

                    $('.popup-edit-tinmau .quyen option').each(function(){

                        let per = $(this).val();

                        if(per == data.permission)
                        {
                            $(this).prop('selected', true);
                        }
                    });

                    $('.popup-edit-tinmau').find('.title-message').val(data.title);
                    $('.popup-edit-tinmau').find('.content-message').val(data.content);
                }
            }
        })
    }

    function saveSample(id){

        let group = $('.group option:selected').val();
        let group_title = $('.group option:selected').text();
        let quyen = $('.quyen option:selected').val();
        let title = $('.title-message').val();
        let content = $('.content-message').val();

        if(group == '')
        {
            swal.fire("Bạn chưa chọn nhóm Tin nhắn mẫu", "", "error");
            return false;
        }

        if(title == '')
        {
            swal.fire("Bạn phải nhập Tiêu đề tin nhắn mẫu", "", "error");
            return false;
        }

        if(content == '')
        {
            swal.fire("Bạn phải nhập Nội dung tin nhắn mẫu", "", "error");
            return false;
        }

        $.ajax({
            url: '/cms/saveSample',
            data: {
                id: id,
                group: group,
                quyen: quyen,
                title: title,
                content: content,
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){

                    let tr = '';
                    let active = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="edit-svg cursor" height="512pt" viewBox="0 0 512 511" width="512pt"><path d="m405.332031 256.484375c-11.796875 0-21.332031 9.558594-21.332031 21.332031v170.667969c0 11.753906-9.558594 21.332031-21.332031 21.332031h-298.667969c-11.777344 0-21.332031-9.578125-21.332031-21.332031v-298.667969c0-11.753906 9.554687-21.332031 21.332031-21.332031h170.667969c11.796875 0 21.332031-9.558594 21.332031-21.332031 0-11.777344-9.535156-21.335938-21.332031-21.335938h-170.667969c-35.285156 0-64 28.714844-64 64v298.667969c0 35.285156 28.714844 64 64 64h298.667969c35.285156 0 64-28.714844 64-64v-170.667969c0-11.796875-9.539063-21.332031-21.335938-21.332031zm0 0"/><path d="m200.019531 237.050781c-1.492187 1.492188-2.496093 3.390625-2.921875 5.4375l-15.082031 75.4375c-.703125 3.496094.40625 7.101563 2.921875 9.640625 2.027344 2.027344 4.757812 3.113282 7.554688 3.113282.679687 0 1.386718-.0625 2.089843-.210938l75.414063-15.082031c2.089844-.429688 3.988281-1.429688 5.460937-2.925781l168.789063-168.789063-75.414063-75.410156zm0 0"/><path d="m496.382812 16.101562c-20.796874-20.800781-54.632812-20.800781-75.414062 0l-29.523438 29.523438 75.414063 75.414062 29.523437-29.527343c10.070313-10.046875 15.617188-23.445313 15.617188-37.695313s-5.546875-27.648437-15.617188-37.714844zm0 0"/></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="delete-svg cursor" enable-background="new 0 0 512 512" height="512" viewBox="0 0 512 512" width="512"><g><path d="m424 64h-88v-16c0-26.467-21.533-48-48-48h-64c-26.467 0-48 21.533-48 48v16h-88c-22.056 0-40 17.944-40 40v56c0 8.836 7.164 16 16 16h8.744l13.823 290.283c1.221 25.636 22.281 45.717 47.945 45.717h242.976c25.665 0 46.725-20.081 47.945-45.717l13.823-290.283h8.744c8.836 0 16-7.164 16-16v-56c0-22.056-17.944-40-40-40zm-216-16c0-8.822 7.178-16 16-16h64c8.822 0 16 7.178 16 16v16h-96zm-128 56c0-4.411 3.589-8 8-8h336c4.411 0 8 3.589 8 8v40c-4.931 0-331.567 0-352 0zm313.469 360.761c-.407 8.545-7.427 15.239-15.981 15.239h-242.976c-8.555 0-15.575-6.694-15.981-15.239l-13.751-288.761h302.44z"/><path d="m256 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m336 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/><path d="m176 448c8.836 0 16-7.164 16-16v-208c0-8.836-7.164-16-16-16s-16 7.164-16 16v208c0 8.836 7.163 16 16 16z"/></g></svg>
                    `;

                    tr += '<td>' + title + '</td>';
                    tr += '<td class="td-content"><p class="two-text-line">' + content + '</p></td>';
                    tr += '<td>' + group_title + '</td>';
                    tr += '<td>' + quyen + '</td>';
                    tr += '<td data-id="' + result.id + '">' + active + '</td>';

                    if(id != undefined)//edit
                    {
                        $('.row-' + id).html(tr);
                    }
                    else{
                        tr_tag = '<tr class="row-' + result.id + '">' + tr + '</tr>';
                        $('.list_sample_table tbody').append(tr_tag);
                    }

                    toastr.success('Thêm dữ liệu thành công');
                }
                else{
                    toastr.error('Thêm dữ liệu thất bại');
                }
            }
        });

        $('.popup-add-tinmau').modal('hide');
        $('.popup-edit-tinmau').modal('hide');
    }

    function deleteSample(id){

        let quyen = $('.quyen option:selected').val();
        let content = $('.content-message').val();

        $.ajax({
            url: '/cms/deleteMess',
            data: {
                id: id
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Xóa thành công');
                    $('.row-' + id).remove();
                }
            }
        })
    }

    $('body').on('click', '.messagesSample', function(){

        if($('.popup-edit-tinmau').length == 0)
        {
            $('.modal').insertAfter('.modal').addClass('popup-list-sample popup-list-tinmau');
        }

        let temp_tinmau = $('#js-list-tinmau').html();
        let svg_add = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="add-svg" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
            <g>
                <g>
                    <path d="M256,0C114.833,0,0,114.833,0,256s114.833,256,256,256s256-114.853,256-256S397.167,0,256,0z M256,472.341    c-119.275,0-216.341-97.046-216.341-216.341S136.725,39.659,256,39.659S472.341,136.705,472.341,256S375.295,472.341,256,472.341z    "/>
                </g>
            </g>
            <g>
                <g>
                    <path d="M355.148,234.386H275.83v-79.318c0-10.946-8.864-19.83-19.83-19.83s-19.83,8.884-19.83,19.83v79.318h-79.318    c-10.966,0-19.83,8.884-19.83,19.83s8.864,19.83,19.83,19.83h79.318v79.318c0,10.946,8.864,19.83,19.83,19.83    s19.83-8.884,19.83-19.83v-79.318h79.318c10.966,0,19.83-8.884,19.83-19.83S366.114,234.386,355.148,234.386z"/>
                </g>
            </g>
            </svg>`;

        let modal_ = $('.popup-list-tinmau');

        modal_.modal('show');
        modal_.find('.modal-body').html(temp_tinmau);

        getMessageSample();

        modal_.find('.btn-primary').html(svg_add + ' Tạo mẫu tin nhắn mới');
        modal_.find('.btn-secondary').fadeOut();
    });

    $('body').on('click', '.popup-list-tinmau .btn-primary', function(){

        let html = '' + $('.modal').html() + '';
        let temp_add = $('#add-tinmau').html();

        if($('.popup-add-tinmau').length == 0)
        {
            $(html).insertAfter('.popup-list-tinmau').wrap('<div class="modal"></div>');
            $('.popup-list-tinmau').next().addClass('popup-add-sample popup-add-tinmau');
        }

        let modal_ = $('.popup-add-tinmau');
        modal_.find('.modal-body').html(temp_add);
        modal_.find('.btn-primary').html('Lưu');
        modal_.modal('show');
    });

    $('body').on('click', '.popup-add-tinmau .btn-primary', function(){
        saveSample();
    });

    $('body').on('click', '.popup-list-tinmau .edit-svg', function(){

        let html = $('.modal').html();
        let temp_add = $('#add-tinmau').html();

        if($('.popup-edit-tinmau').length == 0)
        {
            $(html).insertAfter('.popup-list-tinmau').wrap('<div class="modal"></div>');
            $('.popup-list-tinmau').next().addClass('popup-edit-sample popup-edit-tinmau');
        }

        let modal_ = $('.popup-edit-tinmau');
        let id = parseInt($(this).parent('td').attr('data-id'));
        
        modal_.find('.modal-body').html(temp_add);
        modal_.find('.btn-primary').text('Lưu').attr('data-id', id);
        modal_.modal('show');

        messSample(id);
    });

    $('body').on('click', '.popup-edit-tinmau .btn-primary', function(){
        let id = parseInt($(this).attr('data-id'));
        saveSample(id);
    });

    $('body').on('click', '.popup-list-tinmau .delete-svg', function(){
        let id = parseInt($(this).parent('td').attr('data-id'));
        deleteSample(id);
    });

    setInterval(function(){
        // getChats(data_status);
    })

    $(window).focus(function(){
    // $('body').click(function(){
        
        //getChats(data_status);
        
        let cookie_countNew = getCookie('countNew');
        //Tam khoa, hiển thị khi có tin mới ở tgian hiện tại
        /*if(cookie_countNew > 0)
        {
            $('#notify-block').css('right', '10px');
            $('.ladi-notify-content').html('<a href="/cms/chats">Bạn có ' + cookie_countNew + ' tin nhắn mới</a>');
            playAudio();
        }*/
    });
    
    /*SETTING*/
    
    //Form chat

    $('body').on('click', ".js-add-timework", function () {
        var startItem = $('.box-add-timework').find('.item-timework').length+1;
        var temp = $('#temp-add-timework-js').html();
        temp = temp.replace(/_KEY_/g, startItem);
        $('.box-add-timework').append(temp);
    });
    
    $('input[name="type_box_chat"]').change(function(){
        let value = $(this).val();
        if(value == 2)
        {
            $('.box-infor-chat').fadeIn();
        }
        else{
            $('.box-infor-chat').fadeOut();
        }
    });
    
    $('input[name="type_form"]').change(function(){
        let value = $(this).val();
        if(value == 1)
        {
            $('.setting-timework-chat').fadeIn();
        }
        else{
            $('.setting-timework-chat').fadeOut();
        }
    });
    
    $('input[name="show_button_laptop"]').change(function(){
        let status = $(this).val();
        let text = 'Hiển thị';
        
        if($(this).prop('checked') == true)
        {
            status = 1;
        }
        else{
            status = 0;
        }
        
        if(status == 1)
        {
            $('.icon-laptop').fadeIn();
            text = 'Hiển thị';
        }
        else{
            $('.icon-laptop').fadeOut();
            text = 'Không hiển thị';
        }
        
        $('.txt_show_laptop').text(text);
        $('#show_btn_chat_laptop').val(status);
    });
    
    $('input[name="show_button_mobile"]').change(function(){
        let status = $(this).val();
        let text = 'Hiển thị';
        
        if($(this).prop('checked') == true)
        {
            status = 1;
        }
        else{
            status = 0;
        }
        
        if(status == 1)
        {
            $('.icon-mobile').fadeIn();
            text = 'Hiển thị';
        }
        else{
            $('.icon-mobile').fadeOut();
            text = 'Không hiển thị';
        }
        
        $('.txt_show_mobile').text(text);
        $('#show_btn_chat_mobile').val(status);
    });
    
    $('.remove-image').click(function(){
        let image_laptop = $(this).attr('data-id');
        
        $('#' + image_laptop).val();
        
        $('#' + image_laptop + '-preview img').remove();
        $(this).remove();
    });
    
    $('.color_picker__color').click(function(){
        let background_color = $(this).attr('style');
        $('#background_formchat').val(background_color);
        $('.color_picker__color').find('svg').css('opacity', 0);
        $(this).find('svg').css('opacity', 1);
    });
    
    $('body').on('input change', "#color_formchat", function () {
        var background_color = $(this).val();
        $('#background_formchat').val('background: ' + background_color + ';');
    });

    $('body').on('change', 'input[name="type_icon_laptop"], input[name="type_icon_mobile"]', function(){

        let value = $(this).val();
        let name = $(this).attr('name');
        let parent;

        if(name == 'type_icon_laptop')
        {
            parent = $('.icon-laptop');
        }
        else{
            if(name == 'type_icon_mobile')
            {
                parent = $('.icon-mobile');
            }
        }

        if(value == 'image')
        {
            parent.find('.value_type_image').fadeIn();
            parent.find('.value_type_svg').fadeOut();
        }
        else{
            parent.find('.value_type_image').fadeOut();
            parent.find('.value_type_svg').fadeIn();
        }
    });
    
    $('.form_chat').click(function(){
        
        let type_box_chat = $('input[name="type_box_chat"]:checked').val();
        
        let template_chat = $('.box-template-chat');
        
        let title_online = $('#title_online').val();
        let title_offline = $('#title_offline').val();

        let color_formchat = $('#background_formchat').val();
        let type_icon_laptop = $('input[name="type_icon_laptop"]:checked').val();
        let type_icon_mb = $('input[name="type_icon_mobile"]:checked').val();
        
        let show_btn_chat_laptop = $('#show_btn_chat_laptop').val();
        let image_laptop = $('#image_laptop').val();
        let lr_laptop = $('#lr_laptop').val();
        let pd_lr_laptop = $('#pd_lr_laptop').val();
        let pd_bottom_laptop = $('#pd_bottom_laptop').val();
        
        let show_button_chat_mb = $('#show_btn_chat_mobile').val();
        let image_mobile = $('#image_mobile').val();
        let lr_mobile = $('#lr_mobile').val();
        let pd_lr_mobile = $('#pd_lr_mobile').val();
        let pd_bottom_mobile = $('#pd_bottom_mobile').val();

        let icon_chat_laptop = {
            type: type_icon_laptop
        };
        let icon_chat_mb = {
            type: type_icon_mb
        };

        $('.icon-laptop .value_type_' + type_icon_laptop + ' input').each(function(key, vl_item){
            let name = $(this).attr('name');
            icon_chat_laptop[name] = vl_item.value;
        });

        $('.icon-mobile .value_type_' + type_icon_mb + ' input').each(function(key, vl_item){
            let name = $(this).attr('name');
            icon_chat_mb[name] = vl_item.value;
        });
        
        let temp_lap = {
            show_btn: show_btn_chat_laptop,
            icon_chat: icon_chat_laptop,
            index: lr_laptop,
            margin_lr: pd_lr_laptop,
            margin_bottom: pd_bottom_laptop,
        };
        
        let temp_mobile = {
            show_btn: show_button_chat_mb,
            icon_chat: icon_chat_mb,
            index: lr_mobile,
            margin_lr: pd_lr_mobile,
            margin_bottom: pd_bottom_mobile,
        };
        
        let temp_chat = {
            title_online: title_online,
            title_offline: title_offline,
            color: color_formchat,
            laptop: temp_lap,
            mobile: temp_mobile,
        };
        
        let data = {};
        
        // if(type_box_chat == 2)
        // {
            let type_form = $('input[name="type_form"]:checked').val();
            
            let hours_open = $('input[name="hours_open"]').val();
            let minutes_open = $('input[name="minutes_open"]').val();
            let hours_close = $('input[name="hours_close"]').val();
            let minutes_close = $('input[name="minutes_close"]').val();
            
            let text = $('.text').val();
            
            let name = $('input[name="name"]').val();
            let email = $('input[name="email"]').val();
            let phone = $('input[name="phone"]').val();
            
            let name_required = $('input[name="name_chat"]:checked').val();
            let email_required = $('input[name="email_chat"]:checked').val();
            let phone_required = $('input[name="phone_chat"]:checked').val();
            
            if(name == '' || email == '' || phone == '')
            {
                swal.fire('Bạn phải nhập tất cả những trường có dấu (*)', "", "error");
                return false;
            }
            
            data = {
                type_form: type_form,
                text: text,
                name: name,
                email: email,
                phone: phone
            };
            
            if(name_required != undefined)
            {
                data.name_required = true;
            }
            else{
                data.name_required = false;
            }
            
            if(email_required != undefined)
            {
                data.email_required = true;
            }
            else{
                data.email_required = false;
            }
            
            if(phone_required != undefined)
            {
                data.phone_required = true;
            }
            else{
                data.phone_required = false;
            }
            
            if(type_form == 1)
            {
            
                let timeworks = [];
                
                $('.item-timework').each(function(){
                    
                    let timework = {};
                    $(this).find('select').each(function(key, value){
                        
                        let name = $(this).attr('name');
                        
                        timework[name] = value.value;
                        
                    });
                    
                    let dayweeks = [];
                    
                    $(this).find('.input_dayweek').each(function(key, value){
                        
                        if($(this).prop('checked') == true)
                        {
                        
                            let dayweek = $(this).val();
                            
                            if(dayweek != undefined)
                            {
                                dayweeks.push(dayweek);
                            }
                        }
                        
                    });
                    
                    if(dayweeks.length > 0)
                    {
                        timework.dayweeks = dayweeks;
                        
                        timeworks.push(timework);
                    }
                });
                
                if(timeworks.length > 0)
                {
                    data.timeworks = JSON.stringify(timeworks);
                }
            }
        // }
        
        let dataForm = {
            data: data,
            temp_chat: temp_chat
        }
        
        $.ajax({
            url: urlFormchat,
            data: {
                type_box_chat: type_box_chat,
                data: dataForm
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Lưu dữ liệu thành công');
                }
                else{
                    toastr.error('Lưu dữ liệu thất bại');
                }
            }
        });
        
    });
    
    //Keyword PUSH & BOT
    
    $('body').on('change', '#type_condition', function(){
        let value = $(this).val();
        if(value == 'url')
        {
            $('.url-input').fadeIn();
        }
        else{
            $('.url-input').fadeOut();
        }
    });
    
    $('body').on('change', '#use_customer', function(){
        let value = $(this).val();
        if(value == 'url')
        {
            $('.url-input').fadeIn();
        }
        else{
            $('.url-input').fadeOut();
        }
    });

    $('body').on('click', ".js-add-message_sample", function () {
        var startItem = $(this).parents('.parent-box-btn').prev('.box-add-message_sample').find('.item-message_sample').length+1;
        var temp = $('#temp-add-message_sample-js').html();
        temp = temp.replace(/_KEY_/g, startItem);
        $(this).parents('.parent-box-btn').prev('.box-add-message_sample').append(temp);
    });
    
    $('.btn-condition-push').click(function () {
        let status = $(this).data('status');
        let type = $(this).data('type');
        let event = $(this).data('event');
        let $this = $(this);
        let url;
        
        let type_data = $('#type').val();
        let desc_new = $('.box-customer-new').find('#desc').val();
        let url_input = $('#url').val();
        
        // let name_group_new = $('.box-customer-new').find('#name_group').val();
        // let name_group_old = $('.box-customer-old').find('#name_group').val();
        
        let desc_old = $('.box-customer-old').find('#desc').val();
        // let url_input_old = $('.box-customer-old').find('#url').val();
        
        let name_group = $('#name_group').val();
    
        $this.addClass('kt-spinner');
        
        if (type === "edit") {
            url = urlEdit;
        } else {
            url = urlCreate;
        }

        let data_new = {
            'type': type_data,
            'type_condition': 'url',
            'desc': desc_new,
            'url': url_input,
            'use_customer': 'new'
        }
    
        let data_old = {
            'type': type_data,
            'type_condition': 'url',
            'desc': desc_old,
            'url': url_input,
            'use_customer': 'old'
        }
        
        if($('.box-add-message_sample').length > 0)
        {
            let message_sample = [];

            $('.box-customer .item-message_sample').each(function(){
                
                $(this).find('textarea').each(function(key, value){
                    let name = $(this).attr('name');
                    message_sample.push(value.value);
                });
            });
                
            if(message_sample.length > 0)
            {
                data_new.message_sample = JSON.stringify(message_sample);
                data_old.message_sample = JSON.stringify(message_sample);
            }
            
            data_new.metadata = JSON.stringify(data_new);
            data_old.metadata = JSON.stringify(data_new);
        }
        
        //console.log(data_new);
    
        $.ajax({
            url: url,
            dataType: 'json',
            method: 'POST',
            data: {
                data_new : data_new,
                data_old : data_old
            },
            success: function (response) {
                if (response.success) {
                    if (type === 'edit') {
                        toastr.success('Cập nhật thành công')
                    } else {
                        if (status == 'published') {
                            toastr.success('Đăng thành công');
                        } else if (status == 'draft') {
                            toastr.success('Lưu nháp thành công');
                        }
                    }
                    if (event === "save-out") {
                        setTimeout(function () {
                            window.location.href = urlList;
                        }, 1000)
                    }
                    else{
                        location.reload();
                    }
                } else {
                    if (response.message != '') {
                        swal.fire(response.message, "", "error");
                    }else{
                        toastr.error('Đã có lỗi xảy ra');
                    }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error('Đã có lỗi xảy ra');
                console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
            }, complete: function () {
                $this.removeClass('kt-spinner');
            }
        })
    });
    
    $('.btn-search_sample').click(function () {
        
        let name_group = $('.name_group').val();
    
        $.ajax({
            url: urlSearchGroup,
            dataType: 'json',
            method: 'POST',
            data: {
                name_group: name_group
            },
            success: function (response) {
                if (response.success) {
                    let sample_new = response.sample_new;
                    //let sample_old = response.sample_old;

                    if(sample_new != null)
                    {
                        get_sample(sample_new);
                    }
                    else{
                        toastr.info('Không có dữ liệu cần tìm');
                    }
                } else {
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error('Đã có lỗi xảy ra');
            }, complete: function () {
            }
        })
    });

    let arr_sample_push = [];

    $('body').on('keyup', '.name_group', function(){
        let name_group = $(this).val();
        if(name_group != '')
        {
            $.ajax({
                url: urlSearchGroup,
                dataType: 'json',
                method: 'POST',
                data: {
                    name_group: name_group,
                    arr_sample_push: arr_sample_push
                },
                success: function (response) {
                    if (response.success) {
                        let sample_news = response.sample_new;

                        if(sample_news.length > 0)
                        {
                            let html = '';

                            $(sample_news).each(function(key, sample_new){
                                let full = JSON.stringify(sample_new);
                                let id = sample_new.id;
                                html += `
                                <li data-id="` + id + `" data-full='` + full + `'>
                                ` + sample_new.name_group + `
                                </li>`;
                            });
                            $('.result-sample').html(html).fadeIn();
                        }
                        else{
                            $('.result-sample').text('Không có dữ liệu').fadeIn();
                        }

                    }
                }
            });
        }
    });
    
    $('body').on('click', '.result-sample li', function(){
        let _this = $(this);
        let id = _this.attr('data-id'); 
        let full = _this.attr('data-full'); 
        let sample_new = JSON.parse(full);

        get_sample(sample_new);
        
        arr_sample_push.push(id);

        $('.name_group').val('');

        $('.result-sample').html('').fadeOut();
    });
    
    function get_sample(sample_new){
        
        let sample_tab = '';
        let sample_html = '';
        
        let id_sample = sample_new.id;
        let key = id_sample;
        let message_new = sample_new.message_sample;
        // let message_old = sample_old.message_sample;
        let active = '';
        //let message_samples_new = '';
        let name_new = sample_new.name_group;
        //let message_new = null;
        
        if(message_new != null)
        {
            //message_samples_new = metadata_new['message_sample'];
            // name_new = message_samples_new['name_group'];
            //message_new = message_samples_new['message_sample'];
            
            sample_tab += `<li class="nav-item cursor nav-item-` + key + `" data-id="` + key + `">
                <span class="nav-link active" data-toggle="tab" href="#tab` + key + `">` + name_new + `</span>
            </li>`;
        //}
        
        sample_html += `<div class="tab-pane active" id="tab` + key + `" data-length="6">`;
        //if(metadata_new != null)
        //{
        
            //let message_samples_new = metadata_new['message_sample'];
            //let message_new = message_samples_new['message_sample'];
            
            // sample_html += `<div class=""><label><strong>Câu trả lời cho khách mới</strong></label>`;
            
            $(message_new).each(function(keyM, itemM){
            
                sample_html += `
                    <div class="list_messageSample list_messageSample-` + keyM + `" style="">
                        <p class="select-sample messageSample-` + keyM + `">
                            <label class="cursor flex align-items-center">
                                <input type="radio" name="messageSample" class="messageSample" value="` + itemM + `">` + itemM + `
                            </label>
                            <span class="btn-schema btn-send_from_sample" data-value="` + itemM + `">Gửi</span>
                        </p>
                    </div>
                `;
                
            });
            
            // sample_html += `</div>`;
            
            //let message_samples_old = metadata_old['message_sample'];
            //let message_old = message_samples_old['message_sample'];

            /*sample_html += `<div class=""><label><strong>Câu trả lời cho khách cũ</strong></label>`;
            
            $(message_old).each(function(keyM, itemM){
            
                sample_html += `
                    <div class="list_messageSample list_messageSample-` + keyM + `" style="">
                        <p class="select-sample messageSample-` + keyM + `">
                            <label class="cursor flex align-items-center">
                                <input type="radio" name="messageSample" class="messageSample" value="` + itemM + `">` + itemM + `
                            </label>
                        </p>
                    </div>
                `;
                
            });
            
            sample_html += `</div>`;*/
        }
        else{
            sample_html = `Chưa nhập câu trả lời`;
        }
        
        sample_html += `</div>`;
        
        let arr_sample = [];
        
        $('.nav-item').each(function(){
            
            let id = parseInt($(this).attr('data-id'));
            
            if(arr_sample.indexOf(id) == -1)
            {
                arr_sample.push(id);
            }
        });
        
        if(arr_sample.indexOf(id_sample) >= 0)
        {
            $('.nav-item .nav-link').removeClass('active');
            $('.nav-item-' + id_sample + ' .nav-link').addClass('active');
            $('.tab-pane').removeClass('active');
            $('#tab' + id_sample).addClass('active');
        }
        else{
            $('.nav-item .nav-link').removeClass('active');
            $('.tab-pane').removeClass('active');
            $('.nav.nav-tabs').append(sample_tab);
            $('.group-sample').append(sample_html);
        }
    }
    
    $('.btn-condition').click(function () {
        let status = $(this).data('status');
        let type = $(this).data('type');
        let event = $(this).data('event');
        let $this = $(this);
        let url;
        
        let use_customer = $('#use_customer').val();
        let type_condition = $('#type_condition').val();
        let type_data = $('#type').val();
        let name = $('#name').val();
        let desc = $('#desc').val();
        let url_input = $('#url').val();
    
        $this.addClass('kt-spinner');
        
        if (type === "edit") {
            url = urlEdit;
        } else {
            url = urlCreate;
        }
    
        let data = {
            'type': type_data,
            'type_condition': 'url',
            'desc': desc,
            'url': url_input
        }
        
        if(use_customer != undefined && $('#use_customer').length > 0)
        {
            //Push
            data.use_customer = use_customer;
        }
        
        if(name != undefined && $('#name').length > 0)
        {
            //Bot
            data.title = name;
        }
        
        if(type_condition != undefined && $('#type_condition').length > 0)
        {
            //Bot
            data.type_condition = type_condition;
        }
    
        $.ajax({
            url: url,
            dataType: 'json',
            method: 'POST',
            data: {
                data: data
            },
            success: function (response) {
                if (response.success) {
                    if (type === 'edit') {
                        toastr.success('Cập nhật thành công')
                    } else {
                        if (status == 'published') {
                            toastr.success('Đăng thành công');
                        } else if (status == 'draft') {
                            toastr.success('Lưu nháp thành công');
                        }
                    }
                    if (event === "save-out") {
                        setTimeout(function () {
                            window.location.href = urlList;
                        }, 1000)
                    }
                    else{
                        location.reload();
                    }
                } else {
                    if (response.message != '') {
                        swal.fire(response.message, "", "error");
                    }else{
                        toastr.error('Đã có lỗi xảy ra');
                    }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error('Đã có lỗi xảy ra');
                console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
            }, complete: function () {
                $this.removeClass('kt-spinner');
            }
        })
    });

    $('.num-sort').change(function(){
        let _this = $(this);
        let id = $(this).parent().data('id');
        let sort = _this.val();
        let test = /\d/.test(sort);
        
        if(test == true){
            updateSort(id, sort, urlEditSort);
        }
    });
    
    function updateSort(id, sort, url){
        $.ajax({
            url : url,
            type : 'post',
            data : {
                id: id,
                data: sort,
            },
            dataType : 'json',
            success : function (response) {
                if (response.success) {
                    toastr.success('Cập nhật thành công');
                } else {
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    }

    $('body').on('change', '.all_url', function(){
        let _this = $(this);
        let id = $(this).parent().data('id');
        
        if(_this.hasClass('checked'))
        {
            _this.prop('checked', false);
            typeCondition(id, 'url', urlEditTypeCondition);
        }
        else{
        
            $('.all_url').removeClass('checked');
            $('.all_url').prop('checked', false);
            
            _this.prop('checked', true);
            _this.addClass('checked');
            typeCondition(id, 'all-url', urlEditTypeCondition);
        }
    });
    
    function typeCondition(id, data, url){
        $.ajax({
            url : url,
            type : 'post',
            data : {
                id: id,
                data: data,
            },
            dataType : 'json',
            success : function (response) {
                if (response.success) {
                    toastr.success('Cập nhật thành công');
                } else {
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    }

    $('.js-delete').click(function () {
        let $this = $(this)
        swal.fire({
            title: 'Bạn có chắc khi xoá bản ghi này?',
            text: "Mọi dữ liệu sẽ không thể khôi phục",
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Xoá bản ghi',
            cancelButtonText: 'Huỷ',
            reverseButtons: true
        }).then(function (result) {
            if (result.value) {
                //let url = $this.data('url');
                let id = $this.data('id');
                $.ajax({
                    url: urlDelete,
                    data: {id: id},
                    dataType: 'json',
                    method: 'Post',
                    success: function (response) {
                        if (response.success) {
                            $('.row-' + id).remove();
                            //window.location.reload();
                        }else
                        {
                            if (response.message != '') {
                                swal.fire(response.message, "", "error");
                            } else {
                                toastr.error('Đã có lỗi xảy ra');
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        toastr.error('Đã có lỗi xảy ra');
                        console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
                    }, complete: function () {
                        $this.removeClass('kt-spinner');
                    }
                });
            } else if (result.dismiss === 'cancel') {
            }
        });
    });
    
    //Use BOT
    
    
    // Status Online

    $('body').on('change', '#use_bot', function(){
        let use_bot = $(this).val();
        
        if($(this).prop('checked') == true)
        {
            use_bot = 1;
        }
        else{
            use_bot = 0;
        }
        
        $.ajax({
            url: urlUseBot,
            data: {
                status: use_bot
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    toastr.success('Chuyển trạng thái thành công');
                    location.reload();
                }
                else{
                    toastr.error('Chuyển trạng thái thất bại');
                }
            }
        })
        
    });
    
    //CREATE ORDER IN CHAT

    $('body').on('keyup', '.product_customer', function(){
        let product_customer = $(this).val();
        if(product_customer != '')
        {
            $.ajax({
                url: urlFindProduct,
                dataType: 'json',
                method: 'POST',
                data: {
                    data: product_customer
                },
                success: function (response) {
                    if (response.success) {
                        
                        let products = response.data;

                        if(products.length > 0)
                        {
                            let html = '';

                            $(products).each(function(key, product){
                                let data_product = {
                                    id : product.product_id,
                                    name : product.product_name,
                                    price : product.product_price,
                                    quantity : product.product_quantity,
                                    associatedModel : product.associatedModel
                                };
                                let full = JSON.stringify(data_product);
                                let url = base_url + '/' + product.product_slug + `-pr` + product.product_id;
                                html += `
                                <li data-id="` + product.product_id + `" data-url="` + url + `" data-full='` + full + `' data-name="` + product.product_name + `">
                                ` + product.product_name + `
                                </li>`;
                            });
                            $('.result-product').html(html).fadeIn();
                        }
                        else{
                            $('.result-product').text('Không có dữ liệu').fadeIn();
                        }

                    }
                }
            });
        }
    });

    let arr_push = [];
    
    $('body').on('click', '.result-product li', function(){
        let _this = $(this);
        let id = _this.attr('data-id');
        let name = _this.attr('data-name');
        let url = _this.attr('data-url');
        let full = _this.attr('data-full'); 

        let html = `
        <div class="js-root-item box-product box-product-` + id + `" data-id=` + id + `>
            <label class="product_id">
                <input type="hidden" value='` + full + `' class="item-product">
                <b class="product_name">` + name + `</b>
            </label>
            <div class="box-qty-seen">
                <input type="text" value="1" placeholder="số lượng" class="form-control product_qty">
                <a class="btn-schema product_url" href="` + url + `" target="_blank">Xem</a>
                <div class="close remove-item cursor">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>`;

        if(arr_push.indexOf(id) == -1)
        {
            $('.product_infor-customer').append(html);
        }
        else{
            let qty = parseInt($('.box-product-' + id).find('.product_qty').val()) + 1;
            $('.box-product-' + id).find('.product_qty').val(qty);
        }
        
        arr_push.push(id);

        $('.result-product').html('').fadeOut();
        $('.product_customer').val('');

        $('.product_customer').next('.error').fadeOut();
    });

    let data_order = {};
    
    $('body').on('click', '.btn_create_order, .btn_view_order, .btn_save_order, .btn_print_order', function(){
        
        let customer_id = parseInt($('.user').attr('data-id'));
        let name_customer = $('.name_customer').val();
        let phone_customer = $('.phone_customer').val();
        let email_customer = $('.email_customer').val();
        let address_customer = $('.address_customer').val();
        let note_customer = $('.note_customer').val();
        let product_customer = $('.product_customer').val();
        let check_phone = checkPhone(phone_customer);

        if(phone_customer == '')
        {
            $mess = 'Bạn chưa nhập số điện thoại';
            $('.error').text($mess).insertAfter('.phone_customer');
            $('.phone_customer').next('.error').fadeIn();
            return false;
        }
        
        if(check_phone == false)
        {
            $mess = 'Số điện thoại không hợp lệ';
            $('.error').text($mess).insertAfter('.phone_customer');
            $('.phone_customer').next('.error').fadeIn();
            return false;
        }else{
            $('.phone_customer').next('.error').fadeOut();
        }
        
        if(email_customer == '')
        {
            $mess = 'Bạn chưa nhập email';
            $('.error').text($mess).insertAfter('.email_customer');
            $('.email_customer').next('.error').fadeIn();
            return false;
        }
        if(checkEmail(email_customer) == false)
        {
            $mess = 'Email không hợp lệ';
            $('.error').text($mess).insertAfter('.email_customer');
            $('.email_customer').next('.error').fadeIn();
            return false;
        }else{
            $('.email_customer').next('.error').fadeOut();
        }
        
        if($('.box-product').length == 0)
        {
            $mess = 'Bạn chưa chọn sản phẩm';
            $('.error').text($mess).insertAfter('.product_customer');
            $('.product_customer').next('.error').fadeIn();
            return false;
        }
        
        let products = '';
        let arr_products = [];
        
        $('.item-product').each(function(){
            // if($(this).prop('checked') == true)
            // {
                let order_content = JSON.parse($(this).val());
                order_content.quantity = parseInt($('.box-product-' + order_content.id).find('.product_qty').val());
                arr_products.push(order_content);
            // }
        });

        let _this = $(this);

        data_order = {
            customer_id : customer_id,
            order_customer: name_customer,
            order_address: address_customer,
            order_phone: phone_customer,
            order_email: email_customer,
            order_note: note_customer,
            order_content: arr_products
        };
        
        if(_this.hasClass('btn_view_order'))
        {
            html_order(data_order, true);
        }else{
            if(_this.hasClass('btn_print_order'))
            {
                html_order(data_order, false);
                printDivSection('print_order');
            }else{
                if(_this.hasClass('btn_save_order'))
                {
                    html_order(data_order, false);
                    create_order(urlCreateOrder, data_order);
                }
            }
        }
    });

    function create_order(url, data){
        $.ajax({
            url: url,
            dataType: 'json',
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {

                    let temp_order = `
                    <p class="item-order">
                        <b>` + response.order_code + `</b>
                        <a href="` + base_url + `/cms/order/detail/` + response.order_id + `" target="_blank">Xem chi tiết</a>
                    </p>
                    `;
                    $('.list-order').append(temp_order);
                    $('.box-list-order').fadeIn();

                    $('.product_infor-customer').html('');

                    toastr.success('Tạo đơn thành công');

                    arr_push = [];
                }
            }
        });
    }

    function html_order(data, popup = true){

        if($('.popup-view-order').length == 0)
        {
            $('.modal').insertAfter('.modal').addClass('popup-list-sample popup-view-order');
        }

        let temp = $('#js-list-order_table').html();
        temp = temp.replace(/_Name_/g, data.order_customer);
        temp = temp.replace(/_Phone_/g, data.order_phone);
        temp = temp.replace(/_Email_/g, data.order_email);
        temp = temp.replace(/_Address_/g, data.order_address);
        temp = temp.replace(/_Note_/g, data.order_note);

        let products = data.order_content;
        let temp_tbody = '';

        if(products.length > 0)
        {
            let total_bill = 0;
            $(products).each(function(key, item){
                let stt = key + 1;
                let price = item.price;
                let total_an = item.quantity * item.price;
                temp_tbody += `
                <tr>
                    <td>`+ stt +`</td>
                    <td>`+ item.name +`</td>
                    <td align="right">`+ price.toLocaleString() +`đ</td>
                    <td>`+ item.quantity +`</td>
                    <td align="right">`+ total_an.toLocaleString() +`đ</td>
                </tr>
                `;
                total_bill += total_an;
            });
            temp_tbody += `
                <tr>
                    <td colspan="4">Tổng đơn</td>
                    <td align="right">`+ total_bill.toLocaleString() +`đ</td>
                </tr>
            `;
        }

        let modal_ = $('.popup-view-order');
        modal_.find('.modal-body').attr('id', 'print_order').html(temp);

        modal_.find('.modal-title').text('Thông tin đơn hàng');
        modal_.find('.modal-body .order_table tbody').html(temp_tbody);

        if(popup == true)
        {
            modal_.modal('show');

            let temp_btn_order = $('#js-btn-order').html();

            modal_.find('.modal-footer').html(temp_btn_order);
        }
    }

    function printDivSection(setion_id) {
         var Contents_Section = document.getElementById(setion_id).innerHTML;
         var originalContents = document.body.innerHTML;

         document.body.innerHTML = Contents_Section;

         window.print();

         document.body.innerHTML = originalContents;

         // window.onafterprint = create_order(urlCreateOrder, data_order);
    }

    $('body').on('click', '.popup-view-order .btn-secondary', function(){
        console.log('ssss');
        $('.popup-view-order').modal('hide');
    })

    $('body').on('click', '.btn_print_item_order', function(){
        let order_content = JSON.parse($(this).attr('data-order_content'));
        let data_order = {
            customer_id : $(this).attr('data-customer_id'),
            order_customer : $(this).attr('data-order_customer'),
            order_address : $(this).attr('data-order_address'),
            order_phone : $(this).attr('data-order_phone'),
            order_email : $(this).attr('data-order_email'),
            order_note : $(this).attr('data-order_note'),
            order_content: order_content
        };
        html_order(data_order, false);
        printDivSection('print_order');
    })

    $('body').on('hide.bs.modal', '.modal', function(){
        if($(this).hasClass('popup-list-sample')){
            $('.modal.popup-list-sample').attr('class', 'modal');
            $('.modal .modal-title').html('');
            $('.modal .modal-body').html('');
            $('.modal .modal-footer .btn-primary').html('');
            $('.modal .modal-body').removeAttr('id');
        }

        if($(this).hasClass('popup-add-sample')){
            $('.popup-add-sample').remove();
        }
        
        if($(this).hasClass('popup-edit-sample')){
            $('.popup-edit-sample').remove();
        }
    });

    /*
    //BOT
    
    $('body').on('change', '#type_condition', function(){
        let value = $(this).val();
        if(value == 'url')
        {
            $('.url-input').fadeIn();
        }
        else{
            $('.url-input').fadeOut();
        }
    });
    
    $('.btn-condition').click(function () {
        let status = $(this).data('status');
        let type = $(this).data('type');
        let event = $(this).data('event');
        let $this = $(this);
        let url;
    
        let name = $('#name').val();
        let desc = $('#desc').val();
        let url_input = $('#url').val();
        let type_condition = $('#type_condition').val();
    
        //let form_item = $('#list_item').serializeArray();
    
        let dataItem = [];
    
        if (name == '') {
            swal.fire("Bạn chưa nhập tiêu đề", "", "error");
            return false;
        } else {
            if (name.length > 255) {
                swal.fire("Tiêu đề không được nhập quá 255 ký tự", "", "error");
                return false;
            }
        }
        
        
        // if($('.item-root').length > 0)
        // {
        //     $('.item-root').each(function(){
        //         let item = {};
        //         $(this).find('input').each(function(key, value){
        //             let field = $(this).attr('name');
        //             item[field] = value.value;
        //         });
        //         dataItem.push(item);
        //     });
        // }
        
        //console.log(dataItem);
    
        $this.addClass('kt-spinner');
        if (type === "edit") {
            url = urlEdit;
        } else {
            url = urlCreate;
        }
    
        let data = {
            'title': name,
            'desc': desc,
            'url': url_input,
            'type': type_condition
        }
    
        //console.log(dataItem);
    
        $.ajax({
            url: url,
            dataType: 'json',
            method: 'POST',
            data: {
                data: data,
                dataItem: dataItem
            },
            success: function (response) {
                if (response.success) {
                    if (type === 'edit') {
                        toastr.success('Cập nhật thành công')
                    } else {
                        if (status == 'published') {
                            toastr.success('Đăng thành công');
                        } else if (status == 'draft') {
                            toastr.success('Lưu nháp thành công');
                        }
                    }
                    if (event === "save-out") {
                        setTimeout(function () {
                            window.location.href = urlList;
                        }, 1000)
                    }
                    else{
                        location.reload();
                    }
                } else {
                    if (response.message != '') {
                        swal.fire(response.message, "", "error");
                    }else{
                        toastr.error('Đã có lỗi xảy ra');
                    }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error('Đã có lỗi xảy ra');
                console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
            }, complete: function () {
                $this.removeClass('kt-spinner');
            }
        })
    });
    
    $('body').on('click', '.remove-box',function(){
        $(this).parents('.js-root-box').remove();
    });
    
    $('body').on('click', '.remove-item',function(){
        $(this).parents('.js-root-item').remove();
    });

    $('body').on('click', ".js-add-keyword", function () {
        var startItem = $('.box-add-keyword').find('.item-keyword').length+1;
        var temp = $('#temp-add-keyword-js').html();
        temp = temp.replace(/_KEY_/g, startItem);
        $('.box-add-keyword').append(temp);
    });

    $('body').on('keyup change', '.num-sort', function(){
        let _this = $(this);
        let id = $(this).parent().data('id');
        let sort = _this.val();
        let test = /\d/.test(sort);
        
        if(test == true){
            updateSort(id, sort, urlEditSort);
        }
    });
    
    function updateSort(id, sort, url){
        $.ajax({
            url : url,
            type : 'post',
            data : {
                id: id,
                data: sort,
            },
            dataType : 'json',
            success : function (response) {
                if (response.success) {
                    toastr.success('Cập nhật thành công');
                } else {
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    }
    */
});