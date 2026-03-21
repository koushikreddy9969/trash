<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Src\Http\Enum\AssignmentStatusEnum;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rider_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('rider_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('rider_lat', 10, 7);
            $table->decimal('rider_lng', 10, 7);

            $table->decimal('distance_km', 8, 2);

            $table->enum(
                'status',
                array_column(AssignmentStatusEnum::cases(), 'value')
            )->default(AssignmentStatusEnum::PENDING->value);

            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rider_assignments');
    }
};