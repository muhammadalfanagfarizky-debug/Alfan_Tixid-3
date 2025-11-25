<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;


class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        //Cinema::all() mengambil semua data  dari model cinema (tabel cinemas)
        //mengirim data dr controller ke blade ->  compact()
        //isi compact sama dengan nama variable
        return view('admin.cinema.index', compact('cinemas'));
    }

     public function datatables()
    {
        $cinema = Cinema::query();
        return DataTables::of($cinema)
        ->addIndexColumn()
        ->addColumn('btnActions', function($cinema) {
            $btnEdit = '<a href="'. route('admin.cinemas.edit', $cinema['id']) .'" class="btn btn-secondary">Edit</a>';

            $btnDelete  = ' <form action="'. route('admin.cinemas.delete', $cinema['id']) .'" method="POST">'.
                        csrf_field() .
                        method_field('DELETE') .'
                        <button  class="btn btn-danger">Hapus</button>
                    </form>';

            return '<div class="d-flex gap-2">'. $btnEdit . $btnDelete .'</div>';
        })
        ->rawColumns(['btnActions'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'nama bioskop harus diisi',
            'location.required' => 'lokasi bioskop harus diisi',
            'location.min' => 'lokasi bioskop harus diisi minimal 10 karakter'
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success','berhasil tambah data bioskop');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //$id di ambil dari route $id
        $cinema = Cinema::find($id);

        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
             'name.required' => 'Nama bioskop harus diisi',
             'location.required' => 'LOkasi Bioskop Harus diisi',
             'location.min' => 'Lokasi Bioskop Harus Diisi Minimal 10 Karakter'
        ]);

        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error,', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jawaban tayang');
        }
        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil hapus data');
    }

     public function exportExcel()
    {
        //nama file yng akan terunduh
        $fileName = 'data-bioskop.xlsx';
        //proses download
        return Excel::download(new CinemaExport, $fileName);
    }


    public function trash()
    {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        if ($cinema) {
            $cinema->restore();
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil dikembalikan!');
        }
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        if ($cinema) {
            $cinema->forceDelete();
            return redirect()->back()->with('success', 'Data bioskop berhasil dihapus permanen!');}
     }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }


    public function cinemaSchedules($cinema_id)
    {
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
