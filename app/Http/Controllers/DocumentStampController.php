<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DocumentStampApplication;
use App\Models\StampMaster;
use Illuminate\Support\Str;
use App\Services\DMS\DocumentService;
use Illuminate\Validation\ValidationException;
use setasign\Fpdi\Fpdi;


class DocumentStampController extends Controller
{
    /**
     * Display stamp configuration.
     */
    private $service;

    public function __construct(DocumentService $service)
    {
        $this->service = $service;
        DB::statement("SET @@GLOBAL.max_allowed_packet = 67108864");
    }
    public function create($documentId)
    {
        $document = Document::findOrFail($documentId);

        $stamps = StampMaster::where('is_active', 1)
            ->orderBy('stamp_name')
            ->get();

        return view('dms.documents.stamp', compact(
            'document',
            'stamps'
        ));
    }

    /**
     * Generate PDF preview without saving application history.
     */

    /*
        public function preview(Request $request, $documentId)
        {
            $document = Document::findOrFail($documentId);

            $validated = $this->validateStampRequest($request);

            $stamp = StampMaster::where('is_active', 1)
                ->findOrFail($validated['stamp_id']);

            $sourcePath = $this->getSourcePdfPath($document);

            $previewPath = $this->generateStampedPdf(
                $sourcePath,
                $stamp->stamp_image,
                $validated
            );

            return response()->file($previewPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="stamp-preview.pdf"',
            ]);
        }
    */

