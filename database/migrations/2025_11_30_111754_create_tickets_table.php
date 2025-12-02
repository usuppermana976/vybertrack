<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // File: database/migrations/xxxx_xx_xx_create_tickets_table.php

public function up()
{
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->text('description');
        $table->string('image')->nullable();
        
        // Pastikan 'rejected' ada di sini
        $table->enum('status', ['open', 'development', 'resolved', 'closed', 'rejected'])->default('open');
        
        $table->enum('priority', ['low', 'medium', 'high', 'critical']);
        
        // Pastikan admin_note ada di sini
        $table->text('admin_note')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
