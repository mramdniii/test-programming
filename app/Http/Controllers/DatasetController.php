<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class DatasetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Dataset::all();
        return view('datasets.index', compact('data'));
    }

    public function datatable(Request $request)
    {
        $query = Dataset::with('topic')->select('datasets.*');

        return datatables()
            ->eloquent($query)
            ->addColumn('topic', fn($row) => $row->topic?->topik)
            ->addColumn('aksi', fn($row) => view('datasets._aksi', compact('row'))->render())
            ->rawColumns(['aksi'])
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $topik = Topic::orderBy('topik')->get();

        return view('datasets.create', compact('topik'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_topik' => 'required|exists:topics,id_topik',
            'nama_dataset' => 'required|string|max:255',
            'metadata_info' => 'nullable|string',
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $path = $request->file('file')->store('datasets', 'public');

        //excel to json
        $array = Excel::toArray(new \stdClass, $request->file('file'));
        $sheet = $array[0] ?? [];
        $json = $this->sheetToJson($sheet);

        Dataset::create([
            'id_topik' => $request->id_topik,
            'nama_dataset' => $request->nama_dataset,
            'meta_data_json' => $json,
            'metadata_info' => $request->metadata_info,
            'files' => $path,
            'last_update' => now(),
        ]);

        return redirect()->route('datasets.index')->with('success', 'Data berhasil ditambahkan');
    }

    private function sheetToJson(array $sheet): array
    {
        if (count($sheet) === 0) return [];
        $headers = array_map(fn($h)=>trim((string)$h), $sheet[0] ?? []);
        $rows = [];

        foreach (array_slice($sheet, 1) as $r) {
            $row = [];
            
            foreach ($headers as $i=>$h) {
                $row[$h ?: "col_$i"] = $r[$i] ?? null;
            }
            $rows = $row;
        }
        return $rows;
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
    public function edit(Dataset $dataset)
    {
        $topics = Topic::orderBy('topik')->get();
    
        return view('datasets.edit', compact('dataset', 'topics'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_topik' => 'required|exists:topics,id_topik',
            'nama_dataset' => 'required|string|max:255',
            'metadata_info' => 'nullable|string',
            'file' => 'nullable|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $payload = $request->only('id_topik','nama_dataset','metadata_info');
        $payload['last_update'] = now();

        if ($request->hasFile('file')) {
            if ($dataset->files && Storage::disk('public')->exists($dataset->files)) {
                Storage::disk('public')->delete($dataset->files);
            }
            $path = $request->file('file')->store('datasets','public');
            $array = Excel::toArray(new \stdClass, $request->file('file'));
            $sheet = $array[0] ?? [];
            $payload['meta_data_json'] = $this->sheetToJson($sheet);
            $payload['files'] = $path;
        }

        $dataset->update($payload);
        return redirect()->route('datasets.index')->with('success','Dataset berhasil diupdate');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dataset $dataset)
    {
        if ($dataset->files && Storage::disk('public')->exists($dataset->files)) {
            Storage::disk('public')->delete($dataset->files);
        }

        $dataset->delete();
        return back()->with('success','Dataset berhasil dihapus');
    }
}
