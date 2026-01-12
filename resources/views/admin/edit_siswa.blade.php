@extends('admin.home')

@section('judul', 'Form Edit Siswa')

@section('konten')
<div class="card-body">
    <form class="forms-sample" action="/home/update-siswa" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="form-group">
            <label for="exampleInputNIS1">NIS</label>
            <input type="text" class="form-control" id="exampleInputNIS1" placeholder="Nis Siswa" name="nis" value="{{ $data->nis }}">
        </div>
        <div class="form-group">
            <label for="exampleInputNamaSiswa3">Nama</label>
            <input type="text" class="form-control" id="exampleInputNamaSiswa3" placeholder="Nama Siswa" name="nama" value="{{ $data->nama }}">
        </div>
        <div class="form-group">
            <label for="exampleInputtempat4">Tempat Lahir</label>
            <input type="text" class="form-control" id="exampleInputtempat4" placeholder="Tempat Lahir Siswa" name="tempat_lahir" value="{{ $data->tempat_lahir }}">
        </div>
        <div class="form-group">
            <label for="exampleSelectJenisKelamin">Jenis Kelamin</label>
            <select class="form-control" id="exampleSelectJenisKelamin" name="jenis_kelamin">
                <option hidden>Jenis Kelamin Siswa</option>
                <option disabled>Jenis Kelamin Siswa</option>
                <option {{ ($data->jenis_kelamin == 'Laki-laki') ? 'selected' : '' }}>Laki-laki</option>
                <option {{ ($data->jenis_kelamin == 'Perempuan') ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="exampleInputAgama1">Agama</label>
            <input type="text" class="form-control" id="exampleInputAgama1" placeholder="Agama Siswa" name="agama" value="{{ $data->agama }}">
        </div>
        <div class="form-group">
            <label for="kelas">Kelas</label>
            <select class="form-control" id="kelas" name="kelas">
                <option disabled>Pilih Kelas</option>
                <option hidden>Pilih Kelas</option>
                @foreach ($kelas as $item)
                    <option {{ ($data->kelas == $item->nama_kelas) ? 'selected' : '' }}>{{ $item->nama_kelas }}</option>
                @endforeach
            </select>
            {{-- <input type="text" class="form-control" id="kelas" name="kelas"> --}}
        </div>
        <button type="submit" class="btn btn-primary me-2">Submit</button>
        <button class="btn btn-light">Cancel</button>
    </form>
</div>
@endsection