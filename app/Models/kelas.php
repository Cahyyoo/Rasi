<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kelas extends Model
{
    use HasFactory;
    protected $table = 'kelas';

    public function wakel()
    {
        return $this->hasOne('App\Models\wakel');
    }

    public function guru()
    {
        return $this->hasOne('App\Models\Guru');
    }
}
