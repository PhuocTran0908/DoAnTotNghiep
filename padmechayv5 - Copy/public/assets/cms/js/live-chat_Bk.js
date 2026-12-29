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

    var auth = parseInt($('.auth').data('aut'));
    
    function notifyMessNew(countTime){
        
        if(countTime == 51000)
        {
            countTime = 0;
        }
        
        if(countTime == 1000)
        {
            // setInterval(function() {
            //     $('#notify-block').css('right', '-100%');
            // }, 1000);
        }
        else{
            // setTimeout(function() {
            //     $('#notify-block').css('right', '10px');
            //     $('.ladi-notify-content').html('<a href="/cms/chats">Bạn có tin nhắn mới</a>');
            // }, 50000);
        }
        // console.log(countTime);
    }

    $('body').on('click', '.remove-notify-chat', function(){
        $('#notify-block').css('right', '-100%');
    });

    $('body').on('click', '.time-close.slideUp', function(){
        $(this).removeClass('slideUp').addClass('slideDown');
        $(this).find('small').text('(Hiển thị)');
        $(this).next().slideUp();
    });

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
        myAudio.muted = true;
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
        console.log(height_messages);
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
            'username': input_search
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

    function sendMess(){

        let chat = $('.box-chats').attr('data-chatid');
        let userid = $('.box-chats').attr('data-userid');
        let message = $('.message').val();
        let total_messages = '';
        let html_images = '';

        if(message != '')
        {
            message = `<p><label class="item-message isAmess">` + message + `</label></p>`;
        }

        if($('input[name="images"]').length > 0)
        {
            images = $('input[name="images"]').val();

            message += '<div class="images-a">' + images + '</div>';
        }

        if(message == '')
        {
            $('.error').text('Bạn chưa nhập lời nhắn').insertAfter('.message');
            return false;
        }

        $.ajax({
            url: urlReplyChat,
            data: {
                chat: chat,
                userchat: userid,
                message: message
            },
            dataType: 'json',
            method: 'post',
            success: function(result){
                if(result.success == true){
                    //let html_mess = `<label class="item-message ismess">` + result.message + `</label>`;
                    $('input[name="images"]').val('');
                    $('.message').val('');
                    $('.list-images').html('');
                    $('.emoji-wysiwyg-editor').html('');
                    $('.box-chats .scroll-messages').append(result.message);
                    scrollToBottom();
                    fancybox_chat();
                }
                else{
                    swal.fire(result.message, "", "error");
                }
            }
        })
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
    
    var countTime = countMessageAll = 0;
    
    function getChats(data){
        
        countMessageAll = 0;
        
        $.ajax({
            cache:false,
            async: true,
            url: '/cms/chats',
            data: {
                // userchat_id: data['userid'],
                datasearch: data
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){

                    let users = result.users;
                    let htmlUsers = '';

                    let userchat = parseInt($('body').find('.box-chats').attr('data-userid'));

                    if(users.length > 0)
                    {
                        $(users).each(function(key, item){
                            
                            countMessageAll += item.countMessNew;
                            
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
                                    //playAudio();
                                    notifyMessNew(countTime);
                                    countTime += 1000;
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
                                    $('.header').find('.fullname').text(item.name);
    
                                    let statusOnline = '(Offline)';
    
                                    if(item.statusOnline === 1)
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
    
                                if(item.statusOnline === 1)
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
                                        <div class="col-lg-9">
                                            ` + isOnline + `
                                            ` + htmlMessNew + `
                                            <p class="fullname">` + item.name + `</p>
                                            ` + phone + `
                                            <p class="emaill">` + item.email + `</p>
                                        </div>
                                    </div>`;
    
                                if(item.id === userchat)
                                {
                                    let htmlChat = '';
    
                                    let chats = item.chats;
                                    let itemMess = '';
                                    let get_img = '';
                                    let get_file = '';
                                    
                                    console.log(chats);
    
                                    if(chats.length > 0)
                                    {
                                        $(chats).each(function(keyC, itemC){
                                            $(itemC.messages).each(function(key, item){
                                                let mess = item.message;
                                                itemMess += mess;
                                                
                                                if(mess.includes('<img src') == true)
                                                {
                                                    get_img += item.message;
                                                }
                                                
                                                if(mess.includes('class="download-svg"') == true)
                                                {
                                                    get_file += item.message;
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
                                                }
    
                                                $('.header').find('.btn-finish').css('display', 'none');
                                            }
                                            $('.temp-chats').find('.box-chats').attr({'data-chatid': itemC.id, 'data-userid': userchat});
                                        });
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
                    
                    if($('.box-user-chat').length > 0){
                        $('.list-users').html(htmlUsers);
                    }

                    $('.count-message').text(countMessageAll);
                    
                }
                else{
                    toastr.error('Lấy dữ liệu thất bại');
                }
            }
        })
    }

    function getMess(userid){

        //updateStatusMess(null, userid);

        $.ajax({
            url: '/cms/chat',
            data: {
                userchat: userid
            },
            dataType: 'json',
            method: 'get',
            success: function(result){
                if(result.success == true){
                    let user = result.user;
                    let chats = user.chats;
                    let footerchats = '';
                    let listImages = '';
                    let itemMess = '';

                    if(chats.status == 'new' && chats.user_reply === null)
                    {
                        $('.btn-isReply').attr({'data-id': user.id, 'data-chatid': chats.id});
                        $('.footer-start').removeClass('hidden');
                        $('.footer-send').addClass('hidden');
                    }
                    else
                    {
                        if(chats.status != 'close'){
                            $('.footer-start').addClass('hidden');
                            $('.footer-send').removeClass('hidden');
                        }
                    }

                    $('.btn-share').removeClass('hidden');

                    listImages = '<div class="list-images"></div>';

                    if(chats.id > 0)
                    {
                        let html = '';

                        $(chats).each(function(keyC, itemC){

                            let html_boxChat = '';
                            let listMess = '';
                            let svg_check = '<svg xmlns="http://www.w3.org/2000/svg" class="check-svg" height="512pt" viewBox="0 0 512 512" width="512pt"><path d="m256 0c-141.164062 0-256 114.835938-256 256s114.835938 256 256 256 256-114.835938 256-256-114.835938-256-256-256zm129.75 201.75-138.667969 138.664062c-4.160156 4.160157-9.621093 6.253907-15.082031 6.253907s-10.921875-2.09375-15.082031-6.253907l-69.332031-69.332031c-8.34375-8.339843-8.34375-21.824219 0-30.164062 8.339843-8.34375 21.820312-8.34375 30.164062 0l54.25 54.25 123.585938-123.582031c8.339843-8.34375 21.820312-8.34375 30.164062 0 8.339844 8.339843 8.339844 21.820312 0 30.164062zm0 0"/></svg>';
                            let class_Close = '';

                            if(itemC.messages.length > 0)
                            {
                                if(itemC.status == 'new')
                                {
                                    $('.header').find('.btn-finish').attr('data-id', itemC.id).css('display', 'block');
                                }
                                else{
                                    $('.header').find('.btn-finish').css('display', 'none');
                                }

                                $(itemC.messages).each(function(key, item){

                                    let ismess = '';

                                    if(auth === item.user_reply  && item.user_reply !== null)
                                    {
                                        ismess = ' ismess';
                                    }

                                    itemMess += item.message;

                                    if(item.status == 'seen')
                                    {
                                        // itemMess += `<div class="isSeen"></div>`;
                                    }
                                });

                                let statusMess = '';
                                listMess += `
                                    <div class="list-messages ` + statusMess + `">
                                        <div class="scroll-messages">` + itemMess + `</div>
                                    </div>`;
                            }

                            if(itemC.status == 'close')
                            {
                                let userFinish = '';

                                if(itemC.userFinish != undefined)
                                {
                                    userFinish = 'bởi <b>' + itemC.userFinish.name + '</b> ';
                                }

                                html_boxChat += '<p class="time-close slideDown cursor"><span class="finish-svg">' + svg_check + '</span>Hội thoại hoàn thành ' + userFinish + itemC.updated_at + ' --- <small class="text-mall">(Hiển thị)</small> ---</p>';
                                class_Close = 'isClose';
                            }

                            if(itemC.status == 'close' || itemC.status == 'share'){
                                $('.footer-start').addClass('hidden');
                                $('.footer-send').addClass('hidden');
                            }

                            html_boxChat += `<div class="box-chats ` + class_Close + `" data-chatid="` + itemC.id + `" data-userid="` + userid + `">
                                ` + listMess + `
                                ` + listImages + `</div>`;

                            html += html_boxChat;
                            
                        });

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

    setInterval(function() {
        getChats(data);
    }, 1000);

    $('body').on('click', '.btn-send-message', function(){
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
                let htmlImg = `
                <div class="image">
                    <div class="close remove-image-chat">
                        <i class="fas fa-times"></i>
                    </div>
                    <img src="` + item.thumb_url + `">
                </div>`;
                images += `
                    <div class="item-img">
                        <a class="fancybox-thumb-chat" rel="fancybox-thumb" href="` + item.thumb_url + `">
                            <img src="` + item.thumb_url + `">
                        </a>
                    </div>`;

                target_preview.append(htmlImg);
                target_preview.find('input[name="images"]').val(images);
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

                let svg_download = '<svg xmlns="http://www.w3.org/2000/svg" class="download-svg" height="512" viewBox="0 0 512 512" width="512"><g id="Solid"><path d="m239.029 384.97a24 24 0 0 0 33.942 0l90.509-90.509a24 24 0 0 0 0-33.941 24 24 0 0 0 -33.941 0l-49.539 49.539v-262.059a24 24 0 0 0 -48 0v262.059l-49.539-49.539a24 24 0 0 0 -33.941 0 24 24 0 0 0 0 33.941z"/><path d="m464 232a24 24 0 0 0 -24 24v184h-368v-184a24 24 0 0 0 -48 0v192a40 40 0 0 0 40 40h384a40 40 0 0 0 40-40v-192a24 24 0 0 0 -24-24z"/></g></svg>';

                file += `<div class="fileA">` + `<a href="` + item.url + `" download>` + svg_download + `</a><a href="` + item.url + `" target="_blank">` + item.name + `</a></div>`;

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

    $('body').on('click', '.show-ul', function(){
        let id = parseInt($(this).attr('data-id'));
        $('.list_messageSample').slideUp();
        $('.list_messageSample-' + id).slideDown();
    });

    $('body').on('click', '.messageSample', function(){
        let id = parseInt($(this).prop('checked', true).val());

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
                    $('.show-content .content').text(data.content);
                }
            }
        });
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
                    // location.reload();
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
        getMess(userActive);
    }

    $('body').on('click', '.user-info.active', function(){
        let _this = $(this);
        let userchat = _this.attr('data-id');
        getMess(userchat);
        // getChats(userchat);
    });

    $('body').on('click', '.user-info', function(){
        let _this = $(this);
        let userchat = parseInt(_this.attr('data-id'));
        let userfullname = _this.find('.fullname').text();
        let userstatusOnline = _this.find('.status-chat');

        userActive = userchat;

        $('.user-info').removeClass('active');
        _this.addClass('active');

        getMess(userchat);
        // getChats(userchat);

        //set header chat

        $('.header').find('.fullname').text(userfullname);

        let statusOnline = '(Offline)';

        if(userstatusOnline.hasClass('online'))
        {
            statusOnline = '(Online)';
        }
        
        $('.header').find('.status-live').text(statusOnline);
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

    clickOutside(".setting", '.ul-menu-setting');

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

    $('body').on('hide.bs.modal', '.modal', function(){
        if($(this).hasClass('popup-list-sample')){
            $('.modal.popup-list-sample').attr('class', 'modal');
            $('.modal .modal-title').html('');
            $('.modal .modal-body').html('');
            $('.modal .modal-footer .btn-primary').html('');
        }

        if($(this).hasClass('popup-add-sample')){
            $('.popup-add-sample').remove();
        }
        
        if($(this).hasClass('popup-edit-sample')){
            $('.popup-edit-sample').remove();
        }
    });
});