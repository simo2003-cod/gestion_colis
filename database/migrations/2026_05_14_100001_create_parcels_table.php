<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number', 32)->unique();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 32)->default('pending');

            $table->string('sender_name');
            $table->string('sender_email');
            $table->string('sender_phone', 32);
            $table->string('sender_address');
            $table->string('sender_city', 120);

            $table->string('receiver_name');
            $table->string('receiver_email');
            $table->string('receiver_phone', 32);
            $table->string('receiver_address');
            $table->string('receiver_city', 120);

            $table->decimal('weight_kg', 8, 2)->default(0);
            $table->string('dimensions', 64)->nullable();
            $table->string('service_type', 64)->default('standard');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};
