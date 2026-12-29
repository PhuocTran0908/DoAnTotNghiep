let arrows;
if (KTUtil.isRTL()) {
    arrows = {
        leftArrow: '<i class="la la-angle-right"></i>',
        rightArrow: '<i class="la la-angle-left"></i>'
    }
} else {
    arrows = {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    }
}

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

function to_schema_script(schema) {
	var schema_json = JSON.stringify(schema, null, 2);
	var schema_script = ['<script type="application/ld+json">', schema_json, '<\/script>'].join('\n');

	return schema_script;
}

function copy_script_text(selector) {
	var text = document.querySelector(selector).value;
// 	let text = selector.getValue();
	var $temp = $('<textarea>');
	$('body').append($temp);

	$temp.val(text).select();
	document.execCommand('copy');
	$temp.remove();
}

$('body').on('click', '.copy_script', function(){
    copy_script_text('#box_schema .schema');
});

function loadCodeMirror(e) {
	return CodeMirror.fromTextArea(e, {
		readOnly: true,
		mode: 'javascript',
		viewportMargin: Infinity,
		lineNumbers: true
	});
}

let type_template = '';

$('#select_ovast').on('change', function(){
    let val = $(this).val();
    let temp = $('#temp-schema-' + val).html();
    $('.template-schema').html(temp);
    
    $('#date_published').datepicker({
        rtl: KTUtil.isRTL(),
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        templates: arrows,
        format: 'yyyy-mm-dd',
        // startDate: 'today'
    });
    
    $('#date_modified').datepicker({
        rtl: KTUtil.isRTL(),
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        templates: arrows,
        format: 'yyyy-mm-dd',
        // startDate: 'today'
    });
    
    $('.template-schema').attr('class', 'col-lg-7 template-schema template-' + val);
    
    loadSchema(val);
    
    type_template = val;
    checkVal();
});

$('body').on('change', '#id_item', function(){
    let val = $(this).val();
    let href = base_url + $('#id_item option:selected').attr('data-href');
    let data_all = $('#id_item option:selected').attr('data-all');
    let parseJson = JSON.parse(data_all);
    $('#url').val(href);
    
    if(parseJson != null)
    {
        let thumbnail_pc = '';
        let description = '';
        let thumbnail = parseJson.thumbnail;
        let data_seo = '';
        
        if($('#image_url').length > 0)
        {
            if(thumbnail.includes('},{'))
            {
                thumnail = JSON.parse(parseJson.thumbnail);
                
                if($(thumnail).length > 0)
                {
                    thumbnail_pc = thumnail[0].thumbnail_pc;
                }
            }
            else{
                thumbnail_pc = thumbnail;
            }
            
            $('#image_url').val(thumbnail_pc);
        }
        
        if(parseJson.meta_value != null)
        {
            data_seo = JSON.parse(parseJson.meta_value);
            if(data_seo != null)
            {
                description = data_seo.meta_description;
            }
        }
        else if(parseJson.meta_description != null)
        {
            description = parseJson.meta_description;
        }
        
        $('#description').val(description);
    
        if(type_template == 'video')
        {
            let update = parseJson.updated_at;
            let date_published = update.split(' ');
            
            if($('#name').length > 0)
            {
                $('#name').val(parseJson.gallery_title);
            }
            
            $('#date_published').val(date_published[0]);
        }
        else{
            if(type_template == 'product')
            {
                if($('#name').length > 0)
                {
                    $('#name').val(parseJson.product_name);
                }
            }
        }
    }
});

// Acticle
$('#article_type').on('change', function(){
    loadSchema('article');
});

$('#author').on('change', function(){
    loadSchema('article');
});

$('body').on('change', '.template-article input, .template-article select', function(){
    loadSchema('article');
});
// End Acticle

// Bussiness

