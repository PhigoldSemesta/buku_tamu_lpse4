<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    public $timestamps = true;
    protected $table = 'tamu';
   protected $guarded = ['id'];

}
