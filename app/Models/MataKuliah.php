<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'matakuliah';
    protected $primaryKey = 'id_mk';
    protected $fillable = [
        'id_mk',
        'nama_mk',
        'sks',
        'NIP'
    ];
    public $incrementing = false;
    protected $keyType = 'string';

    public function dosen()
    {
        return $this->belongsTo(\App\Models\Dosen::class, 'NIP', 'NIP');
    }

    public function nilai()
    {
        return $this->hasMany(\App\Models\Nilai::class, 'id_mk', 'id_mk');
    }
}
