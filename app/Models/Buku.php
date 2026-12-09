<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    // Sesuaikan dengan nama tabel buku di database 'library_sistem'
    protected $table = 'buku';

    protected $guarded = [];
}