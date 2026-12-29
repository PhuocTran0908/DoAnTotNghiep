@push('myscript')
@endpush
@push('mystyle')

    <link href="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.js')}}" type="text/javascript"></script>
    
    <link href="{{asset('assets/cms/codemirror/codemirror.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{ asset('assets/cms/codemirror/codemirror.js') }}"></script>
    
    <style>
        .CodeMirror.cm-s-default {
            height: 700px;
        }
        .cm-s-default .cm-string {
            color: #a11;
        }
        
        #dayOfWeek {
            margin-right: 5px;
        }
        
        .item-open label {
            display: flex;
            align-items: center;
        }
    </style>
@endpush

@php
    
    //ARTICLE

    $article_type = 'Article Type';
    $post = 'Articles List';
    $product = 'Products List';
    
    $url = 'Url';
    $headline = 'Article Headline';
    $description = 'Description';
    
    $image_url = 'Image URL';
    $image_width = 'Image Width';
    $image_height = 'Image Height';
    
    $author = 'Author Type';
    $author_name = 'Author Name';
    $pushlish_name = 'Publisher Name';
    $pushlish_logo_url = 'Publisher Logo URL';
    $pushlish_logo_width = 'Publisher Logo Width';
    $pushlish_logo_height = 'Publisher Logo Height';
    
    $date_pushlish = 'Date Published';
    $date_modified = 'Date Modified';
    
    $val_article_type = $val_url = $val_headline = $val_description = $val_image_url = $val_image_width = $val_image_height = null;
    $val_author_type = null;
    $val_author_name = $val_publisher_name = auth()->user()->name;
    $val_publisher_logo_url = $val_publisher_logo_width = $val_publisher_logo_height = null;
    $val_date_published = $val_date_modified = $val_publisher_logo_width = null;
    
    if(isset($schema_article) && !empty($schema_article))
    {
        $metadata = json_decode($schema_article->metadata, false);
        
        $val_article_type = $metadata->article_type ?? '';
        $val_url = $metadata->url ?? '';
        $val_headline = $metadata->headline ?? '';
        $val_description = $metadata->description ?? '';
        $val_image_url = $metadata->image_url ?? '';
        $val_image_width = $metadata->image_width ?? '';
        $val_image_height = $metadata->image_height ?? '';
        $val_author_type = $metadata->author_type ?? '';
        $val_author_name = $metadata->author_name ?? '';
        $val_publisher_name = $metadata->publisher_name ?? '';
        $val_publisher_logo_url = $metadata->publisher_logo_url ?? '';
        $val_publisher_logo_width = $metadata->publisher_logo_width ?? '';
        $val_publisher_logo_height = $metadata->publisher_logo_height ?? '';
        $val_date_published = $metadata->date_published ?? '';
        $val_date_modified = $metadata->date_modified ?? '';
    }
    
    //FAQ
    
    $question = 'question';
    $answer = 'answer';
    
    $val_faq = null;
    $arr_faq = null;
    $data_faq = null;
    
    if(isset($schema_faq) && !empty($schema_faq))
    {
        $data_faq = $schema_faq->data ?? null;
        $val_faq = $schema_faq->metadata ?? null;
        $arr_faq = json_decode($schema_faq->metadata, false);
    }
    
