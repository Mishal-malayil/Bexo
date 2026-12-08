
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('order_number')->unique();

            $table->string('customer_name');
            $table->string('phone');
            $table->string('email')->nullable();

            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode');

            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping_charge', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);

            $table->string('payment_method')->default('COD');
            $table->string('payment_status')->default('pending');
            $table->string('order_status')->default('placed');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
