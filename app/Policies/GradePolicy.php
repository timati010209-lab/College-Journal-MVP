<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;

class GradePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Grade $grade): bool
    {
        return $user->isAdmin()
            || $user->is($grade->student)
            || $user->teachesSubjectForStudent($grade->subject_id, $grade->student_id);
    }

    public function create(User $user, User $student, Subject $subject): bool
    {
        return $user->isAdmin()
            || $user->teachesSubjectForStudent($subject->id, $student->id);
    }

    public function update(User $user, Grade $grade): bool
    {
        return $user->isAdmin()
            || $user->teachesSubjectForStudent($grade->subject_id, $grade->student_id);
    }

    public function delete(User $user, Grade $grade): bool
    {
        return $user->isAdmin()
            || $user->teachesSubjectForStudent($grade->subject_id, $grade->student_id);
    }
}
