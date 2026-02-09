<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model; 
 
class Penjualan extends Model 
{ 
    protected $table = 'penjualans'; 
    protected $primaryKey = 'PenjualanID'; 
 
    public $incrementing = true; 
    protected $keyType = 'int'; 
    public $timestamps = true; 
 
    protected $fillable = [ 
        'TanggalPenjualan', 
        'TotalHarga', 
       
    ]; 
 
    /** 
     * Relasi ke Pelanggan 
     */ 
    public function pelanggan() 
    { 
        return $this->belongsTo(Pelanggan::class, 'PelangganID'); 
    } 
 

} 