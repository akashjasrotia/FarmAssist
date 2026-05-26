<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('farmer_queries', function (Blueprint $table) {
            $table->text('reply')->nullable();
            $table->foreignId('replied_by')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('farmer_queries', function (Blueprint $table) {
            $table->dropColumn('reply');
            $table->dropForeign(['replied_by']);
            $table->dropColumn('replied_by');
        });
    }
};
