	<!DOCTYPE html>
	<html lang="en">

	<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Rapor Siswa </title>
	<!-- plugins:css -->
	
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

	</head>
	<body>
		<h4 class="text-center">Rapor Siswa</h4>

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

		<table cellspacing="0" cellpadding="10" width="100%">
			<tr>
				<td>Kepala Sekolah</td>
				<td class="text-right">Wali Kelas</td>
			</tr>
			<tr><td colspan="2"></td></tr>
			<tr><td colspan="2"></td></tr>
			<tr><td colspan="2"></td></tr>
			<tr><td colspan="2"></td></tr>
			<tr>
				<td colspan="2" class="text-center">Orang Tua Murid</td>
			</tr>
		</table>

		{{-- <div class="Tanda-tangan">
			<div class="kepala-guru mt-5">
				<span style="height: 120px;">Kepala Sekolah</span>
				<span style="height: 120px;">Guru</span>
			</div>
			<div style="display: flex; justify-content: space-around;">
				<span style="height: 120px;">Orang tua Murid</span>
			</div>
		</div> --}}
	
	</body>

	</html>