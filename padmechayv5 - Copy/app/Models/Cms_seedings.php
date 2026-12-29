<?php

namespace App\Models;

use App\Models\backend\User;
use Illuminate\Database\Eloquent\Model;

class Cms_seedings extends Model
{
    protected $table = 'cms_seedings';

    protected $fillable = [
        'name', 'content', 'time', 'images', 'title_image', 'alt_image', 'created_by', 'updated_by', 'status'
    ];

    public function User() {
        return $this->belongsTo(User::class,'created_by','id');
    }

    public static function searchSeeding( $name = NULL ,$limit = 15){
        return  Cms_seedings::where([
            ['name',"like",'%'.mb_strtolower($name,'UTF-8').'%'],
            ["status",1]
        ])->orderBy('id', 'DESC')->paginate($limit);

    }

    public static function listSeeding( $id = NULL, $paginate = false, $limit = 15 ) {
        if( !empty( $id ) ) {
            if( $paginate ) {
                return Cms_seedings::where([
                    ['status', 1],
                    ['id', '<>', $id],
                ])->orderBy('id', 'DESC')->paginate($limit);
            }

            return Cms_seedings::where([
                ['status', 1],
                ['id', '<>', $id],
            ])->orderBy('id', 'DESC')->get();

        }else {
            if( $paginate ) {
                return Cms_seedings::where("status", 1)->orderBy('id', 'DESC')->paginate($limit);
            }

            return Cms_seedings::where("status", 1)->orderBy('id', 'DESC')->get();

        }
    }

    public static function checkExists($id){
        $check = Cms_seedings::find($id);

        if( !empty( $check ) && $check->status == 1 ) {
            return true;
        }

        return false;
    }

}
