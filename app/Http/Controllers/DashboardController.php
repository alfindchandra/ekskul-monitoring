<?php


namespace App\Http\Controllers;

use App\Models\Ekstrakulikuler;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ekskuls = Ekstrakulikuler::all();
        return view('dashboard', compact('ekskuls'));
    }
}