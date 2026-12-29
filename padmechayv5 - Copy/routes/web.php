<?php

Route::get('/welcomecms', function () {
    return view('welcome');
});
Route::get('/sitemap.xml', 'Cms\SitemapController@index')->name('sitemap');
Route::get('/migrate', function () {
    Artisan::call('migrate');

    // Artisan::call('route:clear');
    //Artisan::call('config:clear');
    //Artisan::call('vendor:publish --tag=lfm_public');
    //Artisan::call('storage:link');
    return 'Migrations have been run successfully!';
});
// Route FE

Route::group(['namespace' => 'Frontend'], function () {
    Route::get('/', 'HomeController@index')->name('homepage');
    Route::post('/update-language', 'HomeController@updateLanguage')->name('update.language');
    Route::get('{slug}-pr{id}', 'ProductController@viewDetail')->where(['slug' => '.+', 'id' => '[0-9]+'])->name('ui.product');
    Route::post('/', 'ProductController@rotate360')->name('product.rotate');
    Route::post('child-product', 'ProductController@getChildProduct')->name('getChildProduct');
    Route::get('{slug}-ca{id}.html', 'NewsController@showCategory')->where(['slug' => '.+', 'id' => '[0-9]+'])->name('ui.category');
    Route::get('{slug}-p{id}', 'NewsController@getNewsDetail')->where(['slug' => '.+', 'id' => '[0-9]+'])->name('ui.post');
    Route::get('{slug}-gl{id}', 'GalleryController@getGalleryDetail')->where(['slug' => '.+', 'id' => '[0-9]+'])->name('ui.gallery');
    Route::get('{slug}-ld{id}', 'LandingPageController@index')->where(['slug' => '.+', 'id' => '[0-9]+'])->name('ui.page');
    Route::get('/lien-he', 'ContractController@showContact')->name('contact');
    Route::post('/lien-he', 'ContractController@storeContact')->name('send.contact');
    Route::post('/popup-lien-he', 'ContractController@ajaxstoreContact')->name('send.popupcontact');
    Route::get('/tim-kiem', 'SearchController@search')->name('search');
    // Cart
    Route::post('/addToCart', 'CartController@addToCart')->name('cart.add');
    Route::post('/updateCart', 'CartController@updateCart')->name('cart.update');
    Route::post('/removeCart', 'CartController@remove')->name('cart.remove');
    Route::post('/removeItemCart', 'CartController@removeItem')->name('cart.removeItem');
    Route::get('/gio-hang', 'CartController@showCart')->name('cart');
    Route::get('/thanh-toan', 'CartController@showCheckOut')->name('checkout');
    Route::post('/thanh-toan', 'CartController@postCheckOut')->name('post.checkout');
    Route::post('/thanh-toan-test', 'CartController@postCheckOutTest')->name('post.checkoutTest');
    Route::post('/order-success', 'CartController@success')->name('success');
    Route::get('/cartBlock', 'CartController@genderHtml')->name('cart.component');
    Route::post('/addPriceToCart', 'CartController@addPriceToCart')->name('cart.addPrice');
    Route::post('/removePriceItemCart', 'CartController@removePriceItem')->name('cart.removePriceItem');

    Route::post('/updateCartDomain', 'CartController@updateCartDomain')->name('cart.update.domain');
    Route::post('/addDomainToCart', 'CartController@addToCartDomain')->name('cart.addDomain');
    Route::post('/removeDomainItemCart', 'CartController@removeDomainItem')->name('cart.removeDomainItem');

    //Auth::routes();
    Route::get('/messSample', 'ChatController@detailMessSample');
    Route::get('/chat', 'ChatController@index')->name('chat');
    Route::post('/start', 'ChatController@start')->name('chat.start');
    Route::post('/sendMessage', 'ChatController@sendMessage')->name('chat.sendMessage');
    Route::get('/message', 'ChatController@getMessage')->name('chat.detail');
    Route::post('/messagebot', 'ChatController@getMessageBot')->name('chat.bot.detail');
    Route::post('/updateStatus', 'ChatController@statusMess')->name('chat.updateStatus');
    Route::post('/statusAudio', 'ChatController@statusAudio');
    Route::post('/exit', 'ChatController@exit')->name('chat.exitChat');

    //Pavn
    Route::post('/checkWhois', 'PavnController@check_Whois')->name('domain.checkWhois');
    Route::get('/register_domain_vietnam', 'PavnController@register_vn')->name('domain.register_vietnam');
    Route::get('/domain-list', 'PavnController@domainList')->name('domain.domainList');
    Route::post('/domain-list', 'PavnController@domainList')->name('post.domain.domainList');
});
// Route BE
Route::group(['prefix' => 'cms'], function () {
    Auth::routes();
    Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['auth']], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });
});

