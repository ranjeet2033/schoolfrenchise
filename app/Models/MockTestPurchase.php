<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MockTestPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'mock_test_id',
        'student_id',
        'customer_name',
        'customer_email',
        'customer_mobile',
        'access_token',
        'order_id',
        'payment_id',
        'amount_paid',
        'status',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
    ];

    public function mockTest()
    {
        return $this->belongsTo(MockTest::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
