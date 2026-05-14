<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixMissingBookFieldsInContentTable extends Migration
{
    public function up()
    {
        Schema::table("content", function (Blueprint $table) {
            if (!Schema::hasColumn("content", "purchase_link")) {
                $table->string("purchase_link")->nullable();
            }
            if (!Schema::hasColumn("content", "read_link")) {
                $table->string("read_link")->nullable();
            }
            if (!Schema::hasColumn("content", "book_pdf")) {
                $table->string("book_pdf")->nullable();
            }
            if (!Schema::hasColumn("content", "book_cover")) {
                $table->string("book_cover")->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table("content", function (Blueprint $table) {
            if (Schema::hasColumn("content", "purchase_link")) {
                $table->dropColumn("purchase_link");
            }
            if (Schema::hasColumn("content", "read_link")) {
                $table->dropColumn("read_link");
            }
            if (Schema::hasColumn("content", "book_pdf")) {
                $table->dropColumn("book_pdf");
            }
            if (Schema::hasColumn("content", "book_cover")) {
                $table->dropColumn("book_cover");
            }
        });
    }
}
