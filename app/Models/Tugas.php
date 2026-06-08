<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $guarded = ['id'];

    public function matakuliah() {
        return $this->belongsTo(MataKuliah::class);
    }
}
