<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->foreignId('document_type_id')->nullable()->after('resident_id')->constrained('document_types')->nullOnDelete();
            $table->foreignId('requested_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->after('requested_by')->constrained('users')->nullOnDelete();
            $table->foreignId('released_by')->nullable()->after('approved_by')->constrained('users')->nullOnDelete();
            $table->timestamp('requested_at')->nullable()->after('purpose');
            $table->text('remarks')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('document_type_id');
            $table->dropConstrainedForeignId('requested_by');
            $table->dropConstrainedForeignId('approved_by');
            $table->dropConstrainedForeignId('released_by');
            $table->dropColumn(['requested_at', 'remarks']);
        });
    }
};
