<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    public function tugas() {
        return $this->hasMany(Tugas::class);
    }
}
