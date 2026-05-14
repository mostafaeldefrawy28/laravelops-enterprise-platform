<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Album model representing a photo gallery folder.
 */
class Album extends Model
{
    protected $fillable = ['name'];

    /**
     * Get the photos for the album.
     */
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}