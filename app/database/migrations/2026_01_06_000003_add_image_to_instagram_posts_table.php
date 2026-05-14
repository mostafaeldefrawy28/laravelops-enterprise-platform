<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddImageToInstagramPostsTable extends Migration
{
    public function up()
    {
        Schema::table('instagram_posts', function (Blueprint $table) {
            // Project uses an older Laravel version; keep it compatible.
            if (!Schema::hasColumn('instagram_posts', 'image')) {
                $table->text('image')->nullable()->after('url');
            }
        });
    }

    public function down()
    {
        Schema::table('instagram_posts', function (Blueprint $table) {
            if (Schema::hasColumn('instagram_posts', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
}
