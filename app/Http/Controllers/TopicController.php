<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topik = Topic::all();
        return view('topics.index', compact('topik'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('topics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $topik = $request->validate([
            'topik' => 'required|string|max:255|unique:topics,topik',
        ]);

        Topic::create($topik);
        return redirect()->route('topics.index')->with('success', 'Topik berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $topik = Topic::findOrFail($id);
        
        return view('topics.edit', compact('topik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $topik = Topic::findOrFail($id);

        $request->validate([
            'topik' => 'required|string|unique:topics,topik,' . $topik->id_topik . ',id_topik|max:255',
        ]);

        $topik->update($request->only('topik'));
        return redirect()->route('topics.index')->with('success', 'Topik berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $topik = Topic::findOrFail($id);
        $topik->delete();
        return redirect()->route('topics.index')->with('success', 'Topik berhasil dihapus.');
    }
}
