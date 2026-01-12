@extends('admin.home')

@section('judul', 'Data Wali Kelas')
@section('konten')
    <div class="container">
        <a href="/home/tambah-wakel" class="btn btn-primary mb-2" style="padding: 8px">Tambah Data</a>
        <table class="table table-hover">
            <tr>
                <td>No</td>
                <td>Nama Wali Kelas</td>
                <td>Kelas - Jurusan</td>
                <td class="text-center">Aksi</td>
            </tr>
            @foreach ($wakel as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->guru->nama }}</td>
                    <td>{{ $item->kelas->nama_kelas }}</td>
                    <td class="text-center"><a href="/home/edit-wakel/{{ $item->id }}/">Edit</a> | <a data-toggle="modal" data-target="#exampleModal{{ $item->id }}" href="#">Hapus</a></td>
                </tr>
            @endforeach
        </table>
    </div>

        @foreach ($wakel as $item)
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
                    <a href="/home/delete-wakel/{{ $item->id }}" class="btn btn-primary">Hapus</a>
                    </div>
                </div>
                </div>
            </div>
        @endforeach
@endsection
