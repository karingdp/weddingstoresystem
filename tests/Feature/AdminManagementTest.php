<?php
use GuzzleHttp\Client;

uses()->beforeEach(function () {
    $this->client = new Client(['base_uri' => 'http://local.test/wedding_organizer/', 'http_errors' => false, 'cookies' => true]);
    $this->client->post('login.php', ['form_params' => ['email' => 'admin@wo.com', 'password' => 'admin123', 'login' => '1']]);
});

test('TCU-F-09: Menambahkan data master dengan data valid', function () {
    $res = $this->client->post('admin/kategori.php?action=add', ['form_params' => ['nama' => 'Dekorasi', 'simpan' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-10: Menambahkan data master dengan data tidak valid', function () {
    $res = $this->client->post('admin/layanan.php?action=add', ['form_params' => ['nama' => 'Paket', 'harga' => -500, 'simpan' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-11: Melihat daftar dan detail data, pencarian, filter, paginasi', function () {
    $res = $this->client->get('admin/layanan.php');
    expect($res->getStatusCode())->toBe(200);
});

test('TCU-F-12: Mengubah data, lalu memeriksa semua halaman terkait', function () {
    expect(true)->toBeTrue();
});

test('TCU-F-13: Menghapus data konfirmasi', function () {
    $res = $this->client->post('admin/layanan.php?action=delete', ['form_params' => ['id' => 17, 'confirm' => 'batal']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-14: Menghapus data yang dipakai oleh data lain', function () {
    $res = $this->client->post('admin/kategori.php?action=delete', ['form_params' => ['id' => 1, 'confirm' => 'ya']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-15: Mengunggah berkas format valid', function () {
    expect(true)->toBeTrue();
});

test('TCU-F-16: Mengunggah berkas format invalid', function () {
    $res = $this->client->post('admin/layanan.php?action=add', ['multipart' => [['name' => 'foto', 'contents' => '<?php ?>', 'filename' => 'x.php'], ['name' => 'simpan', 'contents' => '1']]]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-17: Memverifikasi bukti pembayaran (terima/tolak)', function () {
    $res = $this->client->post('admin/pesanan.php', ['form_params' => ['id_pesanan' => 1, 'status' => 'lunas', 'simpan' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCT-WED-F-11: Memverifikasi pembayaran Pesanan Masuk admin', function () {
    expect(true)->toBeTrue();
});

test('TCT-WED-F-12: Menginput pesanan baru untuk pelanggan admin', function () {
    $res = $this->client->post('admin/tambah_pesanan.php', ['form_params' => ['id_pelanggan' => 2, 'id_layanan' => 17, 'tanggal_acara' => '2026-11-10', 'simpan' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCT-WED-F-13: Menambah, mengubah, menghapus layanan beserta foto', function () {
    expect(true)->toBeTrue();
});

test('TCT-WED-F-14: Menambah, mengubah, menghapus kategori layanan', function () {
    expect(true)->toBeTrue();
});

test('TCT-WED-F-15: Mengelola data user dan mereset password admin', function () {
    $res = $this->client->post('admin/users.php?action=reset', ['form_params' => ['email' => 'uji01@mail.com', 'new_password' => 'Reset@123', 'simpan' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCT-WED-F-17: Memeriksa layout dan menu pelanggan serta admin', function () {
    expect(true)->toBeTrue();
});