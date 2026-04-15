<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'department_id',
        'transaction_id',
        'payment_method',
        'amount',
        'payment_date',
        'reference_number',
        'notes'
    ];

    // RELATIONSHIP: Payment milik satu Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // RELATIONSHIP: Payment milik satu Transaction (bisa null jika bayar manual)
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}