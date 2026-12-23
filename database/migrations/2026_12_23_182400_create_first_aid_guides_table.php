<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('first_aid_guides', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('burn_type', 60);
            $table->text('short_description');
            $table->string('icon_name', 50)->default('local_fire_department');
            $table->string('color_hex', 15)->default('#DC2626');
            $table->json('steps');
            $table->json('do_not_list');
            $table->text('emergency_threshold')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('first_aid_guides');
    }
};
