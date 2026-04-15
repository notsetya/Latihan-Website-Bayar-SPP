<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'department_id',
        'payment_method',
        'payment_proof',
        'status', // pending, approved, rejected
        'amount',
        'notes'
    ];

    // RELATIONSHIP: Transaction milik satu Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // RELATIONSHIP: Transaction milik satu Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // RELATIONSHIP: Transaction bisa punya banyak Payment (History pembayaran)
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}