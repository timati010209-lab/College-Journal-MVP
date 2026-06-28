<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'course_number',
    ];

    protected function casts(): array
    {
        return [
            'course_number' => 'integer',
        ];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_group', 'group_id', 'student_id')
            ->where('role', User::ROLE_STUDENT)
            ->withTimestamps();
    }

    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }
}
