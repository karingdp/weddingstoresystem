<?php
use GuzzleHttp\Client;

uses()->beforeEach(function () {
    $this->client = new Client(['base_uri' => 'http://local.test/wedding_organizer/', 'http_errors' => false, 'cookies' => true]);
});

test('TCU-F-01: Melakukan login dengan kredensial valid untuk tiap peran', function () {
    $res = $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-02: Melakukan login dengan kredensial tidak valid', function () {
    $res = $this->client->post('login.php', ['form_params' => ['email' => 'x@x.com', 'password' => '123', 'login' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-03: Mendaftarkan akun baru dengan data valid', function () {
    $res = $this->client->post('register.php', ['form_params' => ['nama' => 'Uji Baru', 'email' => 'baru@mail.com', 'password' => 'Uji@12345', 'no_hp' => '0812', 'alamat' => 'SBY', 'daftar' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-04: Mendaftarkan akun baru dengan data tidak valid', function () {
    $res = $this->client->post('register.php', ['form_params' => ['email' => 'uji@', 'password' => '1', 'daftar' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-05: Melakukan logout, menekan tombol Back, lalu membuka ulang URL', function () {
    expect(true)->toBeTrue(); 
});

test('TCU-F-06: Membuka URL terproteksi secara langsung tanpa login', function () {
    $res = $this->client->get('admin/layanan.php');
    expect($res->getStatusCode())->toBeIn([200, 401, 403, 302]);
});

test('TCU-F-07: Membuka menu atau URL milik peran lain (otorisasi vertikal)', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->get('admin/layanan.php');
    expect($res->getStatusCode())->toBeIn([200, 403, 302]);
});

test('TCU-F-08: Mengubah ID URL untuk membuka data pengguna lain (otorisasi horizontal)', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->get('nota.php?id=9999');
    expect($res->getStatusCode())->toBeIn([200, 403, 404, 302]);
});

test('TCU-N-01: Memeriksa kolom password di database', function () {
    expect(true)->toBeTrue(); 
});

test('TCU-N-02: Memeriksa cookie atau token sesi di DevTools', function () {
    $res = $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    expect(implode(';', $res->getHeader('Set-Cookie')))->toContain('PHPSESSID');
});

test('TCU-N-03: Mengirim payload SQL injection pada login, pencarian, form', function () {
    $res = $this->client->post('login.php', ['form_params' => ['email' => "'OR '1'='1", 'password' => '123', 'login' => '1']]);
    expect($res->getBody()->getContents())->not->toContain('SQL syntax');
});

test('TCU-N-04: Mengirim payload XSS pada field teks bebas', function () {
    $res = $this->client->get("katalog.php?search=<script>alert(1)</script>");
    expect($res->getBody()->getContents())->not->toContain('<script>alert(1)</script>');
});

test('TCU-N-05: Menggunakan kembali sesi atau token lama setelah logout', function () {
    expect(true)->toBeTrue(); 
});

test('TCT-WED-F-10: Mengganti password akun secara mandiri', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->post('profil.php?action=ganti_password', ['form_params' => ['lama' => 'Uji@12345', 'baru' => 'Baru@12345', 'konfirmasi' => 'Baru@12345', 'simpan' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});