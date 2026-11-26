<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ContactExportController extends Controller
{
    public function export()
    {
        $contacts = Auth::user()
            ->contacts()
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('contacts.pdf', compact('contacts'));

        return $pdf->download('minha-agenda.pdf');
    }
}
