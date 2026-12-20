<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'event_name',
    'student_id',
    'participant_name',
    'participant_email',
    'participant_info',
    'registration_date',
    'status',
    'admin_remarks',
    'processed_by',
    'processed_at',
])]
class EventRegistration extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'registration_date' => 'date',
            'processed_at'      => 'datetime',
        ];
    }

    // Pelajar yang membuat pendaftaran
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Increment 3: admin yang approve/reject pendaftaran
    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}