<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function datatables()
    {
        $movies = Movie::query();
        return DataTables::of($movies)
        ->addIndexColumn()

        ->addColumn('imgPoster', function($movie) {
            $imgurl = asset('storage/' . $movie['poster']);
            return '<img src="'. $imgurl .'" width=120">';
        })

        ->addColumn('activeBadge', function ($movie) {
            if ($movie['actived'] == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non aktif</span>';
            }
        })
        ->addColumn('btnActions', function($movie) {
            $btnDetail = '<button class="btn btn-secondary me-2" onclick=\'showModal('. json_encode($movie) .')\'>Detail</button>';


            $btnEdit = '<a href="'. route('admin.movies.edit', $movie['id']) .'" class="btn btn-primary me-2">Edit</a>';

            $btnDelete  = ' <form action="'. route('admin.movies.delete', $movie['id']) .'" method="POST">'.
                        csrf_field() .
                        method_field('DELETE') .'
                        <button  class="btn btn-danger me-2">Hapus</button>
                    </form>';

            if ($movie['actived'] == 1) {
                $btnNonAktif = ' <form action="'. route('admin.movies.nonaktif', $movie['id']) .'" method="POST">'.
                        csrf_field() .
                        method_field('PUT') .'
                        <button type="submit" class="btn btn-danger me-2">nonaktif</button>
                    </form>';
            } else {
                $btnNonAktif = '';
            }

            return '<div class="d-flex gap-2">'. $btnDetail . $btnEdit . $btnDelete . $btnNonAktif .'</div>';
        })
        ->rawColumns(['imgPoster', 'activeBadge', 'btnActions'])
        ->make(true);
    }

    public function home()
    {
        // where()-> untuk mencarid data. Format yang digunakan where ('field', 'operator', 'value')
        // get()-> mengambil semua data hasil filter
        // first()-> mengambil sattu data pertama hasil filter
        // paginate()-> membagai data menjadi beberapa bagian
        // orderBy()-> untuk mengurutkan data. Format orderBy ('field', 'type')
        //tyoe ASC -> mengurutkan dari A-Z atau 0-9 atau terlama ke terbaru
        // type DESC -> mengurutkan dari Z-A atau 9-0 atau tebaru ke terlama
        //
        $movies = Movie::where('actived', 1)->orderBy('created_at','desc')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeMovies( Request $request)
    {
        //pengambil data dari infut form search
        //name inputnya name="search_movie"
        $nameMovie = $request-> search_movie;

        if ($nameMovie != "") {
            //LIKE : mencari data yang mirip/mengandung teks yang di minta
            //% depan : mencari kata belakang, % belakang : ,emcari kata depam, % depan belakang mencari dari kata depan belakang
            $movies = Movie::where('title', 'like', '%'.$nameMovie.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
        $movies = Movie::where('actived', 1)->orderBy('created_at','desc')->get();
        }
        return view('movies', compact('movies'));
    }

    public function movieSchedule($movie_id, Request $request)
    {
        //memanggil ? bisa dengan requst $request
        $sortirHarga = $request->sortirHarga;

        if($sortirHarga) {
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q)
            use($sortirHarga){
                $q->orderBy('price', $sortirHarga);
            }, 'schedules.cinema'])->first();
        } else {
             $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
            }

        $sortirAlfabet = $request->sortirAlfabet;

        if($sortirAlfabet == 'ASC') {
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        } elseif ($sortirAlfabet == 'DESC') {
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        }

        return view('schedule.detail-film', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // dd($request->all());
       $request->validate([
           'title' => 'required',
            'duration' => 'required',
             'genre' => 'required',
              'director' => 'required',
               'age_rating' => 'required',
            //mimes: memastikan ekstensi file (bentuk file yang bole di uplod)
                'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
                'description' => 'required|min:10'
    ], [
    'title.required' => 'judul film harus diisi',
    'duration.required' => 'durasi film harus diisi',
    'genre.required' => 'Genre film harus diisi',
    'director.required' => 'Sutradara harus diisi',
    'age_rating.required' => 'Usia minimal harus diisi',
    'poster.required' => 'poster harus diisi',
    'poster.mimes' => 'poster harus berbentuk jpg/jpeg/png/svg/webp',
    'description.required' => 'si noplis harus diisi',
    'description.min' => 'sinopis wajib di isi minimal 10 krakter'

 ]);
    //ampil file dari input
        $poster = $request->file('poster');
        //buat nama file yang akan disimpan di folder public/stotage
        //nama dibuat baru dan unik untuk menghindari duplikasi file : <acak>-poster.jpg contoh nama barunya
        //getClientOriginalExtension() : untuk mendapatkan ekstensi file yang di upload
        $namaFile = rand(1, 10).'-poster.'.$poster->getClientOriginalExtension();
        //simpan file ke folder public/storage
        //storeAs("namafolder", namafile, "visibility")
        //visibility : public/private (disesuaikan file boleh ditampilin atau engga)
        $path = $poster->storeAs("posters", $namaFile, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            //yang dsimpan di DB bukan filenya, hanya lokasi file dari storeAs() -> $path
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil membuat data');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
     $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            // mimes : jenis file yang diizinkan
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul wajib diisi',
            'duration.required' => 'Durasi wajib diisi',
            'genre.required' => 'Genre wajib diisi',
            'director.required' => 'Sutradara wajib diisi',
            'age_rating.required' => 'Rating usia wajib diisi',
            'poster.mimes' => 'Format gambar harus jpeg, png, jpg, webp, atau svg',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter'
        ]);
        // ambil data sebelumnya
        $movies = Movie::find($id);
        // jika ada file yang baru
        if($request->file('poster')) {
            // ambil lokasi poster lama : storage_path()
            $posterSebelumnya = storage_path('app/public/' . $movies->poster);
            // cek jika file ada di folder storage : file_exists()
            if(file_exists($posterSebelumnya)) {
                // hapus file lama : unlink()
                unlink($posterSebelumnya);
            }

            $poster = $request->file('poster');
            $namafile = rand(1,10) . '-poster.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs("poster", $namafile, "public");

        }

        $createData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            // ?? ternary : (if, jika ada ambil) ?? (else, jika ga ada gunakan yang disini)
            'poster' => $path ?? $movies['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);
        if($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data Berhasil Diubah!');
        } else {
            return redirect()->back()->with('error', 'Gagal Mengubah Data');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }
        $movie = Movie::find($id);
            $movie->delete();
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil hapus data!');
    }

    public function exportExcel()
    {
        //nama file yang akan terunduh
        $fileName = 'data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);
    }

    public function nonaktif($id)
    {
        $movie = Movie::find($id);
        if ($movie) {
            $movie->actived = 0;
            $movie->save();
            return redirect()->route('admin.movies.index')->with('success', 'Data berhasil dinonaktifkan!');
        }
    }

    public function trash()
    {
        $movie = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movie'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data film!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::find($id);
        if ($movie) {
            $posterPath = storage_path('app/public/' . $movie->poster);
            if (file_exists($posterPath)) {
                unlink($posterPath);
            }
        }
        $movie = Movie::onlyTrashed()->find($id);
        $movie->forceDelete();
        return redirect()->route('admin.movies.trash')->with('success', 'Berhasil menghapus data film secara permanen!');}


    public function chart()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }


}
