<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Magazine;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // ==========================
    // Admin Area
    // ==========================
    public function index()
    {
        $transactions = Transaction::with(['user', 'magazine'])
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));

    }

    public function create()
    {
        $users = User::all();
        $magazines = Magazine::all();
        return view('transactions.create', compact('users', 'magazines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'magazine_id' => 'required|exists:magazines,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string|max:255',
            'payment_status' => 'required|string|max:255',
        ]);

        $magazine = Magazine::findOrFail($request->magazine_id);

        $data = $request->all();
        $data['admin_fee'] = 2000; // contoh biaya admin tetap
        $data['total_price'] = ($magazine->price * $request->quantity) + $data['admin_fee'];

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function edit(Transaction $transaction)
    {
        $users = User::all();
        $magazines = Magazine::all();
        return view('transactions.edit', compact('transaction', 'users', 'magazines'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'magazine_id' => 'required|exists:magazines,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string|max:255',
            'payment_status' => 'required|string|max:255', // konsisten
        ]);

        $transaction->update($request->all());

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }

    public function restore($id)
    {
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->restore();

        return redirect()->route('transactions.index')->with('success', 'Transaction restored successfully.');
    }

    // ==========================
    // Sales Report & Chart Data (TAMBAHKAN DI SINI)
    // ==========================
    public function salesReport()
    {
        // Method untuk laporan penjualan (jika belum ada)
        return view('admin.reports.sales');
    }

    public function salesChartData(Request $request)
    {
        // Arahkan ke UserController karena method ada di sana
        $userController = new UserController();
        return $userController->getChartData($request);
    }

    public function salesChartDataByMonth($year, $month)
    {
        // Return data kosong atau sesuai kebutuhan
        return response()->json([
            'message' => 'Endpoint per bulan belum diimplementasi',
            'year' => $year,
            'month' => $month
        ]);
    }

    // ==========================
    // User Area
    // ==========================
    public function myMagazines()
    {
        $userId = auth()->id();

        $magazines = Transaction::with('magazine')
            ->where('user_id', $userId)
            ->where('payment_status', 'success')
            ->get()
            ->map(function ($trx) {
                return $trx->magazine;
            })
            ->unique('id') // hanya satu per majalah
            ->values();    // reset index

        return view('account.my-magazines', compact('magazines'));
    }

    public function buy($id)
    {
        $magazine = Magazine::findOrFail($id);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'magazine_id' => $magazine->id,
            'quantity' => 1,
            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'admin_fee' => 2000,
            'total_price' => $magazine->price + 2000,
        ]);

        return redirect()->route('transactions.payment', $transaction->id);
    }

    public function payment($id)
    {
        // Ambil transaksi beserta majalahnya
        $transaction = Transaction::with('magazine')->findOrFail($id);

        // Path ke file QRIS yang ada di public/images/qris.png
        $qrisImage = asset('images/qris.png');

        // Kirim data transaksi + path gambar QRIS ke view
        return view('transactions.payment', compact('transaction', 'qrisImage'));
    }

    public function confirm($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->payment_status = 'success';
        $transaction->save();

        return redirect()->route('transactions.result', $transaction->id);
    }

    public function result($id)
    {
        $transaction = Transaction::with('magazine')->findOrFail($id);
        return view('transactions.result', compact('transaction'));
    }
}