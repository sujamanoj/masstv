<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Facades\DB;

class Video extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'title',
        'season',
        'season_name',
        'episode',
        'episode_name',
        'season_description',
        'season_banner',
        'episode_description',
        'source',
        'trailer_video',
        'subtitle',
        'srt',
        'thumb',
        'category',
        'duration',
        'uploaded_by',
        'admin_approved',
        'status',
        'seen',
        'tags',
        'video_type',
        'release_date',
    ];

      
}
