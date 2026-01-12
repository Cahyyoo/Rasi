<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tingkat_kelas;
use App\Models\kelas;
use App\Models\Guru;
use App\Models\Murid;
use App\Models\Mapel;
use App\Models\Perencanaan;
use App\Models\Penilaian;
use App\Models\rapor;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index()
    {
        return view('guru.dashboard');
    }

    public function data_rapor()
    {
        return view('guru.data_rapor');
    }

    public function penilaian_pk()
    {
        $guru = Guru::where('user_id', Auth::user()->id)->first();

        $data = tingkat_kelas::where('id', $guru->tingkat_id)->get();

        $perencanaan = Perencanaan::get();

        $mapel = Mapel::get();

        // $data = tingkat_kelas::get();
        return view('guru.penilaian_pk', ['data' => $data, 'perencanaan' => $perencanaan, 'mapel' => $mapel]);
    }

    public function save_perencanaan(Request $request) {
        Perencanaan::create([
            'mapel_id' => $request->mapel,
            'user_id' => Auth::user()->id,
            'nama_materi' => $request->materi
        ]);
        toast('Data telah ditambahkan!', 'success', 'top-right');

        return redirect()->back();
    }

    public function edit_perencanaan(Request $request, $id) {
        Perencanaan::where('id', $id)->update([
            'nama_materi' => $request->materi
        ]);
        toast('Data telah diubah!', 'success', 'top-right');
        return redirect()->back();
    }

    public function get_kelas(Request $request)
    {
        $id_tingkat = $request->id_tingkat;

        $data = Kelas::where('tingkat_id', $id_tingkat)->get();

        echo "<option value=''>Pilih Kelas</option>";
        foreach ($data as $data) {
            echo "<option value='$data->id'>$data->nama_kelas</option>";
        }
    }

    public function get_mapel(Request $request)
    {
        $id_kelas = $request->id_kelas;

        $data = Mapel::where('kelas_id', $id_kelas)->get();

        echo "<option value=''>Pilih Mata Pelajaran</option>";
        foreach ($data as $data) {
            echo "<option value='$data->id'>$data->mapel</option>";
        }
    }

    public function get_table(Request $request)
    {
        $id_mapel = $request->id_mapel;

        $data = Perencanaan::where('mapel_id', $id_mapel)->get();
        echo "<button class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#tambah' style='padding:10px; margin:5px'>Tambah</button>";
        echo "
                <tr>
                <td width='10'>No</td>
                <td><span style='padding-left: 3px'>Nama Materi</span></td>
                <td width='10'>Save / Edit</td>
            </tr>
        ";
        foreach ($data as $data){
        echo "<tr>
            <td>$data->id</td>
            <td><input type='text' class='form-control' placeholder='Nama Materi' value='$data->nama_materi'disabled></td>
            <td>
                <a data-bs-toggle='modal' data-bs-target='#edit$data->id' style='cursor:pointer'>edit</a>
            </td>
        </tr>";
        }
    }


    public function pengisian_pk()
    {
        $guru = Guru::where('user_id', Auth::user()->id)->first();

        $data = tingkat_kelas::where('id', $guru->tingkat_id)->get();

        $penilaian = Penilaian::get();

        $mapel = Mapel::get();

        // $data = tingkat_kelas::get();
        return view('guru.pengisian_pk', ['data' => $data, 'penilaian' => $penilaian, 'mapel' => $mapel]);
    }

    public function edit_penilaian(Request $request, $id) {
        Penilaian::where('id', $id)->update([
            'nilai_akhir' => $request->nilai
        ]);
        toast('Data telah diubah!', 'success', 'top-right');
        return redirect()->back();
    }

    public function get_kelas_pengisian(Request $request)
    {
        $id_tingkat = $request->id_tingkat;

        $data = Kelas::where('tingkat_id', $id_tingkat)->get();

        echo "<option value=''>Pilih Kelas</option>";
        foreach ($data as $data) {
            echo "<option value='$data->id'>$data->nama_kelas</option>";
        }
    }

    public function get_mapel_pengisian(Request $request)
    {
        $id_kelas = $request->id_kelas;

        $data = Mapel::where('kelas_id', $id_kelas)->get();

        echo "<option value=''>Pilih Mata Pelajaran</option>";
        foreach ($data as $data) {
            echo "<option value='$data->id'>$data->mapel</option>";
        }
    }

    public function get_table_pengisian(Request $request)
    {
        $id_mapel = $request->id_mapel;

        $data = Perencanaan::where('mapel_id', $id_mapel)->get();
        echo "<option value=''>Pilih Perencanaan</option>";
        foreach ($data as $data) {
            echo "<option value='$data->id'>$data->nama_materi</option>";
        }
    }

    public function get_table_perencanaan(Request $request)
    {
        $id_perencanaan = $request->id_perencanaan;

        $data = Penilaian::where('perencanaan_id', $id_perencanaan)->get();
        echo "
                <tr>
                <td width='10'>No</td>
                <td><span style='padding-left: 3px'>Nama Murid</span></td>
                <td width='10'>Nilai Akhir</td>
                <td width='10'>Save / Edit</td>
            </tr>
        ";
        
        foreach ($data as $data){
        echo "<tr>
            <td>$data->id</td>
            <td><input type='text' class='form-control' value='$data->nama' readonly></td>
            <td>$data->nilai_akhir</td>
            <td>
                <a data-bs-toggle='modal' data-bs-target='#edit$data->id' style='cursor:pointer'>edit</a>
            </td>
        </tr>";
        }
    }

    public function data_rapors($data)
    {
        $data = Murid::where('kelas', $data)->get();
        return view('guru.data_rapor', [
            'data' => $data
        ]);
    }

    public function lihat_rapor($id)
    {
        $murid = Murid::where('id', $id)->first();
        $rapor = Rapor::where('murid_id', $murid->id)->get();

        return view('guru.lihat_rapor', [
            'rapor' => $rapor,
            'murid' => $murid
        ]);
    }

    // public function cetak_pdf($id)
    // {
    //     $murid = Murid::where('id', $id)->first();
    //     $rapor = Rapor::where('murid_id', $murid->id)->get();

    //     $pdf = PDF::loadview('admin.rapor_pdf', [
    //         'rapor' => $rapor,
    //         'murid' => $murid
    //     ]);
    //     return $pdf->download('Rapor ' . $murid->nama . '.pdf');;
    // }

}