Route::group(['namespace' => 'Auth'], function () {
    Route::post('/check-login', 'LoginController@checkLogin')->name('check.Login');
    Route::post('/forgot-password', 'ForgotPasswordController@forgot')->name('forgot');
});
//CTA
Route::group(['namespace' => 'Cta'], function () {
    Route::post('click', 'HomeController@click')->name('cta.click');
});
Route::group(['prefix' => 'cms', 'middleware' => ["auth"]], function () {
    //CTA
    Route::group(['prefix' => 'cta', 'namespace' => 'Cta'], function () {
        Route::get('/', 'CtaController@index')->name('cta.list');
        Route::get('add', 'CtaController@show')->name('cta.add');
        Route::post('add', 'CtaController@store')->name('post.cta.add');
        Route::get('detail/{id}', 'CtaController@show')->name('cta.detail');
        Route::post('detail/{id}', 'CtaController@store')->name('post.cta.detail');
        Route::post('/showLap', 'CtaController@showLap')->name('post.cta.showLap');
        Route::post('/showMb', 'CtaController@showMb')->name('post.cta.showMb');
        Route::post('/sort', 'CtaController@sort')->name('post.cta.sort');
        Route::post('delete', 'CtaController@delete')->name('post.cta.delete');
        Route::post('language', 'CtaController@updateLanguage')->name('post.cta.updateLang');

        Route::get('detail-click', 'CtaController@show_click')->name('cta.clickSocial');
        Route::get('conversions/{id}', 'CtaController@conversions')->name('cta.conversions');
        Route::post('conversions/{id}', 'CtaController@postConversions')->name('post.cta.conversions');
    });
});

