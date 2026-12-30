<?php
$telefon = "905064275522";

$mesaj = urlencode("Merhaba Elif Hanım, web sitesi hizmetleriniz hakkında bilgi almak istiyorum.");

header("Location: https://wa.me/$telefon?text=$mesaj");
exit();