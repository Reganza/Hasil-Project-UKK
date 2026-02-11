<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['nis', 'kelas'];

    public function aspirations()
    {
        return $this->hasMany(Aspiration::class, 'nis', 'nis');
    }
}
