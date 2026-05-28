<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',

        'problem_analysis',
        'system_requirements',
        'architecture_explanation',
        'diagram_description',
        'diagram_url',
        'report_file_url',

        'tech_stack',
        'repository_url',
        'demo_url',
        'thumbnail_url',
        'status',
        'progress_percent',
        'is_featured',
        'is_final_project',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'progress_percent' => 'integer',
        'is_featured' => 'boolean',
        'is_final_project' => 'boolean',
        'started_at' => 'date',
        'completed_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::saving(function (Project $project): void {
            if (blank($project->slug)) {
                $project->slug = Str::slug($project->title);
            }

            $project->slug = Str::slug($project->slug);
        });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeFinalProject(Builder $query): Builder
    {
        return $query->where('is_final_project', true);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'planning' => 'Planning',
            'in_progress' => 'In Progress',
            'testing' => 'Testing',
            'completed' => 'Completed',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}