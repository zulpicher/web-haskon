<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('correspondences', function (Blueprint $table) {
            $table->id();
            $table->string('category', 40)->index();
            $table->unsignedInteger('sequence_number');
            $table->string('reference_no', 180)->index();

            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->string('project_code', 100)->nullable()->index();
            $table->string('client_name', 200)->nullable();
            $table->string('contractor_name', 200)->nullable();

            $table->date('document_date')->index();
            $table->date('incoming_date')->nullable();
            $table->string('delivery_method', 30)->nullable();
            $table->string('attention', 255)->nullable();
            $table->text('subject');

            $table->string('track_status', 30)->nullable()->index();
            $table->string('external_ref', 180)->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('creator_initials', 20)->nullable()->index();

            $table->boolean('is_void')->default(false)->index();
            $table->string('void_reason', 500)->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();

            $table->boolean('is_legacy')->default(false)->index();
            $table->string('legacy_table', 50)->nullable()->index();
            $table->timestamps();

            $table->index(['category', 'sequence_number'], 'corr_cat_seq_idx');
            $table->index(['category', 'project_code', 'sequence_number'], 'corr_cat_prj_seq_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('correspondences');
    }
};
