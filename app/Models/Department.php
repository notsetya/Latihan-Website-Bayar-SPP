<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    // Field yang boleh diisi massal (Mass Assignment Protection)
    protected $fillable = [
        'name',
        'semester',
        'cost'
    ];

    // RELATIONSHIP: Department memiliki banyak Student
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    // RELATIONSHIP: Department memiliki banyak Transaction
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}