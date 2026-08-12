<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with('property', 'tenant', 'lease', 'uploader');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $documents = $query->latest()->paginate(15);
        $categories = ['lease_agreement', 'tenant_doc', 'property_doc', 'inspection_report', 'other'];

        return view('admin.documents.index', compact('documents', 'categories'));
    }

    public function create()
    {
        $properties = Property::all();
        $tenants = Tenant::where('is_active', true)->get();
        $leases = Lease::all();
        $categories = ['lease_agreement', 'tenant_doc', 'property_doc', 'inspection_report', 'other'];

        return view('admin.documents.create', compact('properties', 'tenants', 'leases', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
            'category' => 'nullable|in:lease_agreement,tenant_doc,property_doc,inspection_report,other',
            'property_id' => 'nullable|exists:properties,id',
            'tenant_id' => 'nullable|exists:tenants,id',
            'lease_id' => 'nullable|exists:leases,id',
            'notes' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $data['file_path'] = $file->store('documents', 'public');
        $data['file_type'] = $file->getMimeType();
        $data['file_size'] = $file->getSize();
        $data['uploaded_by'] = auth()->id();

        Document::create($data);

        return redirect()->route('admin.documents.index')->with('success', 'Document uploaded successfully.');
    }

    public function show(Document $document)
    {
        $document->load('property', 'tenant', 'lease', 'uploader');
        return view('admin.documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $properties = Property::all();
        $tenants = Tenant::where('is_active', true)->get();
        $leases = Lease::all();
        $categories = ['lease_agreement', 'tenant_doc', 'property_doc', 'inspection_report', 'other'];

        return view('admin.documents.edit', compact('document', 'properties', 'tenants', 'leases', 'categories'));
    }

    public function update(Request $request, Document $document)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'nullable|file|max:10240',
            'category' => 'nullable|in:lease_agreement,tenant_doc,property_doc,inspection_report,other',
            'property_id' => 'nullable|exists:properties,id',
            'tenant_id' => 'nullable|exists:tenants,id',
            'lease_id' => 'nullable|exists:leases,id',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($document->file_path);

            $file = $request->file('file');
            $data['file_path'] = $file->store('documents', 'public');
            $data['file_type'] = $file->getMimeType();
            $data['file_size'] = $file->getSize();
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')->with('success', 'Document updated successfully.');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('admin.documents.index')->with('success', 'Document deleted.');
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->name);
    }
}
