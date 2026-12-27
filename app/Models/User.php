<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'organization_id',
        'branch_id',
        'department_id',
        'phone',
        'avatar',
        'bio',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'country',
        'postal_code',
        'website',
        'linkedin',
        'twitter',
        'facebook',
        'instagram',
        'is_active',
        'last_login_at',
        'email_verified_at',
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
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'date_of_birth' => 'date',
        ];
    }

    // Relationships
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable')->latest();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courses()
    {
        return $this->instructorCourses();
    }

    public function instructorCourses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'instructor_id');
    }

    public function virtualClasses()
    {
        return $this->hasMany(VirtualClass::class, 'instructor_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot(['status', 'progress_percentage', 'enrolled_at', 'completed_at'])
            ->wherePivot('status', 'active');
    }

    public function completedCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot(['status', 'progress_percentage', 'enrolled_at', 'completed_at'])
            ->wherePivot('status', 'completed');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * All role slugs of this user: the main role (role_id) plus any extra
     * roles in user_roles. Queried fresh, so a role change applies at once.
     */
    public function roleSlugs(): \Illuminate\Support\Collection
    {
        return Role::query()
            ->where(fn ($query) => $query
                ->whereKey($this->role_id)
                ->orWhereIn('id', $this->roles()->select('roles.id')))
            ->pluck('slug');
    }

    // Role methods
    public function hasRole($role)
    {
        $slug = is_object($role) ? $role->slug : $role;

        return is_string($slug) && $this->roleSlugs()->contains($slug);
    }

    public function isAdmin()
    {
        return $this->hasRole('admin') || $this->hasRole('super_admin');
    }

    public function isInstructor()
    {
        return $this->hasRole('instructor');
    }

    public function isStudent()
    {
        return $this->hasRole('student');
    }

    public function hasAnyRole(...$roles)
    {
        $roles = collect($roles)->flatten();
        return $this->roleSlugs()->intersect($roles)->isNotEmpty();
    }

    public function hasAllRoles($roles)
    {
        $roles = (array) $roles;
        foreach ($roles as $role) {
            if (!$this->hasRole($role)) {
                return false;
            }
        }
        return true;
    }

    public function hasPermission($permission)
    {
        // Check direct permissions
        if ($this->permissions()->where('slug', $permission)->exists()) {
            return true;
        }

        // Check permissions via roles
        return $this->getPermissionsViaRoles()->contains('slug', $permission);
    }

    public function getPermissionsViaRoles()
    {
        return Role::with('permissions')->whereIn('slug', $this->roleSlugs())->get()
            ->pluck('permissions')->flatten()->unique('id');
    }

    public function getRoleNameAttribute()
    {
        $roleHierarchy = ['super_admin', 'admin', 'instructor', 'student'];
        $userRoles = $this->roles()->pluck('slug')->toArray();

        foreach ($roleHierarchy as $role) {
            if (in_array($role, $userRoles)) {
                return str_replace('_', ' ', $role) === 'super admin' ? 'admin' : $role;
            }
        }

        return $this->role?->slug;
    }

    public function getProgressStats()
    {
        $enrollments = $this->enrollments();
        $averageProgress = $enrollments->avg('progress_percentage') ?? 0;
        
        return [
            'average_progress' => round($averageProgress, 1),
            'total_enrollments' => $enrollments->count(),
            'completed_courses' => $this->completedCourses()->count(),
            'in_progress' => $enrollments->where('status', 'active')->count()
        ];
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && preg_match('#^https?://#i', $this->avatar)) {
            return $this->avatar;
        }

        return app(\App\Services\MediaService::class)->publicUrl($this->avatar, '/images/default-avatar.png');
    }

    public function isOnline()
    {
        return $this->last_login_at && $this->last_login_at->gt(now()->subMinutes(5));
    }

    public function getLastLoginAttribute()
    {
        return $this->last_login_at ? $this->last_login_at->diffForHumans() : 'Never';
    }

    /**
     * Get recommended courses for the user
     */
    public function getRecommendedCourses($limit = 6)
    {
        // Simple recommendation based on enrolled courses
        $enrolledCategories = $this->enrolledCourses()
            ->with('category')
            ->get()
            ->pluck('category.name')
            ->filter()
            ->unique();

        return Course::with(['category', 'instructor'])
            ->where('is_published', true)
            ->whereIn('category_id', function($query) use ($enrolledCategories) {
                return $query->select('categories.id')
                    ->from('categories')
                    ->whereIn('categories.name', $enrolledCategories);
            })
            ->whereNotIn('courses.id', $this->enrolledCourses()->pluck('courses.id'))
            ->limit($limit)
            ->get();
    }
}
