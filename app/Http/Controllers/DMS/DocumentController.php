<?php

namespace App\Http\Controllers\DMS;

use App\Http\Controllers\Controller;
use App\Services\DMS\DocumentService;
use App\Services\DMS\DocumentVersionService;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Services\DMS\DocumentWorkflowService;
use Barryvdh\DomPDF\Facade\Pdf;


class DocumentController extends Controller
{

    private $service;
    private $documentVersionService;
    private $workflowService;

    public function __construct(DocumentService $service, DocumentVersionService $documentVersionService, DocumentWorkflowService $workflowService)
    {
        $this->service = $service;
        $this->documentVersionService = $documentVersionService;
        $this->workflowService = $workflowService;
    }

    public function index()
    {
        $documents = $this->service->getAll();

        // return view('dms.documents.index', compact('documents'))->with(
        //     'success',
        //     'Document List Open successfully.'
        // );

        // session()->now('success', 'Document List Open successfully.');
        // SessionMessage('success', 'Document List Open successfully.');


        return view('dms.documents.index', compact('documents'));
    }

    public function create()
    {
        $data = $this->service->createData();

        return view('dms.documents.create', $data);
    }

    public function store(Request $request)
    {

        $request->validate([

            'title'            => 'required',

            'document_type_id' => 'required',

            'category_id'      => 'required',

        ]);
        // dd($request->all());

        $this->service->store($request);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document Created Successfully');
    }

    public function show($id)
    {
       $document = $this->service
        ->getDocumentDetails($id);

        return view(
            'dms.documents.show',
            compact('document')
        );

    }

    // OLD Edit
    /* public function edit($id)
    {
        $document_rec = $this->service->getById($id);
        $data         = $this->service->createData();

        return view('dms.documents.edit', compact('data', 'document_rec'));
    } */

    public function edit($id)
    {
        $data = $this->service->editData($id);
        // echo "<pre>";
        // dd($data);
        return view('dms.documents.edit', $data);
    }

    public function update(Request $request, $id) {}


    public function documentEdit(Request $request, $id)
    {
        // $document_rec = $this->service->getById($id);
        $document = $this->service->getDocumentForEdit($id);
        // $data         = $this->service->createData();

        return view('dms.documents.document', compact('document'));
    }

    public function updateDocument(Request $request)
    {
        $id = $request->id;
        // $document = $this->service->getById($id);
        $document = Document::findOrFail($id);

        $this->documentVersionService
            ->createOrUpdateVersion($document, $request);

        $this->service->update($request, $document, $id);


        return redirect()
            ->route('documents.index')
            ->with('success', 'Document updated successfully.');



        // echo "<pre>";
        // dd($document_rec, $request->all());
        // $data         = $this->service->createVersion();

        // return view('dms.documents.document', compact('data', 'document_rec'));
    }


    public function destroy($id) {}

    public function approve($id)
    {
        $document = $this->service->find($id);

        $this->workflowService->moveNext($document);

        // return back()->with('success', 'Approved Successfully');
        return redirect()
            ->route('documents.index')
            ->with('success', 'Document approved successfully.');
    }

    public function reject($id)
    {
        $document = $this->service->find($id);

        $this->workflowService->movePrevious($document);

        // return back()->with('success', 'Rejected Successfully');
        return redirect()
            ->route('documents.index')
            ->with('success', 'Document rejected successfully.');
    }

    public function submit($id)
    {
        $document = $this->service->find($id);

        $this->workflowService->moveNext($document);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document submitted for review.');
    }

    public function review($id)
    {
        $document = $this->service->getById($id);

        return view('dms.documents.review', compact('document'));
    }

    public function downloadPdf($id)
    {
        $document = $this->service->getById($id);

        $pdf = Pdf::loadView(
            'dms.documents.pdf',
            compact('document')
        );

        return $pdf->download($document->document_no . '.pdf');
    }

    public function viewVersion(int $versionId)
    {
        $version = $this->service
            ->getDocumentVersion($versionId);

        return view(
            'dms.documents.view-version',
            compact('version')
        );
    }
}