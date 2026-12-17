<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewShipmentRequest;
use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(): View
    {
        $shipments = Shipment::with('documents')->latest()->get();

        return view('shipments.index', compact('shipments'));
    }

    public function create(): View
    {
        return view('shipments.create');
    }

    public function store(NewShipmentRequest $request): RedirectResponse
    {
        $paths = [];

        try {
            DB::transaction(function () use ($request, &$paths) {
                $shipment = Shipment::create($request->safe()->except('documents'));

                foreach ($request->file('documents') ?? [] as $file) {
                    $extension = match ($file->getMimeType()) {
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp',
                        'application/pdf' => 'pdf',
                        'application/msword' => 'doc',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                        default => throw ValidationException::withMessages(['documents' => 'Unsupported document type.']),
                    };

                    $name = bin2hex(random_bytes(16)).'.'.$extension;
                    $path = $file->storeAs("documents/{$shipment->id}", $name, 'public');

                    if ($path === false) {
                        throw ValidationException::withMessages(['documents' => 'Could not save the document.']);
                    }

                    $paths[] = $path;
                    $shipment->documents()->create(['document_name' => $name]);
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($paths);
            throw $exception;
        }

        return redirect()->route('shipments.index');
    }

    public function show(Shipment $shipment): View
    {
        $shipment->load('documents');

        return view('shipments.show', compact('shipment'));
    }
}
