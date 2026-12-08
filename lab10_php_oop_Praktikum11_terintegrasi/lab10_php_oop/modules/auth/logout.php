<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    redirect(url('dashboard'));
}
csrf_verify();
Auth::logout();
session_start();
flash_set('success', 'Anda telah logout.');
redirect(url('login'));
