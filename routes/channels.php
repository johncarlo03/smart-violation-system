
<?php

use Illuminate\Support\Facades\Broadcast;

// SAO - Role 3
Broadcast::channel('office.sao', function ($user) {
    return (int) $user->role === 3;
});

// Chairman - Role 6 (Department + Course)
Broadcast::channel(
    'office.chairman.department.{departmentId}.course.{courseId}',
    function ($user, $departmentId, $courseId) {
        return (int) $user->role === 6
            && (int) $user->department_id === (int) $departmentId
            && (int) $user->course_id === (int) $courseId;
    }
);

// Dean - Role 7 (Department)
Broadcast::channel(
    'office.dean.department.{departmentId}',
    function ($user, $departmentId) {
        return (int) $user->role === 7
            && (int) $user->department_id === (int) $departmentId;
    }
);

// Individual user notifications
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
