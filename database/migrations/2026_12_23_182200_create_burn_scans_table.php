<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('burn_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('case_title');
            $table->string('burn_cause', 60);
            $table->string('body_location', 60);
            $table->string('image_path')->nullable();
            $table->string('burn_degree', 30)->index();
            $table->string('burn_degree_label');
            $table->string('estimated_depth', 60);
            $table->decimal('tbsa_percentage', 5, 2)->default(1.50);
            $table->string('scarring_risk', 60);
            $table->unsignedTinyInteger('confidence_score')->default(90);
            $table->unsignedTinyInteger('healing_progress')->default(15);
            $table->boolean('infection_signs')->default(false);
            $table->boolean('is_critical')->default(false)->index();
            $table->string('status', 30)->default('under_observation')->index();
            $table->text('ai_summary');
            $table->text('reassurance_note');
            $table->json('first_aid_steps');
            $table->json('warnings');
            $table->text('doctor_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('burn_scans');
    }
};
