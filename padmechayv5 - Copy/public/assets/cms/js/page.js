function to_schema_script(schema) {
	var schema_json = JSON.stringify(schema, null, 2);
	var schema_script = ['<script type="application/ld+json">', schema_json, '<\/script>'].join('\n');

	return schema_script;
}

$('#page_module').select2({
    placeholder: "Chọn.."
});
$('#category_id').select2({
    placeholder: "Chọn.."
})
$('.dd').nestable({
    maxDepth: 1
});
$('#page_name').keyup(function () {
    let title = $(this).val();
    $('#page_slug').val(ChangeToSlug(title));
    $('#meta_title').val(title)
})

$('#subtype_module').change(function (e) {
    let module_list = $(this).val();
    module_list = JSON.parse(module_list);
    let module = '';
    $(module_list).each(function(key, item){
        module += `<option value="`+ item.module_id + `">`+ item.module_name + `</option>`;
    })
    $('#page_module').html(module);
})

$('.button-submit').click(function (e) {
    if($('.is-page').length > 0)
    {
        let page_name = $('#page_name').val();
        let page_slug = $('#page_slug').val();
        let item_module = $('.dd3-item').length;
        
        if(page_name == '' || page_slug == '')
        {
            swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
            return false;
        }
        
        if(item_module == 0)
        {
            swal.fire("Bạn phải chọn ít nhất 1 module", "", "error");
            return false;
        }

        //Schema Breadrum
        
        let url_page = base_url + '/' + page_slug;
        
    	var schema_breadrum = {
    		"@context": "https://schema.org/",
    		"@type": "BreadcrumbList",
    		"itemListElement": [
    		    {
    		        '@type' : 'ListItem',
                    'position' : 1,
                    'name' : page_name,
                    'item' : url_page
    		    }
    	    ]
    	};
    	
    	var schema_script = to_schema_script(schema_breadrum);
    	
    	let datametaSchema_breadrum = {
            'name' : page_name,
            'item' : url_page
        };
        
        datametaSchema_breadrum = JSON.stringify(datametaSchema_breadrum);
    	
    	let dataSchema_breadrum = {
            data: schema_script,
            metadata: datametaSchema_breadrum
        }
        
        $('#dataSchema_breadrum').val(JSON.stringify(dataSchema_breadrum));
        
        $(this).attr('type', 'submit');
        
        //End Breadrum
    }
});

function updateRawData() {
    let data = $('.dd').nestable('serialize');
    if (isDisableButton) {
        if (data.length == 0) {
            $('.button-submit').attr("disabled", true);
        } else {
            $('.button-submit').attr("disabled", false);
        }
    }
    let result = [];
    let blades = [];
    data.forEach(item => {
        result.push(item.id)
        blades.push(item.blade)
    });
    $('#page_modules').val(result.toString());
    $('#page_module_blade').val(blades.toString());
}

function getModule(id){
    $.ajax({
        url: urlGetModule,
        type: 'post',
        dataType: 'json',
        data: {
            id: id
        }, error: function () {
            toastr.error('Đã có lỗi xảy ra');
        }, success: function (response) {
            if (response.success) {
                let module = response.data;

                let jsonBlade;

                let html = `
                   <li class="dd-item dd3-item" data-id='` + module.module_id + `' data-blade='` + module.module_blade + `''>
                        <div class="dd-handle dd3-handle">Drag</div>
                        <div class="dd3-content">${module.module_name}</div>
                        <div class="duplicate-dd position-absolute" data-id="${module.module_id}"><i class="far fa-copy"></i></div>
                        <div class="close-dd position-absolute" data-id="${module.module_id}"><i class="fas fa-times"></i></div>
                    </li>
                `;
                $('.dd-list').first().append(html);
                updateRawData();
            }
        }
    })
}

$('#page_module').on('select2:select', function (e) {
    var data = e.params.data;
    getModule(data.id);
});

$('#page_module').on('select2:unselect', function (e) {
    var data = e.params.data;
    $(`.dd-item*[data-id="${data.id}"]`).remove()
    updateRawData();
});
$('.dd').on('change', function (e) {
    e.preventDefault()
    updateRawData()
});
$(document).on('click','.close-dd',function (){
    let $this = $(this);
    let id = $this.data('id');
    $(`.dd-item*[data-id="${id}"]`).remove()
    let selectValue = $('#page_module').val();
    let key = selectValue.indexOf(id.toString())
    delete selectValue[key];
    $('#page_module').val(selectValue);
    $('#page_module').trigger('change.select2');
    updateRawData();
})
$(document).on('click','.duplicate-dd',function (){
    let $this = $(this);
    $($this.parent()).clone().appendTo( ".dd-list" );
    updateRawData()
});

$(document).on('click','.button-add-col',function (){
    let $this = $(this);
    let countmodule = $('.number-module').val();

    if(countmodule > 3)
    {
        swal.fire("Bạn chỉ được hiển thị tối đa 3 Module trên cùng một hàng", "", "error");
        return false;
    }

    let listModule = $('#page_module').html();
    let html = '<div class="row row-item mb-3">';

    for(var i = 0; i < countmodule; i++)
    {
        html += '<div class="col-md-3">';
            html += '<select class="form-control kt-select2 module_group" name="group_module_id">';
                html += listModule;
            html += '</select>';
        html += '</div>';
    }

    if(html != '')
    {
        html += '<div class="col-md-3">';
            html += '<button type="button" class="btn btn-primary button-conform kt-spinner--v2 kt-spinner--sm kt-spinner--brand">Áp dụng</button>';
        html += '</div>';
    }
    html += '</div>';
    $('.add-col').append(html);
});

$('#page_module').on('select2:select', function (e) {
    var data = e.params.data;
});

$(document).on('click','.button-conform', function (){

    var value_module = $(this).parents('.row-item').find('.module_group').val();
    let arrId = [];

    $(this).parents('.row-item').find('.module_group').each(function(){
        arrId.push($(this).val());
    });

    if(arrId.length > 0)
    {
        let listId = JSON.stringify(arrId);
        getModule(listId);
    }

    $(this).parents('.row-item').remove();
});