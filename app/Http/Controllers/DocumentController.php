<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRevision;
use App\Events\DocumentUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// PASTIKAN HURUF BESAR KECILNYA SAMA PERSIS SEPERTI INI
class DocumentController extends Controller
{
    // 1. Tampilkan halaman editor dokumen
    public function show(Document $document)
    {
        $revisions = $document->revisions()->with('user')->get();
        return view('documents.editor', compact('document', 'revisions'));
    }

    // 2. Endpoint untuk broadcast perubahan teks & kursor
    public function updateLive(Request $request, Document $document)
    {
        $document->update([
            'content' => $request->content
        ]);

        broadcast(new DocumentUpdated(
            $document, 
            Auth::id(), 
            $request->cursor_position,
            ['user_name' => Auth::user()->name, 'action' => 'typing']
        ))->toOthers();

        return response()->json(['status' => 'success']);
    }

    // 3. Simpan Milestone Revisi
    public function saveRevision(Request $request, Document $document)
    {
        $request->validate([
            'version_name' => 'required|string|max:255'
        ]);

        DocumentRevision::create([
            'document_id' => $document->id,
            'user_id' => Auth::id(),
            'content_snapshot' => $document->content,
            'version_name' => $request->version_name,
        ]);

        return redirect()->back()->with('success', 'Versi dokumen berhasil disimpan!');
    }

    // 4. Restore ke versi lama
    public function restoreRevision(DocumentRevision $revision)
    {
        $document = $revision->document;
        
        DocumentRevision::create([
            'document_id' => $document->id,
            'user_id' => Auth::id(),
            'content_snapshot' => $document->content,
            'version_name' => 'Sebelum di-restore ke ' . $revision->version_name,
        ]);

        $document->update([
            'content' => $revision->content_snapshot
        ]);

        return redirect()->route('documents.show', $document->id)->with('success', 'Dokumen berhasil di-restore!');
    }
}