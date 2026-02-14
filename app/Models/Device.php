<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    public static function getDevicesByUserId($user_id)
    {
    	$return = Device::where('user_id',$user_id)->where('deleted_at',null)->get();
    	if(!empty($return)){
    		$return = $return->toArray();
    	}else{
    		$return = [];
    	}
    	return $return;
    }
}
