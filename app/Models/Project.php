<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = [
        'name', 'description', 'tags', 'gradient', 'image_path',
        'url', 'github_url', 'status', 'sort_order',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function getPreviewUrlAttribute(): ?string
    {
        if (!empty($this->image_path)) {
            return Storage::url($this->image_path);
        }

        if (!empty($this->github_url) && str_contains($this->github_url, 'github.com')) {
            $path = trim((string) (parse_url($this->github_url, PHP_URL_PATH) ?? ''), '/');
            $path = preg_replace('/\.git$/', '', $path);
            if ($path !== '') {
                return "https://opengraph.githubassets.com/1/{$path}";
            }
        }

        $target = $this->url ?: $this->github_url;
        if (!empty($target)) {
            return 'https://image.thum.io/get/width/800/crop/480/noanimate/' . $target;
        }

        return null;
    }
}
