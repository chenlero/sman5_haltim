<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';
    protected $guarded = ['id'];

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}