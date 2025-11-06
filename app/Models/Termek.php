<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Termek extends Model
{
    use HasFactory;
    public $table = "termekek";
    public $primaryKey = "termek_id";
    public $guarded = [];
    public $timestamps = false;
}
