<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $household = $this->household();
        $query = $household->documents()->with('user')->orderBy('created_at', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhere('ocr_text', 'like', "%{$search}%");
            });
        }

        $documents = $query->paginate(12)->withQueryString();

        return view('documents.index', compact('documents', 'household'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(StoreDocumentRequest $request)
    {
        $data = $request->validated();

        $file = $request->file('file');
        $path = $file->store('documents/' . auth()->id(), 'private');

        Document::create([
            'household_id' => $this->household()->id,
            'user_id'      => auth()->id(),
            'title'        => $data['title'],
            'category'     => $data['category'],
            'file_path'    => $path,
            'file_name'    => $file->getClientOriginalName(),
            'file_type'    => $file->getMimeType(),
            'file_size'    => $file->getSize(),
            'tags'         => $data['tags'] ?? null,
            'notes'        => $data['notes'] ?? null,
            'expiry_date'  => $data['expiry_date'] ?? null,
        ]);

        return redirect()->route('documents.index')->with('success', 'Document ajouté avec succès !');
    }

    public function show(Document $document)
    {
        $this->authorize('manage', $document);
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $this->authorize('manage', $document);
        return view('documents.edit', compact('document'));
    }

    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $this->authorize('manage', $document);

        $data = $request->validated();

        $document->update($data);

        return redirect()->route('documents.show', $document)->with('success', 'Document mis à jour.');
    }

    public function destroy(Document $document)
    {
        $this->authorize('manage', $document);
        Storage::disk('private')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé.');
    }

    public function download(Document $document)
    {
        $this->authorize('manage', $document);
        return Storage::disk('private')->download($document->file_path, $document->file_name);
    }
}
