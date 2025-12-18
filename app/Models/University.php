<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'email',
        'phone',
        'website',
        'logo_url',
    ];

    /**
     * Get the faculties for the university.
     */
    public function faculties(): HasMany
    {
        return $this->hasMany(Faculty::class);
    }
}
