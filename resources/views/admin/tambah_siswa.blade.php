@extends('admin.home')    

@section('judul', 'Form Tambah Siswa')

@section('konten')
    <div class="card-body">
        <form class="forms-sample" action="/home/store-siswa" method="post">
        @csrf
        <div class="form-group">
            <label for="exampleInputNIS1">NIS</label>
            <input type="text" class="form-control" id="exampleInputNIS1" placeholder="Nis Siswa" name="nis">
        </div>
        <div class="form-group">
            <label for="exampleInputNamaSiswa3">Nama</label>
            <input type="text" class="form-control" id="exampleInputNamaSiswa3" placeholder="Nama Siswa" name="nama">
        </div>
        <div class="form-group">
            <label for="exampleInputtempat4">Tempat Lahir</label>
            <input type="text" class="form-control" id="exampleInputtempat4" placeholder="Tempat Lahir Siswa" name="tempat_lahir">
        </div>
        <div class="form-group">
            <label for="exampleSelectJenisKelamin">Jenis Kelamin</label>
            <select class="form-control" id="exampleSelectJenisKelamin" name="jenis_kelamin">
                <option hidden>Jenis Kelamin Siswa</option>
                <option disabled>Jenis Kelamin Siswa</option>
                <option>Laki-laki</option>
                <option>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="exampleInputAgama1">Agama</label>
            <input type="text" class="form-control" id="exampleInputAgama1" placeholder="Agama Siswa" name="agama">
        </div>
        <div class="form-group">
            <label for="kelas">Kelas</label>
            <select class="form-control" id="kelas" name="kelas">
                <option disabled>Pilih Kelas</option>
                <option hidden>Pilih Kelas</option>
                @foreach ($kelas as $item)
                    <option>{{ $item->nama_kelas }}</option>
                @endforeach
            </select>
            {{-- <input type="text" class="form-control" id="kelas" name="kelas"> --}}
        </div>

        {{-- <div class="form-group">
            <input type="hidden" class="form-control" id="slug" placeholder="Slug Siswa" name="slug">
        </div> --}}

        <button type="submit" class="btn btn-primary me-2">Submit</button>
        <button class="btn btn-light">Cancel</button>
        </form>
    </div>

    {{-- <script>
        const kelas = document.querySelector('#kelas');
        const slug = document.querySelector('#slug');

        kelas.addEventListener('change', function() {
            console.log(kelas.value)
            fetch('/siswaSlug?kelas=' + kelas.value)
                .then(response => response.json())
                .then(data => slug.value = data.slug)
        });

    </script> --}}

@endsection
