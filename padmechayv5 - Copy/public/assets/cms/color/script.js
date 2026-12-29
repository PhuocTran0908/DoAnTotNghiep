var svMousedown = false;
var hueMousedown = false;
var currentColor;
var currentColorHex;
var currentHue;

var savedColors = Cookies.getJSON("saved-colors") || [];

buttonClick = function(color) {
	location.hash = tinycolor(color).toHex();
	// newColor(color, "button-click");
};

svReticuleMove = function(e, key) {
	svMapSize = $(".sv-map").innerWidth();
	
	visualX = Math.max(0, Math.min(e.pageX - $(".sv-map"+key).offset().left, svMapSize));
	visualY = Math.max(0, Math.min(e.pageY - $(".sv-map"+key).offset().top, svMapSize));
	
	x = visualX/svMapSize;
	y = visualY/svMapSize;
	
	$(".sv-reticule").css({bottom: svMapSize-(visualY + 5), left: visualX - 5});
	
	return newColor({h: currentHue, s: x, v: 1-y}, "sv-map", key);
}
hueReticuleMove = function(e, key) {
	hueMapSize = $(".hue-map"+key).innerHeight();
	
	visualY = Math.max(0, Math.min(e.pageY - $(".hue-map"+key).offset().top, hueMapSize));
	
	y = (1 - visualY/hueMapSize) * 360;
	
	$(".hue-reticule"+key).css({top: visualY});

	currentHue = y;
	return newColor({h: y, s: currentColor.toHsv().s, v: currentColor.toHsv().v}, "hue-map", key);
}
newColor = function(color, source, key) {
	color = new tinycolor(color);
	if(color.isValid()) {
		color.setAlpha(1);
		currentColor = tinycolor(color.toString());
		
		colorRgb = color.toRgb();
		colorHsl = color.toHsl();
		colorHsv = color.toHsv();
		
		if(source == "h" || source == "rgb" || source == "button-click" || source == "hash" || source == "enter-color") {
			currentHue = colorHsv.h;
		}
		
		currentColorHex = "#" + (colorHex = color.toHex());
		
		// $("body, #save button").css({backgroundColor: color.toHexString()});
		$("#save button").css({color: tinycolor.mostReadable(color, ["#fff", "#000"])});
		
		if(source == "scroll" || source == "h" || source == "sv" || source == "sl") location.hash = colorHex; 
		
		if(source != "sv-map" && source != "hue-map") {
			displayColorScheme();
			$(".hue-reticule").css({top: ((360 - currentHue) * (400 / 360))});
		}
		
		if(source != "sv-map" && source != "sl" && source != "sv") $(".sv-map").css({backgroundColor: tinycolor({h: currentHue, s: 1, v: 1}).toHexString()});
		if(source != "sv-map" && source != "hue-map" && source != "scroll") $(".sv-reticule").css({left: colorHsv.s * $(".sv-map").innerWidth() - 5, bottom: colorHsv.v * $(".sv-map").innerWidth() - 5});
		
		if(source != "rgb") {
			$("#red").val(colorRgb.r);
			$("#green").val(colorRgb.g);
			$("#blue").val(colorRgb.b);
		}
		if(source != "sv" && source != "sl" && source != "h")  $("#saturation").val(Math.round(colorHsl.s * 100));
		if(source != "h" && source != "sl") $("#lightness").val(Math.round(colorHsl.l * 100));
		if(source != "h" && source != "sv") $("#value").val(Math.round(colorHsv.v * 100));
		if(source != "h" && source != "sl" && source != "sv") {
			$("#lightness").val(Math.round(colorHsl.l * 100));
			$("#hue").val(Math.round(colorHsl.h));
		}
		
		$("#hexcode").val(currentColorHex);;
		$("#rgb").val(color.toRgbString());
		$("#hsl").val(color.toHslString());
		$("#hsv").val(color.toHsvString());

		return currentColorHex;
	}
}
toInfo = function() {
	$("#container").slideUp({complete: function() {$("#container-info").slideDown();}});
	$("body").addClass("info-active");
}
toColorPicker = function() {
	$("#container-info").slideUp({complete: function() {$("#container").slideDown();}});
	$("body").removeClass("info-active");
}
displayColorScheme = function(mostReadable) {
	colorScheme = [];
	color = tinycolor(currentColorHex);
	switch($("#color-schemes-container option:selected").val()) {
		case "complement":
			colorScheme = [color, color.complement()];
			break;
		case "splitcomplement":
			colorScheme = color.splitcomplement();
			break;
		case "triad":
			colorScheme = color.triad();
			break;
		case "tetrad":
			colorScheme = color.tetrad();
			break;
		case "analogous":
			colorScheme = color.analogous();
			break;
		case "monochromatic":
			colorScheme = color.monochromatic();
			break;
	}
	
	$("#color-schemes").html("");
	for(i = 0; i < colorScheme.length; i++) {
		$("#color-schemes").append(createSavedColorButton(colorScheme[i], true));
	}
}

