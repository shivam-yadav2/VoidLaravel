<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->date('next_call_on')->nullable()->index()->after('status');
        });

        // What was said and what changed, newest first on the lead's page.
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_event')->default(false); // written by the system, e.g. a stage change
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_notes');
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['next_call_on']);
            $table->dropColumn(['phone', 'next_call_on']);
        });
    }
};
