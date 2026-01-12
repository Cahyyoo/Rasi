@extends('guru.home')

@section('judul', 'Lihat Rapor')

@section('konten')
<div class="container col-md-12">
	<a href="/home/cetakPDF-wakel/{{ $murid->id }}" class="btn btn-primary" style="padding: 8px; float: right;">Download PDF</a>
	<div class="head">
		<table>
			<tr>
				<td>Nama</td>
				<td>:</td>
				<td>{{ $murid->nama }}</td>
			</tr>
			<tr>
				<td>NIS</td>
				<td>:</td>
				<td>{{ $murid->nis }}</td>
			</tr>
			<tr>
				<td>Kelas</td>
				<td>:</td>
				<td>{{ $murid->kelas }}</td>
			</tr>
			<tr>
				<td>Semester</td>
				<td>:</td>
				<td>{{ $murid->rapor->semester }}</td>
			</tr>
		</table>
	</div>
	<div class="main mt-3">
		<table class="table table-bordered">
			<tr>
				<td width="">Mapel</td>
				<td>KKM</td>
				<td>Pengetahuan</td>
				<td>Keterampilan</td>
				<td>Keseluruhan</td>
				<td>Predikat</td>
			</tr>
			@foreach ($rapor as $item)
				<tr>
					<td>{{ $item->mapel->mapel }}</td>
					<td>60</td>
					<td>{{ $item->nilai_pengetahuan }}</td>
					<td>{{ $item->nilai_keterampilan }}</td>
					<td>{{ ($item->nilai_pengetahuan + $item->nilai_keterampilan) / 2 }}</td>
					<td>{{ (($item->nilai_pengetahuan + $item->nilai_keterampilan) / 2 > 85 ) ? 'A' : 'B' }}</td>
				</tr>
			@endforeach
			<tr>
				<td colspan="6">Catatan Akademik</td>
			</tr>
			<tr>
				<td colspan="6">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Accusantium amet animi quia soluta</td>
			</tr>
			<tr>
				<td colspan="3">Kehadiran</td>
				<td colspan="3">Jumlah</td>
			</tr>
			<tr>
				<td colspan="3">Absen</td>
				<td colspan="3">5</td>
			</tr>
			<tr>
				<td colspan="3">Sakit</td>
				<td colspan="3">10</td>
			</tr>
			<tr>
				<td colspan="3">Alfa</td>
				<td colspan="3">10</td>
			</tr>
		</table>
	</div>
</div>
@endsection