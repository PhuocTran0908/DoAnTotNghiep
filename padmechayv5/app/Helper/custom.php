<?php

function sendmailCustom($view, $config, $titleFrom, $mailTo, $titleTo, $data_){
    Config::set('mail.username', $config['mail_username']);
    Config::set('mail.password', $config['mail_password']);
    $data = array('mailFrom' => $config['mail_username'], 'mailTo' => $mailTo, 'titleFrom' => $titleFrom, 'subject' => $titleTo, 'data' => $data_);
    Mail::send($view, ['data' => $data], function ($message) use ($data) {
        $message->from($data['mailFrom'], $data['titleFrom']);
        $message->to($data['mailTo'])->subject($data['subject']);
    });
}

function timestamp2string($timestamp, $format = "d-m-Y H:i")
{
    return date($format, strtotime($timestamp));
}

function category_link($id, $slug)
{
    return '/'. $slug . '-ca' . $id . '.html';
}

function post_link($id, $slug)
{
    return '/'. $slug . '-p' . $id;
}

function gallery_link($id, $slug)
{
    return '/'. $slug . '-gl' . $id;
}

function landing_link($id, $slug)
{
    return '/'. $slug . '-ld' . $id;
}

function product_link($id, $slug)
{
    return '/'. $slug . '-pr' . $id;
}

function tag_link($slug)
{
    return url('/tag') . '/' . $slug;
}

function get_url_no_image($size)
{
    return "https://via.placeholder.com/" . $size;
}

function get_first_image($string)
{
    if (!empty($string)) {
        $images = json_decode($string, false);
        return $images[0]->image;
    } else {
        return get_url_no_image('50x50');
    }
}

function menu_postion_array()
{
    return [
        0 => 'Không xác định vị trí',
        1 => 'Header',
        2 => 'Footer'
    ];
}

function content_array()
{
    return [
        'post' => 'Bài viết',
        'product' => 'Sản phẩm',
        'gallery' => 'Bộ sưu tập',
        'category' => 'Danh mục',
        'tag' => 'Thẻ',
        'module' => 'Module',
        'page' => 'Trang',
        'config' => 'Cấu hình',
        'order' => "Đơn hàng",
        'contact' => 'Khách hàng liên hệ',
        'menu' => 'Menu',
        'footer' => 'Footer'
    ];
}

function payment_status_array()
{
    return [
        1 => 'Đơn mới',
        2 => 'Đã giao hàng',
        3 => 'Giao hàng thành công',
        4 => "Đã huỷ",
        5 => 'Đã xác nhận',
        6 => 'Đang chuẩn bị hàng'
    ];
}

function schema_type_array()
{
    return [
        'product' => "Product",
        'article' => "Article",
        'website' => "Website - Sitelinks Searchbox",
        'breadcrumb' => "Breadcrumb",
        'business' => "Local Business",
        'faq' => "FAQ",
        'howto' => "How to",
        'video' => "Video"
    ];
}

function badge_array($type = 'post')
{
    if ($type == 'post') {
        return [
            'new' => 'Mới',
            'hot' => 'Xem nhiều',
            'highlight' => 'Nổi bật'
        ];
    } elseif ($type == 'product') {
        return [
            'new' => 'Mới',
            'hot' => 'Hot',
            'highlight' => 'Nổi bật',
            'selling' => 'Bán chạy'
        ];
    }
}

function getThumbnailYoutube($video_id)
{
    return "http://img.youtube.com/vi/" . $video_id . "/maxresdefault.jpg";
}

function getLinkEmbedYoutube($video_id)
{
    return "http://www.youtube.com/embed/$video_id?autoplay=1";
}

function isLocalhost($whitelist = ['127.0.0.1', '::1'])
{
    return in_array($_SERVER['REMOTE_ADDR'], $whitelist);
}
