<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criteria extends Model
{
    use HasFactory;

    protected $table = 'criterias';

    protected $fillable = [
        'code',
        'name',
        'description',
        'order_index',
    ];

    /**
     * Get the documents for this criteria.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'criteria_id');
    }
}
