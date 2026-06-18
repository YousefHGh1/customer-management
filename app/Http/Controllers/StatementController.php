<?php

namespace App\Http\Controllers;

use App\Exports\StatementExport;
use App\Models\Customer;
use App\Services\StatementService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StatementController extends Controller
{
    public function show(Request $request, Customer $customer): View
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $statement = StatementService::build($customer, $from, $to);

        return view('customers.statement', [
            'customer' => $customer,
            'statement' => $statement,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function pdf(Request $request, Customer $customer): StreamedResponse
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $statement = StatementService::build($customer, $from, $to);

        $pdf = Pdf::loadView('customers.statement_pdf', [
            'customer' => $customer,
            'statement' => $statement,
            'from' => $from,
            'to' => $to,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream("statement-{$customer->id}.pdf");
    }

    public function excel(Request $request, Customer $customer): BinaryFileResponse
    {
        $from = $request->input('from');
        $to = $request->input('to');

        return Excel::download(
            new StatementExport($customer, $from, $to),
            "statement-{$customer->id}.xlsx"
        );
    }
}
