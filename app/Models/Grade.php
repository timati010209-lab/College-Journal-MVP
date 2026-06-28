<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    public const TYPE_DAILY = 'daily';
    public const TYPE_EXAM = 'exam';

    protected $fillable = [
        'student_id',
        'teacher_id',
        'subject_id',
        'grade_value',
        'type',
        'date',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'grade_value' => 'integer',
            'date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
