<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepositRequest;
use App\Http\Requests\UpdateDepositRequest;
use App\Models\Deposit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DepositController extends Controller
{
    public function index(Request $request): View
    {
        $query = Deposit::query()->with('user')->latest('deposit_date')->latest('id');

        if ($from = $request->input('from_date')) {
            $query->whereDate('deposit_date', '>=', $from);
        }

        if ($to = $request->input('to_date')) {
            $query->whereDate('deposit_date', '<=', $to);
        }

        $totalAmount = (float) (clone $query)->sum('amount');
        $perPage = per_page_limit();
        $deposits = $query->paginate($perPage)->withQueryString();

        return view('deposits.index', compact('deposits', 'totalAmount', 'perPage'));
    }

    public function create(): View
    {
        return view('deposits.create');
    }

    public function store(StoreDepositRequest $request): RedirectResponse
    {
        Deposit::create([
            ...$request->safe()->except(['slip_photo', 'remove_slip_photo']),
            'slip_photo' => $this->storeSlipPhoto($request->file('slip_photo')),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('deposits.index')
            ->with('success', 'Cash deposit recorded successfully.');
    }

    public function show(Deposit $deposit): View
    {
        $deposit->load('user');

        return view('deposits.show', compact('deposit'));
    }

    public function edit(Deposit $deposit): View
    {
        return view('deposits.edit', compact('deposit'));
    }

    public function update(UpdateDepositRequest $request, Deposit $deposit): RedirectResponse
    {
        $data = $request->safe()->except(['slip_photo', 'remove_slip_photo']);

        $data['slip_photo'] = $this->syncSlipPhoto(
            $deposit,
            $request->file('slip_photo'),
            $request->boolean('remove_slip_photo')
        );

        $deposit->update($data);

        return redirect()->route('deposits.index')
            ->with('success', 'Cash deposit updated successfully.');
    }

    public function slipPhoto(Deposit $deposit, string $path): Response
    {
        $decodedPath = Deposit::decodePhotoPath($path);

        if ($decodedPath === null || $decodedPath !== $deposit->slip_photo) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($decodedPath)) {
            abort(404);
        }

        return Storage::disk('public')->response($decodedPath);
    }

    private function storeSlipPhoto(?UploadedFile $file): ?string
    {
        if (! $file instanceof UploadedFile) {
            return null;
        }

        return $file->store('deposit-slips', 'public');
    }

    private function syncSlipPhoto(Deposit $deposit, ?UploadedFile $newFile, bool $remove): ?string
    {
        $path = $deposit->slip_photo;

        if ($remove && $path) {
            $this->deleteSlipPhoto($path);
            $path = null;
        }

        if ($newFile instanceof UploadedFile) {
            if ($path) {
                $this->deleteSlipPhoto($path);
            }

            $path = $this->storeSlipPhoto($newFile);
        }

        return $path;
    }

    private function deleteSlipPhoto(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
