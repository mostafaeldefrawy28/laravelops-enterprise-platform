<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the comments table.
 *
 * This migration defines a simple comments table that stores the
 * visitor's name and comment body alongside a reference to the
 * associated blog post.  The table also includes the standard
 * created_at and updated_at timestamp columns.  A foreign key
 * constraint ensures referential integrity back to the blog table.
 */
class CreateCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->bigIncrements('id');
            // Foreign key to the blog the comment belongs to
            $table->unsignedBigInteger('blog_id');
            $table->string('name');
            $table->text('comment');
            $table->timestamps();

            $table->foreign('blog_id')
                ->references('id')
                ->on('blog')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('comments');
    }
}