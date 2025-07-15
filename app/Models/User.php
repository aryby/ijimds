<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is editor
     */
    public function isEditor(): bool
    {
        return $this->role === 'editor' || $this->role === 'admin';
    }

    /**
     * Check if user is reviewer
     */
    public function isReviewer(): bool
    {
        return $this->role === 'reviewer' || $this->role === 'editor' || $this->role === 'admin';
    }

    /**
     * Check if user can access author dashboard
     * Users can access author dashboard if they have author role OR if they have an author record
     */
    public function canAccessAuthorDashboard(): bool
    {
        return $this->role === 'author' || 
               $this->role === 'reviewer' || 
               $this->author !== null;
    }

    /**
     * Check if user can access reviewer dashboard
     * Users can access reviewer dashboard if they have reviewer role OR have reviewer assignments
     */
    public function canAccessReviewerDashboard(): bool
    {
        return $this->role === 'reviewer' || 
               $this->role === 'editor' || 
               $this->role === 'admin' ||
               $this->reviewerAssignments()->exists();
    }

    /**
     * Get the primary role for the user
     */
    public function getPrimaryRole(): string
    {
        return $this->role;
    }

    /**
     * Get all available roles for the user
     */
    public function getAvailableRoles(): array
    {
        $roles = [];
        
        // Add primary role
        $roles[] = $this->role;
        
        // Add additional roles based on conditions
        if ($this->canAccessAuthorDashboard() && $this->role !== 'author') {
            $roles[] = 'author';
        }
        
        if ($this->canAccessReviewerDashboard() && $this->role !== 'reviewer') {
            $roles[] = 'reviewer';
        }
        
        return array_unique($roles);
    }

    /**
     * Get dashboard route for a specific role
     */
    public function getDashboardRoute(string $role): string
    {
        switch ($role) {
            case 'admin':
            case 'editor':
                return 'admin.dashboard';
            case 'reviewer':
                return 'reviewer.dashboard';
            case 'author':
                return 'author.dashboard';
            default:
                return 'author.dashboard';
        }
    }

    /**
     * Check if user has any of the specified roles
     */
    public function hasRole($roles): bool
    {
        if (is_string($roles)) {
            $roles = explode('|', $roles);
        }
        
        return in_array($this->role, $roles);
    }

    public function reviewerAssignments()
    {
        return $this->hasMany(ReviewerSubmissionAssignment::class, 'reviewer_id');
    }

    public function reviewedSubmissions()
    {
        return $this->belongsToMany(Submission::class, 'reviewer_submission_assignments', 'reviewer_id', 'submission_id')
            ->withPivot(['editor_id', 'invited_at', 'agreed_at', 'review_due_at', 'recommendation', 'reviewer_comments', 'status'])
            ->withTimestamps();
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function author()
    {
        return $this->hasOne(Author::class);
    }
}
