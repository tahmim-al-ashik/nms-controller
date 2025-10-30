<?php
//Ministry Model
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Ministry extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function routers(): HasMany
    {
        return $this->hasMany(Router::class);
    }
}
