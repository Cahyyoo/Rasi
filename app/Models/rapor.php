<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rapor extends Model
{
    use HasFactory;
    protected $table = 'rapors';

    protected $guarded = ['id'];

    public function mapel()
    {
        return $this->belongsTo('App\Models\mapel');
    }

    public function murid()
    {
        return $this->belongsTo('App\Models\murid');
    }
}
