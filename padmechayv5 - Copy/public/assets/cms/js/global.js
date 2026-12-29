/*if (KTUtil.isRTL()) {
    arrows = {
        leftArrow: '<i class="la la-angle-right"></i>',
        rightArrow: '<i class="la la-angle-left"></i>'
    }
} else {
    arrows = {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    }
}*/

function checkEmail(email) {
    var str = /^[a-zA-Z0-9.]+@[a-zA-Z0-9]+\.[a-zA-Z0-9]/;
    // var findDot =
    return str.test(email);
}

function isValidURL(url) {
	if (!url.length) {
		return true;
	}
	var res = url.match(/(http(s)?:\/\/.)?(www\.)?[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,6}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)/g);
	return res !== null;
}

function isValidTime(time) {
	// HH:MM range (00:00 - 23:59)
	var regex = /^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/;
	return !!regex.exec(time);
}

function formatDate(date) {
	var yyyy = date.getFullYear();
	var mm = (date.getMonth()+1).toString().padStart(2, 0);
	var dd = date.getDate().toString().padStart(2, 0);

	var date_string = yyyy + '-' + mm + '-' + dd;

	return date_string;
}

function validURL(str) {
  var pattern = new RegExp('^(https?:\\/\\/)?'+ // protocol
    '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|'+ // domain name
    '((\\d{1,3}\\.){3}\\d{1,3}))'+ // OR ip (v4) address
    '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*'+ // port and path
    '(\\?[;&a-z\\d%_.~+=-]*)?'+ // query string
    '(\\#[-a-z\\d_]*)?$','i'); // fragment locator
  return !!pattern.test(str);
}

var idImg = '';

$('body').on('click', 'input[name="image"]', function(){
    idImg = '#' + $(this).attr('id');
});

$('body').on('keyup', idImg, function(){
    checkUrlImg($(idImg));
});

function checkUrlImg(el){
    //let el =  _this;
    let str = el.val();
    let err = 'Đường dẫn không chuẩn SEO (Tên ảnh không nên chứa khoảng trắng)';
    if(validURL(str) == false)
    {
        el.css({'border-color': 'red', 'color': 'red'});
        el.parents('.box-image').find('.error').text(err);
    }
    else{
        el.removeAttr('style');
        el.parents('.box-image').find('.error').text('');
    }
}
