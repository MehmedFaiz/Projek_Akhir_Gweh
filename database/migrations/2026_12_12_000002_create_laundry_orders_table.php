<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('laundry_orders', function(Blueprint $table){
  $table->id(); $table->string('order_code',30)->unique(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('laundry_service_id')->constrained('laundry_services')->restrictOnDelete();
  $table->string('customer_name'); $table->string('customer_phone',25); $table->text('pickup_address'); $table->decimal('weight_kg',7,2); $table->unsignedInteger('price_per_kg'); $table->unsignedBigInteger('total_price'); $table->text('notes')->nullable(); $table->string('status',20)->default('pending'); $table->date('pickup_date')->nullable(); $table->timestamps(); $table->index(['user_id','created_at']); $table->index('status');
 }); }
 public function down(): void { Schema::dropIfExists('laundry_orders'); }
};
