<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Comment model
 *
 * Represents a visitor's comment on a blog post.  A comment belongs to
 * a single blog via the blog_id foreign key.  The $fillable
 * definition allows mass assignment for the name, comment body and
 * associated blog ID.
 */
class Comment extends Model
{
    protected $table = 'comments';

    protected $fillable = [
        'blog_id',
        'name',
        'comment',
    ];

    /**
     * Define relationship back to the Blog model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function blog()
    {
        return $this->belongsTo(Blogs::class, 'blog_id');
    }
}