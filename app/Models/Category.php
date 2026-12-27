<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'level',
        'sort_order',
        'icon',
        'image',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Relationships
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    public function allDescendants()
    {
        return $this->children()->with('allDescendants');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Check if category is root level
     */
    public function isRoot()
    {
        return is_null($this->parent_id);
    }

    /**
     * Check if category has children
     */
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    /**
     * Get full path (breadcrumb)
     */
    public function getFullPathAttribute()
    {
        $path = collect([$this->name]);
        $parent = $this->parent;
        
        while ($parent) {
            $path->prepend($parent->name);
            $parent = $parent->parent;
        }
        
        return $path->implode(' > ');
    }

    /**
     * Get all course IDs from this category and its children
     */
    public function getAllCourseIds()
    {
        $categoryIds = collect([$this->id]);
        
        if ($this->children) {
            foreach ($this->children as $child) {
                $categoryIds = $categoryIds->merge($child->getAllCourseIds());
            }
        }
        
        return Course::whereIn('category_id', $categoryIds->unique())
            ->where('is_published', true)
            ->pluck('id');
    }

    /**
     * Get course count including children
     */
    public function getTotalCoursesCountAttribute()
    {
        return $this->getAllCourseIds()->count();
    }

    /**
     * Get level name
     */
    public function getLevelNameAttribute()
    {
        return match($this->level) {
            0 => 'Root',
            1 => 'Main Category',
            2 => 'Subcategory',
            3 => 'Sub-subcategory',
            default => 'Level ' . $this->level,
        };
    }

    /**
     * Build category tree
     */
    public static function buildTree($categories = null)
    {
        $categories = $categories ?: self::active()->ordered()->get();
        
        $rootCategories = $categories->whereNull('parent_id');
        $categoryMap = $categories->keyBy('id');
        
        foreach ($rootCategories as $category) {
            $category->buildChildren($categoryMap);
        }
        
        return $rootCategories;
    }

    /**
     * Build children recursively
     */
    private function buildChildren($categoryMap)
    {
        $this->children = $categoryMap->filter(function ($category) {
            return $category->parent_id === $this->id;
        })->values();
        
        foreach ($this->children as $child) {
            $child->buildChildren($categoryMap);
        }
    }

    /**
     * Get category tree as array
     */
    public function toArrayWithChildren()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'level' => $this->level,
            'sort_order' => $this->sort_order,
            'icon' => $this->icon,
            'image' => $this->image,
            'is_active' => $this->is_active,
            'courses_count' => $this->total_courses_count,
            'children' => $this->children ? $this->children->map->toArrayWithChildren() : [],
        ];
    }
}
