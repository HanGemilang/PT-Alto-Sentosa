<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class AdminArticleController extends Controller
{
    /**
     * Display a listing of the articles.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create()
    {
        return view('admin.articles.create');
    }

    /**
     * Store a newly created article in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'description' => 'required|string',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|string',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'kategori.required' => 'Kategori artikel wajib diisi.',
            'description.required' => 'Deskripsi artikel wajib diisi.',
            'content.required' => 'Konten artikel wajib diisi.',
            'image.required' => 'Gambar artikel wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['title', 'kategori', 'description', 'content', 'tags']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('images', $filename, 'public');
            $data['image'] = $filename;
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified article.
     */
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Update the specified article in database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'description' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|string',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'kategori.required' => 'Kategori artikel wajib diisi.',
            'description.required' => 'Deskripsi artikel wajib diisi.',
            'content.required' => 'Konten artikel wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $article = Article::findOrFail($id);
        $data = $request->only(['title', 'kategori', 'description', 'content', 'tags']);

        if ($request->hasFile('image')) {
            // Delete old image if it exists in storage
            if ($article->image && $article->image !== 'pm3.png' && $article->image !== 'hmi2.png' && $article->image !== 'servo2.png' && $article->image !== 'ups2.png' && $article->image !== 'nidec2.png') {
                Storage::disk('public')->delete('images/' . $article->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('images', $filename, 'public');
            $data['image'] = $filename;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified article from database.
     */
    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        // Delete image from storage
        if ($article->image && $article->image !== 'pm3.png' && $article->image !== 'hmi2.png' && $article->image !== 'servo2.png' && $article->image !== 'ups2.png' && $article->image !== 'nidec2.png') {
            Storage::disk('public')->delete('images/' . $article->image);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Export all articles as a PDF report.
     */
    public function exportPdf()
    {
        $articles = Article::latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.articles.report', compact('articles'));
        return $pdf->download('laporan-artikel-' . date('Y-m-d') . '.pdf');
    }
}
