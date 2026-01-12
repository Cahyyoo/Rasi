@extends('admin.home')

@section('judul', 'Data Rapor Siswa')
@section('konten')
    <div class="container">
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
            @foreach ($data as $key => $data)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $data->nis }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->tempat_lahir }}</td>
                    <td>{{ $data->agama }}</td>
                    <td>{{ $data->kelas }}</td>
                    <td class="text-center"><a href="/home/lihat-rapor/{{ $data->id }}/">Lihat Rapor</a></td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
