<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teachers extends Model
{
    /** @use HasFactory<\Database\Factories\TeachersFactory> */
    use HasFactory;
    protected $with = ['subject'];
    protected $fillable = [
        'niy',
        'name',
        'subject_id',
        'start_date',
    ];

    public function subject()
    {
        return $this->belongsTo(Subjects::class, 'subject_id');
    }
}