@endphp
<div class="error_msg"></div>
<!--Temp SCHEMA ARTICLE-->
<template id="temp-schema-article">
    <div class="form-group ">
        <label>{{$article_type}}</label>
        <div class="input-group">
            <select class="form-control" id="article_type" name="article_type">
                <option value="Article" @if(empty($val_article_type) || $val_article_type == 'Article') selected @endif>Article</option>
				<option value="NewsArticle" @if(!empty($val_article_type) && $val_article_type == 'NewsArticle') selected @endif>News Article</option>
				<option value="BlogPosting" @if(!empty($val_article_type) && $val_article_type == 'BlogPosting') selected @endif>Blog Posting</option>
			</select>
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="category_title">{{$url}}</label>
        <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="{{$url}}" value="{{$val_url}}">
    </div>
    <div class="form-group" style="display: none">
        <label for="category_title">{{$headline}}</label>
        <input type="text" id="headline" name="headline" class="form-control" maxlength="255" placeholder="{{$headline}}" value="{{$val_headline}}">
    </div>
    <div class="form-group" style="display: none">
        <label>{{$description}}</label>
        <div class="input-group">
            <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$image_url}}</label>
        <div class="input-group">
            <input type="text" id="image_url" name="image_url" class="form-control" maxlength="255" placeholder="{{$image_url}}" value="{{$val_image_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$image_width}}</label>
        <div class="input-group">
            <input type="text" id="image_width" name="image_width" class="form-control" maxlength="255" placeholder="{{$image_width}}" value="{{$val_image_width}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$image_height}}</label>
        <div class="input-group">
            <input type="text" id="image_height" name="image_height" class="form-control" maxlength="255" placeholder="{{$image_height}}" value="{{$val_image_height}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$author}}</label>
        <div class="input-group">
            <select class="form-control" id="author" name="author">
                <option value="Person">Person</option>
				<option value="Organization" @if(!empty($val_author_type) && $val_author_type == 'Organization') selected @endif>Organization</option>
			</select>
        </div>
    </div>
    <div class="form-group ">
        <label>{{$author_name}}</label>
        <div class="input-group">
            <input type="text" id="author_name" name="author_name" class="form-control" maxlength="255" placeholder="{{$author_name}}" value="{{$val_author_name}}">
        </div>
    </div>
    
    <div class="form-group ">
        <label>{{$pushlish_name}}</label>
        <div class="input-group">
            <input type="text" id="publisher_name" name="publisher_name" class="form-control" maxlength="255" placeholder="{{$pushlish_name}}" value="{{$val_publisher_name}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_url}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_url" name="publisher_logo_url" class="form-control" maxlength="255" placeholder="{{$pushlish_logo_url}}" value="{{$val_publisher_logo_url}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_width}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_width" name="publisher_logo_width" class="form-control" maxlength="255" placeholder="<=600px" value="{{$val_publisher_logo_width}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$pushlish_logo_height}}</label>
        <div class="input-group">
            <input type="text" id="publisher_logo_height" name="publisher_logo_height" class="form-control" maxlength="255" placeholder="<=60px" value="{{$val_publisher_logo_height}}">
        </div>
    </div>
    
    <div class="form-group ">
        <label>{{$date_pushlish}}</label>
        <div class="input-group">
            <input type="text" id="date_published" name="date_published" class="form-control datepicker" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_published}}">
        </div>
    </div>
    <div class="form-group ">
        <label>{{$date_modified}}</label>
        <div class="input-group">
            <input type="datetime-picker" id="date_modified" name="date_modified" class="form-control datepicker" data-date-format="d-m-Y" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_modified}}">
        </div>
    </div>
</template>

<!--Temp SCHEMA FAQ-->
<template id="temp-schema-faq">
    <div class="row box-add-faq">
        <input class="form-control" type="hidden" name="faq" id="faq" class="" placeholder="" value="{{$val_faq}}">
        <div class="col-md-12">
            <div class="form-group ">
                <div class="btn-schema js-add-faq" data-hintname="smg-copy" >+ Add Question</div>
            </div>
        </div>
        @if(!empty($arr_faq))
            @foreach($arr_faq as $key => $item)
            <div class="col-md-12 js-root item-faq mt-3">
                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                        <h4>#{{$key + 1}}</h4>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group m-0 mt-2">
                            <input class="form-control" type="text" name="question" id="question" class="" placeholder="" value="{{$item->name}}">
                        </div>
                    </div>
                    <div class="col-md-11">
                        <div class="form-group m-0 mt-2">
                            <input class="form-control" type="text" name="answer" id="answer" class="" placeholder="" value="{{$item->acceptedAnswer->text}}">
                        </div>
                    </div>
                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</template>

<template id="temp-add-faq-js">
    <div class="col-md-12 js-root item-faq mt-3">
        <div class="row">
            <div class="col-md-12">
                <hr/>
                <h4>#_KEY_</h4>
            </div>
            <div class="col-md-12 mb-2">
                <label>{{$question}} _KEY_</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="question" id="question" class="" placeholder="" value="">
                </div>
            </div>
            <div class="col-md-11">
                <label>{{$answer}} _KEY_</label>
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="answer" id="answer" class="" placeholder="" value="">
                </div>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
        </div>
    </div>
</template>
