<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    use HasFactory;
    protected $fillable = [
        'nis',
        'id_category',
        'lokasi',
        'ket',
        'status',
        'feedback',
    ];

    public function category() {
        return $this->belongsTo(Category::class, 'id_category');
    }

    public function student() {
        return $this->belongsTo(Student::class, 'nis', 'nis');
    }
}

