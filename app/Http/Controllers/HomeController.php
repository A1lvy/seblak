<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Contracts\Support\Renderable;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index(): Renderable
    {
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');

        return view('home', compact('totalBarang', 'totalStok'));
    }
}
