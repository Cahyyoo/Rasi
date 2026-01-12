<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;
    protected $table = 'guru';

    protected $guarded = ['id'];

    public function wakel()
    {
        return $this->hasOne('App\Models\wakel');
    }

    public function kelas()
    {
        return $this->belongsTo('App\Models\kelas');
    }

    public function tingkat_kelas()
    {
        return $this->belongsTo('App\Models\tingkat_kelas');
    }

    public function mapel()
    {
        return $this->belongsTo('App\Models\mapel');
    }
}
