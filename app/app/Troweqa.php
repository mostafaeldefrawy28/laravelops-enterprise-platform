<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Model representing an uploaded «ترويقة» episode.
 *
 * Each record stores a human‑readable title and the filename of the
 * uploaded video relative to the storage disk. By marking the
 * `title` and `video` columns as fillable, mass assignment via
 * `Troweqa::create([...])` is allowed in the controller.
 */
class Troweqa extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'video',
    ];
}
