<?php

namespace App\Http\Controllers\Cms;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Auth;
use File;

// use App\Services\ImageService;
use App\Models\Cms_seedings_fb_cmts;
// use App\Models\backend\HomepageManager;

class SeedingFbCommentsController extends Controller
{
    protected $user  = NULL;
    protected $limit = 15;
    protected $image_service;
    protected $title = '';
    private $keyword = '';
    private $layout  = 'frontend.components.';
    private $view    = 'cms.pages.seedingfbs.';
    private $content = 'content';

    // public function __construct(ImageService $imageService)
    // {
    //     $this->image_service = $imageService;
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = new Collection();
        $data->title   = 'Danh Sách Seeding Bình luận Facebook';
        $data->keyword = $request->keyword ?? $this->keyword;
        $data->layout  = $this->layout.'seedingfb';
        $data->view    = $this->view.'index';
        $data->content = $this->content;

        if( !empty( $request->keyword ) ) {
            $data->keyword = $request->keyword;
            $data['seeding'] = Cms_seedings_fb_cmts::searchSeeding($data->keyword, $this->limit);
        }else {
            $data['seeding'] = Cms_seedings_fb_cmts::listSeeding(Null, true, $this->limit);
        }

        // $data['status'] = HomepageManager::getHomeDefault()['seeding_fb_comment_status'];

        $data['keyword'] = $data->keyword;
        $data['create_new'] = route('fbcomments.create');

        return View($data->view,compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = new Collection();
        $data->title   = 'Thêm Mới bình luận Facebook';
        $data->layout  = $this->layout.'index';
        $data->view    = $this->view.'add';
        $data->content = $this->content;

        return View($data->view, compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            $fbcmt = $request->fbcmt;
            $check = Cms_seedings::create($fbcmt);
            if ($check->exists) {
                
                return response()->json([
                    'success' => true
                ]);
                
            }
            return response()->json([
                'success' => false
            ]);
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = new Collection();
        $data->title   = 'Cập Nhật Seeding';
        $data->layout  = $this->layout.'index';
        $data->view    = $this->view.'update';
        $data->content = $this->content;

        $error = 'Không tìm thấy dữ liệu về seeding này. Vui lòng thử lại.';

        if( Cms_seedings_fb_cmts::checkExists( $id ) ) {
            $data['seeding']       = Cms_seedings_fb_cmts::find($id);

            return View($data->view, compact('data'));
        }else {
            return redirect()->route('fbcomments.list')->with('error', $error);

        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $message        = 'Đã cập nhật seeding thành công.';
        $error_update   = 'Đã có lỗi xảy ra trong quá trình cập nhật. Vui lòng thử lại.';

        if ( $id ) {
            $seeding = Cms_seedings_fb_cmts::find($id);
            $user_id = Auth::user()->id ?? $seeding->created_by;

            $data = [
                'name'              =>  $request->post_title,
                'content'           =>  $request->content,
                'time'              =>  $request->time,
                'images'            =>  $request->post_thumbnail,
                'status'            =>  $request->status,
                'views'             =>  $request->views,
                'likes'             =>  $request->quatity,
                'comments'          =>  $request->comments,
                'updated_by'        =>  $user_id,
            ];

            try {
                $seeding->update( $data );

                if( $request->save_and_exits == 1 ) {
                    return redirect()->route('fbcomments.list')->with('message', $message);
                }
                return redirect()->route('fbcomments.edit',$seeding->id)->with('message', $message);

            } catch(\Exception $e){
                $error = $e->getMessage();
                return redirect()->route('fbcomments.edit',$seeding->id)->with('error', $error);
            }

        }else {
            return back()->with('error', $error_update);

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_seedings_fb_cmts::where('id', $id)->delete();
           
            if ($check == 1) {
                return response()->json([
                    'success' => true
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    // public function changeStatus()
    // {
    //     $message            = 'Đã thay đổi trạng thái thành công.';
    //     $error              = 'Đã có lỗi xảy ra. Xin vui lòng thử lại';

        

    //     try {
    //         $home_default = HomepageManager::getHomeDefault();
    //         $status = $home_default->seeding_fb_comment_status == 1 ? 0 : 1;
    //         $user_id = Auth::user()->id;

    //         $home_default->seeding_fb_comment_status = $status;
    //         $home_default->updated_by = $user_id;

    //         $home_default->save();

    //         return response()->json(['message' => $message], 200);

    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $error], 200);
    //     }
    // }
}
