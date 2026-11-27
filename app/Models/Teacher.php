<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'nuptk',
        'nip',
        'gender',
        'birth_place',
        'birth_date',
        'phone',
        'address',
        'employment_status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function teacherSubjects(): HasMany
    {
        return $this->hasMany(TeacherSubject::class);
    }

    public function classRooms(): HasManyThrough
    {
        return $this->hasManyThrough(
            ClassRoom::class,
            TeacherSubject::class,
            'teacher_id',
            'id',
            'id',
            'class_room_id'
        );
    }

    public function homeroomClasses(): HasMany
    {
        return $this->hasMany(ClassRoom::class, 'homeroom_teacher_id');
    }
}