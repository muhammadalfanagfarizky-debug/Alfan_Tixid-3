<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $promos = Promo::all();
        return view('staff.promos.index', compact('promos'));
    }

    public function datatables()
    {
        $promo = Promo::query()->get();
        return DataTables::of($promo)
        ->addIndexColumn()
        ->addCOlumn('discount', function ($promo) {
            if ($promo->type == 'percent') {
                return $promo->discount . '%';
            } else {
                return 'Rp ' . number_format($promo->discount, 0, ',', '.');
            }
        })
        ->addColumn('btnActions', function($promo) {
            $btnEdit = '<a href="'. route('staff.promos.edit', $promo->id) .'" class="btn btn-sm btn-primary">Edit</a>';
            $btnDelete = '<form action="'. route('staff.promos.destroy', $promo->id) .'" method="POST" class="d-inline">'.
                csrf_field() .
                method_field('DELETE') .'
                <button class="btn btn-danger">Hapus</button>
            </form>';
            return '<div class="d-flex">'. $btnEdit . $btnDelete .'</div>';
        })
        ->rawColumns(['btnActions'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('staff.promos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'promo_code' => 'required|string',
        'type' => 'required|in:percent,rupiah',
        'discount' => [
            'required',
            'integer',
            function ($attribute, $value, $fail) use ($request) {
                if ($request->type === 'percent' && $value > 100) {
                    $fail('Diskon persen tidak boleh lebih dari 100%.');
                }
                if ($request->type === 'rupiah' && $value < 1000) {
                    $fail('Diskon rupiah minimal Rp. 1000.');
                }
            },
        ],
    ]);

    $request['actived'] = 1;
    Promo::create($request->all());

    return redirect()->route('staff.promos.index')
        ->with('success', 'Promo berhasil ditambahkan');
}

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Promo $promo)
    {
        return view('staff.promos.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $promo = Promo::findOrFail($id);

    $request->validate([
        'promo_code' => 'required',
        'type' => 'required',
        'discount' => 'required|numeric',
    ]);

    $promo->update([
        'promo_code' => $request->promo_code,
        'type' => $request->type,
        'discount' => $request->discount,
    ]);

    $promo->update($request->all());

    return redirect()->route('staff.promos.index')
        ->with('success', 'Promo berhasil diupdate');
}

  public function destroy(Promo $promo)
  {
    $promo->delete();

    return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dihapus');
  }

  public function exportExcel()
    {
        //nama file yng akan terunduh
        $fileName = 'data-promo.xlsx';
        //proses download
        return Excel::download(new PromoExport, $fileName);
    }

    public function trash()
    {
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promos.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        if ($promo) {
            $promo->restore();
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan data promo!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        if ($promo) {
            $promo->forceDelete();
            return redirect()->back()->with('success', 'Berhasil menghapus promo secara permanen!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan!');
    }
}
