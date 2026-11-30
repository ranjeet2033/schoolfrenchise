<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MockTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'course_id',
        'description',
        'instructions',
        'duration_minutes',
        'total_marks',
        'passing_percentage',
        'price',
        'status',
    ];

    protected $casts = [
        'duration_minutes'   => 'integer',
        'total_marks'        => 'integer',
        'passing_percentage' => 'integer',
        'price'              => 'decimal:2',
        'status'             => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($mockTest) {
            if (empty($mockTest->slug)) {
                $mockTest->slug = Str::slug($mockTest->title) . '-' . strtolower(Str::random(6));
            }
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function questions()
    {
        return $this->hasMany(MockTestQuestion::class)->orderBy('sort_order')->orderBy('id');
    }

    public function purchases()
    {
        return $this->hasMany(MockTestPurchase::class);
    }

    public function attempts()
    {
        return $this->hasMany(MockTestAttempt::class);
    }

    public function isFree(): bool
    {
        return (float) $this->price <= 0;
    }

    public function isPaid(): bool
    {
        return !$this->isFree();
    }

    public function isPurchasedByStudent(?int $studentId): bool
    {
        if (!$studentId) {
            return false;
        }

        if ($this->isFree()) {
            return true;
        }

        return $this->purchases()->where('student_id', $studentId)->where('status', 'completed')->exists();
    }
}
