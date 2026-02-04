<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('venda_produto', function (Blueprint $table) {
            $table->id();
            
            // Chave estrangeira para a tabela 'vendas'
            // Se uma venda for apagada, os registros aqui também são.
            $table->foreignId('venda_id')->constrained()->onDelete('cascade');
            
            // Chave estrangeira para a tabela 'produtos'
            // Se um produto for apagado, os registros aqui também são.
            $table->foreignId('produto_id')->constrained()->onDelete('cascade');
            
            // Quantidade deste produto nesta venda específica
            $table->integer('quantidade');
            
            // Preço do produto NO MOMENTO da venda (o preço pode mudar no futuro)
            $table->decimal('preco_unitario', 10, 2);
            
            // Subtotal (quantidade * preco_unitario) para facilitar consultas
            $table->decimal('subtotal', 10, 2);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venda_produto');
    }
};