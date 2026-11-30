<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Mock Tests Table
        if (!Schema::hasTable('mock_tests')) {
            Schema::create('mock_tests', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->text('description')->nullable();
                $table->text('instructions')->nullable();
                $table->integer('duration_minutes')->default(30); // Test duration in minutes
                $table->integer('total_marks')->default(0);
                $table->integer('passing_percentage')->default(40);
                $table->decimal('price', 10, 2)->default(0.00); // 0 = Free/Unpaid, >0 = Paid
                $table->boolean('status')->default(true); // active / inactive
                $table->timestamps();
            });
        }

        // 2. Mock Test Questions Table
        if (!Schema::hasTable('mock_test_questions')) {
            Schema::create('mock_test_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mock_test_id')->constrained('mock_tests')->cascadeOnDelete();
                $table->text('question');
                $table->text('option_a');
                $table->text('option_b');
                $table->text('option_c');
                $table->text('option_d');
                $table->enum('correct_option', ['A', 'B', 'C', 'D']);
                $table->integer('marks')->default(1);
                $table->text('explanation')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 3. Mock Test Purchases Table (Paid access tracking)
        if (!Schema::hasTable('mock_test_purchases')) {
            Schema::create('mock_test_purchases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mock_test_id')->constrained('mock_tests')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->string('order_id')->nullable();
                $table->string('payment_id')->nullable();
                $table->decimal('amount_paid', 10, 2)->default(0.00);
                $table->string('status')->default('completed');
                $table->timestamps();
            });
        }

        // 4. Mock Test Attempts & Results Table
        if (!Schema::hasTable('mock_test_attempts')) {
            Schema::create('mock_test_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mock_test_id')->constrained('mock_tests')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->integer('attempt_number')->default(1);
                $table->integer('total_questions')->default(0);
                $table->integer('attempted_questions')->default(0);
                $table->integer('correct_answers')->default(0);
                $table->integer('wrong_answers')->default(0);
                $table->decimal('score', 8, 2)->default(0.00);
                $table->decimal('percentage', 5, 2)->default(0.00);
                $table->boolean('is_passed')->default(false);
                $table->json('answers_payload')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mock_test_attempts');
        Schema::dropIfExists('mock_test_purchases');
        Schema::dropIfExists('mock_test_questions');
        Schema::dropIfExists('mock_test_tests');
    }
};
