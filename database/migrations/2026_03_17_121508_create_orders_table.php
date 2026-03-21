<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Src\Http\Enum\OrderStatusEnum;
use Src\Http\Enum\FuelTypeEnum;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->foreignId('petrol_station_id')
                ->nullable()
                ->constrained('petrol_stations')
                ->nullOnDelete();
                
            $table->enum(
                'fuel_type',
                array_column(FuelTypeEnum::cases(), 'value')
            );
            $table->decimal('quantity', 8, 2);

            $table->decimal('price_per_liter', 8, 2);
            $table->decimal('total_price', 10, 2);

            $table->text('delivery_address');
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);

            $table->enum(
                'status',
                array_column(OrderStatusEnum::cases(), 'value')
            )->default(OrderStatusEnum::PENDING->value);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
