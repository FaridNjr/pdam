<div class="container-fluid">
	<div class="row">
		<div class="col-lg-12">
			<table border="">
				<tr>
					<td rowspan="3" width="100"><img src="<?= base_url('assets/'); ?>img/download.png" style="width:87px; height:110px;"></td>
					<td width="700"></td>
				</tr>
				<tr>
					<td></td>
				</tr>
			</table>
			<h3 align="center">
				PDAM UNIT WAKANDA KOTA KONOHA
		  </h3>
			<h3 align="center">
				Himbauan Tagihan Air Pelanggan
			</h3>
			<h6 align="center">
				Jl. Wakanda, Wakanda Barat, Konoha 30257
</h5>
				<hr />
				<hr />
				<h4 align="center">
					HIMBAUAN
		  </h4>
				<h4 align="center">
					PERINGATAN
		  </h4>

				<p> <?php print $getInfo['name']; ?></p>
				<p><?php print $getInfo['alamat']; ?></p>
				<p> <?php print $getInfo['no_telepon']; ?></p>
				<p> <?php print $getInfo['no_kontrol']; ?></p>
				<p> Tagihan anda sudah beberapa bulan terakhir belum di bayar, berikut lama tunggakan <?php print $getInfo['lama_tunggakan']; ?> bulan </p>
				<p> Tanggal Tunggakan <?php print $getInfo['awal']; ?> sampai bulan <?php print $getInfo['akhir']; ?> </p>
				<p> Total Bayaran sebesar Rp <?php print $getInfo['total_tunggakan']; ?></p>
				<p>&nbsp;</p>
				<p align="right">Boleh di isi sendiri sesuai kebutuhan</p>
				<p align="right">TTD</p>
				<p align="right">xxxxxxxxxxxxxxxxxxxx</p>
				<p align="right">999999999999999</p>
	  </div>
	</div>
</div>