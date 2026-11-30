<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MockTestQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'mock_test_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'marks',
        'explanation',
        'sort_order',
    ];

    protected $casts = [
        'marks'      => 'integer',
        'sort_order' => 'integer',
    ];

    public function mockTest()
    {
        return $this->belongsTo(MockTest::class);
    }
}
