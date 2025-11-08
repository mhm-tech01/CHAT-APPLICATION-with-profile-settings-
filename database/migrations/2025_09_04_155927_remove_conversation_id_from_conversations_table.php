<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up()
    {
        Schema::table('conversations', function (Blueprint $table) {
            try {
            $table->dropForeign(['conversation_id']);
        } catch (\Exception $e) {
            // SQLite might not support dropForeign, ignore if it fails
        }

        // Now drop the column
        if (Schema::hasColumn('conversations', 'conversation_id')) {
            $table->dropColumn('conversation_id');
        }
        });
    }

    public function down()
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->foreignId('conversation_id')->nullable()->constrained()->onDelete('cascade');
        });
    }
};
