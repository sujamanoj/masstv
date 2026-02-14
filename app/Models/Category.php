<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Category extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'banner_image',
        'status'
    ];
    
    protected static function booted()
    {
        static::addGlobalScope('ignore_web_series_category', function (Builder $builder) {
            $builder->where('name', '!=','Web Series');
        });
    }

    public static function getAllCategories()
    {
        return Category::withoutGlobalScope('ignore_web_series_category')->orderBy('id','desc')->get();
    }

    public static function getAllActiveCategories()
    {
        return Category::withoutGlobalScope('ignore_web_series_category')->where('status',1)->orderBy('id','desc')->get();
    }

    public static function getCategoryById($id)
    {
        return Category::withoutGlobalScope('ignore_web_series_category')->where('id',$id)->first();
    }

    public static function updateCategoryById($id,$update_array)
    {
        Category::withoutGlobalScope('ignore_web_series_category')->where('id',$id)->update($update_array);
    }

    public static function getAddExistsByName($name)
    {
        return Category::withoutGlobalScope('ignore_web_series_category')->where('name',$name)->where('status',1)->exists();
    }

    public static function getEditExistsByName($id,$name)
    {
        return Category::withoutGlobalScope('ignore_web_series_category')->where('id','!=',$id)->where('name',$name)->where('status',1)->exists();
    }

      
}
