<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Murid extends Model
{
    use HasFactory;
    // use Sluggable;
    protected $table = 'murid';

    protected $guarded = ['id'];


    // public function sluggable(): array
    // {
    //     return [
    //         'slug' => [
    //             'source' => 'kelas'
    //         ]
    //     ];
    // }


    public function rapor()
    {
        return $this->hasOne('App\Models\rapor');
    }

    public function penilain()
    {
        return $this->hasOne('App\Models\Penilain');
    }
}
