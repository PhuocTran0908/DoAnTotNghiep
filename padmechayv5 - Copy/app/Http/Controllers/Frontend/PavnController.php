<?php

namespace App\Http\Controllers\Frontend;
use App\Models\Cms_domain;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Session;

class PavnController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @throws \Darryldecode\Cart\Exceptions\InvalidItemException
     */

    public function __construct(){
    }

    function get_web_page( $url, $cookiesIn = '' )
    {
        $options = array(
            CURLOPT_RETURNTRANSFER => true,     // return web page
            CURLOPT_HEADER         => true,     //return headers in addition to content
            CURLOPT_FOLLOWLOCATION => true,     // follow redirects
            CURLOPT_ENCODING       => "",       // handle all encodings
            CURLOPT_AUTOREFERER    => true,     // set referer on redirect
            CURLOPT_CONNECTTIMEOUT => 120,      // timeout on connect
            CURLOPT_TIMEOUT        => 120,      // timeout on response
            CURLOPT_MAXREDIRS      => 10,       // stop after 10 redirects
            CURLINFO_HEADER_OUT    => true,
            CURLOPT_SSL_VERIFYPEER => true,     // Validate SSL Cert
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_COOKIE         => $cookiesIn
        );

        $ch      = curl_init( $url );
        curl_setopt_array( $ch, $options );
        $rough_content = curl_exec( $ch );
        $err     = curl_errno( $ch );
        $errmsg  = curl_error( $ch );
        $header  = curl_getinfo( $ch );
        curl_close( $ch );

        $header_content = substr($rough_content, 0, $header['header_size']);
        $body_content = trim(str_replace($header_content, '', $rough_content));
        $pattern = "#Set-Cookie:\\s+(?<cookie>[^=]+=[^;]+)#m"; 
        preg_match_all($pattern, $header_content, $matches); 
        $cookiesOut = implode("; ", $matches['cookie']);

        $header['errno']   = $err;
        $header['errmsg']  = $errmsg;
        $header['headers']  = $header_content;
        $header['content'] = $body_content;
        $header['cookies'] = $cookiesOut;
        
        return $header;
    }
    
    public function check_Domain($domain){
    	
    	$username = env('USERNAME');
    	$api_key = env('API_KEY');
    	$api_url = env('API_URL');
    	
    	$struct = array(
			'cmd' 				=> 'check_domain',//Lệnh lấy thông tin domain
			'username'			=> $username,//Username đại lý
			'apikey'			=> $api_key,//API KEY
			'domain' 			=> $domain,//domain(Bao gồm cả phần tên domain và phần mở rộng)
			'responsetype'		=> 'json',//Dữ liệu trả về kiểu json, nếu để rỗng thì trả về kiểu plan text,
			'return_full' => 1
    	);
    	
        //Mã hoá url trước khi gọi link thực thi
    	$param = '';
    	foreach($struct as $k=>$v) $param .= $k.'='.urlencode($v).'&';
    	
    	$result = $this->get_web_page($api_url."?$param");//Gọi link lấy danh sách hosting
    	$content = $result['content'];
    	$result = json_decode($content);
    	if($result->{'ReturnCode'} == 1)//Domain thuộc quyền quản lý của bạn
    	{
    		//Xử lý trường hợp domain con han va thuong quyen quan ly cua minh
    		//...
    		//Xem toàn bộ thông tin trả về
    		echo "<pre>".print_r($result,true)."</pre>";
    	}
    	elseif($result->{'ReturnCode'} == 2)//Domain đã quá hạn
    	{
    		//Xử lý trường hợp domain da qua han khong the gia han duoc nua
    		//...
    		//Xem toàn bộ thông tin trả về
    		echo "<pre>".print_r($result,true)."</pre>";
    	}
    	else//Domain không tồn tại trong hệ thống
    	{
    		//Xử lý trường hợp domain không tồn tại trong hệ thống
    		//...
    		//Xem toàn bộ thông tin trả về
    		echo "<pre>".print_r($result,true)."</pre>";
    	}
    }
    
    public function check_Whois(Request $request){
        
        if ($request->ajax())
        {
    	
        	$username = env('USERNAME');
        	$api_key = env('API_KEY');
        	$api_url = env('API_URL');
        	
        	$domain = $request->domain;//Domain cần kiểm tra
            
            $struct = array(
    			'cmd' 				=> 'check_whois',//Lệnh lấy danh sách hosting	
    			'username'			=> $username,//Username đại lý
    			'apikey'			=> $api_key,//API KEY
    			'domain'		=> $domain
        	);
        	
    	    $length = count($struct);
        	$param = '';
        	foreach($struct as $k=>$v){
        	    $param .= $k.'='.urlencode($v);
        	    if($k < $length)
        	    {
        	        $param .= '&';
        	    }
        	}
        	
        	$url_api = $api_url."?$param";
        	
        	$result = $this->get_web_page($url_api);//Gọi link thực thi thật
        	//dd($api_url."?username=".$username."&apikey=".$api_key."&cmd=check_whois&domain=".$domain);
        	
        	$status = $result['content'];
        	
        	$message = '';
        	$btn = '';
        	$price = '';
        	
        	$arrdomain = explode('.', $domain);
        	$get_domain = Cms_domain::where('domain', $arrdomain[1])->first();
        	$search_domain = Cms_domain::where(['status' => 1, ['domain', '!=', $arrdomain[1]]])->get();
        	
        	$list_domain_search = [];
        	
        	if(!empty($search_domain))
        	{
        	    foreach($search_domain as $key => $item)
        	    {
        	        $find_domain = $arrdomain[0] . '.' . $item->domain;
        	        $check_domain = $this->get_web_page($api_url."?username=".$username."&apikey=".$api_key."&cmd=check_whois&domain=".$find_domain);
        	        $status_domain = $check_domain['content'];
        	        
        	        if($status_domain == '1')
        	        {
        	            $item->domain = $find_domain;
        	            if($item->phobien == 1)
        	            {
        	                $list_domain_search['phobien'][] = $item;
        	            }
        	            else{
        	                $list_domain_search['goiy'][] = $item;
        	            }
        	        }
        	    }
        	}
        	
        	//dd($list_domain);
        	
        	if($status == '0')//Tên miền đã được đăng ký
        	{
        	    $message = 'Tên miền <strong>' . $domain . '</strong> đã được đăng ký, bạn có thể lựa chọn tên miền tương ứng ở danh sách dưới';
        		// Hien thi thong tin whois	
        		/*
        		$btn = "<strong>Thông tin whois</strong>";
        		$btn .= "<div style='border:1px solid #ccc'>";
        		$btn .= $result = $this->get_web_page($api_url."?username=".$username."&apikey=".$api_key."&cmd=get_whois&domain=".$domain);
        		$btn .= "</div>";
        		*/
        	}
        	elseif($status == '1')//Tên miền chưa đăng ký
        	{
        	    $message = 'Chúc mừng bạn! Tên miền sẳn sàng về với bạn';
        	}
        	else//Các trường hợp lỗi
        	{
        		echo "<span style='color:#F00'>$result</span>";
        	}
        	
        	$result = [
                'status' => $status,
                'message' => $message,
                'domain' => $get_domain,
                'list_domain_search' => $list_domain_search
    	    ];
        	
    	    return response()->json([
                'success' => true,
                'result' => $result
            ]);
        }
        abort(404);
    }
    
    public function domainList(Request $request){
        
        $get_domain = null;
        $status = null;
        $message = null;
        $list_domain_search = [];
        $data = $request->all();
        $list_domain = [];
        $arr_text_domain = [];
        $arr_duoi_domain = [];
        $text_domain = '';
        $list_domains = Cms_domain::where(['status' => 1])->get();
        
        if(!empty($list_domains))
        {
            foreach($list_domains as $key => $item)
            {
                if($item->phobien == 1)
                {
                    $list_domain['phobien'][] = $item;
                }
                if($item->vietnam == 1)
                {
                    $list_domain['vietnam'][] = $item;
                }
                if($item->quocte == 1)
                {
                    $list_domain['quocte'][] = $item;
                }
            }
        }

        if(!empty($data))
        {
            $username = env('USERNAME');
        	$api_key = env('API_KEY');
        	$api_url = env('API_URL');
        	
        	
        	if(isset($data['text_domain']))
        	{
        	    $arr_text_domain = json_decode($data['text_domain']);
        	    $arr_duoi_domain = json_decode($data['duoi_domain']);
        	    //dd($arr_text_domain);
        	    foreach($arr_text_domain as $key => $domain)
        	    {
                	//$domain = $data['text_domain'];//Domain cần kiểm tra

                    $data_duoi_domain = $arr_duoi_domain;

                    if(empty($arr_duoi_domain))
                    {
                        $data_duoi_domain = $list_domains;
                    }
                	
                	foreach($data_duoi_domain as $keyDuoi => $duoi_domain)
        	        {
                        if(!is_array($data_duoi_domain))
                        {
                	        $duoi_domain = trim($duoi_domain->domain, '.');
                        }

                        $struct = array(
                			'cmd' => 'check_whois',
                			'username' => $username,
                			'apikey' => $api_key,
                			'domain' => $domain . '.' . $duoi_domain
                    	);
                    	
                	    $length = count($struct);
                    	$param = '';
                    	
                    	foreach($struct as $k=>$v){
                    	    $param .= $k.'='.urlencode($v);
                    	    if($k < $length)
                    	    {
                    	        $param .= '&';
                    	    }
                    	}
                    	
                    	$url_api = $api_url."?$param";
                    	
                    	$result = $this->get_web_page($url_api);
                    	
                    	$status = (int)$result['content'];
                    	
                    	$message = '';
                    	$btn = '';
                    	$price = '';
                    	//$get_domain = Cms_domain::where('domain', $duoi_domain)->first();
                    	
                    	$search_domain = Cms_domain::where(['status' => 1, 'domain' => $duoi_domain])->get();
                    	
                    	if(!empty($search_domain))
                    	{
                    	    foreach($search_domain as $key => $item)
                    	    {
                    	        $find_domain = $domain . '.' . $duoi_domain;
                    	        $check_domain = $this->get_web_page($api_url."?username=".$username."&apikey=".$api_key."&cmd=check_whois&domain=".$find_domain);
                    	        $status_domain = $check_domain['content'];
                    	        $item->txt_domain = $domain;
                    	        $item->find_domain = $find_domain;
                    	        $item->status_domain = $status_domain;
                    	        
                    	        if($status_domain == '1')
                    	        {
                    	            $list_domain_search[$domain]['chuamua'][] = $item;
                    	        }
                    	        else{
                    	            $list_domain_search[$domain]['damua'][] = $item;
                    	        }
                    	    }
                    	}
                    	/*
                    	if(!empty($get_domain))
                    	{
                        	$get_domain->txt_domain = $domain;
                        	$get_domain->status_domain = $status;
                        	
                        	if($get_domain->status_domain == 0)
                            {
                                $text_domain = 'text-danger';
                            }
                            else{
                                $text_domain = 'text-success';
                            }
                        }
                        */
        	        }
            	}
        	}
        	else{
        	    if(isset($data['one_domain']))
        	    {
            	    $domain = $data['one_domain'];
                    $duoi_domain = trim($data['duoi_domain'], '.');
    
                    $fulldomain = $domain . '.' . $duoi_domain;
                    //dd($duoi_domain);
            	    
            	    //Check one
            	    
            	    $struct = array(
            			'cmd' 				=> 'check_whois',//Lệnh lấy danh sách hosting	
            			'username'			=> $username,//Username đại lý
            			'apikey'			=> $api_key,//API KEY
            			'domain'		=> $domain
                	);
                	
            	    $length = count($struct);
                	$param = '';
                	foreach($struct as $k=>$v){
                	    $param .= $k.'='.urlencode($v);
                	    if($k < $length)
                	    {
                	        $param .= '&';
                	    }
                	}
                	
                	$url_api = $api_url."?$param";
                	
                	$result = $this->get_web_page($url_api);//Gọi link thực thi thật
                	//dd($api_url."?username=".$username."&apikey=".$api_key."&cmd=check_whois&domain=".$domain);
                	
                	$status = $result['content'];
                	
                	$message = '';
                	$btn = '';
                	$price = '';
                	
                	$arrdomain = explode('.', $domain);
                	//$arr_duoi = explode('.', $domain);
                	//unset($arr_duoi[0]);
                	//dd($status);
                	
                	//$duoi_domain = implode('.', $arr_duoi);
                	$get_domain = Cms_domain::where('domain', $duoi_domain)->first();
                	
                	$search_domain = Cms_domain::where(['status' => 1, ['domain', '!=', $duoi_domain]])->get();
                	
                	if(!empty($search_domain))
                	{
                	    foreach($search_domain as $key => $item)
                	    {
                	        $duoi_item_domain = trim($item->domain, '.');
                	        $find_domain = $arrdomain[0] . '.' . $duoi_item_domain;
                	        $check_domain = $this->get_web_page($api_url."?username=".$username."&apikey=".$api_key."&cmd=check_whois&domain=".$find_domain);
                	        $status_domain = $check_domain['content'];
                	        $item->txt_domain = $arrdomain[0];
                	        $item->find_domain = $find_domain;
                	        $item->status_domain = $status_domain;
                	        
                	        $arr_text_domain = $arrdomain;
                	        
                	        if($status_domain == '1')
                	        {
                	            //Tab
                	            /*$item->domain = $find_domain;
                	            if($item->phobien == 1)
                	            {
                	                $list_domain['phobien'][] = $item;
                	            }
                	            else{
                	                $list_domain['goiy'][] = $item;
                	            }*/
                	            
                	            //No tab
                	            $list_domain_search[$domain]['chuamua'][] = $item;
                	        }
                	        else{
                	            $list_domain_search[$domain]['damua'][] = $item;
                	        }
                	    }
                	}
                	
                	//dd($list_domain_search);
                	
                	//dd($list_domain);
                	
                	if(!empty($get_domain))
                	{
                    	$get_domain->txt_domain = $arrdomain[0];
                    	$get_domain->status_domain = $status;
                    	
                    	if($get_domain->status_domain == 0)
                        {
                            $text_domain = 'text-danger';
                        }
                        else{
                            $text_domain = 'text-success';
                        }
                    }
                	
                	if($status == 0)//Tên miền đã được đăng ký
                	{
                	    $message = 'Tên miền <strong class="text-message ' . $text_domain . '">' . $fulldomain . '</strong> đã được đăng ký, bạn có thể lựa chọn tên miền tương ứng ở danh sách dưới';
                	}
                	elseif($status == 1)//Tên miền chưa đăng ký
                	{
                	    $message = 'Chúc mừng bạn! Tên miền sẳn sàng về với bạn';
                	}
                	else//Các trường hợp lỗi
                	{
                		echo "<span style='color:#F00'>$result</span>";
                	}
            	}
        	}
    	}
    	
    	return view('frontend.domain', compact('status', 'message', 'get_domain', 'list_domain', 'list_domains', 'list_domain_search', 'arr_text_domain', 'arr_duoi_domain'));
    	
    }
    
    public function register_vn($domain){
    	
    	$username = env('USERNAME');
    	$api_key = env('API_KEY');
    	$api_url = env('API_URL');
    	
        //dd('dđ');
        $struct = array(
			'cmd' 				=> 'register_domain_vietnam',//Lệnh đăng ký domain
			'username'			=> $username,//Username đại lý
			'apikey'			=> $api_key,//API KEY
			'domainName'			=> $domain,//API KEY
			'domainExt' 		=> 'com',//Nhập phần đuôi của domain
			'responsetype'		=> 'json',//Dữ liệu trả về kiểu json, nếu để rỗng thì trả về kiểu plan text,
			'return_full' => 1
    	);
    	
    	//Mã hoá url trước khi gọi link thực thi
    	$param = '';
    	foreach($struct as $k=>$v) $param .= $k.'='.urlencode($v).'&';
    	
    	//dd(API_URL);
    	//$result = file_get_contents(API_URL, true);
    	$result = $this->get_web_page($api_url."?$param");
    	
    	//$result = file_get_contents(API_URL."?$param");//Gọi link đăng ký
    	$content = $result['content'];
    	$result = json_decode($content);
    	
    	dd($content);
    	
    	if($result->{'ReturnCode'} == 200)//Thành công
    	{
    		//Xử lý trường hợp đăng ký domain thành công
    		//...
    		//Xem toàn bộ thông tin trả về
    		echo "<pre>".print_r($result,true)."</pre>";
    	}
    	else//Thất bại
    	{
    		//Xử lý trường hợp đăng ký domain thất bại
    		//...
    		//Xem toàn bộ thông tin trả về
    		echo "<pre>".print_r($result,true)."</pre>";
    	}
    	
    	return $content;
    	
    	//dd($result);
        //return view('frontend.domain');
    }
}
