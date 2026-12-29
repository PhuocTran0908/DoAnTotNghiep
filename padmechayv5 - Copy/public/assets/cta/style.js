

// cta style.js
    
    function show_notify(){
        let bottom_notify = $('#notify-block').attr('data-bottom');
        
        if(bottom_notify == '')
        {
            if($(window).width() > 767)
            {
                let parent = $('.show-desktop .tab-fixed-cta');
                let height_social = parent.find('.icon-social-cl').innerHeight();
                // bottom_notify = (height_social + 10) * length_social + 10;
                let length_social = parent.find('.show-desktop').length;
                bottom_notify = parent.innerHeight();
            }
            else{
                bottom_notify = $('.show-mobile .tab-fixed-bottom .icon-social-cl').innerHeight() + 10;
            }

            bottom_notify += 10;
        }
        
        $('#notify-block').css('bottom', bottom_notify + 'px');
    }
    show_notify();
    
    $(window).resize(function(){
        show_notify();
    });

    $('.hotline_conversion').click(function(){
        /*let url = $(this).attr('data-url');
        gtag_report_conversion(url);*/
    });

    $('.js-btn_cta_contact').click(function(){
        var body_ = $("html,body");
        var cta_form = $('.cta_form-section');
        
        if(cta_form.length == 1)
        {
            if(cta_form.hasClass('js-popup_cta_form'))
            {
                cta_form.fadeIn();
            }else{
                body_.animate({scrollTop: cta_form.offset().top - body_.offset().top + body_.scrollTop(), scrollLeft: 0},1000);
            }
            return false;
        }
        
    });
    
    $('.icon-social-cl').click(function(){
        //var token_embed =  $('meta[name="token_embed"]').attr('content');
        let id = $(this).attr('data-id');

        jQuery.ajax({
            headers: {'X-CSRF-TOKEN': token_homepage},//'Access-Control-Allow-Origin': '*'
            crossDomain: true,
            url : urlClickCTA,
            type : "POST",
            dataType : "json",
            data : {
                id: id
            },
            success: function(result){
            },
            error: function(){
            }
        });
    });
    // end frontend
// End cta style.js

function clickOutside(boxObj, obj){
    var $win = $(window); // or $box parent container
    var $box = $(boxObj);//$(".header-menu");
    $win.on("click.Bst", function(event){
        if ($box.has(event.target).length == 0 && !$box.is(event.target)){
           $(obj).slideUp().removeClass('open');//$('.header-menu ul.open').slideUp().removeClass('open');
        }
    });
}

// $('.lfm-upload-image').filemanager('image');

function deletechecked(_this) {
    // let _this = jQuery(this);
    let url = _this.attr('data-href');
    let id = _this.attr('data-id');

    if( ! confirm( 'Bạn có chắc chắn?' ) ) {
        event.preventDefault();
    }
    else{
        jQuery.ajax({
            url : delSocial,
            type : "POST",
            dataType : "json",
            data : {
                id: id
            },
            success: function(result){
                if(result.success == true)
                {
                    _this.parents('.js-parent').remove();
                }
            },
            error: function(){
               console.log("Lỗi");
            }
        });
    }
}

