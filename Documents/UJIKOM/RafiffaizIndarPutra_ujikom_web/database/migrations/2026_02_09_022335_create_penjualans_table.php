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
        Schema::create('penjualans', function (Blueprint $table) { 
            $table->id('PenjualanID'); 
            $table->string('NoTelepon',15); 
            $table->date('TanggalPenjualan'); 
            
 
            $table->unsignedBigInteger('PelangganID'); 
            $table->foreign('PelangganID') 
                  ->references('PelangganID') // ⚠️ dibenerin (ID besar) 
                  ->on('pelanggans') 
                  ->onDelete('cascade'); 
 
            $table->timestamps(); 
        }); 
    } 
 
    /** 
     * Reverse the migrations. 
     */ 
    public function down(): void 
    { 
        Schema::dropIfExists('penjualans'); 
    } 
}; 