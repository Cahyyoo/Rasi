<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mapel extends Model
{
    use HasFactory;
    protected $table = 'mapel';

    protected $guarded = ['id'];

    public function rapor()
    {
        return $this->hasOne('App\Models\rapor');
    }

    public function guru()
    {
        return $this->hasOne('App\Models\Guru');
    }
}
