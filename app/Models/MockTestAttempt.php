<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MockTestAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'mock_test_id',
        'student_id',
        'customer_name',
        'customer_email',
        'customer_mobile',
        'access_token',
        'attempt_number',
        'total_questions',
        'attempted_questions',
        'correct_answers',
        'wrong_answers',
        'score',
        'percentage',
        'is_passed',
        'answers_payload',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'attempt_number'      => 'integer',
        'total_questions'     => 'integer',
        'attempted_questions' => 'integer',
        'correct_answers'     => 'integer',
        'wrong_answers'       => 'integer',
        'score'               => 'decimal:2',
        'percentage'          => 'decimal:2',
        'is_passed'           => 'boolean',
        'answers_payload'     => 'array',
        'started_at'          => 'datetime',
        'completed_at'        => 'datetime',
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
