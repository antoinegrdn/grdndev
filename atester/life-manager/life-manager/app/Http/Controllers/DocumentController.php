<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    private function household()
    {
        return auth()->user()->currentHousehold();
    }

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

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|in:administratif,sante,logement,travail,enfants,autre',
            'file'        => 'required|file|max:20480',
            'tags'        => 'nullable|string|max:500',
            'notes'       => 'nullable|string|max:2000',
            'expiry_date' => 'nullable|date',
        ]);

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
        $this->authorizeDoc($document);
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $this->authorizeDoc($document);
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $this->authorizeDoc($document);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|in:administratif,sante,logement,travail,enfants,autre',
            'tags'        => 'nullable|string|max:500',
            'notes'       => 'nullable|string|max:2000',
            'expiry_date' => 'nullable|date',
        ]);

        $document->update($data);

        return redirect()->route('documents.show', $document)->with('success', 'Document mis à jour.');
    }

    public function destroy(Document $document)
    {
        $this->authorizeDoc($document);
        Storage::disk('private')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé.');
    }

    public function download(Document $document)
    {
        $this->authorizeDoc($document);
        return Storage::disk('private')->download($document->file_path, $document->file_name);
    }

    private function authorizeDoc(Document $document): void
    {
        abort_if($document->household_id !== $this->household()->id, 403);
    }
}
