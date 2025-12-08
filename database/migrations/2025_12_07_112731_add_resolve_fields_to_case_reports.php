<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('case_reports', function (Blueprint $table) {
            // Add resolution fields
            $table->text('resolution_notes')->nullable()->after('description');
            $table->timestamp('resolved_at')->nullable()->after('resolution_notes');
            $table->unsignedBigInteger('resolved_by')->nullable()->after('resolved_at');

            // If your table does NOT have status column, add it
            if (!Schema::hasColumn('case_reports', 'status')) {
                $table->string('status')->default('new')->after('assigned_officer_id');
            }
        });
    }

    public function down()
    {
        Schema::table('case_reports', function (Blueprint $table) {
            $table->dropColumn(['resolution_notes', 'resolved_at', 'resolved_by']);
        });
    }
};
