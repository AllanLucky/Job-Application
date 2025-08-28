<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JobListing;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Get the job listings for the category.
     */
    public function jobListings()
    {
        return $this->hasMany(JobListing::class);
    }

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}

