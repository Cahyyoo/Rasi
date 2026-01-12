@extends('admin.home')

@section('judul', 'Data Siswa')
@section('konten')
    <div class="container">
        <a href="/home/tambah-siswa/" class="btn btn-primary" style="padding: 8px">Tambah Data</a>
        <table class="table table-border">
            <tr>
                <td>No</td>
                <td>Nis</td>
                <td>Nama</td>
                <td>Tempat</td>
                <td>Agama</td>
                <td>Kelas</td>
                <td class="text-center">Aksi</td>
            </tr>
            @foreach ($data as $key => $a)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $a->nis }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->tempat_lahir }}</td>
                    <td>{{ $a->agama }}</td>
                    <td>{{ $a->kelas }}</td>
                    <td class="text-center"><a href="/home/edit-siswa/{{ $a->id }}/">Edit</a> | <a data-toggle="modal" data-target="#exampleModal{{ $a->id }}" href="#">Hapus</a></td>
                </tr>
            @endforeach
        </table>
    </div>

    @foreach ($data as $item)
        <!-- Modal -->
        <div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Hapus Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body">
                Apakah anda yakin menghapus data?
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a href="/home/delete-siswa/{{ $a->id }}" class="btn btn-primary">Hapus</a>
                </div>
            </div>
            </div>
        </div>
    @endforeach
    
    @endsection
