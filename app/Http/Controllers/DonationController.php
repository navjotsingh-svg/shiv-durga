<?php

namespace App\Http\Controllers;

use App\Exports\DonationsExport;
use App\Exports\DonationsTemplateExport;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\UpdateDonationRequest;
use App\Imports\DonationsImport;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Donation::query()->latest('donation_date')->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('donor_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('flat_no', 'like', "%{$search}%")
                    ->orWhere('book_receipt_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhere('collection_by', 'like', "%{$search}%");
            });
        }

        if ($from = $request->input('from_date')) {
            $query->whereDate('donation_date', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('donation_date', '<=', $to);
        }

        if ($festival = $request->input('festival')) {
            $query->where('festival', $festival);
        }

        $totalAmount = (clone $query)->sum('amount');
        $perPage = per_page_limit();
        $donations = $query->paginate($perPage)->withQueryString();

        return view('donations.index', compact('donations', 'totalAmount', 'perPage'));
    }

    public function create(): View
    {
        return view('donations.create');
    }

    public function store(StoreDonationRequest $request): RedirectResponse
    {
        Donation::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('donations.index')
            ->with('success', 'Donation recorded successfully.');
    }

    public function show(Donation $donation): View
    {
        $donation->load('user');

        return view('donations.show', compact('donation'));
    }

    public function receipt(Donation $donation): Response
    {
        $donation->load('user');

        $pdf = Pdf::loadView('donations.receipt-pdf', compact('donation'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($donation->receiptFilename());
    }

    public function recordWhatsappShare(Donation $donation): JsonResponse
    {
        $donation->increment('whatsapp_share_count');

        return response()->json([
            'count' => $donation->fresh()->whatsapp_share_count,
        ]);
    }

    public function edit(Donation $donation): View
    {
        return view('donations.edit', compact('donation'));
    }

    public function update(UpdateDonationRequest $request, Donation $donation): RedirectResponse
    {
        $donation->update($request->validated());

        return redirect()->route('donations.index')
            ->with('success', 'Donation updated successfully.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        $donation->delete();

        return redirect()->route('donations.index')
            ->with('success', 'Donation deleted successfully.');
    }

    public function importForm(): View
    {
        return view('donations.import');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $import = new DonationsImport($request->user()->id);
        Excel::import($import, $request->file('file'));

        $message = "{$import->imported} donation(s) imported successfully.";

        if ($import->skipped > 0) {
            $message .= " {$import->skipped} row(s) skipped.";
        }

        if ($import->createdFestivals !== []) {
            $message .= ' New events added: '.implode(', ', array_keys($import->createdFestivals)).'.';
        }

        $redirect = redirect()->route('donations.index')->with('success', $message);

        if ($import->errors !== []) {
            $redirect->with('import_errors', $import->errors);
        }

        return $redirect;
    }

    public function downloadTemplate(): BinaryFileResponse
    {
        return Excel::download(new DonationsTemplateExport, 'donations_bulk_import_template.xlsx');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $query = Donation::query()->latest('donation_date')->latest('id');

        if ($from = $request->input('from_date')) {
            $query->whereDate('donation_date', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('donation_date', '<=', $to);
        }

        if ($festival = $request->input('festival')) {
            $query->where('festival', $festival);
        }

        return Excel::download(new DonationsExport($query->get()), 'donations_export.xlsx');
    }
}
