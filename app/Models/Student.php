<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; 

class Student extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'image',
        'scanijazah',
        'department_id'
    ];

    // Sembunyikan password saat data dikirim ke JSON/API
    protected $hidden = [
        'password',
    ];

    // RELATIONSHIP: Student milik satu Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // RELATIONSHIP: Student memiliki banyak Transaction
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    
    // RELATIONSHIP: Student memiliki banyak Payment History
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}