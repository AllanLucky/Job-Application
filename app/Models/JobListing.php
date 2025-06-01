<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',           // ← add this
        'title',
        'category_id',
        'vacancy',
        'salary',
        'location',
        'description',
        'benefits',
        'responsibility',
        'qualifications',
        'keywords',
        'experience',
        'company_name',
        'company_location',
        'company_website',
        'job_type_id',
        'status',            // if you have a status column
        'IsFeatured',        // if you have an IsFeatured column
    ];

    /**
     * Each JobListing “belongs to” exactly one User.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Each JobListing “belongs to” one Category.
     */
    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    /**
     * Each JobListing “belongs to” one JobType.
     */
    public function jobType()
    {
        return $this->belongsTo(\App\Models\JobType::class);
    }
}

