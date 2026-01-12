@extends('admin.home')    

@section('judul', 'Form Edit Guru Mata Pelajaran')

@section('konten')
    <div class="card-body">
        <form class="forms-sample" action="/home/update-guru" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $data->id }}">
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
        <div class="form-group">
            <label for="exampleInputNIP1">NIP</label>
            <input type="text" class="form-control" id="exampleInputNIP1" placeholder="Nip Guru" name="nip" value="{{ $data->nip }}">
        </div>
        <div class="form-group">
            <label for="exampleInputNamaGuru3">Nama</label>
            <input type="text" class="form-control" id="exampleInputNamaGuru3" placeholder="Nama Guru" name="nama" value="{{ $data->nama }}">
        </div>
        <div class="form-group">
            <label for="exampleInputtempat4">Tempat Lahir</label>
            <input type="text" class="form-control" id="exampleInputtempat4" placeholder="Tempat Lahir Guru" name="tempat_lahir" value="{{ $data->tempat_lahir }}">
        </div>
        <div class="form-group">
            <label for="exampleSelectJenisKelamin">Jenis Kelamin</label>
            <select class="form-control" id="exampleSelectJenisKelamin" name="jenis_kelamin">
                <option hidden>Jenis Kelamin Guru</option>
                <option disabled>Jenis Kelamin Guru</option>
                <option {{ ($data->jenis_kelamin == 'Laki-laki') ? 'selected' : '' }}>Laki-laki</option>
                <option {{ ($data->jenis_kelamin == 'Perempuan') ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="exampleInputAgama1">Agama</label>
            <input type="text" class="form-control" id="exampleInputAgama1" placeholder="Agama Guru" name="agama" value="{{ $data->agama }}">
            <div class="form-group">
                <label for="exampleInputKelas1">Kelas</label>
                <select class="form-control" id="exampleInputKelas1" placeholder="Kelas Guru Mengajar" name="kelas_id">
                    <option value="" hidden>Pilih Kelas</option>
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" {{ ($data->kelas_id == $item->id) ? 'selected' : '' }}>{{ $item->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="exampleInputTingkat1">Tingkat</label>
                <select class="form-control" id="exampleInputTingkat1" placeholder="Tingkat Guru Mengajar" name="tingkat_id">
                    <option value="" hidden>Pilih Tingkat</option>
                    @foreach ($tingkat as $item)
                        <option value="{{ $item->id }}" {{ ($data->tingkat_id == $item->id) ? 'selected' : '' }}>{{ $item->tingkat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="exampleInputMapel1">Mapel</label>
                <select class="form-control" id="exampleInputMapel1" placeholder="Mapel Guru Mengajar" name="mapel_id">
                    <option value="" hidden>Pilih Mata Pelajaran</option>
                    @foreach ($mapel as $item)
                        <option value="{{ $item->id }}" {{ ($data->mapel_id == $item->id) ? 'selected' : '' }}>{{ $item->mapel }}</option>
                    @endforeach
                </select>
            </div>
        <button type="submit" class="btn btn-primary me-2">Submit</button>
        <button class="btn btn-light">Cancel</button>
        </form>
    </div>
@endsection
