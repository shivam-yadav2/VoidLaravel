<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('number', 40)->unique();
            $table->string('token', 40)->unique(); // the client's link: /quote/{token}
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('client_name', 120);
            $table->string('client_company', 150)->nullable();
            $table->string('client_email', 190)->nullable();
            $table->string('client_phone', 30)->nullable();
            $table->string('client_gstin', 20)->nullable();
            $table->string('title', 160);
            $table->json('items'); // [{title, detail, qty, rate}]
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('gst_rate', 5, 2)->default(0);
            $table->text('terms')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable(); // first time the client opened it
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
