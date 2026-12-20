<?php

require __DIR__ . '/../bootstrap.php';



unset(
    $_SESSION['admin_id'],
    $_SESSION['admin_nama'],
    $_SESSION['csrf'],
    $_SESSION['pesan'],
    $_SESSION['hasil_admin']
);




session_regenerate_id(true);

session_write_close();



header('Cache-Control: no-store');

header('Location: admin-login.php', true, 303);

exit;