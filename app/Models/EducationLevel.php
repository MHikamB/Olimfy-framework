<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EducationLevel extends Model
{
    protected $fillable = ['nama_jenjang', 'kode', 'keterangan'];

    public function competitions(): HasMany
    {
        return $this->hasMany(Competition::class);
    }
}
