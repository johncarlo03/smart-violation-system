
<?php

use Illuminate\Support\Facades\Broadcast;

// SAO: receives updates across all departments.
Broadcast::channel('office.sao', function ($user) {
    return (int) $user->role === 3;
});

// Chairman: must match both department and course.
// Broadcast::channel(
//     'office.chairman.department.{department}.course.{course}',
//     function ($user, $department, $course) {
//         return (int) $user->role === 6
//             && (int) $user->department_id === (int) $department
//             && (int) $user->course_id === (int) $course;
//     }
// );

// Dean: receives updates across all courses in their department.
Broadcast::channel(
    'office.dean.department.{department}',
    function ($user, $department) {
        return (int) $user->role === 7
            && (int) $user->department_id === (int) $department;
    }
);

// Laravel database notification broadcast channel.
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
