<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    public function create(): View
    {
        return view('documents.form');
    }

    public function index(): View
    {
        $documents = Document::query()->latest()->simplePaginate(20);

        return view('documents.index', compact('documents'));
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $sig = $data['signature_cms'] ?? null;
        if ($sig !== null && $sig === '') {
            $sig = null;
        }

        Document::query()->create([
            'fio' => $data['fio'],
            'iin' => $data['iin'],
            'doc_date' => $data['doc_date'],
            'body' => $data['body'],
            'signature_cms' => $sig,
        ]);

        return redirect()
            ->route('documents.index')
            ->with('status', 'Документ сохранён'.($sig ? ' с подписью ЭЦП.' : ' без подписи.'));
    }

    public function pdf(StoreDocumentRequest $request): Response
    {
        $data = $request->validated();

        return Pdf::loadView('pdf.document', [
            'd' => [
                'fio' => $data['fio'],
                'iin' => $data['iin'],
                'doc_date' => $data['doc_date'],
                'body' => $data['body'],
            ],
        ])->download('document.pdf');
    }

    public function pdfBase64(StoreDocumentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $binary = Pdf::loadView('pdf.document', [
            'd' => [
                'fio' => $data['fio'],
                'iin' => $data['iin'],
                'doc_date' => $data['doc_date'],
                'body' => $data['body'],
            ],
        ])->output();

        return response()->json([
            'base64' => base64_encode($binary),
        ]);
    }

    public function exportPdf(Document $document): Response
    {
        $d = [
            'fio' => $document->fio,
            'iin' => $document->iin,
            'doc_date' => $document->doc_date->toDateString(),
            'body' => $document->body,
            'signature_cms' => $document->signature_cms,
        ];

        return Pdf::loadView('pdf.document', [
            'd' => $d,
            'showNoSignatureLine' => ! $document->hasSignature(),
        ])->download('document-'.$document->id.'.pdf');
    }
}
