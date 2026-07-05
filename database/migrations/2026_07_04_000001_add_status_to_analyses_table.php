<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('analyses', function (Blueprint $table) {
            // Status tracks where in the pipeline the analysis is
            // pending = record created, upload not started
            // uploading = chunks being sent to server
            // processing = file merged, AI detection running
            // done = AI detection complete
            // failed = something went wrong
            $table->string('status')->default('done')->after('id');

            // Stores the server-side merged temp file path for resumable AI processing
            $table->string('temp_path')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('analyses', function (Blueprint $table) {
            $table->dropColumn(['status', 'temp_path']);
        });
    }
};
