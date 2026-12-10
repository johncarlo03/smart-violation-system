<?php

use Illuminate\Support\Facades\Broadcast;

// SAO channel (no department required)
Broadcast::channel('office.sao', function ($user) {
    return (int) $user->role === 3;
});

// Chairman & Dean channel (department-scoped)
Broadcast::channel(
    'office.chairman.department.{departmentId}.course.{courseId}',
    function ($user, $departmentId, $courseId) {
        return (int) $user->role === 6
            && (int) $user->department_id === (int) $departmentId
            && (int) $user->course_id === (int) $courseId;
    }
);

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});