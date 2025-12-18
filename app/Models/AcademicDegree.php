<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicDegree extends Model
{
    use HasFactory;

    protected $fillable = ['name_ar', 'name_en', 'description'];

    /**
     * Get the programs that have this degree.
     */
    public function programs(): HasMany
    {
        return $this->hasMany(Program::class, 'degree_id');
    }
}
