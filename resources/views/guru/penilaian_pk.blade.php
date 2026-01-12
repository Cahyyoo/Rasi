@extends('guru.home')

@section('judul', 'Data Penilaian PK')
@section('konten')
@include('sweetalert::alert')
<div class="container">

    <table>
        <tr>
            <td>
                <label for="">Tingkat Kelas</label>
            </td>
            <td>
                <select id="tingkat-kelas" class="form-select" aria-label="Default select example">
                    <option value="">Pilih Tingkat</option>
                    @foreach ($data as $data)
                        <option value="{{ $data->id }}">{{ $data->tingkat }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>
                <label for="">Rombongan Belajar</label>
            </td>
            <td>
                <select id="kelas" class="form-select">
                    <option value="">Pilih Kelas</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>
                <label for="">Mata Pelajaran</label>
            </td>
            <form action="/home/penilaian-pk/cari-perencanaan" method="get">
                @csrf
            <td>
                <select name="mapel" id="mapel" class="form-select">
                    <option value="">Pilih Mata Pelajaran</option>
                </select>
            </td>
            </form>
        </tr>
    </table>

    <table class="table table-bordered mt-3" id="table-data">
        <tr>
            <td width='10'>No</td>
            <td><span style='padding-left: 3px'>Nama Materi</span></td>
            <td width='10'>Save / Edit</td>
        </tr>
        @php
            $a = 1;
        @endphp
        
    </table>

</div>





<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    });

    $(document).ready(function() {
        $("#tingkat-kelas").on('change', function() {
            let id_tingkat = $('#tingkat-kelas').val();

            $.ajax({
                type : 'POST',
                url : "{{ route('getkelas') }}",
                data : {id_tingkat:id_tingkat},
                cache : false,

                success : function(data){
                    $('#kelas').html(data);
                },
                error : function(data){
                    console.log('error :' , data);
                }
            });
        });
    });
</script>

<script>

    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    });


    $(document).ready(function() {
        $("#kelas").on('change', function() {
            let id_kelas = $('#kelas').val();

            $.ajax({
                type : 'POST',
                url : "{{ route('getmapel') }}",
                data : {id_kelas:id_kelas},
                cache : false,

                success : function(data){
                    $('#mapel').html(data);
                },
                error : function(data){
                    console.log('error :' , data);
                }
            });
        });
    });
</script>

<script>

    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    });


    $(document).ready(function() {
        $("#mapel").on('change', function() {
            let id_mapel = $('#mapel').val();
            console.log(id_mapel);

            $.ajax({
                type : 'POST',
                url : "{{ route('gettable') }}",
                data : {id_mapel:id_mapel},
                cache : false,

                success : function(data){
                    $('#table-data').html(data);
                },
                error : function(data){
                    console.log('error :' , data);
                }
            });
        });
    });
</script>


<!-- Modal -->
<form action="/save-perencanaan" method="POST">
    @csrf
    <div class="modal fade" id="tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Materi</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table>
                    <tr>
                        <td>Nama Materi</td>
                        <td> : </td>
                        <td>
                            <input type="text" class="form-control" placeholder="Nama Materi" name="materi">
                        </td>
                    </tr>
                    <tr>
                        <td>Mata Pelajaran</td>
                        <td> : </td>
                        <td>
                            <select name="mapel" class="form-select">
                                @foreach ($mapel as $data)
                                    <option value="{{ $data->id }}">{{ $data->mapel }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </div>
        </div>
    </div>
</form>

<!-- Modal -->
@foreach ($perencanaan as $data)
<form action="/edit-perencanaan/{{ $data->id }}" method="POST">
    @csrf
        <div class="modal fade" id="edit{{ $data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Materi</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table>
                        <tr>
                            <td>Nama Materi</td>
                            <td> : </td>
                            <td>
                                <input type="text" class="form-control" placeholder="Nama Materi" name="materi" value="{{ $data->nama_materi }}">
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </div>
            </div>
        </div>
    </form>
@endforeach
@endsection