jQuery(document).ready(function(){

    $('body').on('change', "input[name='color_svg']", function(e) {
        let _this = $(this);
        key = _this.parents('.box-svg').data('key');
        setcolor(_this, _this.val(), key, 'input');
    })/*.bind("paste", function(e){
        let _this = $(this);
        key = _this.parents('.box-svg').data('key');
        var color = e.originalEvent.clipboardData.getData('text');
        setcolor(_this, color, key, 'input');
    })*/;
    
    $('body').on('input change', "input[name='color_svg']", function () {
        var color = $(this).val();
        let _this = $(this);
        
        key = _this.parents('.box-svg').data('key');
        setcolor(_this, color, key, 'input');
        
        $('.box-svg').find('input[name="color_svg"]').val(color);
    });

    $('body').on('keyup', "input[name='height_svg']", function(e) {
        let _this = $(this);
        let height = parseInt(_this.val());
        let width = _this.parents('.box-svg').find("input[name='width_svg']").val();
        let key = _this.parents('.box-svg').data('key');
        
        if(width == ''){
            width = height;
            _this.parents('.box-svg').find("input[name='width_svg']").val(width);
        }
        
        if(height >= 0){
            
            $('.box-svg').find('svg').attr('width', width);
            $('.box-svg').find('svg').attr('height', height);
            
        }
        setsizeSvg(_this, key, height, width);
    });

    $('body').on('keyup', "input[name='width_svg']", function(e) {
        
        let _this = $(this);
        let width = parseInt(_this.val());
        let height = _this.parents('.box-svg').find("input[name='height_svg']").val();
        let key = _this.parents('.box-svg').data('key');
        
        if(height == ''){
            height = width;
            _this.parents('.box-svg').find("input[name='height_svg']").val(height);
        }
        
        if(width >= 0){
            $('.box-svg').find('svg').attr('width', width);
            $('.box-svg').find('svg').attr('height', height);
        }
        
        setsizeSvg(_this, key, height, width);
    });

    function setcolor(obj, color, key, type = null){
        
        if(key != '')
        {
            $('.box-svg').find('svg').attr('color', color);
            
            let svg = $('.box-svg').find('.load-svg').html();
            let txt_svg = $('.box-svg').find('.load-svg').text();
            
            if(txt_svg.indexOf('id') >= 0)
            {
                svg = svg.replace(/ id="/g, ' data-key="');
            }
            
            if(svg != undefined)
            {
                $('.box-svg').find('input[name="svg"]').val(svg.trim());
            }
            
            if(type == null)
                $('.box-svg').find('input[name="color_svg"]').val(color);
        }else{
            obj.parents('.box-svg').find('input[type="text"]').val(color);
        }
    }

    function setsizeSvg(obj, key, height, width){

        let svg = $('.box-svg').find('.load-svg').html();
        let txt_svg = $('.box-svg').find('.load-svg').text();
        
        if(txt_svg.indexOf('id') >= 0)
        {
            svg = svg.replace(/ id="/g, ' data-key="');
        }
        
        obj.parents('.box-svg').find('input[name="svg"]').val(svg.trim());
    }

    function removeIdSvg(e){
        var pastedData = e.originalEvent.clipboardData.getData('text');
        let isSvg = pastedData.includes('svg');
        if(isSvg == true)
        {
            pastedData = pastedData.replace(/ id="/g, ' data-key="');
            pastedData = pastedData.replace(/xmlns="https/g, 'xmlns="http');
            pastedData = pastedData.replace(/xmlns:xlink="https/g, 'xmlns:xlink="http');
        }
        e.preventDefault();
        return pastedData;
    }

    $('input[name="svg"]').bind("paste", function(e){
        var svg = removeIdSvg(e);
        $(this).val(svg);
        $(this).parents('.box-svg').find('.load-svg').html(svg);
        $(this).parents('.box-svg').find("input[name='color_svg']").val('');
        $(this).parents('.box-svg').find("input[name='width_svg']").val('');
        $(this).parents('.box-svg').find("input[name='height_svg']").val('');
    });
    
    $('.color_picker__color').click(function(){
        let background_color = $(this).attr('style');
        $('input[name="background_svg"]').val(background_color);
        $('.color_picker__color').find('svg').css('opacity', 0);
        $(this).find('svg').css('opacity', 1);
        $('.load-svg').attr('style', background_color);
    });
    
    $('body').on('input change', "#color_formchat", function () {
        var background_color = $(this).val();
        $('input[name="background_svg"]').val('background: ' + background_color + ';');
        $('.load-svg').attr('style', 'background: ' + background_color);
    });
    
    $('body').on('keyup', "input[name='background_svg']", function () {
        var background_color = $(this).val();
        if(background_color != '' && background_color.indexOf('background') == -1)
        {
            background_color = 'background: ' + background_color;
        }
        $('input[name="background_svg"]').val(background_color);
        $('.load-svg').attr('style', background_color);
    });

    function checkPhone(phone) {
        let arrPhone = ['1800', '089', '090', '093', '070', '076', '077', '078', '079', '098', '097', '096', '086', '032', '033', '034', '035', '036', '037', '038', '039', '091', '094', '088', '081', '082', '083', '084', '085', '092', '056', '058', '099', '059'];
        let result = false;
        
        if(/\D/.test(phone) == true)
        {}
        else{
            jQuery(arrPhone).each(function(keyD, itemDauso){
                if(phone.indexOf(itemDauso) == 0)
                {
                    if(phone.length == 8 || phone.length == 10)
                    {
                        result = true;
                    }
                }
            });
        }
        
        return result;
    }

    $('body').on('change', '.js-show_lap', function(){
        let _this = jQuery(this);
        let status = _this.data('key');
        let id = _this.attr('data-id');
        let url = _this.attr('data-url');

        jQuery.ajax({
            url : statusCtaSocialLap,
            type : "POST",
            dataType : "json",
            data : {
                'id': id
            },
            success: function(result){
                if(result.success == true){
                    toastr.success('Lưu dữ liệu thành công');
                }
                else{
                    toastr.error('Lưu dữ liệu thất bại');
                }
            },
            error: function(){
               console.log("Lỗi");
            }
        });
    });

    $('body').on('change', '.js-show_mb', function(){
        let _this = jQuery(this);
        let status = _this.data('key');
        let id = _this.attr('data-id');
        let url = _this.attr('data-url');

        jQuery.ajax({
            url : statusCtaSocialMb,
            type : "POST",
            dataType : "json",
            data : {
                'id': id
            },
            success: function(result){
                if(result.success == true){
                    toastr.success('Lưu dữ liệu thành công');
                }
                else{
                    toastr.error('Lưu dữ liệu thất bại');
                }
            },
            error: function(){
               console.log("Lỗi");
            }
        });
    });

    $('body').on('change', 'input[name="type_icon"]', function(){

        let value = $(this).val();
        let name = $(this).attr('name');
        let parent = $('.icon-laptop');

        if(value == 'image')
        {
            parent.find('.value_type_image').fadeIn();
            parent.find('.value_type_svg').fadeOut();

            let img = $('input[name="image"]').val();
            let img_attr = $('input[name="image"]').attr('value');
            
            if(img == '' && img_attr == '')
            {
                $('input[name="image"]').attr('required', true);
            }
        }
        else{
            $('.color_picker__color').eq(0).trigger('click');
            parent.find('.value_type_image').fadeOut();
            parent.find('.value_type_svg').fadeIn();
            $('input[name="image"]').removeAttr('required');
        }
    });

    $('body').on('change', '.url_type', function(){
        var svg = $(this).find('option:selected').attr('data-icon');
        $('input[name="svg"]').val(svg);
        $('input[name="color_svg"]').val('#fff');
        $('input[name="height_svg"]').val('25');
        $('input[name="width_svg"]').val('25');
        $('.load-svg').html(svg);
    });

    $('.button-submit').click(function(){
        let even = $(this).attr('data-event');

        let title = jQuery('input[name="title_lap"]').val();
        let title_color_lap = jQuery('input[name="title_color_lap"]').val();
        let title_background_lap = jQuery('input[name="title_background_lap"]').val();
        let title_mb = jQuery('input[name="title_mb"]').val();
        let title_color_mb = jQuery('input[name="title_color_mb"]').val();
        let title_background_mb = jQuery('input[name="title_background_mb"]').val();
        let url_type = jQuery('.url_type').val();
        let url = jQuery('input[name="url"]').val();
        let url_title = jQuery('input[name="url_title"]').val();
        let left_r = jQuery('input[name="left_r"]').val();
        let mr_lr = jQuery('input[name="mr_lr"]').val();
        let mr_b = jQuery('input[name="mr_b"]').val();
        let image = jQuery('input[name="image"]').val();
        let image_alt = jQuery('input[name="image_alt"]').val();
        let image_title = jQuery('input[name="image_title"]').val();
        let script_head = jQuery('#script_head').val();
        let script_body = jQuery('#script_body').val();
        
        if(url_type != 'contact' && url == ''){
            jQuery('input[name="url"]').focus();
            return false;
        }
        
        if(url_title == ''){
            jQuery('input[name="url_title"]').focus();
            return false;
        }

        if(url_type == 'hotline')
        {
            if(url != '')
            {
                if(checkPhone(url) == false){
                    alert('Số Hotline không hợp lệ');
                    return false;
                }
            }
        }

        let type_icon = $('input[name="type_icon"]:checked').val();
        let svg = $('input[name="svg"]').val();
        let color_svg = $('input[name="color_svg"]').val();
        let height_svg = $('input[name="height_svg"]').val();
        let width_svg = $('input[name="width_svg"]').val();
        let background_svg = $('.background_svg').val();
        let metadata_data = null;

        if(type_icon == 'svg')
        {
            let metadata = {
                svg: svg,
                svg_color: color_svg,
                svg_height: height_svg,
                svg_width: width_svg,
                svg_background: background_svg
            }
            metadata_data = JSON.stringify(metadata);
            //$('input[name="metadata"]').val(JSON.stringify(metadata));
        }
        else{
            if(image == ''){
                swal.fire("Bạn chưa tải ảnh", "", "error");
                return false;
            }
        }

        let urlSave = '';

        let data = {
            title_lap: title,
            title_color_lap: title_color_lap,
            title_background_lap: title_background_lap,
            title_mb: title_mb,
            title_color_mb: title_color_mb,
            title_background_mb: title_background_mb,
            url_type: url_type,
            url: url,
            url_title: url_title,
            left_r: left_r,
            mr_lr: mr_lr,
            mr_b: mr_b,
            image: image,
            image_alt: image_alt,
            image_title: image_title,
            type_icon: type_icon,
            metadata: metadata_data,
            script_head: script_head,
            script_body: script_body
        };

        if($('input[name="id"]').length > 0)
        {
            data.id = $('input[name="id"]').val();
        }

        jQuery.ajax({
            url : urlPost,
            type : "POST",
            dataType : "json",
            data : data,
            success: function(result){
                if(result.success == true){
                    toastr.success('Lưu dữ liệu thành công');
                    if(even == 'save-out')
                    {
                        window.location.href = urlList;
                    }else{
                        location.reload();
                    }
                }
                else{
                    toastr.error('Lưu dữ liệu thất bại');
                }
            },
            error: function(){
            }
        });

        //jQuery(this).attr('type','submit');
    });

    $('.num-sort').on('change', function(){
        let _this = $(this);
        let id = _this.parent().data('id');
        let sort = _this.val();
        let test = /\d/.test(sort);
        
        if(test == true){
            $.ajax({
                url : urlSort,
                type : 'post',
                data : {
                    id: id,
                    sort: sort,
                },
                dataType : 'json',
                success : function (result) {
                    if(result.success == true){
                        toastr.success('Lưu dữ liệu thành công');
                    }
                    else{
                        toastr.error('Lưu dữ liệu thất bại');
                    }
                }
            })
        }
    });
    
    //search

    $('body').on('change', 'input[name="date"]', function() {
        $('select[name="sr_week"] option').eq(0).prop('selected', true);
        $('#sr_month option').eq(0).prop('selected', true);
    });
    
    $('body').on('change', "#sr_month", function() {
        let _this = $(this);
        if(_this.val() != '')
        {
            let js_month = JSON.parse(_this.val());
            let dt_wOfm = '<option value="">Tất cả các tuần</option>';
            let mon = _this.find('option:selected').attr('data-mon');
            
            $(js_month).each(function(key, itemW){
                var result = Object.keys(itemW).map((key) => itemW[key]);
                
                $(result).each(function(key, item){
                    let i = key + 1;
                    $arrKey = Object.keys(item);
                    $firstKey = $arrKey[0];
                    $lastKey = $arrKey[$arrKey.length - 1];
                    
                    $firstV = item[$firstKey];
                    $lastV = item[$lastKey];
                    //$json = JSON.stringify(item[i]);
                    $vl = $firstV + ',' + $lastV;
                
                    dt_wOfm += `<option value='` + i + `'>Tuần ` + i + ` [ ` + $firstV + ` đến ` + $lastV + ` ]</option>`;
                })
            })
            
            $('input[name="month"]').val(mon);
            $('select[name="sr_week"]').html(dt_wOfm);
        }
    });

    $('.conversions-page .button-submit').click(function(){
        let even = $(this).attr('data-event');

        jQuery.ajax({
            url : urlConversions,
            type : "POST",
            dataType : "json",
            data : {
                aw_conversion_id: $('input[name="aw_conversion_id"]').val(),
                conversion_label: $('input[name="conversion_label"]').val(),
            },
            success: function(result){
                if(result.success == true){
                    toastr.success('Lưu dữ liệu thành công');
                    if(even == 'save-out')
                    {
                        window.location.href = urlList;
                    }else{
                        location.reload();
                    }
                }
                else{
                    toastr.error('Lưu dữ liệu thất bại');
                }
            },
            error: function(){
            }
        });
    });

    // Language
    $('body').on('change', '.language', function(){
        let _this = $(this);
        let id = _this.parents('.tr-item').attr('data-id');
        let lang = _this.val();
        let lang_img = _this.find('option:selected').attr('data-img');
        let lang_text = _this.find('option:selected').text();
        $.ajax({
            url : urlUpdateLang,
            type : 'post',
            data : {
                id: id,
                language: lang,
            },
            dataType : 'json',
            success : function (response) {
                if (response.success) {
                    $('.tr-' + id + ' .td-language').find('img').attr('src', lang_img);
                    toastr.success('Cập nhật thành công');
                } else {
                    if (response.messenger != null) {
                        $mess = response.messenger;
                    }
                    else{
                        $mess = 'Đã có lỗi xảy ra';
                    }
                    toastr.error($mess);
                }
            }
        });
    });
})