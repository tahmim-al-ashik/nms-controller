<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Isp extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * An ISP can have many associated project admin users.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
