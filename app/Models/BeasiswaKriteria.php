<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeasiswaKriteria extends Model
{
    use HasFactory;

    protected $table = 'beasiswa_kriterias';
    protected $guarded = ['id'];

    public function beasiswa()
    {
        return $this->belongsTo(Beasiswa::class);
    }
}
