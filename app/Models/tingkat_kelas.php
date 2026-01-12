<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tingkat_kelas extends Model
{
    use HasFactory;
    protected $table = 'tingkat';

    public function guru()
    {
        return $this->hasOne('App\Models\Guru');
    }
}
