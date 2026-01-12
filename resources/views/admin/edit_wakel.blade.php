@extends('admin.home')    

@section('judul', 'Form Edit Wali Kelas')

@section('konten')
    <div class="card-body">
        <form class="forms-sample" action="/home/update-wakel" method="post">
            <input type="hidden" name="id" value="{{ $data->id }}">
        @csrf
        <div class="form-group">
            <label for="exampleInputNamaGuru3">Nama</label>
            <select name="guru_id" class="form-control" id="exampleInputNamaGuru3">
                @foreach ($guru as $item)
                    <option value="{{ $item->id }}" {{ ($data->guru_id == $item->id) ? 'selected' : '' }}>{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="exampleInputKelas1">Kelas</label>
            <select name="kelas_id" class="form-control" id="exampleInputNamaGuru3">
                @foreach ($kelas as $item)
                    <option value="{{ $item->id }}" {{ ($data->kelas_id == $item->id) ? 'selected' : '' }}>{{ $item->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary me-2">Submit</button>
        <button class="btn btn-light">Cancel</button>
        </form>
    </div>
@endsection