    public function preview(Request $request, $id)
    {
        $document = $this->service->getById($id);

        $validated = $this->validateStampRequest($request);

        $stamp = StampMaster::where('is_active', 1)
            ->findOrFail($validated['stamp_id']);

        // Generate original PDF at runtime.
        $originalPdf = $this->generateOriginalPdf($document);

        // Apply stamp and get PDF binary content.
        $stampedPdf = $this->generateStampedPdf(
            $originalPdf,
            $stamp->stamp_image,
            $validated
        );

        return response($stampedPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="stamp-preview.pdf"',
            'Content-Length' => strlen($stampedPdf),
        ]);
    }

    /**
     * Apply stamp and save final PDF.
     */
    /*
        public function store(Request $request, $documentId)
        {
            $document = Document::findOrFail($documentId);

            $validated = $this->validateStampRequest($request);

            $stamp = StampMaster::where('is_active', 1)
                ->findOrFail($validated['stamp_id']);

            $sourcePath = $this->getSourcePdfPath($document);

            $filename = 'stamped_' . $documentId . '_' .
                Str::uuid() . '.pdf';

            $directory = 'stamped-documents';

            $absoluteDirectory = storage_path('app/public/' . $directory);

            if (!is_dir($absoluteDirectory)) {
                mkdir($absoluteDirectory, 0755, true);
            }

            $outputPath = $absoluteDirectory . DIRECTORY_SEPARATOR . $filename;

            $this->generateStampedPdf(
                $sourcePath,
                $stamp->stamp_image,
                $validated,
                $outputPath
            );

            $relativePath = $directory . '/' . $filename;

            DocumentStampApplication::create([
                'document_id' => $documentId,
                'stamp_id' => $stamp->stamp_id,
                'approved_by' => Auth::id(),
                'position' => $validated['position'],
                'page_mode' => $validated['page_mode'],
                'page_from' => $validated['page_from'] ?? null,
                'page_to' => $validated['page_to'] ?? null,
                'specific_pages' => $validated['specific_pages'] ?? null,
                'original_pdf' => $document->attachment_path,
                'stamped_pdf' => $relativePath,
            ]);

            return redirect()
                ->route('documents.stamp.create', $documentId)
                ->with('success', 'Document stamp applied successfully.');
        }
    */

    public function store(Request $request, $id)
    {
        $document = $this->service->getById($id);

        $validated = $this->validateStampRequest($request);

        $stamp = StampMaster::where('is_active', 1)
            ->findOrFail($validated['stamp_id']);

        // Generate original PDF.
        $originalPdf = $this->generateOriginalPdf($document);


        // Generate stamped PDF.
        $stampedPdf = $this->generateStampedPdf(
            $originalPdf,
            $stamp->stamp_image,
            $validated
        );

        // $compressedOriginalPdf = gzcompress($originalPdf, 9); // Compression level 0-9
        // $compressedStampedPdf = gzcompress($stampedPdf, 9); // Compression level 0-9

        // logger()->info('PDF Size : ', [
        //     'Original PDF' => round(strlen($originalPdf) / 1024, 2) . ' KB',
        //     'Stamped PDF' => round(strlen($stampedPdf) / 1024, 2) . ' KB',
        // ]);

        // Store original and stamped PDF binary content in database.
        DocumentStampApplication::create([
            'document_id' => $document->id,
            'stamp_id' => $stamp->stamp_id,
            'approved_by' => Auth::id(),

            'position' => $validated['position'],
            'page_mode' => $validated['page_mode'],

            'page_from' => $validated['page_from'] ?? null,
            'page_to' => $validated['page_to'] ?? null,

            'specific_pages' => $validated['specific_pages'] ?? null,

            'original_pdf' => $originalPdf,
            'stamped_pdf' => $stampedPdf,

            'stamped_pdf_name' => $document->document_no . '_stamped.pdf',
        ]);

        return redirect()
            ->route('documents.stamp.create', $id)
            ->with('success', 'Document stamped and saved successfully.');
    }

    /**
     * Validate stamp selection and page configuration.
     */
    private function validateStampRequest(Request $request): array
    {
        $validated = $request->validate([
            'stamp_id' => 'required|integer|exists:stamp_masters,stamp_id',

            'position' => [
                'required',
                'in:top-left,top-center,top-right,bottom-left,bottom-center,bottom-right'
            ],

            'page_mode' => 'required|in:all,range,specific',

            'page_from' => 'required_if:page_mode,range|nullable|integer|min:1',

            'page_to' => 'required_if:page_mode,range|nullable|integer|min:1|gte:page_from',

            'specific_pages' => 'required_if:page_mode,specific|nullable|string|max:500',
        ]);

        if ($validated['page_mode'] === 'specific') {
            $pages = array_map(
                'trim',
                explode(',', $validated['specific_pages'])
            );

            if (empty($pages)) {
                throw ValidationException::withMessages([
                    'specific_pages' => 'Enter at least one page number.',
                ]);
            }

            foreach ($pages as $page) {
                if (!ctype_digit($page) || (int) $page < 1) {
                    throw ValidationException::withMessages([
                        'specific_pages' => 'Enter valid comma-separated page numbers.',
                    ]);
                }
            }

            $validated['specific_pages'] = array_values(
                array_unique(array_map('intval', $pages))
            );
        }

        return $validated;
    }

    /**
     * Resolve the original document PDF.
     *
     * IMPORTANT: Change attachment_path to your actual
     * document attachment column if it has another name.
     */

    /*
        private function getSourcePdfPath(Document $document): string
        {
            echo "<pre>";
            dd($current_document = $document->currentVersion);
            $relativePath = $document->attachment_path;

            if (!$relativePath) {
                throw ValidationException::withMessages([
                    'document' => 'This document does not generated.',
                ]);
            }

            $path = Storage::disk('public')->path($relativePath);

            if (!file_exists($path)) {
                throw ValidationException::withMessages([
                    'document' => 'Original PDF file was not found.',
                ]);
            }

            if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'pdf') {
                throw ValidationException::withMessages([
                    'document' => 'Stamping is currently supported for PDF files only.',
                ]);
            }

            return $path;
        }
    */
    private function generateOriginalPdf(Document $document): string
    {
        $pdf = Pdf::loadView(
            'dms.documents.pdf',
            compact('document')
        );

        // Return original PDF as binary string.
        return $pdf->output();
    }

    /**
     * Generate stamped PDF using FPDI.
     */

    /*
        private function generateStampedPdf(
            string $sourcePath,
            string $base64Image,
            array $settings,
            ?string $outputPath = null
        ): string {

            $pdf = new Fpdi();

            $totalPages = $pdf->setSourceFile($sourcePath);

            $imagePath = $this->createTemporaryStampImage($base64Image);

            try {
                $selectedPages = $this->getSelectedPages(
                    $settings,
                    $totalPages
                );

                for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++) {

                    $templateId = $pdf->importPage($pageNumber);

                    $size = $pdf->getTemplateSize($templateId);

                    $pdf->AddPage(
                        $size['orientation'],
                        [$size['width'], $size['height']]
                    );

                    $pdf->useTemplate($templateId);

                    if (!in_array($pageNumber, $selectedPages, true)) {
                        continue;
                    }

                    $this->placeStamp(
                        $pdf,
                        $imagePath,
                        $settings['position'],
                        $size['width'],
                        $size['height']
                    );
                }

                if ($outputPath) {
                    $pdf->Output('F', $outputPath);

                    return $outputPath;
                }

                $previewPath = storage_path(
                    'app/temp/stamp-preview-' . Str::uuid() . '.pdf'
                );

                if (!is_dir(dirname($previewPath))) {
                    mkdir(dirname($previewPath), 0755, true);
                }

                $pdf->Output('F', $previewPath);

                return $previewPath;
            } finally {
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }

    */
    private function generateStampedPdf(
        string $originalPdf,
        string $base64Image,
        array $settings
    ): string {

        // FPDI requires a source file, so create a temporary file.
        $sourcePath = tempnam(sys_get_temp_dir(), 'eqms_source_');

        file_put_contents($sourcePath, $originalPdf);

        $imagePath = null;

        try {

            $pdf = new Fpdi();

            $totalPages = $pdf->setSourceFile($sourcePath);

            $selectedPages = $this->getSelectedPages(
                $settings,
                $totalPages
            );

            $imagePath = $this->createTemporaryStampImage($base64Image);

            for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++) {

                $templateId = $pdf->importPage($pageNumber);

                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage(
                    $size['orientation'],
                    [$size['width'], $size['height']]
                );

                $pdf->useTemplate($templateId);

                if (in_array($pageNumber, $selectedPages, true)) {

                    $this->placeStamp(
                        $pdf,
                        $imagePath,
                        $settings['position'],
                        $size['width'],
                        $size['height']
                    );
                }
            }

            // Return PDF binary string instead of saving to a directory.
            return $pdf->Output('S');
        } finally {

            // Delete temporary files.
            if (file_exists($sourcePath)) {
                unlink($sourcePath);
            }

            if ($imagePath && file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    }

    /**
     * Get selected PDF page numbers.
     */
    /* 
        private function getSelectedPages(
            array $settings,
            int $totalPages
        ): array {

            if ($settings['page_mode'] === 'all') {
                return range(1, $totalPages);
            }

            if ($settings['page_mode'] === 'range') {

                $from = (int) $settings['page_from'];
                $to = (int) $settings['page_to'];

                if ($from > $totalPages || $to > $totalPages) {
                    throw ValidationException::withMessages([
                        'page_to' => "PDF contains only {$totalPages} pages.",
                    ]);
                }

                return range($from, $to);
            }

            $pages = $settings['specific_pages'];

            foreach ($pages as $page) {
                if ($page > $totalPages) {
                    throw ValidationException::withMessages([
                        'specific_pages' => "PDF contains only {$totalPages} pages.",
                    ]);
                }
            }

            return $pages;
        }
    */

    private function getSelectedPages(
        array $settings,
        int $totalPages
    ): array {

        if ($settings['page_mode'] === 'all') {
            return range(1, $totalPages);
        }

        if ($settings['page_mode'] === 'range') {

            $from = (int) $settings['page_from'];
            $to = (int) $settings['page_to'];

            if ($from > $totalPages || $to > $totalPages) {
                throw ValidationException::withMessages([
                    'page_to' => "PDF contains only {$totalPages} pages.",
                ]);
            }

            return range($from, $to);
        }

        $pages = $settings['specific_pages'];

        foreach ($pages as $page) {

            if ($page > $totalPages) {
                throw ValidationException::withMessages([
                    'specific_pages' => "PDF contains only {$totalPages} pages.",
                ]);
            }
        }

        return $pages;
    }
    /**
     * Place image in one of six positions.
     */
    /*
        private function placeStamp(
            Fpdi $pdf,
            string $imagePath,
            string $position,
            float $pageWidth,
            float $pageHeight
        ): void {

            $stampWidth = 35;
            $stampHeight = 25;
            $margin = 10;

            $x = match ($position) {
                'top-left', 'bottom-left' => $margin,
                'top-center', 'bottom-center' => ($pageWidth - $stampWidth) / 2,
                'top-right', 'bottom-right' =>
                $pageWidth - $stampWidth - $margin,
            };

            $y = str_starts_with($position, 'top-')
                ? $margin
                : $pageHeight - $stampHeight - $margin;

            $pdf->Image(
                $imagePath,
                $x,
                $y,
                $stampWidth,
                $stampHeight
            );
        }
    */

    private function placeStamp(
        Fpdi $pdf,
        string $imagePath,
        string $position,
        float $pageWidth,
        float $pageHeight
    ): void {

        $stampWidth = 35;
        $stampHeight = 25;
        $margin = 10;

        $x = match ($position) {
            'top-left', 'bottom-left' => $margin,

            'top-center', 'bottom-center' => ($pageWidth - $stampWidth) / 2,

            'top-right', 'bottom-right' =>
            $pageWidth - $stampWidth - $margin,
        };

        $y = str_starts_with($position, 'top-')
            ? $margin
            : $pageHeight - $stampHeight - $margin;

        $pdf->Image(
            $imagePath,
            $x,
            $y,
            $stampWidth,
            $stampHeight
        );
    }

    /**
     * Convert Base64 stamp image into a temporary file.
     */
    /*  
        private function createTemporaryStampImage(string $base64Image): string
        {
            if (!preg_match(
                '/^data:image\/(png|jpeg|jpg);base64,(.+)$/s',
                $base64Image,
                $matches
            )) {
                throw ValidationException::withMessages([
                    'stamp_id' => 'Invalid stamp image format.',
                ]);
            }

            $imageData = base64_decode($matches[2], true);

            if ($imageData === false) {
                throw ValidationException::withMessages([
                    'stamp_id' => 'Unable to decode stamp image.',
                ]);
            }

            $extension = $matches[1] === 'jpg' ? 'jpeg' : $matches[1];

            $path = storage_path(
                'app/temp/stamp-' . Str::uuid() . '.' . $extension
            );

            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            file_put_contents($path, $imageData);

            return $path;
        }
    */

    private function createTemporaryStampImage(string $base64Image): string
    {
        if (!preg_match(
            '/^data:image\/(png|jpeg|jpg);base64,(.+)$/s',
            $base64Image,
            $matches
        )) {
            throw ValidationException::withMessages([
                'stamp_id' => 'Invalid stamp image format.',
            ]);
        }

        $imageData = base64_decode($matches[2], true);

        if ($imageData === false) {
            throw ValidationException::withMessages([
                'stamp_id' => 'Unable to decode stamp image.',
            ]);
        }

        $extension = $matches[1] === 'jpg' ? 'jpeg' : $matches[1];

        $path = tempnam(sys_get_temp_dir(), 'eqms_stamp_');

        $temporaryPath = $path . '.' . $extension;

        rename($path, $temporaryPath);

        file_put_contents($temporaryPath, $imageData);

        return $temporaryPath;
    }

    public function showPdf($documentId, $applicationId)
    {
        $application = DocumentStampApplication::where('document_id', $documentId)
            ->findOrFail($applicationId);

        return response($application->stamped_pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' .
                $application->stamped_pdf_name . '"',
        ]);
    }
}
