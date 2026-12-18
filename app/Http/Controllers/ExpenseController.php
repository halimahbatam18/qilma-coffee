<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    // Menampilkan data pengeluaran dan filter periode
    public function index(Request $request)
    {
        $period = $request->query('period', 'weekly');

        if (!in_array($period, ['daily', 'weekly', 'monthly'])) {
            $period = 'weekly';
        }

        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        try {
            if (
                $period === 'monthly' &&
                preg_match('/^\d{4}-\d{2}$/', $selectedDate)
            ) {
                $date = Carbon::createFromFormat('!Y-m', $selectedDate);
            } else {
                $date = Carbon::parse($selectedDate);
            }
        } catch (\Exception $e) {
            $date = now();
            $selectedDate = now()->format('Y-m-d');
        }

        // Menentukan rentang tanggal
        if ($period === 'daily') {
            $startDate = $date->copy()->startOfDay();
            $endDate = $date->copy()->endOfDay();
            $periodLabel = 'Pengeluaran Harian';

        } elseif ($period === 'monthly') {
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
            $periodLabel = 'Pengeluaran Bulanan';

        } else {
            $startDate = $date->copy()->startOfWeek();
            $endDate = $date->copy()->endOfWeek();
            $periodLabel = 'Pengeluaran Mingguan';
        }

        // Data transaksi sesuai periode
        $expenses = Expense::whereBetween('tanggal', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->latest('tanggal')->get();

        // Total pengeluaran sesuai periode
        $periodExpense = Expense::whereBetween('tanggal', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->sum('jumlah');

        // Total seluruh pengeluaran
        $totalExpense = Expense::sum('jumlah');

        // Total berdasarkan kategori
        $categoryTotals = Expense::whereBetween('tanggal', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
            ->selectRaw('kategori, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('admin.expenses.index', compact(
            'expenses',
            'period',
            'selectedDate',
            'periodLabel',
            'periodExpense',
            'totalExpense',
            'categoryTotals'
        ));
    }

    // Form tambah pengeluaran
    public function create()
    {
        return view('admin.expenses.create');
    }

    // Menyimpan pengeluaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    // Form edit pengeluaran
    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    // Memperbarui pengeluaran
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    // Menghapus pengeluaran
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }
}