<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class wakel extends Model
{
    use HasFactory;
    protected $table = 'wakel';
    protected $guarded = ['id'];

    public function guru()
    {
        return $this->belongsTo('App\Models\guru');
    }
    public function kelas()
    {
        return $this->belongsTo('App\Models\kelas');
    }
}
