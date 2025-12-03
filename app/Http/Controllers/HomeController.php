<?php

namespace App\Http\Controllers;

use App\Models\Magazine;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
public function index(Request $request)
{
    $categories = Category::all();

    // Filter by category
    if ($request->category_id) {
        $magazines = Magazine::where('category_id', $request->category_id)->get();
    } else {
        $magazines = Magazine::all();
    }

    // Majalah terbaru (ambil 4 terakhir)
    $latestMagazines = Magazine::latest()->take(4)->get();

    // Majalah best seller (berdasarkan jumlah transaksi)
    $bestSellerMagazines = Magazine::withCount('transactions')
        ->orderBy('transactions_count', 'desc')
        ->take(4)
        ->get();

    return view('home', compact(
        'magazines',
        'categories',
        'latestMagazines',
        'bestSellerMagazines'
    ));
}
}
