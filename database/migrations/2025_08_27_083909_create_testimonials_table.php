<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            // who added it (optional)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');                // reviewer name
            $table->string('role')->nullable();    // e.g., "Reader", "Book Blogger"
            $table->text('message');               // testimonial text
            $table->string('photo_path')->nullable(); // optional photo of reviewer

            $table->boolean('is_visible')->default(true); // show/hide
            $table->integer('position')->default(0);      // manual ordering
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