Route::group(['prefix' => 'cms', 'middleware' => ["auth"], 'namespace' => 'Cms'], function () {

    Route::get('/', 'HomeController@index')->name('cms');
    Route::get('/about', 'HomeController@aboutCms')->name('about');
    Route::post('/schema', 'PostController@renderSchema')->name('schema');
    Route::get('/log', 'LogController@index')->name('log');

    /*Route::post('/statusOnline','ChatsController@statusOnline')->name('chats.statusOnline');
    Route::post('/statusChat','ChatsController@statusChat')->name('chats.statusChat');

    Route::group(['prefix' => 'chats'],function (){
        Route::get('/setting','ChatsController@setting')->name('chats.setting');

        Route::get('/form','ChatsController@form')->name('chats.form');
        Route::post('/form','ChatsController@postForm')->name('post.chats.form');

        Route::get('/','ChatsController@index')->name('chats.list');
        Route::get('/customers','ChatsController@customers')->name('chats.customers');

        Route::get('/push/list-messnew','ChatsController@push_messnew')->name('chats.push.messnew');
        Route::get('/push/create-messnew','ChatsController@push_postmessnew')->name('chats.push.postMessNew');
        Route::post('/push/create-messnew','ChatsController@push_postmessnew')->name('chats.push.postMessNew');

        Route::get('/condition','ChatsController@index_condition')->name('chats.condition');
        Route::get('/condition/create','ChatsController@create_condition')->name('chats.condition.create');
        Route::post('/condition/create','ChatsController@store_condition')->name('post.chats.condition.create');
        Route::post('/condition/sort','ChatsController@updateSort')->name('post.chats.condition.sort');
        Route::post('/condition/type','ChatsController@updateTypeCondition')->name('post.chats.condition.type');
        Route::post('/condition/delete','ChatsController@destroy_condition')->name('chats.condition.delete');
        Route::get('condition/{id}', 'ChatsController@show_condition')->name('chats.condition.detail');
        Route::post('/condition/{id}','ChatsController@update_condition')->name('post.chats.condition.edit');
        Route::post('/searchGroup','ChatsController@searchGroup')->name('post.chats.searchGroup');
        Route::post('/createOrder','ChatsController@createOrder')->name('ajax.post.order');

        //Route::get('/bot','ChatsController@bot')->name('chats.bot');
        Route::get('/bot','ChatsController@index_bot')->name('chats.bot');
        Route::get('/bot/create','ChatsController@create_bot')->name('chats.bot.create');
        Route::post('/bot/create','ChatsController@store_bot')->name('post.chats.bot.create');
        Route::post('/bot/sort','ChatsController@updateSort')->name('post.chats.bot.sort');
        Route::post('/bot/type','ChatsController@updateTypeBot')->name('post.chats.bot.type');
        Route::post('/bot/delete','ChatsController@destroy_bot')->name('chats.bot.delete');
        Route::get('bot/{id}', 'ChatsController@show_bot')->name('chats.bot.detail');
        Route::post('/bot/{id}','ChatsController@update_bot')->name('post.chats.bot.edit');
        Route::post('/bot-use','ChatsController@useBot')->name('post.chats.bot.use');
        Route::post('/searchProduct','ChatsController@searchProduct')->name('post.chats.searchProduct');
    });

    Route::post('/reply','ChatsController@isReply')->name('chats.reply');
    Route::post('/finish','ChatsController@isFinish')->name('chats.finish');
    Route::post('/block','ChatsController@isBlock')->name('chats.block');
    Route::get('/chat','ChatsController@detail')->name('chats.detail');
    Route::post('/sendMessage', 'ChatsController@sendMessage')->name('chats.sendMessage');
    Route::post('/updateStatusMessage', 'ChatsController@statusMess')->name('chats.updateStatusMess');
    Route::post('/share-chat','ChatsController@share')->name('chats.detail');

    Route::get('/listGroupSample', 'ChatsController@groupSample')->name('chats.saveTinMau');
    Route::post('/saveGroupSample', 'ChatsController@saveGroupSample')->name('chats.saveTinMau');
    Route::get('/groupSample', 'ChatsController@detailGroupSample')->name('chats.saveTinMau');
    Route::post('/deleteGroup', 'ChatsController@delGroupSample')->name('chats.saveTinMau');

    Route::get('/listSample', 'ChatsController@listMessSample')->name('chats.saveTinMau');
    Route::post('/saveSample', 'ChatsController@saveMessSample')->name('chats.saveTinMau');
    Route::get('/messSample', 'ChatsController@detailMessSample')->name('chats.saveTinMau');
    Route::post('/checkboxGroup', 'ChatsController@checkboxGroup')->name('chats.saveTinMau');
    Route::post('/deleteMess', 'ChatsController@delMessSample')->name('chats.saveTinMau');

    Route::post('/addGreeting', 'ChatsController@addGreeting')->name('chats.saveTinMau');*/

    Route::group(['prefix' => 'domain', 'middleware' => ['role_or_permission:super-admin']], function () {
        Route::get('/', 'DomainController@index')->name('domain.list');

        Route::get('/create', 'DomainController@create')->name('domain.create');
        Route::post('/create', 'DomainController@store')->name('post.domain.create');

        Route::get('/edit/{id}', 'DomainController@show')->name('domain.detail');
        Route::post('/edit/{id}', 'DomainController@update')->name('post.domain.edit');

        Route::get('/delete/{id}', 'DomainController@destroy')->name('domain.delete');
        Route::post('/status', 'DomainController@status')->name('status.domain.edit');
    });

    Route::get('/logout', function () {
        Auth::logout();
        return redirect('cms');
    })->name('logout_admin');

    Route::group(['prefix' => 'contact', 'middleware' => ['role_or_permission:super-admin|contact']], function () {
        Route::get('/', 'ContactController@index')->name('contact.list');
        Route::get('detail/{id}', 'ContactController@show')->name('contact.detail');
        Route::post('/edit/{id}', 'ContactController@update')->name('post.contact.edit');
    });
    Route::group(['prefix' => 'system', 'middleware' => ['role_or_permission:super-admin']], function () {
        Route::get('/', 'SystemController@getInfoSystem');
        Route::get('/update', 'SystemController@updateVersion');
        Route::get('/getUser', 'SystemController@getInfoUser');
        Route::get('/storage', 'SystemController@resetStorage');
    });

    Route::group(['prefix' => 'account'], function () {
        Route::get('infor', 'AccountController@infor')->name('account.infor');
        Route::post('infor', 'AccountController@update')->name('post.account.edit');
        Route::get('/reset-password', 'AccountController@resetPassword')->name('account.reset');
        Route::post('/reset-password', 'AccountController@resetPassword')->name('post.account.resetPass');
    });

    Route::group(['prefix' => 'payment', 'middleware' => ['role_or_permission:super-admin|config website']], function () {
        Route::get('/', 'PaymentController@index')->name('payment.list');

        Route::get('/create', 'PaymentController@create')->name('payment.create');
        Route::post('/create', 'PaymentController@store')->name('post.payment.create');

        Route::get('/edit/{id}', 'PaymentController@edit')->name('payment.edit');
        Route::post('/edit/{id}', 'PaymentController@update')->name('post.payment.edit');

        Route::get('/delete/{id}', 'PaymentController@destroy')->name('payment.delete');
    });

    Route::group(['prefix' => 'admin', 'middleware' => ["admin", 'role_or_permission:super-admin|view user']], function () {
        Route::get('/', 'AdminController@index')->name('admin.list');
        Route::get('/create', 'AdminController@create')->name('admin.create');
        Route::post('/create', 'AdminController@store')->name('post.admin.create');
        Route::get('detail/{id}', 'AdminController@show')->name('admin.detail');
        Route::post('/edit/{id}', 'AdminController@update')->name('post.admin.edit');
        Route::post('/delete/{id}', 'AdminController@destroy')->name('admin.delete');
        Route::post('/status-admin/{id}', 'AdminController@updateStatus')->name('status.admin.edit');

        Route::get('/list-role', 'AdminController@listRole')->name('admin.listRole'); //ds role
        Route::get('/create-role', 'AdminController@createRole')->name('admin.createRole'); //view add role
        Route::post('/create-role', 'AdminController@storeRole')->name('post.admin.createRole'); //add role
        Route::get('/detail-role/{id}', 'AdminController@showRole')->name('detail.admin.role'); //role detail
        Route::post('/update-role/{id}', 'AdminController@updateRole')->name('post.admin.updateRole'); //update role
        Route::post('/delete-role', 'AdminController@destroyRole')->name('delete.admin.role'); //update role
        Route::post('/status-role/{id}', 'AdminController@statusRole')->name('status.admin.role');

        Route::post('/post-role/{id}', 'AdminController@setRole')->name('post.admin.role'); //set role to user
        Route::get('permission', 'AdminController@permission')->name('admin.permission');
        Route::post('/create-per', 'AdminController@post_permission')->name('post.admin.permission');
        Route::post('/delete-per', 'AdminController@destroy_permission')->name('remove.admin.permission');

        Route::get('/list-department', 'AdminController@listDepartment')->name('admin.listDepartment'); //ds Department
        Route::get('/create-department', 'AdminController@createDepartment')->name('admin.createDepartment'); //view add Department
        Route::post('/create-department', 'AdminController@storeDepartment')->name('post.admin.createDepartment'); //add Department
        Route::get('/detail-department/{id}', 'AdminController@showDepartment')->name('detail.admin.Department'); //Department detail
        Route::post('/update-department/{id}', 'AdminController@updateDepartment')->name('post.admin.updateDepartment'); //update Department
        Route::post('/delete-department', 'AdminController@destroyDepartment')->name('delete.admin.Department'); //delete Department
        Route::post('/status-department/{id}', 'AdminController@statusDepartment')->name('status.admin.Department');
    });
    Route::group(['prefix' => 'order', 'middleware' => ['role_or_permission:super-admin|order']], function () {
        Route::get('/', 'OrderController@index')->name('order.list');
        Route::post('/edit/{id}', 'OrderController@update')->name('post.order.edit');
        Route::get('/detail/{id}', 'OrderController@show')->name('order.detail');
    });
    Route::group(['prefix' => 'config', 'middleware' => ['role_or_permission:super-admin|config website']], function () {
        Route::get('/overview/{type}', 'ConfigController@index')->name('config.overview');
        Route::post('/overview/{type}', 'ConfigController@storeOverview')->name('post.config.overview');
        // Route::get('/overview','ConfigController@index')->name('config.overview');

        Route::get('/overview-rbsite/{type}', 'ConfigController@indexRobot')->name('config.overviewRobot');
        Route::post('/overview-rbsite/{type}', 'ConfigController@storeRobot')->name('post.config.overviewRobot');

        Route::get('/contact', 'ConfigController@contact')->name('config.contact');
        Route::post('/contact', 'ConfigController@storeContact')->name('post.config.contact');
        Route::post('/update/{type}/{id}', 'ConfigController@update')->name('post.config.update');

        //Schema
        Route::get('/list-schema', 'SchemaController@schema')->name('config.schema'); //ds Schema
        Route::get('/create-schema', 'SchemaController@createSchema')->name('config.schema.create'); //view add Schema
        Route::post('/create-schema', 'SchemaController@storeSchema')->name('post.config.schema.create'); //add Schema
        Route::get('/detail-schema/{id}', 'SchemaController@showSchema')->name('config.schema.detail'); //Schema detail
        Route::post('/update-schema/{id}', 'SchemaController@updateSchema')->name('post.config.schema.update'); //update Schema
        Route::post('/delete-schema/{id}', 'SchemaController@destroySchema')->name('delete.config.schema'); //delete Schema
        Route::post('/status-schema/{id}', 'SchemaController@statusSchema')->name('status.config.schema'); //update status Schema
    });

    Route::group(['prefix' => 'filter'], function () {
        Route::get('filler_price', 'FilterController@filterPrice')->name('filter.filter_price');
        Route::post('filler_price', 'FilterController@post_filterPrice')->name('post.filter.filter_price');
    });

    Route::group(['prefix' => 'page', 'middleware' => ['role_or_permission:super-admin|view landingpage']], function () {
        Route::get('/', 'PageController@index')->name('page.list');
        //        Route::get('/select-layout','PageController@selectLayout')->name('module.select');
        Route::get('/create', 'PageController@create')->name('page.create');
        Route::post('/create', 'PageController@store')->name('post.page.create');

        Route::get('/edit/{id}', 'PageController@edit')->name('page.edit');
        Route::post('/edit/{id}', 'PageController@update')->name('post.page.edit');

        Route::get('/delete/{id}', 'PageController@destroy')->name('page.delete');
    });
    Route::group(['prefix' => 'module', 'middleware' => ['role_or_permission:super-admin|module']], function () {
        Route::get('/', 'ModuleController@index')->name('module.list');
        Route::get('/duplicate/{id}', 'ModuleController@duplicate')->name('module.duplicate');
        Route::get('/select-layout', 'ModuleController@selectLayout')->name('module.select');
        Route::get('/create', 'ModuleController@create')->name('module.create');
        Route::post('/create', 'ModuleController@store')->name('post.module.create');
        Route::get('/edit/{id}', 'ModuleController@edit')->name('module.edit');
        Route::post('/edit/{id}', 'ModuleController@update')->name('post.module.edit');
        Route::get('/delete/{id}', 'ModuleController@destroy')->name('module.delete');
        Route::post('/ajax/info', 'ModuleController@getInfoByIdAjax')->name('ajax.post.module.getOne');
    });

    Route::group(['prefix' => 'language', 'middleware' => ['role_or_permission:super-admin']], function () {
        Route::get('/',  'LanguageController@index')->name('language.list');

        Route::get('/create', 'LanguageController@create')->name('language.create');
        Route::post('/create', 'LanguageController@store')->name('post.language.create');

        Route::get('/edit/{id}', 'LanguageController@show')->name('language.detail');
        Route::post('/edit/{id}', 'LanguageController@update')->name('post.language.edit');

        Route::post('/delete/{id}', 'LanguageController@destroy')->name('language.delete');
        Route::post('/status', 'LanguageController@status')->name('status.language.edit');
    });

    // Cms content url
    Route::group(['prefix' => 'post', 'middleware' => ['role_or_permission:super-admin|view news']], function () {
        Route::get('/', 'PostController@index')->name('post.list');
        Route::post('/ajax/info', 'PostController@getInfoByIdAjax')->name('ajax.post.post.getOne');
        Route::get('/create', 'PostController@create')->name('post.create');
        Route::post('/create', 'PostController@store')->name('post.post.create');

        Route::get('/edit/{id}', 'PostController@edit')->name('post.edit');
        Route::post('/edit/{id}', 'PostController@update')->name('post.post.edit');
        Route::get('/delete/{id}', 'PostController@destroy')->name('post.delete');
    });
    Route::group(['prefix' => 'gallery', 'middleware' => ['role_or_permission:super-admin|view libimage|view libvideo']], function () {
        Route::get('/', 'GalleryController@index')->name('gallery.list');
        Route::get('/select', 'GalleryController@select')->name('gallery.select');
        Route::get('/create', 'GalleryController@create')->name('gallery.create');
        Route::post('/create', 'GalleryController@store')->name('post.gallery.create');

        Route::get('/edit/{id}', 'GalleryController@edit')->name('gallery.edit');
        Route::post('/edit/{id}', 'GalleryController@update')->name('post.gallery.edit');
        Route::get('/delete/{id}', 'GalleryController@destroy')->name('gallery.delete');
    });
    Route::group(['prefix' => 'category', 'middleware' => ['role_or_permission:super-admin|view category']], function () {
        Route::get('/', 'CategoryController@index')->name('category.list');
        Route::post('/ajax/info', 'CategoryController@getInfoByIdAjax')->name('ajax.post.category.getOne');
        Route::get('/create', 'CategoryController@create')->name('category.create');
        Route::post('/create', 'CategoryController@store')->name('post.category.create');

        Route::get('/edit/{id}', 'CategoryController@edit')->name('category.edit');
        Route::post('/edit/{id}', 'CategoryController@update')->name('post.category.edit');

        Route::get('/delete/{id}', 'CategoryController@destroy')->name('category.delete');
        // Type
        Route::get('/types', 'CategoryController@typeCategory')->name('category.type.list');
        Route::post('/createType', 'CategoryController@createType')->name('post.category.type.create');
    });

    Route::group(['prefix' => 'tag'], function () {
        Route::get('/', 'TagController@index')->name('tag.list');
        Route::post('/ajax/info', 'TagController@getInfoByIdAjax')->name('ajax.post.tag.getOne');
        Route::get('/create', 'TagController@create')->name('tag.create');
        Route::post('/create', 'TagController@store')->name('post.tag.create');

        Route::get('/edit/{id}', 'TagController@edit')->name('tag.edit');
        Route::post('/edit/{id}', 'TagController@update')->name('post.tag.edit');

        Route::get('/delete/{id}', 'TagController@destroy')->name('tag.delete');
    });

    Route::group(['prefix' => 'menu', 'middleware' => ['role_or_permission:super-admin|view menu']], function () {
        Route::get('/', 'MenuController@index')->name('menu.list');

        Route::get('/create', 'MenuController@create')->name('menu.create');
        Route::post('/create', 'MenuController@store')->name('post.menu.create');

        Route::get('/edit/{id}', 'MenuController@edit')->name('menu.edit');
        Route::post('/edit/{id}', 'MenuController@update')->name('post.menu.edit');

        Route::get('/delete/{id}', 'MenuController@destroy')->name('menu.delete');
    });
    Route::group(['prefix' => 'footer', 'middleware' => ['role_or_permission:super-admin|footer']], function () {
        Route::get('/', 'FooterController_v2@index')->name('footer.list');

        Route::get('/create', 'FooterController_v2@create')->name('footer.create');
        Route::post('/create', 'FooterController_v2@store')->name('post.footer.create');

        Route::get('/edit/{id}', 'FooterController_v2@edit')->name('footer.edit');
        Route::post('/edit/{id}', 'FooterController_v2@update')->name('post.footer.edit');

        Route::get('/delete/{id}', 'FooterController_v2@destroy')->name('footer.delete');
    });

    Route::group(['prefix' => 'product', 'middleware' => ['role_or_permission:super-admin|view product']], function () {
        Route::get('/', 'ProductController@index')->name('product.list');
        Route::post('/uploadImages', 'ProductController@uploadImages')->name('uploadImages');
        Route::get('/create', 'ProductController@create')->name('product.create');
        Route::post('/create', 'ProductController@store')->name('post.product.create');

        Route::get('/edit/{id}', 'ProductController@edit')->name('product.edit');
        Route::post('/edit/{id}', 'ProductController@update')->name('post.product.edit');
        Route::post('/edit-sort', 'ProductController@updateSort')->name('post.product.editSort');

        Route::get('/delete/{id}', 'ProductController@destroy')->name('product.delete');

        Route::group(['prefix' => 'attribute'], function () {
            Route::post('/create', 'ProductController@createAttribute')->name('post.attribute.create');
            Route::get('/', 'ProductController@listAttribute')->name('attribute.list');
        });
        Route::group(['prefix' => 'child'], function () {
            Route::post('/delete', 'ProductController@destroyChildProduct')->name('post.product-child.delete');
            Route::get('/get', 'ProductController@getChildProduct')->name('product-child');
            Route::post('/edit/{id}', 'ProductController@updateAttribute')->name('attribute.update');
            Route::get('/delete/{id}', 'ProductController@deleteAttribute')->name('attribute.delete');
        });
        Route::group(['prefix' => 'ajax'], function () {
            Route::post('/get', 'ProductController@getProductAjax')->name('ajax.post.product.getOne');
            Route::post('/get', 'ProductController@getProductAjaxByName')->name('ajax.post.product.get');
        });
    });
    Route::group(['prefix' => 'seeding'], function () {
        //seedings
        Route::get('/', 'SeedingController@index')->name('seeding.list');
        Route::get('/select-seeding', 'SeedingController@select')->name('seeding.select');
        Route::get('/create', 'SeedingController@create')->name('seeding.create');
        Route::post('/create', 'SeedingController@store')->name('post.seeding.create');
        Route::get('/edit/{id}', 'SeedingController@edit')->name('seeding.edit');
        Route::post('/edit/{id}', 'SeedingController@update')->name('post.seeding.edit');
        Route::get('/delete/{id}', 'SeedingController@destroy')->name('seeding.delete');

        //seedings facebook comments
        Route::group(['prefix' => 'facebook'], function () {
            Route::get('/', 'SeedingFacebookController@index')->name('seeding-facebook.list');

            Route::get('/create', 'SeedingFacebookController@create')->name('seeding-facebook.create');
            Route::post('/create', 'SeedingFacebookController@store')->name('post.seeding-facebook.create');

            Route::get('/edit/{id}', 'SeedingFacebookController@edit')->name('seeding-facebook.edit');
            Route::post('/edit/{id}', 'SeedingFacebookController@update')->name('post.seeding-facebook.edit');

            Route::get('/delete/{id}', 'SeedingFacebookController@destroy')->name('seeding-facebook.delete');
        });
        Route::get('/fb-comment', 'SeedingFbCommentsController@index')->name('fbcomments.list');
        Route::get('/select-fbcomment', 'SeedingFbCommentsController@select')->name('fbcomments.select');
        Route::get('/create-fbcomments', 'SeedingFbCommentsController@create')->name('fbcomments.create');
        Route::post('/create-fbcomments', 'SeedingFbCommentsController@store')->name('post.fbcomments.create');
        Route::get('/edit-fbcomment/{id}', 'SeedingFbCommentsController@edit')->name('fbcomments.edit');
        Route::post('/edit-fbcomment/{id}', 'SeedingFbCommentsController@update')->name('post.fbcomments.edit');
        Route::get('/delete-fbcomment/{id}', 'SeedingFbCommentsController@destroy')->name('fbcomments.delete');
    });
});
