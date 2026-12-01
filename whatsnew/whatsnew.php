<?php
$whatsNew = '/home/pasciona01/www/yokotadc/whatsnew/index.html';
$fileSize = filesize($whatsNew);
if ($fileSize == 0) {
	print ('ただいま新着情報はございません。');
} else {
	readfile($whatsNew);
}
?>
