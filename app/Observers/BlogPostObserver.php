<?php

namespace App\Observers;

use App\Models\BlogPost;
use Illuminate\Support\Facades\Storage;

class BlogPostObserver
{
    /**
     * Handle the BlogPost "updated" event.
     */
    public function updated(BlogPost $blogPost): void
    {
        // Check if image was changed and delete old file
        if ($blogPost->isDirty('image_url')) {
            $oldImage = $blogPost->getOriginal('image_url');
            $this->deleteImageFile($oldImage);
        }
    }

    /**
     * Handle the BlogPost "deleted" event.
     */
    public function deleted(BlogPost $blogPost): void
    {
        $this->deleteImageFile($blogPost->image_url);
    }

    /**
     * Handle the BlogPost "force deleted" event.
     */
    public function forceDeleted(BlogPost $blogPost): void
    {
        $this->deleteImageFile($blogPost->image_url);
    }

    /**
     * Delete image file if it exists and is not an external URL
     */
    private function deleteImageFile(?string $imagePath): void
    {
        if ($imagePath && !filter_var($imagePath, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
