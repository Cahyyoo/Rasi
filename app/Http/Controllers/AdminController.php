<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Guru;
use App\Models\wakel;
use App\Models\kelas;
use App\Models\mapel;
use App\Models\rapor;
use App\Models\tingkat_kelas;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Barryvdh\DomPDF\Facade\PDF;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function data_siswa($data)
    {
        $data = Murid::where('kelas', $data)->get();
        return view('admin.data_siswa', [
            'data' => $data
        ]);
    }

    public function tambah_siswa()
    {
        $kelas = Kelas::all();
        return view('admin.tambah_siswa', [
            'kelas' => $kelas
        ]);
    }

    public function store_siswa(Request $request)
    {
        $credentials = $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'kelas' => 'required'
        ]);

        Murid::create($credentials);

        toast('Data telah ditambahkan!', 'success', 'top-right');

        return redirect('/home/data-siswa/' . $request->kelas . '/');
    }

    public function edit_siswa($id)
    {
        $data = Murid::where('id', $id)->first();
        $kelas = Kelas::all();
        return view('admin.edit_siswa', ['data' => $data, 'kelas' => $kelas]);
    }

    public function update_siswa(Request $request)
    {
        $credentials = $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'kelas' => 'required'
        ]);

        Murid::where('id', $request->id)->update($credentials);
        toast('Data telah diubah!', 'success', 'top-right');

        return redirect('/home/data-siswa/' . $request->kelas . '/');
    }

    public function delete_siswa($id)
    {
        Murid::where('id', $id)->delete();
        toast('Data telah dihapus!', 'success', 'top-right');
        return redirect()->back();
    }

    public function data_guru()
    {
        $data = Guru::all();
        return view('admin.data_guru', ['data' => $data]);
    }

    public function tambah_guru()
    {
        $kelas = Kelas::all();
        $tingkat = tingkat_kelas::all();
        $mapel = mapel::all();
        return view('admin.tambah_guru', [
            'kelas' => $kelas,
            'tingkat' => $tingkat,
            'mapel' => $mapel
        ]);
    }

    public function store_guru(Request $request)
    {
        $credentials = $request->validate([
            'nip' => 'required',
            'kelas_id' => 'required',
            'tingkat_id' => 'required',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'user_id' => 'required',
            'mapel_id' => 'required'
        ]);

        Guru::create($credentials);
        toast('Data telah ditambahkan!', 'success', 'top-right');

        return redirect('/home/data-guru');
    }

    public function edit_guru($id)
    {
        $kelas = Kelas::all();
        $tingkat = tingkat_kelas::all();
        $mapel = mapel::all();
        $data = Guru::where('id', $id)->first();

        return view('admin.edit_guru', [
            'data' => $data,
            'kelas' => $kelas,
            'tingkat' => $tingkat,
            'mapel' => $mapel
        ]);
    }

    public function update_guru(Request $request)
    {
        $credentials = $request->validate([
            'nip' => 'required',
            'kelas_id' => 'required',
            'tingkat_id' => 'required',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'user_id' => 'required',
            'mapel_id' => 'required'
        ]);

        Guru::where('id', $request->id)->update($credentials);
        toast('Data telah diubah!', 'success', 'top-right');

        return redirect('/home/data-guru');
    }

    public function delete_guru($id)
    {
        $data = Guru::where('id', $id)->delete();
        toast('Data telah dihapus!', 'success', 'top-right');

        return redirect('/home/data-guru');
    }

    public function data_wakel()
    {
        $wakel = Wakel::all();

        return view('admin.data_wakel', ['wakel' => $wakel]);
    }

    public function tambah_wakel()
    {
        $wakel = Wakel::all();
        $guru = Guru::all();
        $kelas = Kelas::all();
        return view('admin.tambah_wakel', [
            'wakel' => $wakel,
            'guru' => $guru,
            'kelas' => $kelas
        ]);
    }

    public function store_wakel(Request $request)
    {
        $credentials = $request->validate([
            'guru_id' => 'required',
            'kelas_id' => 'required'
        ]);

        if (Wakel::create($credentials)) {
            toast('Data telah ditambahkan!', 'success', 'top-right');
        }

        return redirect('/home/data-wakel');
    }

    public function edit_wakel($id)
    {
        $data = Wakel::where('id', $id)->first();
        $guru = Guru::all();
        $kelas = Kelas::all();
        return view('admin.edit_wakel', [
            'data' => $data,
            'guru' => $guru,
            'kelas' => $kelas
        ]);
    }

    public function update_wakel(Request $request)
    {
        $credentials = $request->validate([
            'guru_id' => 'required',
            'kelas_id' => 'required'
        ]);

        Wakel::where('id', $request->id)->update($credentials);
        toast('Data telah diubah!', 'success', 'top-right');

        return redirect('/home/data-wakel');
    }

    public function delete_wakel($id)
    {
        Wakel::where('id', $id)->delete();
        toast('Data telah dihapus!', 'success', 'top-right');

        return redirect('/home/data-wakel');
    }

    public function data_rapor($data)
    {
        $data = Murid::where('kelas', $data)->get();
        return view('admin.rapor_siswa', [
            'data' => $data
        ]);
    }

    public function lihat_rapor($id)
    {
        $murid = Murid::where('id', $id)->first();
        $rapor = Rapor::where('murid_id', $murid->id)->get();

        return view('admin.lihat_rapor', [
            'rapor' => $rapor,
            'murid' => $murid
        ]);
    }

    public function cetak_pdf($id)
    {
        $murid = Murid::where('id', $id)->first();
        $rapor = Rapor::where('murid_id', $murid->id)->get();

        $pdf = PDF::loadview('admin.rapor_pdf', [
            'rapor' => $rapor,
            'murid' => $murid
        ]);
        return $pdf->download('Rapor ' . $murid->nama . '.pdf');;
    }






    // public function checkSlug(Request $request)
    // {

    //     $slug = SlugService::createSlug(Murid::class, 'slug', $request->kelas);
    //     return response()->json(['slug' => $slug]);
    // }
}
