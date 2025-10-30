<?php
//User Model
namespace App\Models;
// use App\Models\Scopes\UserIspScope;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
     use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
   protected $fillable = [
        'name', 'username', 'email', 'password', 'is_active', 'password_plain',
        'isp_id', 'mobile_number',   // <-- ADD THIS
       'whatsapp_number', // <-- ADD THIS // <-- ADD THIS
       'created_by_user_id','division',
       'district',
       'upazila',
       'union',
       'village',
       'address_direction',
       'latitude',
       'longitude',

       'installation_cost',
    'proprietor_name',
    'proprietor_mobile',
    'proprietor_email',
    'bank_name',
    'bank_account_name',
    'bank_account_number',
    'bank_branch_address',
    ];


    protected $hidden = ['password', 'remember_token', 'password_plain'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        // This automatically encrypts at write, decrypts at read
        'password_plain' => 'encrypted',
    ];


    //  protected static function booted(): void
    // {
    //     static::addGlobalScope(new UserIspScope);
    // }

    public function ministries() {
        return $this->belongsToMany(\App\Models\Ministry::class, 'user_ministry');
    }

     public function isp(): BelongsTo
    {
        return $this->belongsTo(Isp::class);
    }

     public function confirmations() {
        return $this->hasMany(Confirmation::class);
    }

      public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

}
