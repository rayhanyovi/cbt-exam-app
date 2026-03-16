<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Kode Login Proktor | All in One CBT</title>

    <link href="<?= base_url()?>favicon.ico" rel="shortcut icon">
    <link rel="stylesheet" href="<?= base_url();?>assets/kartu/css/cetak.min.css">

    <script type="text/javascript" src="<?= base_url();?>assets/kartu/plugins/jquery/jquery-3.2.1.min.js"></script>
    <script type="text/javascript" src="<?= base_url();?>assets/kartu/plugins/jquery/jquery-migrate-1.4.1.min.js"></script>
    <script type="text/javascript" src="<?= base_url();?>assets/kartu/plugins/qrcode/qrcode.min.js"></script>
  </head>
  <body>
	<style>
	  .page { padding: 1cm; }
	  td { padding: 5px; }
	</style>
	<?php $per_pg = 12; $jum_page = ceil($isi->num_rows() / $per_pg);
	foreach ($isi->result() as $row) { $val[] = $row; }
	$c = 0; for ($pg = 0; $pg < $jum_page; $pg++) {
	?><div class="page">
	  <center>
		<table align="center" width="100%">
	      <tbody>
		    <?php for ($b = 0; $b < 6; $b++) {
			?><tr>
			  <td style="padding:3px;">
				<?php $nb1 = $c + $b + $pg;
				if (!empty($val[$nb1])) {?><table style="width:10.4cm;border:1px solid #666;" class="kartu">
				  <tbody>
					<tr>
					  <td colspan="3" style="border-bottom:1px solid #666; padding: 0;">
						<table width="100%" class="kartu">
						  <tbody>
							<tr>
							  <td style="padding: 4px"><img src="<?= base_url();?>assets/kartu/img/tutwuri.jpg" height="40"></td>
							  <td align="center" style="font-weight:bold; padding: 4px;">
								<font size="+1"><?= strtoupper(id_kegiatan());?><br/>
								KODE LOGIN PROKTOR</font>
							  </td>
							  <td style="padding: 4px; text-align: right">
								<div class="qrcode" id="qr_<?=$val[$nb1]->kd_ruang;?>" data-value="<?= $val[$nb1]->kd_ruang;?>" style="float: right" title="<?= $val[$nb1]->kd_ruang;?>">
								  <canvas width="40" height="40" style="display: none;"></canvas>
								</div>
							  </td>
							</tr>
						  </tbody>
						</table>
					  </td>
					</tr>
					<tr>
					  <td colspan="3" align="center">
						<strong><br/></strong><br/>
					  </td>
					</tr>
					<tr><td colspan="3" align="center" class="f14"><?= $val[$nb1]->kd_ruang ?></td></tr>
					<tr><td colspan="3" align="center">Password : <?= $val[$nb1]->ps_ruang ?></td></tr>
					<tr><td colspan="3" align="center"><br/>RUANG <?= $val[$nb1]->no_ruang ?> - <?= ($val[$nb1]->nm_ruang) ? $val[$nb1]->nm_ruang :  'NAMA RUANG BELUM DIISI' ?></td></tr>
					<tr><td colspan="3"></td></tr>
				  </tbody>
				</table>
			  <?php } ?></td>
			  <td style="padding:3px;">
				<?php $c = $c + 1; $nb2 = $c + $b + $pg;
				if (!empty($val[$nb2])) {?><table style="width:10.4cm;border:1px solid #666;" class="kartu">
				  <tbody>
					<tr>
					  <td colspan="3" style="border-bottom:1px solid #666; padding: 0;">
						<table width="100%" class="kartu">
						  <tbody>
							<tr>
							  <td style="padding: 4px"><img src="<?= base_url();?>assets/kartu/img/tutwuri.jpg" height="40"></td>
							  <td align="center" style="font-weight:bold; padding: 4px;">
								<font size="+1"><?= strtoupper(id_kegiatan());?><br/>
								KODE LOGIN PROKTOR</font>
							  </td>
							  <td style="padding: 4px; text-align: right">
								<div class="qrcode" id="qr_<?= $val[$nb2]->kd_ruang;?>" data-value="<?= $val[$nb2]->kd_ruang;?>" style="float: right" title="<?= $val[$nb2]->kd_ruang;?>">
								  <canvas width="40" height="40" style="display: none;"></canvas>
								</div>
							  </td>
							</tr>
						  </tbody>
						</table>
					  </td>
					</tr>
					<tr>
					  <td colspan="3" align="center">
						<strong><br/></strong><br/>
					  </td>
					</tr>
					<tr><td colspan="3" align="center" class="f14"><?= $val[$nb2]->kd_ruang ?></td></tr>
					<tr><td colspan="3" align="center">Password : <?= $val[$nb2]->ps_ruang ?></td></tr>
					<tr><td colspan="3" align="center"><br/>RUANG <?= $val[$nb2]->no_ruang ?> - <?= ($val[$nb2]->nm_ruang) ? $val[$nb2]->nm_ruang :  'NAMA RUANG BELUM DIISI' ?></td></tr>
					<tr><td colspan="3"></td></tr>
				  </tbody>
				</table>
			  <?php } ?></td>
		    </tr><?php } ?>
		  </tbody>
		</table>
	  </center>
	</div>
	<?php $c = $c + 5; } ?>

    <script>
    	$('.qrcode').each(function(){
    		new QRCode(document.getElementById($(this).attr('id')), {
			    text: $(this).attr('data-value'),
			    width: 40,
			    height: 40,
			    colorDark : "#000000",
			    colorLight : "#ffffff",
			    correctLevel : QRCode.CorrectLevel.H
			});
    	});
    </script>

  </body>
</html>
<script>
window.print();
</script>
