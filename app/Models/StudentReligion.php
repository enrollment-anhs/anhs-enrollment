<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentReligion extends Model
{
    use HasFactory;

    protected $fillable = ['student_ID', 'religion_id', 'other_name'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_ID');
    }

    public function religion(): BelongsTo
    {
        return $this->belongsTo(Religion::class);
    }
}
