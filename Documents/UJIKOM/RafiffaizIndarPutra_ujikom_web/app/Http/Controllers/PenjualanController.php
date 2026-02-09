<?php 
 
namespace App\Http\Controllers; 
 
use App\Models\Penjualan; 
use App\Models\Pelanggan; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Log; 
 
class PenjualanController extends Controller 
{ 
    public function index() 
    { 
        $penjualan = Penjualan::with('pelanggan')->orderBy('created_at', 'desc')->get(); 
        return view('penjualan.index', compact('penjualan')); 
    } 
 
    public function create() 
    { 
        $pelanggans = Pelanggan::all(); 
        return view('penjualan.create', compact('pelanggans')); 
    } 
 
    public function store(Request $request) 
    { 
        try { 
            // Validasi 
            $validated = $request->validate([ 
                'TanggalPenjualan' => 'required|date', 
                'TotalHarga'       => 'required|numeric|min:0',  
            ]); 
 
            // Simpan data 
            $penjualan = Penjualan::create([ 
                'TanggalPenjualan' => $validated['TanggalPenjualan'], 
                'TotalHarga'       => $validated['TotalHarga'], 
            ]); 
 
            // Log untuk debugging 
            Log::info('Penjualan berhasil disimpan', ['id' => $penjualan->PenjualanID]); 
 
            return redirect()->route('penjualan.index') 
                           ->with('success', 'Data penjualan berhasil ditambahkan'); 
                            
        } catch (\Exception $e) { 
            // Log error 
            Log::error('Error saat menyimpan penjualan: ' . $e->getMessage()); 
             
            return redirect()->back() 
                           ->withInput() 
                           ->with('error', 'Gagal menyimpan data: ' . $e->getMessage()); 
        } 
    } 
 
    public function show($id) 
    { 
        $penjualan = Penjualan::with('pelanggan')->findOrFail($id); 
        return view('penjualan.show', compact('penjualan')); 
    } 
}