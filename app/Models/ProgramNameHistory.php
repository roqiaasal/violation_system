<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramNameHistory extends Model
{
    use HasFactory;

    protected $table = 'program_names_history';

    protected $fillable = [
        'new_name',
        'start_year',
        'is_active',
        'program_id',
    ];

    protected $casts = [
        'start_year' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the program that owns the name history record.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
