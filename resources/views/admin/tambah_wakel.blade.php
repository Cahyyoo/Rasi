@extends('admin.home')    

@section('judul', 'Form Tambah Wali Kelas')

@section('konten')
    <div class="card-body">
        <form class="forms-sample" action="/home/store-wakel" method="post">
        @csrf
        <div class="form-group">
            <label for="exampleInputNamaGuru3">Nama</label>
            <select name="guru_id" class="form-control" id="exampleInputNamaGuru3">
                @foreach ($guru as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="exampleInputKelas1">Kelas</label>
            <select name="kelas_id" class="form-control" id="exampleInputNamaGuru3">
                @foreach ($kelas as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary me-2">Submit</button>
        <a href="http://127.0.0.1:8000/home/data-wakel/" class="btn btn-light">Cancel</a>
        </form>
    </div>
@endsection
