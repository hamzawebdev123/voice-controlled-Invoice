<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Info;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InfoController extends Controller
{
    public function index()
{
    $invoices = Info::where('user_id', Auth::id())->latest()->get();
    return view('info.index', compact('invoices'));
}

public function store(Request $request)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'item'   => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
    ]);

    Info::create([
        'user_id' => Auth::id(),
        'name'    => $request->name,
        'item'    => $request->item,
        'amount'  => $request->amount,
    ]);

    return redirect()->back()->with('success', 'Invoice saved successfully!');
}

public function generatePDF()
{
    $invoices = Info::where('user_id', Auth::id())->latest()->get();
    $pdf = Pdf::loadView('info.pdf', compact('invoices'));
    return $pdf->download('invoices.pdf');
}
}
