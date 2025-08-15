<?php
 
namespace App\Models;
 
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Facades\File;
use Storage;

class User extends Authenticatable
{
    use Notifiable, HasApiTokens;
 
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'user_role', 'added_by',
    ];
    
 
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];
 
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    // public static function getUploadProofAttribute($value = ""){    
    //     if($value != "" && File::exists(Config('constants.UPLOAD_PROFF_ROOT_PATH').$value)){
    //     $value = Config('constants.UPLOAD_PROFF_ROOT_PATH').$value;
    //     }
    //     return $value;
    // }
       

//    public static function getImageAttribute($value = null)
//     {
//         $fullPath = config('constants.USER_IMAGE_ROOT_PATH') . $value;
//         if (!$value || !File::exists($fullPath)) {
//             return config('constants.USER_IMAGE_PATH') . 'noimage.png';
//         }

//         return config('constants.USER_IMAGE_PATH') . $value;
//     }

  
    public function getImageAttribute($value)
{
    if (!empty($value) && Storage::disk('public')->exists(config('constants.USER_IMAGE_ROOT_PATH') . $value)) {
        $file = Storage::disk('public')->url(config('constants.USER_IMAGE_ROOT_PATH') . $value);
    } else {
        // Fallback to avatar based on name if available, otherwise default noimage.png
        if (!empty($this->name)) {
$file = 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=F5F5F5&background=0F172A&size=128';
        } else {
            $file = Storage::disk('public')->url(config('constants.USER_IMAGE_ROOT_PATH') . 'noimage.png');
        }
    }

    return $file;
}

    public function getDocumentsFrontAttribute($value) {
        if (!empty($value) && Storage::disk('public')->exists(Config('constants.USER_IMAGE_ROOT_PATH') . $value)) {
            $value = Storage::disk('public')->url(Config('constants.USER_IMAGE_ROOT_PATH').$value);
        }
        return $value;
    }

    public function getDocumentsBackAttribute($value) {
        if (!empty($value) && Storage::disk('public')->exists(Config('constants.USER_IMAGE_ROOT_PATH') . $value)) {
            $value = Storage::disk('public')->url(Config('constants.USER_IMAGE_ROOT_PATH').$value);
        }
        return $value;
    }

    // public static function getUploadProofAttribute($value = ""){    
    //     if($value != "" && File::exists(Config('constants.UPLOAD_PROFF_ROOT_PATH').$value)){
    //     $value = Config('constants.UPLOAD_PROFF_ROOT_PATH').$value;
    //     }
    //     return $value;
    // }
       

    // public function getImageAttribute($value) {
    //     if (!empty($value) && Storage::disk('public')->exists(Config('constants.MOBILE_INTRO_IMAGE_ROOT_PATH') . $value)) {
    //         $file = Storage::disk('public')->url(Config('constants.MOBILE_INTRO_IMAGE_ROOT_PATH').$value);
    //     }
    //     else{
    //         $file = Storage::disk('public')->url(Config('constants.MOBILE_INTRO_IMAGE_ROOT_PATH').'noimage.png');
    //     }
    //     return $file;
    // }

    public function cashLogs()
{
    return $this->hasMany(CashLog::class);
}
}
