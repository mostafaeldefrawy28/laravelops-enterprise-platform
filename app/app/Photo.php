<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Photo model representing an image within an album.
 */
class Photo extends Model
{
    protected $fillable = ['album_id', 'title', 'image'];

    /**
     * Get the album that owns the photo.
     */
    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}