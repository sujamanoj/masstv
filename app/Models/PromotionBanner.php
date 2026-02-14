<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionBanner extends Model
{
    use HasFactory;
    protected $fillable = ['name','banner_image'];

    public static function getPromotionBanner()
    {
    	$return = PromotionBanner::where('deleted_at',null)->where('status',1)->get()->toArray();
    	if(!empty($return)){
    		return $return;
    	}else{
    		$return = [];
    	}
    	return $return;
    }

     public static function getPromotionBannerById($id)
    {
        $return = PromotionBanner::where('id',$id)->where('deleted_at',null)->where('status',1)->first();
        if(!empty($return)){
            $return = $return->toArray();
        }else{
            $return = [];
        }
        return $return;
    }
}
