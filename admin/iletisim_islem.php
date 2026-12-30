<?php
// Public contact form retired. Historical messages are retained in the database; the admin module is retired.
http_response_code(410);
header('Content-Type: text/plain; charset=UTF-8');
echo 'Mesaj formu artık kullanılmıyor. İletişim bilgileri için ana sayfayı ziyaret edin.';