saveNewColor = function() {
	$(createSavedColorButton(tinycolor(currentColorHex))).insertAfter("#save");
	savedColors.push(currentColor.toHexString());
	if(savedColors.length > 12) {
		$("#saved-colors .saved-color:gt(11)").remove();
		savedColors.splice(0,1);
	}
	Cookies.set("saved-colors", savedColors);
}
clearSavedColors = function() {
	$("#saved-colors .saved-color").remove();
	savedColors = [];
	Cookies.set("saved-colors", []);
}
createSavedColorButton = function(color, fromColorSchemes) {
	return [
		'<li',
		(fromColorSchemes?'':' class="saved-color"'),
		'><button style="background-color:',
		color.toHexString(),
		';color:',
		tinycolor.mostReadable(color, ["#fff", "#000"]),
		'" ',
		(fromColorSchemes?'onmouseup':'onclick'),
		'="buttonClick(\''+color.toHex()+'\');">',
		color.toHexString(),
		'</button></li>',
	].join("");
}

$(function() {

	let key = 0;
	let color = '';

	if(savedColors != []) {
		for(i = 0; i < savedColors.length; i++) {
			color = tinycolor(savedColors[i]);
			$(createSavedColorButton(color)).insertAfter("#save");
		}
	}

	$("#color-settings input").click(function() {
		$(this).select();
	});
	$("#color-settings input.modifiable").change(function(e) {
		id = $(this).attr("id");
		if(!$.isNumeric($(this).val())) $(this).val(0);
		else {
			fieldMaxima = {
				red: 255,
				green: 255,
				blue: 255,
				hue: 360,
				saturation: 100,
				lightness: 100,
				value: 100,
			};
			maximum = fieldMaxima[id];
			if ($(this).val() < 0) $(this).val(0);
			else if ($(this).val() > maximum) $(this).val(maximum);
			value = $(this).val();
		}
		
		if($.inArray(id, ["red", "green", "blue"]) > -1) {
			// newColor({r: $("#red").val(), g: $("#green").val(), b: $("#blue").val()}, "rgb");
		}
		else if(id == "hue") {
			// newColor({h: $("#hue").val(), s: $("#saturation").val() / 100, l: $("#lightness").val() / 100}, "h");
		}
		else if(id == "lightness") {
			// newColor({h: $("#hue").val(), s: $("#saturation").val() / 100, l: $("#lightness").val() / 100}, "sl");
		}
		else {
			// newColor({h: $("#hue").val(), s: $("#saturation").val() / 100, v: $("#value").val() / 100}, "sv");
		}
	})/*.mousewheel(function(e) {
		$(this).val(parseInt($(this).val())+(5*e.deltaY));
		if($(this).attr("id") == "hue") $(this).val(((parseInt($(this).val())%360)+360)%360)
		$(this).change();
		
		if(!e) e = window.event;
		if(e.preventDefault) e.preventDefault();
		e.returnValue = false;
	})*/;

	if(tinycolor(location.hash.substr(1)).isValid()) {
		newColor(location.hash.substr(1), "hash", ''); //Đổ màu ra ô vuông
	}
	else {
		location.hash = tinycolor.random().toHex();
		newColor(location.hash, "hash");
	}

	$(".sv-map, .hue-map").mousewheel(function(e) {
		key = $(this).parents('.box-svg').data('key');
		hue = currentHue;
		hue += e.deltaY * 5;
		hue = ((hue%360)+360)%360;
		currentHue = hue;
		hsv = currentColor.toHsv();
		color = newColor({h: hue, s: hsv.s, v: hsv.v}, "scroll", key);
		
		if(!e) e = window.event;
		if(e.preventDefault) e.preventDefault();
		e.returnValue = false;
	});
	
	// $('body').on('mousedown', ".sv-map, .hue-map", function(e) {
	$(".sv-map, .hue-map").mousedown(function(e) {
		key = $(this).parents('.box-svg').data('key');
	});
	$(".sv-map"+key).mousedown(function(e) {
		let _this = $(this);
		if(e.which == 1) {
			svMousedown = true;
			color = svReticuleMove(e, key);
			setcolor(_this, color, key);
		}
	});
	$(".hue-map" + key).mousedown(function(e) {
		let _this = $(this);
		if(e.which == 1) {
			hueMousedown = true;
			color = hueReticuleMove(e, key);
			setcolor(_this, color, key);
		}
	});

	/*$("input[name='item_slide_svg']").keyup(function(e) {
		let _this = $(this);
		let key = _this.parents('.box-svg').data('key');
		let color = $("input[name='item_slide_svg_color']").val();
		let height = $("input[name='item_slide_svg_height']").val();
		let width = $("input[name='item_slide_svg_width']").val();
		setcolor(_this, color, key, 'input');
		setsizeSvg(_this, height, width);
	});*/

	$('body').on('keyup', "input[name='item_slide_svg_color']", function(e) {
		let _this = $(this);
		key = _this.parents('.box-svg').data('key');
		// if(e.which == 13) {
			color = newColor(_this.val(), "enter-color", key);
			setcolor(_this, color, key, 'input');
		// }
	}).bind("paste", function(e){
		let _this = $(this);
		key = _this.parents('.box-svg').data('key');
		var color = e.originalEvent.clipboardData.getData('text');
		setcolor(_this, color, key, 'input');
	});
	
	$('body').on('input change', "input[name='item_slide_svg_color']", function () {
	    var color = $(this).val();
	    let _this = $(this);
	    
		key = _this.parents('.box-svg').data('key');
		setcolor(_this, color, key, 'input');
		
		$('#item-'+key).find('input[name="item_slide_svg_color"]').val(color);
    });

	$('body').on('keyup', "input[name='item_slide_svg_height']", function(e) {
		let _this = $(this);
		let height = parseInt(_this.val());
		let width = _this.parents('.box-svg').find("input[name='item_slide_svg_width']").val();
		let key = _this.parents('.box-svg').data('key');
		
		if(width == ''){
		    width = height;
		    _this.parents('.box-svg').find("input[name='item_slide_svg_width']").val(width);
		}
		
		if(height >= 0){
		    
    		$('#item-'+key).find('svg').attr('width', width);
    		$('#item-'+key).find('svg').attr('height', height);
		    
		}
		
		console.log(key, width, height);
		setsizeSvg(_this, key, height, width);
	});

	$('body').on('keyup', "input[name='item_slide_svg_width']", function(e) {
	    
		let _this = $(this);
		let width = parseInt(_this.val());
		let height = _this.parents('.box-svg').find("input[name='item_slide_svg_height']").val();
		let key = _this.parents('.box-svg').data('key');
		
		if(height == ''){
		    height = width;
		    _this.parents('.box-svg').find("input[name='item_slide_svg_height']").val(height);
		}
		
		if(width >= 0){
		    
    		$('#item-'+key).find('svg').attr('width', width);
    		$('#item-'+key).find('svg').attr('height', height);
		    
		}
		
		setsizeSvg(_this, key, height, width);
	});

	function setcolor(obj, color, key, type = null){
		
		if(key != '')
		{
			//$('#item-'+key).find('svg').css('color', color);
			$('#item-'+key).find('svg').attr('color', color);
			
	        let svg = $('#item-'+key).find('.load-svg').html();
	        let txt_svg = $('#item-'+key).find('.load-svg').text();
	        
	        if(txt_svg.indexOf('id') >= 0)
	        {
	            svg = svg.replace(/ id="/g, ' data-key="');
	        }
	        
	        if(svg != undefined)
	        {
	            $('#item-'+key).find('input[name="item_slide_svg"]').val(svg.trim());
	        }
	        
	        if(type == null)
	        	$('#item-'+key).find('input[name="item_slide_svg_color"]').val(color);
		}else{
			obj.parents('.box-svg').find('input[type="text"]').val(color);
		}
	}

	function setsizeSvg(obj, key, height, width){

        let svg = $('#item-'+key).find('.load-svg').html();
        let txt_svg = $('#item-'+key).find('.load-svg').text();
        
		if(height != NaN)
		{
		    //width = parseInt($('#item-'+key).find('input[name="item_slide_svg_width"]').val());
			//svg = svg.replace(/height="/g, 'height="' + height);
		    /*
    		$('#item-'+key).find('svg').css({
    		    'max-height': height + 'px',
    		    'height': height + 'px'
    		});*/
		}

		if(width != NaN)
		{
		    //height = parseInt($('#item-'+key).find('input[name="item_slide_svg_height"]').val());
			//svg = svg.replace(/width="/g, 'width="' + width);
		
		    
		    
    		/*$('#item-'+key).find('svg').css({
    		    'max-width': width + 'px',
    		    'width': width + 'px'
    		});*/
		}
		    
		/*$('#item-'+key).find('svg').attr({
		    'width': width,
		    'height': height,
		});*/
        
        if(txt_svg.indexOf('id') >= 0)
        {
            svg = svg.replace(/ id="/g, ' data-key="');
        }
        
        obj.parents('.box-svg').find('input[name="item_slide_svg"]').val(svg.trim());
	}
	/*$(window).mousemove(function(e) {
		if(e.which == 1) {
			if(svMousedown) {
				svReticuleMove(e);
			}
			else if(hueMousedown) {
				hueReticuleMove(e);
			}
		}
	}).mouseup(function(e) {
		if(svMousedown || hueMousedown && e.which == 1) {
			svMousedown = false;
			hueMousedown = false;
			
			location.hash = currentColorHex;
			displayColorScheme();
		}
	});*/
	
	$("#color-schemes-container select").change(displayColorScheme);
	displayColorScheme();
});