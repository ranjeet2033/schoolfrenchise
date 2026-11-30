<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MockTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'chapter_no',
        'title',
        'slug',
        'thumbnail_image',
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
        'parent_id'          => 'integer',
        'chapter_no'         => 'integer',
        'duration_minutes'   => 'integer',
        'total_marks'        => 'integer',
        'passing_percentage' => 'integer',
        'price'              => 'decimal:2',
        'status'             => 'boolean',
    ];

    protected $appends = ['thumbnail_url'];

    protected static function booted()
    {
        static::creating(function ($mockTest) {
            if (empty($mockTest->slug)) {
                $mockTest->slug = Str::slug($mockTest->title) . '-' . strtolower(Str::random(6));
            }
        });
    }

    public function parent()
    {
        return $this->belongsTo(MockTest::class, 'parent_id');
    }

    public function chapters()
    {
        return $this->hasMany(MockTest::class, 'parent_id')->orderBy('chapter_no')->orderBy('id');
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
        // If it's a chapter, check parent price if chapter price is 0
        if ($this->parent_id && (float) $this->price <= 0) {
            return $this->parent ? $this->parent->isFree() : true;
        }
        return (float) $this->price <= 0;
    }

    public function isPaid(): bool
    {
        return !$this->isFree();
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!empty($this->thumbnail_image)) {
            if (Str::startsWith($this->thumbnail_image, ['http://', 'https://'])) {
                return $this->thumbnail_image;
            }
            return asset($this->thumbnail_image);
        }

        // If child chapter and has no thumbnail, fallback to parent thumbnail
        if ($this->parent_id && $this->parent && !empty($this->parent->thumbnail_image)) {
            return $this->parent->thumbnail_url;
        }

        return null;
    }

    public function isPurchasedByStudent(?int $studentId): bool
    {
        if (!$studentId) {
            return false;
        }

        if ($this->isFree()) {
            return true;
        }

        $testIds = [$this->id];
        if ($this->parent_id) {
            $testIds[] = $this->parent_id;
        }

        return MockTestPurchase::whereIn('mock_test_id', $testIds)
            ->where('student_id', $studentId)
            ->where('status', 'completed')
            ->exists();
    }

    public function isAccessibleBy(?int $studentId, ?string $guestToken = null, ?string $customerMobile = null, ?string $customerEmail = null): bool
    {
        if ($this->isFree()) {
            return true;
        }

        $testIds = [$this->id];
        if ($this->parent_id) {
            $testIds[] = $this->parent_id;
        }

        $query = MockTestPurchase::whereIn('mock_test_id', $testIds)->where('status', 'completed');

        return $query->where(function ($q) use ($studentId, $guestToken, $customerMobile, $customerEmail) {
            $hasCondition = false;
            if ($studentId) {
                $q->orWhere('student_id', $studentId);
                $hasCondition = true;
            }
            if ($guestToken) {
                $q->orWhere('access_token', $guestToken);
                $hasCondition = true;
            }
            if ($customerMobile) {
                $q->orWhere('customer_mobile', $customerMobile);
                $hasCondition = true;
            }
            if ($customerEmail) {
                $q->orWhere('customer_email', $customerEmail);
                $hasCondition = true;
            }
            if (!$hasCondition) {
                $q->whereRaw('1 = 0');
            }
        })->exists();
    }

    public function totalQuestionsCount(): int
    {
        $directCount = $this->questions()->count();
        if ($this->chapters()->count() > 0) {
            $childIds = $this->chapters()->pluck('id');
            $directCount += MockTestQuestion::whereIn('mock_test_id', $childIds)->count();
        }
        return $directCount;
    }
}
