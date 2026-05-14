<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBookFieldsToContentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('content', function (Blueprint $table) {
            // Link to purchase the book (optional).  If provided, a "Buy Book" button will
            // appear on the book detail page and direct visitors to this URL.
            $table->string('purchase_link')->nullable()->after('image');

            // Link to read the book online.  When set, clicking the "Read Book" button will
            // navigate directly to this URL instead of opening a PDF.
            $table->string('reading_link')->nullable()->after('purchase_link');

            // Uploaded PDF of the book.  If present and no reading_link is set, clicking the
            // "Read Book" button will open this PDF in a new tab.  The file is stored on
            // the public disk alongside other content images.
            $table->string('reading_pdf')->nullable()->after('reading_link');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('content', function (Blueprint $table) {
            $table->dropColumn(['purchase_link','reading_link','reading_pdf']);
        });
    }
}