<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Videojocs extends Model
{
    /** @use HasFactory<\Database\Factories\VideojocsFactory> */
    use HasFactory;

    protected $table = 'videojocs';

    protected $fillable = ['title', 'author'];
}
