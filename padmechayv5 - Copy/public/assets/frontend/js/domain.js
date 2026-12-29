$(document).ready(function (){
    
    function RemoveUnicode(text) {
        var unicode = [{
            'key': 'a',
            'value': 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ'
        }, {
            'key': 'd',
            'value': 'đ'
        }, {
            'key': 'e',
            'value': 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ'
        }, {
            'key': 'i',
            'value': 'í|ì|ỉ|ĩ|ị'
        }, {
            'key': 'o',
            'value': 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ'
        }, {
            'key': 'u',
            'value': 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự'
        }, {
            'key': 'y',
            'value': 'ý|ỳ|ỷ|ỹ|ỵ'
        }, {
            'key': 'A',
            'value': 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ'
        }, {
            'key': 'D',
            'value': 'Đ'
        }, {
            'key': 'E',
            'value': 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ'
        }, {
            'key': 'I',
            'value': 'Í|Ì|Ỉ|Ĩ|Ị'
        }, {
            'key': 'O',
            'value': 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ'
        }, {
            'key': 'U',
            'value': 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự'
        }, {
            'key': 'Y',
            'value': 'Ý|Ỳ|Ỷ|Ỹ|Ỵ'
        }];
        for (vars in unicode) {
            text = text.replace(new RegExp(unicode[vars].value, 'g'), unicode[vars].key);
        }
        return text;
    }
    
    function IsUnicode(text) {
        var unicode = [{
            'key': 'a',
            'value': 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ'
        }, {
            'key': 'd',
            'value': 'đ'
        }, {
            'key': 'e',
            'value': 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ'
        }, {
            'key': 'i',
            'value': 'í|ì|ỉ|ĩ|ị'
        }, {
            'key': 'o',
            'value': 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ'
        }, {
            'key': 'u',
            'value': 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự'
        }, {
            'key': 'y',
            'value': 'ý|ỳ|ỷ|ỹ|ỵ'
        }, {
            'key': 'A',
            'value': 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ'
        }, {
            'key': 'D',
            'value': 'Đ'
        }, {
            'key': 'E',
            'value': 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ'
        }, {
            'key': 'I',
            'value': 'Í|Ì|Ỉ|Ĩ|Ị'
        }, {
            'key': 'O',
            'value': 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ'
        }, {
            'key': 'U',
            'value': 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự'
        }, {
            'key': 'Y',
            'value': 'Ý|Ỳ|Ỷ|Ỹ|Ỵ'
        }];
        for (vars in unicode) {
            return new RegExp(unicode[vars].value, 'g').test(text);
        }
        return text;
    }
    
    function CheckOneDomain(str, $alert) {
        str = str.replace(/\s+/gi, '');
        str = str.replace(/\,+/gi, '', str);
        str = str.replace(/^\s+/gi, '');
        if (str.length < 1) {
            return false;
        }
        tmpstr = RemoveUnicode(str);
        var pattern1 = /^([^a-z0-9]+)/gi;
        var pattern2 = /([^a-z0-9]+)$/gi;
        var pattern3 = /([^a-z0-9\.\-\s]+)/gi;
        if (pattern1.test(tmpstr) || pattern2.test(tmpstr) || pattern3.test(tmpstr)) {
            alert($alert);
            return false;
        }
        $codau = IsUnicode(str);
        if (str.lastIndexOf(',') != -1) {
            str = str.replace(/\,+/gi, ',', str);
        }
        return true;
    }
    
    function CheckMulti(_this) {
        var parent = _this.parents('form');
        var $test = true;
        var $array = parent.find("textarea.listdomain").val().split("n");
        if ($array.length > 0) {
            $tmparray = new Array();
            for (i = 0; i < 5; ++i) {
                if ($array[i] != null && $array[i] != "") {
                    $test = CheckOneDomain($array[i],"Tên miền chỉ chứa các ký tự a-z, 0-9, dấu - và các ký tự tiếng việt có mũ, dấu trong bảng mã Unicode dựng sẵn(theo TCVN 6909-2001)");
                    if (!$test) {
                       return false;
                    }
                }
            }
        }
        return true;
    }

    function CheckDomain(_this)
    {
        // if ($formname == null || $formname == "") {
        //  $formname = 'f_checkdomain';
        // }
        //var f = eval('document.' + $formname);
        var parent = _this.parents('form');
        var str = parent.find('input[name="one_domain"]').val();//f.domain.value;
        str = str.replace(/\s+/gi, '');
        str = str.replace(/\,+/gi, '', str);
        str = str.replace(/^\s+/gi, '');
        if (str.length < 1) {
            parent.find('input[name="one_domain"]').value = str;
            parent.find('input[name="one_domain"]').focus();
            return false;
        }
        if (str.lastIndexOf(" ") != -1) {
            array = str.split(" ");
            $len_array = array.length;
            for ($v in array) {
                if ($v < ($len_array - 1)) {
                    array[$v] = array[$v].replace("\.", "");
                }
            }
            str = array.join("");
            str = str.replace(/\s+/gi, '', str);
        }
        tmpstr = RemoveUnicode(str);
        var pattern1 = /^([^a-z0-9]+)/gi;
        var pattern2 = /([^a-z0-9]+)$/gi;
        var pattern3 = /([^a-z0-9\.\-\s]+)/gi;
        if (pattern1.test(tmpstr) || pattern2.test(tmpstr) || pattern3.test(tmpstr)) {
            //var $invalidDomain = f.invalidDomain.value;
            var $invalidDomain = 'Tên miền chỉ chứa các ký tự a-z, 0-9, dấu - và các ký tự tiếng việt có mũ, dấu trong bảng mã Unicode dựng sẵn(theo TCVN 6909-2001)';
            parent.find('input[name="one_domain"]').select();
            alert($invalidDomain);
            return false;
        }
        $codau = IsUnicode(str);
        if (str.lastIndexOf(',') != -1) {
            str = str.replace(/\,+/gi, ',', str);
        }
        parent.find('input[name="one_domain"]').val(str);
        return true;
    }
    
    //Check
    
    $('.btn-search-domain').click(function(){

        $('.btn-search-domain').removeClass('active');
        $(this).addClass('active');
        
        if($(this).hasClass('btn-search-multiple'))
        {
            // $('.form_one').fadeOut();
            // $('.form_multiple').fadeIn();
            $('.form_one').css('display','none');
            $('.form_multiple').css('display','block');
        }else{
            // $('.form_one').fadeIn();
            // $('.form_multiple').fadeOut();
            $('.form_one').css('display','block');
            $('.form_multiple').css('display','none');
        }
    });
    
    $('.btn-checkone-domain').click(function(){
        let _this = $(this);
        var parent = _this.parents('form');
        let check = CheckDomain(_this);
        let domain = parent.find('input[name="one_domain"]');
        
        if(check == true)
        {
            let text_domain = parent.find('input[name="one_domain"]').val() + '.' + parent.find('input[name="duoi_domain"]').val();
            let name_domain = text_domain.split('.');
            
            if(text_domain != '')
            {
                $('.box-loader').fadeIn();
                parent.submit();
            }
            else{
                alert('Bạn chưa nhập domain cần tìm');
                parent.find('input[name="one_domain"]').focus();
            }
        }
    });
    
    //Check multiple Domain
    
    var $cform = $(".box-check-mul-domain");
    let mul_domain = [];
    
    $("textarea.listdomain",$cform).keypress(function(event)
    {
        if(event.keyCode==13)
        {
            var $array = $(this).val().split("n");
            if($array.length>4)
            {
                event.preventDefault();
                return false;
            }
        }
    });
    
    $("textarea.listdomain",$cform).bind("blur",function()
    {
        var $array = $(this).val().split("n");
        
        if($array.length>0)
        {
            $tmparray = new Array();
            for(i=0;i<5;++i)
            {
                if($array[i]!=null)
                {
                    $tmparray[i] = $array[i];
                }
            }
        }
        
        $(this).val($tmparray.join("n"));
        
        // let array1 = $(this).val().split(" ");
        // let array2 = $(this).val().split("\n");
        mul_domain = $(this).val().split("\n");
        
        // mul_domain = array1.concat(array2);
    });
    
    $('.btn-checkmul-domain').click(function(){
        let _this = $(this);
        var parent = _this.parents('form');
        let check = CheckMulti(_this);
        let domain_check = [];
        
        if(check == true)
        {
            if($(this).hasClass('select-duoi-domain'))
            {
                //chon duoi
                
                if(mul_domain.length > 0 && mul_domain[0] != '')
                {
                    $('.tab-pane.active input').each(function(){
                        if($(this).prop('checked'))
                        {
                            domain_check.push($(this).val());
                        }
                    });
                    
                    if(domain_check.length > 0)
                    {
                        if(mul_domain.length > 30)
                        {
                            alert('Bạn chỉ được nhập tối đa 30 tên miền');
                        }
                        else{
                            let list_duoi = JSON.stringify(domain_check);
                            let list_domain = JSON.stringify(mul_domain);
                            
                            $('.box-loader').fadeIn();
                            parent.find('.list_duoi').val(list_duoi);
                            parent.find('.text_domain').val(list_domain);
                            parent.submit();
                        }
                    }
                }
                else{
                    //alert('Bạn chưa nhập domain cần tìm');
                    parent.find('.text_mul_domain').focus();
                }
            }
            else{
                //Khong chon duoi
                
                if(mul_domain.length > 0 && mul_domain[0] != '')
                {
                    if(mul_domain.length > 30)
                    {
                        alert('Bạn chỉ được nhập tối đa 30 tên miền');
                    }
                    else{
                        let list_domain = JSON.stringify(mul_domain);
                        $('.box-loader').fadeIn();
                        parent.find('.text_domain').val(list_domain);
                        parent.submit();
                    }
                }
                else{
                    //alert('Bạn chưa nhập domain cần tìm');
                    parent.find('.text_mul_domain').focus();
                }
            }
        }
    });
    
});