<?php

namespace App\Http\Controllers;

use App\Models\Transaction; // <-- Pastikan ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Pastikan ini ada

class TransactionController extends Controller
{
    /**
     * Menampilkan dashboard utama (Landing Page).
     * Ini adalah inti integrasi: 1 Controller menyiapkan data untuk 
     * Bootstrap Cards, Chart.js, dan Bootstrap Table.
     * * Ini adalah fungsi 'Read' (utama) kita.
     */
    public function index()
    {
        // 1. Data untuk CRUD Table (Bootstrap)
        $transactions = Transaction::orderBy('date', 'desc')->get();

        // 2. Data untuk Statistik Cards (Bootstrap)
        $totalPemasukan = $transactions->where('type', 'Pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'Pengeluaran')->sum('amount');
        $saldoBersih = $totalPemasukan - $totalPengeluaran;

        // 3. Data untuk Grafik (Chart.js) - Doughnut Chart
        $doughnutData = [
            'labels' => ['Pemasukan', 'Pengeluaran'],
            'data' => [$totalPemasukan, $totalPengeluaran],
        ];

        // 4. Data untuk Grafik (Chart.js) - Bar Chart Bulanan
        $barData = Transaction::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(CASE WHEN type = "Pemasukan" THEN amount ELSE 0 END) as total_pemasukan'),
            DB::raw('SUM(CASE WHEN type = "Pengeluaran" THEN amount ELSE 0 END) as total_pengeluaran')
        )
        ->groupBy(DB::raw('MONTH(date)'))
        ->orderBy('month')
        ->get()
        ->map(function ($item) {
             // Menjadikan nama bulan agar lebih mudah dibaca di chart
            $item->month_name = date('F', mktime(0, 0, 0, $item->month, 10));
            return $item;
        });
        
        // Kirim semua data ke satu view
        return view('dashboard', [
            'transactions' => $transactions,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoBersih' => $saldoBersih,
            'doughnutData' => $doughnutData,
            'barData' => $barData,
        ]);
    }

    /**
     * Menyimpan data transaksi baru dari form modal.
     * Ini adalah fungsi 'Create' kita.
     */
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk
        $validatedData = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'type' => 'required|in:Pemasukan,Pengeluaran',
            'amount' => 'required|numeric|min:0',
        ]);

        // 2. Buat dan simpan data
        Transaction::create($validatedData);

        // 3. Kembali ke dashboard dengan pesan sukses
        return redirect()->route('transactions.dashboard')
                         ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    /**
     * Mengambil data satu transaksi (biasanya untuk modal 'Edit').
     * Ini adalah bagian dari 'Read' (by ID) dan akan di-request via JavaScript.
     */
    public function show(Transaction $transaction)
    {
        // Kita kembalikan data sebagai JSON
        // Ini akan digunakan oleh JavaScript untuk mengisi form 'Edit'
        return response()->json($transaction);
    }

    /**
     * Memperbarui data transaksi yang ada.
     * Ini adalah fungsi 'Update' kita.
     */
    public function update(Request $request, Transaction $transaction)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'type' => 'required|in:Pemasukan,Pengeluaran',
            'amount' => 'required|numeric|min:0',
        ]);

        // 2. Update data transaksi yang ada
        $transaction->update($validatedData);

        // 3. Kembali ke dashboard dengan pesan sukses
        return redirect()->route('transactions.dashboard')
                         ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Menghapus data transaksi.
     * Ini adalah fungsi 'Delete' kita.
     */
    public function destroy(Transaction $transaction)
    {
        // 1. Hapus data
        $transaction->delete();

        // 2. Kembali ke dashboard dengan pesan sukses
        return redirect()->route('transactions.dashboard')
                         ->with('success', 'Transaksi berhasil dihapus.');
    }
}