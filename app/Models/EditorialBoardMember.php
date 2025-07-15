<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EditorialBoardMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'affiliation',
        'country',
        'role',
        'specialization',
        'scopus_link',
        'website_link',
        'orcid_link',
        'email',
        'bio',
        'profile_image',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeByRoleOrdered($query, $role)
    {
        return $query->where('role', $role)->orderBy('sort_order')->orderBy('name');
    }

    // Relationships
    public function getFullAffiliationAttribute()
    {
        return $this->affiliation . ', ' . $this->country;
    }
}
