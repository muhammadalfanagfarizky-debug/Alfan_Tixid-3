<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function register(Request $request)
    {
        // request $request : mengambil value request/input dari form
        // dd() : debugging, cek data yang dikirim
        // dd($request->all());

        // validasi data
        $request->validate([
            // 'name_input' => 'validasi'
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            // email : dns memastikan email valid
            'email' => 'required',
            'password' => 'required'
        ], [
            // custom pesan
            // format : 'name_input.validasi' => 'pesan error'
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email diisi dengan data valid',
            'password.required' => 'Password wajib diisi'
        ]);

        // eloquent (fungsi model) tambah data baru : create([])
        $createData = User::create([
            // 'column' => $request->name_input
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            // enkripsi data : merubah karakter acak, tidak ada yang bisa tau isi datanya : Hash::make()
            'password' => Hash::make($request->password),
            // role diisi langsung sebagai user agar tidak bisa menjadi admin/staff bagi pendata akun
            'role' => 'user'
        ]);

        if ($createData) {
            // redirect() perpindahan halaman, route() nama route yang akan di panggil
            // with() mengirim data session, biasanya untuk notifikasi
            return redirect()->route('login.auth')->with('success', 'Berhasil membuat akun. Silahkan login!');
        } else {
            // back() kembali kehalaman sebelumnya yang dia akses
            return redirect()->back()->with('error', 'Gagal!. Silahkan coba lagi!');
        }
    }

    public function loginAuth(Request $request)
    {
        // validasi data
        $request->validate([
            // 'name_input' => 'validasi'
            'email' => 'required', //|email:dns
            'password' => 'required'
        ], [
            // custom pesan
            // format : 'name_input.validasi' => 'pesan error'
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi'
        ]);
        // menyimpan data yang akan diverifikasi
        $data = $request->only('email', 'password');
        // Auth::attempt() : verifikasi kecocokan email-pw atau username-pw
        if (Auth::attempt($data)) {
            // setelah berhasil login, dicek lagi terkait role nya untuk menentukan perpindahan halaman
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login');
            } else {
                return redirect()->route('home')->with('success', 'Berhasil login');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal! pastikan email dan password benar');
        }
    }

    public function logout()
    {
        // logout() : menghapus session login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda sudah logout! silahkan login kembali untuk akses lengkap');
    }

    public function index()
    {
        $users = User::whereIn('role', ['admin', 'staff'])->get();
        return view('admin.user.index', compact('users'));
    }

    public function datatables()
    {
        $user = User::query();
        return DataTables::of($user)
        ->addIndexColumn()
        ->addColumn('btnActions', function($user) {
            $btnEdit = '<a href="'. route('admin.users.edit', $user['id']) .'" class="btn btn-secondary">Edit</a>';

            $btnDelete  = ' <form action="'. route('admin.users.delete', $user['id']) .'" method="POST">'.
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
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
           'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email diisi dengan data valid',
            'password.required' => 'Password wajib diisi',
        ]);

        $createData = User::create([
            // 'column' => $request->name_input
            'name' => $request->name,
            'email' => $request->email,
            // enkripsi data : merubah karakter acak, tidak ada yang bisa tau isi datanya : Hash::make()
            'password' => Hash::make($request->password),
            // role diisi langsung sebagai user agar tidak bisa menjadi admin/staff bagi pendata akun
            'role' => 'staff'
        ]);

        if ($createData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil menambahkan pengguna');
        } else {
            return redirect()->back()->with('error', 'Gagal!. Silahkan coba lagi!');
        }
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
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'nullable|min:6'
        ], [
            'name.required' => 'Nama pengguna harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email harus valid',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email
        ];

        // hanya update password jika diisi
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $updated = User::where('id', $id)->update($updateData);

        if ($updated) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data user');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus pengguna');
    }
     public function exportExcel()
    {
        //nama file yng akan terunduh
        $fileName = 'data-User.xlsx';
        //proses download
        return Excel::download(new UserExport, $fileName);
    }

    public function trash()
    {
        $user = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('user'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapuss');
    }
}