$('body').on('click', ".js-add-latLng", function () {
    var startItem = $(this).parents('.box-add-latLng').find('.item-latLng').length+1;
    var temp = $('#temp-add-js').html();
    $(this).parents('.box-add-latLng').append(temp);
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

// End Bussiness

// Product

$('body').on('change', '#offer_type', function(){
    
    let val = $(this).val();
    
    if(val != '')
    {
        if(val == 'Offer')
        {
            $('.box-offer').fadeIn();
            $('.box-aggregate_offer').fadeOut();
        }
        else{
            $('.box-aggregate_offer').fadeIn();
            $('.box-offer').fadeOut();
        }
    }
    else{
        $('.box-offer').fadeOut();
        $('.box-aggregate_offer').fadeOut();
    }
});

$('body').on('keyup change', '.template-product input, .template-product select', function(){
    loadSchema('product');
});

$('body').on('click', ".js-add-review", function () {
    var startItem = $(this).parents('.box-add-review').find('.item-review').length + 1;
    var temp = $('#temp-add-review-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents('.box-add-review').append(temp);
    $('.item-review #date_published').datepicker({
        rtl: KTUtil.isRTL(),
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        templates: arrows,
        format: 'yyyy-mm-dd',
        // startDate: 'today'
    });
});

// End Product

// FAQ

$('body').on('change', '#show_article', function(){
    if($(this).val() == 'all_article')
    {
        $('.select-post').fadeOut();
    }
    else{
        $('.select-post').fadeIn();
    }
});

$('body').on('click', ".js-add-faq", function () {
    var startItem = $(this).parents('.box-add-faq').find('.item-faq').length+1;
    var temp = $('#temp-add-faq-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents('.box-add-faq').append(temp);
});

$('body').on('keyup change', '.template-faq input, .template-faq select', function(){
    loadSchema('faq');
});

//End FAQ

// BREADRUM

$('body').on('change', '#show_at_page', function(){
    let val = $('#show_at_page').val();
    
    if(val == 'post-page' || val == 'product-page' || val == 'gallery-page')
    {
        if(val == 'product-page')
        {
            $('.select-category').fadeOut();
            $('.select-landing').fadeOut();
            $('.select-product').fadeIn();
            $('.select-post').fadeOut();
            $('.select-video').fadeOut();
        }
        else{
            if(val == 'post-page')
            {
                $('.select-category').fadeOut();
                $('.select-landing').fadeOut();
                $('.select-product').fadeOut();
                $('.select-post').fadeIn();
                $('.select-video').fadeOut();
            }
            else{
                $('.select-category').fadeOut();
                $('.select-landing').fadeOut();
                $('.select-product').fadeOut();
                $('.select-post').fadeOut();
                $('.select-video').fadeIn();
            }
        }
    }
    else{
        if(val == 'category-page')
        {
            $('.select-category').fadeIn();
            $('.select-landing').fadeOut();
            $('.select-product').fadeOut();
            $('.select-post').fadeOut();
            $('.select-video').fadeOut();
        }
        else{
            if(val == 'landing-page')
            {
                $('.select-category').fadeOut();
                $('.select-landing').fadeIn();
                $('.select-product').fadeOut();
                $('.select-post').fadeOut();
                $('.select-video').fadeOut();
            }
            else{
                $('.select-category').fadeOut();
                $('.select-landing').fadeOut();
                $('.select-product').fadeOut();
                $('.select-post').fadeOut();
                $('.select-video').fadeOut();
            }
        }
    }
});

$('body').on('change', '#parent_category', function(){
    let parent = $(this).parents('.item-breadrum');
    let name = $(this).find('option:selected').attr('data-name');
    let url = base_url + $(this).find('option:selected').attr('data-href');
    
    parent.find('#name').val(name);
    parent.find('#item').val(url);
    
    loadSchema('breadrum');
});

$('body').on('click', ".js-add-box-breadrum", function () {
    var startItem = $(this).parents('.box-add-breadrum').find('.item-box-breadrum').length+1;
    var temp = $('#temp-add-box-breadrum-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents('.box-add-breadrum').append(temp);
});

$('body').on('click', ".js-add-breadrum", function () {
    var startItem = $('.box-item-breadrum').find('.item-breadrum').length+1;
    var temp = $('#temp-add-breadrum-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $('.box-item-breadrum').append(temp);
});

$('body').on('click', ".remove-box-breadrum", function () {
    $(this).parents('.item-box-breadrum').remove();
    loadSchema('breadrum');
});

$('body').on('click', ".remove-item-breadrum", function () {
    $(this).parents('.item-breadrum').remove();
    loadSchema('breadrum');
});

$('body').on('keyup change', '.template-breadrum input, .template-breadrum select', function(){
    loadSchema('breadrum');
});

//End BREADRUM

// website SITELINK

$('body').on('keyup change', '.template-website_sitelinks input', function(){
    loadSchema('website_sitelinks');
});

//End BREADRUM

// VIDEO

$('body').on('click', ".js-add-thumbnail", function () {
    var startItem = $(this).parents('.box-add-thumbnail').find('.item-thumbnail').length+1;
    var temp = $('#temp-add-thumbnail-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents('.box-add-thumbnail').append(temp);
});

$('body').on('keyup change', '.template-video input, .template-video select', function(){
    loadSchema('video');
});

//End VIDEO

$('body').on('click', ".remove-item", function () {
    $(this).parents('.js-root').remove();
    loadSchema(type_template);
});

if($('.template-schema').length > 0)
{
    let class_schema = $('.template-schema');
    let temp_schema = type = '';
    
    if(class_schema.hasClass('template-article'))
    {
        type = 'article';
        temp_schema = $('#temp-schema-article').html();
    }
    else{
        if(class_schema.hasClass('template-product'))
        {
            type = 'product';
            temp_schema = $('#temp-schema-product').html();
        }
        else
        if(class_schema.hasClass('template-localbusiness'))
        {
            type = 'localbusiness';
            temp_schema = $('#temp-schema-localbusiness').html();
        }
        else
        if(class_schema.hasClass('template-faq'))
        {
            type = 'faq';
            temp_schema = $('#temp-schema-faq').html();
        }
        else
        if(class_schema.hasClass('template-video'))
        {
            type = 'video';
            temp_schema = $('#temp-schema-video').html();
        }
        else
        if(class_schema.hasClass('template-breadrum'))
        {
            type = 'breadrum';
            temp_schema = $('#temp-schema-breadrum').html();
        }
        else
        if(class_schema.hasClass('template-website_sitelinks'))
        {
            type = 'website_sitelinks';
            temp_schema = $('#temp-schema-website_sitelinks').html();
        }
    }
    
    class_schema.html(temp_schema);
    
    $('.box-schema').attr('id', 'box_schema_' + type);

    if($('.template-' + type + ' #date_published').length > 0)
    {
        $('.template-' + type + ' #date_published').datepicker({
            rtl: KTUtil.isRTL(),
            todayBtn: "linked",
            clearBtn: true,
            todayHighlight: true,
            templates: arrows,
            format: 'yyyy-mm-dd',
            // startDate: 'today'
        });
    }
    
    if($('.template-' + type + ' #date_modified').length > 0)
    {
        $('.template-' + type + ' #date_modified').datepicker({
            rtl: KTUtil.isRTL(),
            todayBtn: "linked",
            clearBtn: true,
            todayHighlight: true,
            templates: arrows,
            format: 'yyyy-mm-dd',
            // startDate: 'today'
        });
    }
    
    var editor_article = loadCodeMirror(document.querySelector('#box_schema_' + type + ' textarea.schema'));
    
    loadSchema(type);
    
    type_template = type;
    
    checkVal();
}

function loadSchema(type){
    
    if(type == 'article')
    {
        let data = {
    		url: $('#url').val(),
    		headline:  $('#headline').val(),
    		description:  $('#description').val(),
    		image_url:  $('#image_url').val(),
    		image_width:  $('#image_width').val(),
    		image_height:  $('#image_height').val(),
    		author_name:  $('#author_name').val(),
    		publisher_name:  $('#publisher_name').val(),
    		publisher_logo_url:  $('#publisher_logo_url').val(),
    		publisher_logo_width:  $('#publisher_logo_width').val(),
    		publisher_logo_height:  $('#publisher_logo_height').val(),
    		date_published:  $('#date_published').val(),	// date_picker
    		date_modified:  $('#date_modified').val(),	// date_picker
    		article_type: $('#article_type').val(),
    		author_type: $('#author').val()
    	};
    	
    	//$('#article').hide();
    
    	var $published_datepicker_btn = $('#date_published');
    	var $published_datepicker_btn = $('#date_modified');
    	var schema = {
    		"@context": "https://schema.org/",
    		"@type": data['article_type']
    	};
    
    	if (data['url'].trim()) {
    		schema.mainEntityOfPage = {
    			"@type": "WebPage",
    			"@id": data['url'].trim()
    		};
    	}
    
    	schema['headline'] = data['headline'].trim();
    
    	if (data['description'].trim()) {
    	    schema['description'] = data['description'].trim();
    	}
    
    	schema['image'] = {
    		"@type": "ImageObject",
    		"url": data['image_url'].trim(),
    		"width": data['image_width'],
    		"height":data['image_height']
    	};
    
    	schema['author'] = {
    		"@type": data['author_type'],
    		"name": data['author_name'].trim()
    	};
    
    	schema['publisher'] = {
    		"@type": "Organization",
    		"name": data['publisher_name'].trim(),
    		"logo": {
    			"@type": "ImageObject",
    			"url": data['publisher_logo_url'].trim(),
    			"width": data['publisher_logo_width'],
    			"height": data['publisher_logo_height']
    		}
    	};
    
    	schema['datePublished'] = data['date_published'];
    
    	if (data['date_modified'] != '') {
    		schema['dateModified'] = data['date_modified'];
    	}
    }else{
        if(type == 'localbusiness')
        {
            let social_profiles_data = [];
            let opening_hours_data = [];
            
            $('.item-latLng').each(function(){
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
            
            let data = {
        		select_ovast:  $('#select_ovast').val(),
        		name:  $('#name').val(),
        		image_url:  $('#image_url').val(),
        		id:  $('#id').val(),
        		url: $('#url').val(),
        		phone:  $('#phone').val(),
        		price_range:  $('#price_range').val(),
        		street:  $('#street').val(),
        		city:  $('#city').val(),
        		zip_code:  $('#zip_code').val(),
        		country_code:  $('#country_code').val(),
        		region_code:  $('#region_code').val(),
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
        		"@type": data['select_ovast'],
				"name": data['name'].trim(),
				"image": data['image_url'].trim(),
				"@id": data['id'].trim(),
				"url": data['url'].trim(),
				"telephone": data['phone'].trim(),
				"address": {
					"@type": "PostalAddress",
					"streetAddress": data['street'].trim(),
					"addressLocality": data['city'].trim(),
					"postalCode": data['zip_code'].trim(),
					"addressCountry": data['country_code'].trim()
				}
        	};
        	
        	if (data['region_code'].trim()) {
				schema['address']['addressRegion'] = data['region_code'].trim();
			}
        	
        	if (data['price_range'].trim()) {
				schema['priceRange'] = data['price_range'].trim();
			}

			if (data['latitude'].trim() || data['longitude'].trim()) {
				schema['geo'] = {
					"@type": "GeoCoordinates",
					"latitude": data['latitude'].trim(),
					"longitude": data['longitude'].trim()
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
        }
        else{
            
            if(type == 'product')
            {
                let data = {
            		name:  $('#name').val().trim(),
            		image_url:  $('#image_url').val().trim(),
            		brand:  $('#brand').val().trim(),
            		description: $('#description').val(),
            		sku:  $('#sku').val(),
            		gtin8:  $('#gtin8').val(),
            		gtin13:  $('#gtin13').val(),
            		gtin14:  $('#gtin14').val(),
            		mpn:  $('#mpn').val(),
            		rating_value:  $('#rating_value').val().trim(),
            		rating_number:  $('#rating_number').val().trim(),
            		allowed_highest:  $('#allowed_highest').val().trim(),
            		allowed_lowest:  $('#allowed_lowest').val().trim(),
            		offer_type:  $('#offer_type').val(),
            		
            		date_published:  $('#date_published').val().trim(),
            		url:  $('#url').val().trim(),
            		currency_code:  $('#currency_code').val().trim(),
            		price:  $('#price').val().trim(),
            		condition:  $('#condition').val().trim(),
            		availability:  $('#availability').val().trim(),
            		
            		low_price:  $('#low_price').val().trim(),
            		high_price:  $('#high_price').val().trim(),
            		offer_count:  $('#offer_count').val().trim(),
            	};
            	
                var schema = {
    				"@context": "https://schema.org/",
    				"@type": "Product",
    				"name": data.name,
    				"image": data.image_url
    			};
    
    			if (data.description) {
    				schema.description = data.description;
    			}
    
    			if (data.brand) {
    				schema.brand = data.brand;
    			}
    
    			if (data.rating_value) {
    				schema.aggregateRating = {
    					"@type": "AggregateRating",
    						"ratingValue": data.rating_value,
    						"bestRating": data.allowed_highest,
    						"worstRating": data.allowed_lowest,
    						"ratingCount": data.rating_number
    				};
    			}
    			
    			if(data.sku != '')
    			{
    			    schema.sku = data.sku;
    			}
    			else{
    			    delete schema.sku;
    			}
    			
    			if(data.gtin8 != '')
    			{
    			    schema.gtin8 = data.gtin8;
    			}
    			else{
    			    delete schema.gtin8;
    			}
    			
    			if(data.gtin13 != '')
    			{
    			    schema.gtin13 = data.gtin13;
    			}
    			else{
    			    delete schema.gtin13;
    			}
    			
    			if(data.gtin14 != '')
    			{
    			    schema.gtin14 = data.gtin14;
    			}
    			else{
    			    delete schema.gtin14;
    			}
    			
    			if(data.mpn != '')
    			{
    			    schema.mpn = data.mpn;
    			}
    			else{
    			    delete schema.mpn;
    			}
    			
    			let offer_type = $('#offer_type').val();
    
    			if (data.offer_type === 'Offer') {
    				schema.offers = {
    					"@type": "Offer",
    					"url": data.url,
    					"priceCurrency": data.currency_code,
    					"price": data.price
    				};
    
    				if (data.date_published) {
    					schema.offers.priceValidUntil = data.date_published;
    				}
    
    				if (data.availability) {
    					schema.offers.availability = data.availability;
    				}
    
    				if (data.condition) {
    					schema.offers.itemCondition = data.condition;
    				}
    			}
    
    			if (offer_type === 'AggregateOffer') {
    				schema.offers = {
    					"@type": "AggregateOffer",
    					"url": data.url,
    					"priceCurrency": data.currency_code,
    					"lowPrice": data.low_price
    				};
    
    				if (data.high_price) {
    					schema.offers.highPrice = data.high_price;
    				}
    
    				if (data.offer_count) {
    					schema.offers.offerCount = data.offer_count;
    				}
    			}
    			
    			let reviews = [];
                
                $('.item-review').each(function(){
                        
                    let item = {
                        '@type': 'Review',
    					"reviewBody": '',
    					"author": { "@type": "Person", "name": '' },
    					"name": '',
    					"datePublished": '',
    					"reviewRating": { "@type": "Rating", "ratingValue": '' },
    					"publisher": { "@type": "Organization", "name": '' }
                    };
                    
                    $(this).find('input').each(function(key, value){
                        
                        let field = $(this).attr('name');
                        
                        if(field == 'name')
                        {
                            item.name = value.value.trim();
                        }
                        else if(field == 'author')
                        {
                            item.author.name = value.value.trim();
                        }
                        else{
                            if(field == 'rating' || field == 'publisher')
                            {
                                if(field == 'rating')
                                {
                                    item.reviewRating.ratingValue = value.value.trim();
                                }
                                if(field == 'publisher')
                                {
                                    item.publisher.name = value.value.trim();
                                }
                            }
                            else{
                                if(field == 'date_published' || field == 'body')
                                {
                                    if(field == 'date_published')
                                    {
                                        item.datePublished = value.value.trim();
                                    }
                                    if(field == 'body')
                                    {
                                        item.reviewBody = value.value.trim();
                                    }
                                }
                            }
                        }
                    });
                    reviews.push(item);
                });
    
    			if (reviews.length) {
    			    $('#reviews').val(JSON.stringify(reviews));
    				schema.reviews = reviews;
    			}
            }
            else
            {
                if(type == 'faq')
                {
                    let data = {
                        'id_item' : ''
                    };
                    
                    if($('#show_article').val() == 'all_article')
                    {
                        data.id_item = 'all_article';
                    }
                    else{
                        data.id_item = $('#id_item').val();
                    }
                    
                    var schema = {
        				"@context": "https://schema.org/",
        				"@type": "FAQPage",
        				"mainEntity": []
        			};
        			
        			schema['headline'] = $('#name_call').val().trim;
        			
                    let faqs = [];
                    
                    $('.item-faq').each(function(){
                        let item = {
                            '@type' : 'Question',
                            'name' : '',
                            'acceptedAnswer': {
                                '@type' : 'Answer',
                                'text' : ''
                            }
                        };
                        $(this).find('input').each(function(key, value){
                            
                            let field = $(this).attr('name');
                            
                            if(field == 'question')
                            {
                                item.name = value.value;
                            }
                            
                            if(field == 'answer')
                            {
                                item.acceptedAnswer.text = value.value;
                            }
                        });
                        
                        faqs.push(item);
                    });
                    
                    if (faqs.length) {
        			    $('#faq').val(JSON.stringify(faqs));
        				schema.mainEntity = faqs;
        			}
                }
                else
                if(type == 'breadrum'){
                    
                    let breadrum_box = [];
                    
                    $('.item-box-breadrum').each(function(){
                        var schema = {
            				"@context": "https://schema.org/",
            				"@type": "BreadcrumbList",
            				"itemListElement": []
            			};
        			
                        let breadrum = [];
            			
                        $(this).find('.item-breadrum').each(function(keyLi, valueLi){
                            let item = {
                                '@type' : 'ListItem',
                                'position' : keyLi+1,
                                'name' : '',
                                'item' : ''
                            };
                            $(this).find('input').each(function(key, value){
                                let field = $(this).attr('name');
                                item[field] = value.value;
                            });
                        
                            breadrum.push(item);
                        });
                    
                        if (breadrum.length) {
            				schema.itemListElement = breadrum;
                            breadrum_box.push(schema);
            			}
                    });
                    
                    if (breadrum_box.length) {
        			    $('#breadrum_data').val(JSON.stringify(breadrum_box));
        			}
        			
        			schema = breadrum_box;
                }
                else
                if(type == 'website_sitelinks'){
                    
                    let data = {
                		website_name:  $('#website_name').val().trim(),
                		url:  $('#url').val().trim(),
                		url_search:  $('#url_search').val().trim()
                	};
                	
                    var schema = {
        				"@context": "https://schema.org/",
        				"@type": "WebSite",
        				"name": '',
        				"url": '',
        				"potentialAction": {
        				    "@type": "SearchAction",
                            "target": "{search_term_string}",
                            "query-input": "required name=search_term_string"
        				}
        			};
        			
        			schema.name = data.website_name;
        			schema.url = data.url;
        			let target = data.url_search;
        			schema.potentialAction.target = target + schema.potentialAction.target;
                }
                else
                if(type == 'video'){
                    
                    let data = {
                		name:  $('#name').val().trim(),
                		content_url:  $('#content_url').val().trim(),
                		date_published:  $('#date_published').val().trim(),
                		description:  $('#description').val().trim(),
                		minutes:  $('#minutes').val().trim(),
                		second:  $('#second').val().trim(),
                		embed_url:  $('#embed_url').val().trim(),
                		publisher_name:  $('#publisher_name').val().trim(),
                		publisher_logo_url:  $('#publisher_logo_url').val().trim(),
                		publisher_logo_width:  $('#publisher_logo_width').val().trim(),
                		publisher_logo_height:  $('#publisher_logo_height').val().trim(),
                	};
                	
                    var schema = {
        				"@context": "https://schema.org",
                        "@type": "VideoObject",
                        "name": "",
                        "description": "",
                        "thumbnailUrl": [],
                        "uploadDate": ""
        			};
                    if(data.name != '')
                    {
                        schema.name = data.name;
                    }
                    
                    if(data.description != '')
                    {
                        schema.description = data.description;
                    }
                    
                    if(data.minutes == '')
                    {
                        data.minutes = 0;
                    }
                    
                    if(data.second == '')
                    {
                        data.second = 0;
                    }
                    
                    if(data.minutes != '' || data.second != '')
                    {
                        schema.duration = 'PT' + data.minutes + 'M' + data.second + 'S';
                    }
        			
                    let thumbnail = [];
                    
                    $('.item-thumbnail').each(function(){
                        $(this).find('input').each(function(key, value){
                            let field = $(this).attr('name');
                            thumbnail.push(value.value);
                        });
                    });
                    
                    if(thumbnail.length)
                    {
                        schema.thumbnailUrl = thumbnail;
                    
                        $('#thumbnail').val(JSON.stringify(thumbnail));
                    }
                    
                    if(data.content_url != '')
                    {
                        schema.contentUrl = data.content_url;
                    }
                    
                    if(data.date_published != '')
                    {
                        schema.uploadDate = data.date_published;
                    }
                    
                    if(data.embed_url != '')
                    {
                        schema.embedUrl = data.embed_url;
                    }
                    
                    if(data.publisher_name != '')
                    {
                        schema.publisher = {
                            "@type": "Organization",
                            "name": "publisher_name",
                            "logo": {
                              "@type": "ImageObject",
                              "url": "",
                              "width": "",
                              "height": ""
                            }
                        };
                    
                        if(data.publisher_logo_url != '')
                        {
                            schema.publisher.logo.url = data.publisher_logo_url;
                        }
                    
                        if(data.publisher_logo_width != '')
                        {
                            schema.publisher.logo.width = data.publisher_logo_width;
                        }
                    
                        if(data.publisher_logo_height != '')
                        {
                            schema.publisher.logo.height = data.publisher_logo_height;
                        }
                    }
                }
            }
        }
    }

	var schema_script = to_schema_script(schema);
    $('#schema').val(schema_script);
	
    editor_article.setValue(schema_script);
}

function checkVal(){
    
    if($('#name_call').length > 0)
    {      
        if($('#name_call').val() == '')
        {
    	    $('#name_call').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#name_call').removeClass('error_border');
        }
    }
    
    if($('#name').length > 0)
    {
        if($('#name').val() == '')
        {
            let mess = 'Vui lòng nhập giá trị';
    	    $('.error_msg').text(mess).insertAfter('#name');
    	    $('.error_msg').prev().attr('class', 'form-control error_border');
    	    return false;
    	}
    	else{
    	    $('#name').removeClass('error_border');
    	    $('#name').next().fadeOut();
        }
    }
    
    if($('#image_url').length > 0)
    {
        if(!isValidURL($('#image_url').val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter('#image_url');
    	    $('.error_msg').prev().attr('class', 'form-control error_border');
    	    return false;
    	}
    	else{
    	    $('#image_url').removeClass('error_border');
    	    $('#image_url').next().fadeOut();
        }
    }
    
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
        console.log($('#url').val());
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
    
    if($('.item-latLng').length > 0)
    {
        $('.item-latLng').each(function(){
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
    
    if($('#url_search').length > 0)
    {
        if(!isValidURL($('#url_search').val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter('#url_search');
    	    $('.error_msg').prev().attr('class', 'form-control error_border');
    	    return false;
    	}
    	else{
    	    $('#url_search').removeClass('error_border');
    	    $('#url_search').next().fadeOut();
        }
    }
    
    if($('#content_url').length > 0)
    {
        if(!isValidURL($('#content_url').val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter('#content_url');
    	    $('#content_url').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#content_url').removeClass('error_border');
    	    $('#content_url').next().fadeOut();
        }
    }
    
    if($('#publisher_logo_url').length > 0)
    {
        let _this = '#publisher_logo_url';
        
        if(!isValidURL($(_this).val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter(_this);
    	    $(_this).addClass('error_border');
    	    return false;
    	}
    	else{
    	    $(_this).removeClass('error_border');
    	    $(_this).next().fadeOut();
        }
    }
    
    if($('#publisher_logo_width').length > 0)
    {
        if(parseInt($('#publisher_logo_width').val()) > 600)
        {
    	    $('#publisher_logo_width').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#publisher_logo_width').removeClass('error_border');
        }
    }
    
    if($('#publisher_logo_height').length > 0)
    {
        let _this = '#publisher_logo_height';
        
        if(parseInt($(_this).val()) > 60)
        {
    	    $(_this).addClass('error_border');
    	    $('.error_msg').text(mess).insertAfter(_this);
    	    return false;
    	}
    	else{
    	    $(_this).removeClass('error_border');
    	    $(_this).next().fadeOut();
        }
    }
    
    if($('#embed_url').length > 0)
    {
        let _this = '#embed_url';
        
        if(!isValidURL($(_this).val()))
        {
            let mess = 'Url không hợp lệ';
    	    $(_this).addClass('error_border');
    	    $('.error_msg').text(mess).insertAfter(_this);
    	    return false;
    	}
    	else{
    	    $(_this).removeClass('error_border');
    	    $(_this).next().fadeOut();
        }
    }
    
    if(type_template == 'product')
    {
        let data = {
    		name: $('#name').val().trim(),
    		image_url: $('#image_url').val().trim(),
    		brand: $('#brand').val().trim(),
    		description: $('#description').val(),
    		sku: $('#sku').val(),
    		gtin8: $('#gtin8').val(),
    		gtin13: $('#gtin13').val(),
    		gtin14: $('#gtin14').val(),
    		mpn: $('#mpn').val(),
    		rating_value: parseInt($('#rating_value').val().trim()),
    		rating_number: parseInt($('#rating_number').val().trim()),
    		allowed_highest: parseInt($('#allowed_highest').val().trim()),
    		allowed_lowest: parseInt($('#allowed_lowest').val().trim()),
    		offer_type: $('#offer_type').val(),
    		
    		date_published: $('#date_published').val().trim(),
    		url:  $('#url').val().trim(),
    		currency_code: $('#currency_code').val().trim(),
    		price:  $('#price').val().trim(),
    		condition: $('#condition').val().trim(),
    		availability: $('#availability').val().trim(),
    		
    		low_price: $('#low_price').val().trim(),
    		high_price: $('#high_price').val().trim(),
    		offer_count: $('#offer_count').val().trim(),
    	};
    	
    	if(data.brand == '')
        {
            $('#brand').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#brand').removeClass('error_border');
        }
    	
    	if(data.sku == '')
        {
            $('#sku').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#sku').removeClass('error_border');
    	    $('#sku').next().fadeOut();
        }
    	
    	if(data.gtin8 == '')
        {
            $('#gtin8').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#gtin8').removeClass('error_border');
    	    $('#gtin8').next().fadeOut();
        }
    	
    	if(data.gtin13 == '')
        {
            $('#gtin13').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#gtin13').removeClass('error_border');
    	    $('#gtin13').next().fadeOut();
        }
    	
    	if(data.gtin14 == '')
        {
            $('#gtin14').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#gtin14').removeClass('error_border');
    	    $('#gtin14').next().fadeOut();
        }
    	
    	if(data.rating_value == '' || data.rating_value <= 0 || data.rating_value > 5)
        {
            if(data.rating_value == 0)
            {
                $('#rating_value').val(1);
            }
            
            if(data.rating_value < data.allowed_highest)
            {
        	    $('#allowed_highest').val(data.rating_value);
        	}
            
            $('#rating_value').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#rating_value').removeClass('error_border');
        }
    	
    	if(data.rating_number == '' || data.rating_number <= 0 || data.rating_number > 5)
        {
            if(data.rating_number == 0)
            {
                $('#rating_number').val(1);
            }
    	}
    	else{
    	    $('#rating_number').removeClass('error_border');
    	    $('#rating_number').next().fadeOut();
        }
    	
    	$('#allowed_highest').val(data.rating_value);
    	
    	if(isNaN(data.allowed_lowest) || data.allowed_lowest > data.rating_value)
        {
            if(isNaN(data.allowed_lowest))
            {
                $('#allowed_lowest').val(0);
            }
            
            if(data.allowed_lowest > data.rating_value)
            {
                $('#allowed_lowest').val(data.rating_value);
        	}
    	}
    	
    	if(data.offer_type != '')
        {
            
            if(data.offer_type == 'Offer')
            {
                if($('.box-offer #url').val() == ''){
    	            $('.box-offer #url').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-offer #url').removeClass('error_border');
                }
                
                if($('.box-offer #currency_code').val() == ''){
    	            $('.box-offer #currency_code').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-offer #currency_code').removeClass('error_border');
                }
                
                if(data.currency_code == ''){
    	            $('#price').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('#price').removeClass('error_border');
                }
                
                if(data.price == ''){
    	            $('#price').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('#price').removeClass('error_border');
                }
                
                if(data.date_published == ''){
    	            $('#date_published').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('#date_published').removeClass('error_border');
                }
            }
            else{
                
                if($('.box-aggregate_offer #url').val() == ''){
    	            $('.box-aggregate_offer #url').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-aggregate_offer #url').removeClass('error_border');
                }
                
                if($('.box-aggregate_offer #currency_code').val() == ''){
    	            $('.box-aggregate_offer #currency_code').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-aggregate_offer #currency_code').removeClass('error_border');
                }
                
                if($('.box-aggregate_offer #low_price').val() == ''){
    	            $('.box-aggregate_offer #low_price').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-aggregate_offer #low_price').removeClass('error_border');
                }
                
                if($('.box-aggregate_offer #high_price').val() == ''){
    	            $('.box-aggregate_offer #high_price').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-aggregate_offer #high_price').removeClass('error_border');
                }
                
                if($('.box-aggregate_offer #offer_count').val() == ''){
    	            $('.box-aggregate_offer #offer_count').addClass('error_border');
            	    return false;
                }
            	else{
            	    $('.box-aggregate_offer #offer_count').removeClass('error_border');
                }
                
            }
    	}
        
        if($('.item-review').length > 0)
        {   
            $('.item-review').each(function(){
                let item_view = $(this);
                $(this).find('input').each(function(key, value)
                {
                    let field = $(this).attr('name');
                    let item_value = value.value ;
                    
                    if(field == 'rating')
                    {
                        let rating = item_view.find('#rating');
                        if(item_value == '' || item_value <= 0 || item_value > 5)
                        {
                            if(item_value == 0)
                            {
                                rating.val(1);
                            }
                            rating.addClass('error_border');
            	            return false;
                        }else{
                    	    rating.removeClass('error_border');
                    	    rating.next().fadeOut();
                        }
                    }
                });
            });
        }
    }
}

$('body').on('click change keyup', 'input', function(){
    checkVal();
});

$('.button-submit').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let url;
    let type_data = 'article';
    let show_at_page = null;
    
    if($('#name_call').val() == '')
    {
        let mess = 'Vui lòng nhập giá trị';
	    $('.error_msg').text(mess).insertAfter('#name_call');
	    $('.error_msg').prev().attr('class', 'form-control error_border');
	    return false;
	}
	else{
	    $('#name_call').removeClass('error_border');
	    $('#name_call').next().fadeOut();
    }
    
    let data = {};

    $this.addClass('kt-spinner');
    if (type === "edit") {
        url = urlEdit;
    } else {
        url = urlCreate;
    }
    
    let id_item = $('#id_item').val();
    
    if($('.template-schema').hasClass('template-article'))
    {
        data = {
    		url: $('#url').val(),
    		headline: $('#headline').val(),
    		description: $('#description').val(),
    		image_url: $('#image_url').val(),
    		image_width: $('#image_width').val(),
    		image_height: $('#image_height').val(),
    		author_name: $('#author_name').val(),
    		publisher_name: $('#publisher_name').val(),
    		publisher_logo_url: $('#publisher_logo_url').val(),
    		publisher_logo_width: $('#publisher_logo_width').val(),
    		publisher_logo_height: $('#publisher_logo_height').val(),
    		date_published: $('#date_published').val(),	// date_picker
    		date_modified: $('#date_modified').val(),	// date_picker
    		article_type: $('#article_type').val(),
    		author_type: $('#author').val()
    	};
    }
    else{
        if($('.template-schema').hasClass('template-localbusiness'))
        {
            type_data = 'localbusiness';
            
            data = {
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
				open_24_7: open_24_7,
				social_profiles: $('#social_profiles').val(),
				opening_hours: $('#opening_hours').val()
        	};
        }
        else{
            if($('.template-schema').hasClass('template-product'))
            {
                type_data = 'product';
                
                data = {
            		name: $('#name').val().trim(),
            		image_url: $('#image_url').val().trim(),
            		brand: $('#brand').val().trim(),
            		description: $('#description').val(),
            		sku: $('#sku').val(),
            		gtin8: $('#gtin8').val(),
            		gtin13: $('#gtin13').val(),
            		gtin14: $('#gtin14').val(),
            		mpn: $('#mpn').val(),
            		rating_value: $('#rating_value').val().trim(),
            		rating_number: $('#rating_number').val().trim(),
            		allowed_highest: $('#allowed_highest').val().trim(),
            		allowed_lowest: $('#allowed_lowest').val().trim(),
            		offer_type: $('#offer_type').val(),
            		
            		date_published: $('#date_published').val().trim(),
            		url:  $('#url').val().trim(),
            		currency_code: $('#currency_code').val().trim(),
            		price: $('#price').val().trim(),
            		condition: $('#condition').val().trim(),
            		availability: $('#availability').val().trim(),
            		
            		low_price: $('#low_price').val().trim(),
            		high_price: $('#high_price').val().trim(),
            		offer_count: $('#offer_count').val().trim(),
            		reviews: $('#reviews').val()
            	};
            }
            else{
                if($('.template-schema').hasClass('template-faq'))
                {
                    type_data = 'faq';
                    
                    if($('input[name="show_article"]:checked').val() == 'all_article')
                    {
                        id_item = 0;
                    }
                    else{
                        id_item = $('#id_item').val();
                    }
                
                    data = {
                		faq: $('#faq').val()
                	};
                }else{
                    if($('.template-schema').hasClass('template-breadrum'))
                    {
                        type_data = 'breadrum';
                        
                        show_at_page = $('#show_at_page').val();
                        
                        if(show_at_page != 'contact-page')
                        {
                            let parent;
                            
                            if(show_at_page == 'product-page')
                            {
                                parent = $('.select-product');
                            }
                            
                            if(show_at_page == 'post-page')
                            {
                                parent = $('.select-post');
                            }
                            
                            if(show_at_page == 'gallery-page')
                            {
                                parent = $('.select-video');
                            }
                            
                            if(show_at_page == 'category-page')
                            {
                                parent = $('.select-category');
                            }
                            
                            if(show_at_page == 'landing-page')
                            {
                                parent = $('.select-landing');
                            }
                            
                            id_item = parent.find('#id_item_select').val();
                        }
                        
                        data = {
                    		breadrum: $('#breadrum_data').val()
                    	};
                    }
                    else{
                        if($('.template-schema').hasClass('template-website_sitelinks'))
                        {
                            type_data = 'website_sitelinks';
                    
                            data = {
                        		website_name:  $('#website_name').val().trim(),
                        		url:  $('#url').val().trim(),
                        		url_search:  $('#url_search').val().trim()
                        	};
                        }
                        else{
                            if($('.template-schema').hasClass('template-video'))
                            {
                                type_data = 'video';
                                
                                data = {
                            		name:  $('#name').val().trim(),
                            		content_url:  $('#content_url').val().trim(),
                            		date_published:  $('#date_published').val().trim(),
                            		description:  $('#description').val().trim(),
                            		minutes:  $('#minutes').val().trim(),
                            		second:  $('#second').val().trim(),
                            		embed_url:  $('#embed_url').val().trim(),
                            		publisher_name:  $('#publisher_name').val().trim(),
                            		publisher_logo_url:  $('#publisher_logo_url').val().trim(),
                            		publisher_logo_width:  $('#publisher_logo_width').val().trim(),
                            		publisher_logo_height:  $('#publisher_logo_height').val().trim(),
                            		thumbnail: $('#thumbnail').val()
                            	};
                            }
                        }
                    }
                }
            }
        }
    }

    var text = $('#schema').val();
    
    data = JSON.stringify(data);

    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: {
            name: $('#name_call').val(),
            data: text,
            metadata: data,
            id_item: id_item,
            type: type_data,
            show_at_page: show_at_page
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
                    location.reload();
                }
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlList;
                    }, 1000)
                }
            } else {
                // if(type === 'edit'){
                //     toastr.error('Không có gì thay đổi để cập nhật');
                // }else{

                if (response.message != '') {
                    swal.fire(response.message, "", "error");
                } else {
                    toastr.error('Đã có lỗi xảy ra');
                }
                // }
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

$('.js-change-status').click(function () {
    let $this = $(this)
    let status = $this.data('key');

    if (status == 1) {
        txtStatus = 'Tắt kích hoạt';
    } else {
        txtStatus = 'Kích hoạt';
    }

    swal.fire("Mật khẩu không được nhập quá 255 ký tự", "", "error");

    swal.fire({
        title: 'Bạn muốn chuyển sang trạng thái ' + txtStatus,
        text: "",
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xác nhận',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function (result) {
            if (result.value) {

                let url = $this.data('url');
                let id = $this.data('id');

                $.ajax({
                    url: url,
                    dataType: 'json',
                    method: 'POST',
                    data: {id: id},
                    success: function (response) {
                        if (response.success) {
                            if (response.status == 1) {
                                txt = 'Hoạt động';
                                $this.removeClass('text-danger');
                            } else {
                                txt = 'Không hoạt động';
                                $this.addClass('text-danger');
                            }

                            $this.text(txt);
                        } else {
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
                })
            } else if (result.dismiss === 'cancel') {

            }
        }
    );
});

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
            let url = $this.data('url');
            let id = $this.data('id');
            let is_role = $this.parents('tr').find('.is-name').text();
            $.ajax({
                url: url,
                data: {id: id, role_current: is_role},
                dataType: 'json',
                method: 'Post',
                success: function (response) {
                    if (response.success) {
                        window.location.reload();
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
