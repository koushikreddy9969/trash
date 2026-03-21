<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Src\Http\Enum\VehicleTypeEnum;
use Src\Http\Enum\RiderStatusEnum;
use Src\Http\Enum\AvailabilityStatusEnum;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('name');
            
            $table->string('vehicle_name');
            $table->string('vehicle_number');

            $table->string('license_number');
            $table->string('license_document')->nullable();
            $table->string('rc_document')->nullable();
            $table->string('insurance_document')->nullable();

            $table->enum(
                'availability_status',
                array_column(AvailabilityStatusEnum::cases(), 'value')
            )->default(AvailabilityStatusEnum::OFFLINE->value);

            $table->enum(
                'rider_status',
                array_column(RiderStatusEnum::cases(), 'value')
            )->default(RiderStatusEnum::PENDING->value);

            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();

            $table->foreignId('current_order_id')
                ->nullable()
                ->constrained('orders')
                ->nullOnDelete();

            $table->timestamp('last_active_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riders');
    }
};