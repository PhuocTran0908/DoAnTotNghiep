$(document).ready(function () {
    
/*Schema Business*/

if($('.box-schema').length > 0)
{

    function to_schema_script(schema) {
    	var schema_json = JSON.stringify(schema, null, 2);
    	var schema_script = ['<script type="application/ld+json">', schema_json, '<\/script>'].join('\n');
    
    	return schema_script;
    }
    
    function loadCodeMirror(e) {
    	return CodeMirror.fromTextArea(e, {
    		readOnly: true,
    		mode: 'javascript',
    		viewportMargin: Infinity,
    		lineNumbers: true
    	});
    }
    
    var editor_localbusiness = loadCodeMirror(document.querySelector('.box-localbusiness textarea.schema'));
    
    function loadSchema(type){
        
        let data = {};
        
        /*if(type == 'localbusiness')
        {*/
            let social_profiles_data = [];
            let opening_hours_data = [];
            
            $('.item-profile').each(function(){
                $(this).find('input').each(function(key, value){
                    let field = $(this).attr('name');
                    social_profiles_data.push(value.value);
                });
            });
            
            $('.item-open').each(function(){
                    
                let item = {
                    '@type': 'OpeningHoursSpecification',
                    'dayOfWeek': []
                };
                let days = [];
                
                $(this).find('input').each(function(key, value){
                    let field = $(this).attr('name');
                    
                    if(field != 'dayOfWeek')
                    {
                        item[field] = value.value;
                    }
                    
                    if(field == 'dayOfWeek' && $(this).prop('checked') == true)
                    {
                        days.push($(this).val());
                    }
                });
                
                item['dayOfWeek'] = days;
                opening_hours_data.push(item);
            });
            
            let open_24_7 = 'false';
            
            if($('#open_24_7').prop('checked') == true)
            {
                open_24_7 = 'true';
            }
            
            let name = $('#company_name').val();
            
            data = {
        		name: $('#name').val(),
        		image_url:  $('#image_url').val(),
        		id: $('#id').val(),
        		url: $('#url').val(),
        		phone: $('#phone').val(),
        		price_range:  $('#price_range').val(),
        		street: $('#street').val(),
        		city: $('#city').val(),
        		zip_code: $('#zip_code').val(),
        		country_code: $('#country_code').val(),
        		region_code: $('#region_code').val(),
    			latitude: '',
    			longitude: '',
    			open_24_7: open_24_7,
    			social_profiles: social_profiles_data,
    			opening_hours: opening_hours_data
        	};
        	
        	$('#social_profiles').val(JSON.stringify(social_profiles_data));
        	$('#opening_hours').val(JSON.stringify(opening_hours_data));
        	
        	//$('#article').hide();
        	
        	var schema = {
        		"@context": "https://schema.org/",
        		"@type": 'localbusiness',
    			"name": data['name'],
    			"image": data['image_url'],
    			"@id": data['id'],
    			"url": data['url'],
    			"telephone": data['phone'],
    			"address": {
    				"@type": "PostalAddress",
    				"streetAddress": data['street'],
    				"addressLocality": data['city'],
    				"postalCode": data['zip_code'],
    				"addressCountry": data['country_code']
    			}
        	};
        	
        	if (data['region_code']) {
    			schema['address']['addressRegion'] = data['region_code'];
    		}
        	
        	if (data['price_range']) {
    			schema['priceRange'] = data['price_range'];
    		}
    
    		if (data['latitude'] || data['longitude']) {
    			schema['geo'] = {
    				"@type": "GeoCoordinates",
    				"latitude": data['latitude'],
    				"longitude": data['longitude']
    			};
    		}
    
    		//var social_urls = data['social_profiles'].map(p => p.url.trim()).filter(Boolean);
    
    		if (data['social_profiles'].length) {
    			schema['sameAs'] = data['social_profiles'];
    		}
    
    		if (data['open_24_7'] === 'true') {
    			schema['openingHoursSpecification'] = {
    				"@type": "OpeningHoursSpecification",
    				"dayOfWeek": [
    					"Monday",
    					"Tuesday",
    					"Wednesday",
    					"Thursday",
    					"Friday",
    					"Saturday",
    					"Sunday"
    				],
    				"opens": "00:00",
    				"closes": "23:59"
    			};
    		}
    		else {
    		    if(data['opening_hours'].length > 0){
    				schema['openingHoursSpecification'] = data['opening_hours'];
    		    }
    		}
        // }
    
    	var schema_script = to_schema_script(schema);
        $('.box-localbusiness #schema').val(schema_script);
    	
        editor_localbusiness.setValue(schema_script);
    }
    
    function checkVal()
    {
        
        if($('#id').length > 0)
        {
            if(!isValidURL($('#id').val()))
            {
                let mess = 'Url không hợp lệ';
        	    $('.error_msg').text(mess).insertAfter('#id');
        	    $('.error_msg').prev().attr('class', 'form-control error_border');
        	    return false;
        	}
        	else{
        	    $('#id').removeClass('error_border');
        	    $('#id').next().fadeOut();
            }
        }
        
        if($('#url').length > 0)
        {
            if($('#url').val() == '' || !isValidURL($('#url').val()))
            {
                let mess = 'Url không hợp lệ';
        	    $('.error_msg').text(mess).insertAfter('#url');
        	    $('.error_msg').prev().attr('class', 'form-control error_border');
        	    return false;
        	}
        	else{
        	    $('#url').removeClass('error_border');
        	    $('#url').next().fadeOut();
            }
        }
        
        if($('.item-profile').length > 0)
        {
            $('.item-profile').each(function(){
                if(!isValidURL($(this).val()))
                {
                    let mess = 'Url không hợp lệ';
            	    $('.error_msg').text(mess).insertAfter($(this));
            	    $('.error_msg').prev().attr('class', 'form-control error_border');
            	    $(this).next().fadeIn();
            	    return false;
            	}
            	else{
            	    $(this).removeClass('error_border');
            	    $(this).next().fadeOut();
                }
            });
        }
        
        if($('.item-open').length > 0)
        {
            $('input[name="opens"]').each(function(){
                if(!isValidTime($(this).val()))
                {
                    let mess = 'Giờ hợp lệ (00:00 - 23:59)';
            	    $('.error_msg').text(mess).insertAfter(this);
            	    $('.error_msg').prev().attr('class', 'form-control error_border');
            	    $(this).next().fadeIn();
            	    return false;
            	}
            	else{
            	    $(this).removeClass('error_border');
            	    $(this).next().fadeOut();
                }
            });
            
            $('input[name="closes"]').each(function(){
                if(!isValidTime($(this).val()))
                {
                    let mess = 'Giờ hợp lệ (00:00 - 23:59)';
            	    $('.error_msg').text(mess).insertAfter(this).fadeIn();
            	    $('.error_msg').prev().attr('class', 'form-control error_border');
            	    return false;
            	}
            	else{
            	    $(this).removeClass('error_border');
            	    $(this).next().fadeOut();
                }
            });
        }
    }
    
    if($('.template-schema').length > 0)
    {
        let temp_schema_localbusiness = $('#temp-schema-localbusiness').html();
        
        $('.template-localbusiness').html(temp_schema_localbusiness);
    }
    
    $('body').on('click change keyup', 'input', function(){
        checkVal();
    });
    
    if($('.box-localbusiness #schema').val() == '')
    {
        loadSchema('localbusiness');
    }
    
    // Bussiness
    
    $('body').on('click', ".js-add-latLng", function () {
        var startItem = $(this).parents('.box-add-profile').find('.item-profile').length+1;
        var temp = $('#temp-add-js').html();
        $(this).parents('.box-add-profile').append(temp);
    });
    
    $('body').on('click', ".js-add-open", function () {
        var startItem = $(this).parents('.box-add-open').find('.item-open').length+1;
        var temp = $('#temp-add-open-js').html();
        $(this).parents('.box-add-open').append(temp);
    });
    
    $('body').on('keyup change', '.template-localbusiness input', function(){
        loadSchema('localbusiness');
    });
    
    $('body').on('change', '#dayOfWeek', function(){
        loadSchema('localbusiness');
    });
    
    $('body').on('change', '#open_24_7', function(){
        if($(this).prop('checked') == true)
        {
            $('.box-add-open').fadeOut();
        }
        else{
            $('.box-add-open').fadeIn();
        }
        loadSchema('localbusiness');
    });
    
    $('body').on('click', ".template-product .remove-item", function () {
        $(this).parents('.js-root').remove();
        loadSchema('localbusiness');
    });

}
// End Bussiness

    var url = window.location.href;
    var activeTab = url.substring(url.indexOf("#") + 1);
    if (!activeTab.includes('http')){
        $("#" + activeTab).addClass("active in");
        $('a[href="#'+ activeTab +'"]').tab('show')
    }

    if($('textarea[name="script_in_head"]').length == 1)
    {
        var script_in_head = ace.edit("script_in_head");
        script_in_head.setTheme("ace/theme/monokai");
        script_in_head.session.setMode("ace/mode/javascript");
        var script_in_head_form = $('textarea[name="script_in_head"]');
        script_in_head.getSession().on("change", function () {
            script_in_head_form.val(script_in_head.getSession().getValue());
        });

        if(script_in_head_value != ''){
            script_in_head.setValue(script_in_head_value)
        }
    }

    if($('textarea[name="script_in_after_open_body_tag"]').length == 1)
    {
        var script_in_after_open_body_tag = ace.edit("script_in_after_open_body_tag");
        var script_in_after_open_body_tag_form = $('textarea[name="script_in_after_open_body_tag"]');
        script_in_after_open_body_tag.getSession().on("change", function () {
            script_in_after_open_body_tag_form.val(script_in_after_open_body_tag.getSession().getValue());
        });
        if(script_in_after_open_body_tag_value.length > 0){
            script_in_after_open_body_tag.setValue(script_in_after_open_body_tag_value)
        }
    }

    if($('textarea[name="script_in_before_close_body_tag"]').length == 1)
    {
    
        var script_in_before_close_body_tag = ace.edit('script_in_before_close_body_tag');
        var script_in_before_close_body_tag_form = $('textarea[name="script_in_before_close_body_tag"]');
        script_in_before_close_body_tag.getSession().on("change", function () {
            script_in_before_close_body_tag_form.val(script_in_before_close_body_tag.getSession().getValue());
        });
        if(script_in_before_close_body_tag_value.length > 0){
            script_in_before_close_body_tag.setValue(script_in_before_close_body_tag_value)
        }
    }

    $('.button-submit').click(function(){
            
        let datametaSchema_localbusiness = {
    		name: $('#name').val(),
    		image_url: $('#image_url').val(),
    		id: $('#id').val(),
    		url: $('#url').val(),
    		phone: $('#phone').val(),
    		price_range: $('#price_range').val(),
    		street: $('#street').val(),
    		city: $('#city').val(),
    		zip_code: $('#zip_code').val(),
    		country_code: $('#country_code').val(),
    		region_code: $('#region_code').val(),
			latitude: '',
			longitude: '',
			open_24_7: $('input[name="open_24_7"]:checked').val(),
			social_profiles: $('#social_profiles').val(),
			opening_hours: $('#opening_hours').val()
    	};
        
        datametaSchema_localbusiness = JSON.stringify(datametaSchema_localbusiness);
    	
    	let dataSchema_localbusiness = {
            data: $('.box-localbusiness #schema').val(),
            metadata: datametaSchema_localbusiness
        }

        //Schema Breadrum
        
    	var schema_breadrum = {
    		"@context": "https://schema.org/",
    		"@type": "BreadcrumbList",
    		"itemListElement": [
    		    {
    		        '@type' : 'ListItem',
                    'position' : 1,
                    'name' : 'Trang chủ',
                    'item' : base_url
    		    },
    		    {
    		        '@type' : 'ListItem',
                    'position' : 2,
                    'name' : 'Liên hệ',
                    'item' : base_url + '/lien-he'
    		    }
    	    ]
    	};
    	
    	var schema_script = to_schema_script(schema_breadrum);
    	
    	let datametaSchema_breadrum = {
            'name' : 'Liên hệ',
            'item' : base_url + '/lien-he'
        };
        
        datametaSchema_breadrum = JSON.stringify(datametaSchema_breadrum);
    	
    	let dataSchema_breadrum = {
            data: schema_script,
            metadata: datametaSchema_breadrum
        }
        
        //End Breadrum
        
        $('#dataSchema_localbusiness').val(JSON.stringify(dataSchema_localbusiness));
        $('#dataSchema_breadrum').val(JSON.stringify(dataSchema_breadrum));
        
        
        if($('.data-txt').length > 0)
        {
            let value_txt = $('.data-txt').val();
            let value_xml = $('.data-xml').val();
            
            //return false;

            $.ajax({
                url: url,
                data: {
                    value_txt: value_txt, value_xml: value_xml,
                    'dataSchema_localbusiness': dataSchema_localbusiness,
                    'dataSchema_breadrum': dataSchema_breadrum
                },
                method: 'post',
                dataType: 'json',
                success: function(respon)
                {
                    location.reload();
                }
            })
        }
    });
})
