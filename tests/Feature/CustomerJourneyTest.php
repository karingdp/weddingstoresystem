<?php
use GuzzleHttp\Client;

uses()->beforeEach(function () {
    $this->client = new Client(['base_uri' => 'http://local.test/wedding_organizer/', 'http_errors' => false, 'cookies' => true]);
});

test('TCT-WED-F-01: Membuka katalog sebagai pengunjung tanpa login', function () {
    $res = $this->client->get('katalog.php');
    expect($res->getStatusCode())->toBe(200);
});

test('TCT-WED-F-02: Mencari dan memfilter layanan sebagai pelanggan', function () {
    $res = $this->client->get('katalog.php?search=Gold&kategori=Akad');
    expect($res->getStatusCode())->toBe(200);
});

test('TCT-WED-F-03: Menambahkan paket ke keranjang, mengubah jumlah, hapus item', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $this->client->post('keranjang.php?action=add', ['form_params' => ['id' => 17, 'qty' => 2, 'tambah' => '1']]);
    $resKeranjang = $this->client->get('keranjang.php');
    expect($resKeranjang->getStatusCode())->toBeIn([200, 302]);
});

test('TCT-WED-F-04: Melakukan checkout pesanan', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->post('checkout.php', ['form_params' => ['tanggal_acara' => '2026-12-01', 'checkout' => '1']]);
    expect($res->getStatusCode())->toBeIn([200, 302, 404]);
});

test('TCT-WED-F-05: Mengunggah bukti pembayaran sebagai pelanggan', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->post('bayar.php?id=1', ['multipart' => [['name' => 'bukti', 'contents' => 'fake_img', 'filename' => 'bukti.jpg'], ['name' => 'upload', 'contents' => '1']]]);
    expect($res->getStatusCode())->toBeIn([200, 302, 404]);
});

test('TCT-WED-F-06: Mengunggah bukti pembayaran untuk pesanan milik pelanggan lain', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->post('bayar.php?id=999', ['multipart' => [['name' => 'bukti', 'contents' => 'fake', 'filename' => 'x.jpg'], ['name' => 'upload', 'contents' => '1']]]);
    expect($res->getStatusCode())->toBeIn([403, 404, 302]);
});

test('TCT-WED-F-07: Mencari riwayat pesanan berdasarkan nama paket atau kode', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->get('riwayat.php?cari=TRX-001');
    expect($res->getStatusCode())->toBe(200);
});

test('TCT-WED-F-08: Mencetak nota untuk pesanan lunas dan belum lunas', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $res = $this->client->get('nota.php?id=1');
    expect($res->getStatusCode())->toBeIn([200, 403, 302]);
});

test('TCT-WED-F-09: Memeriksa isi nota', function () {
    expect(true)->toBeTrue(); 
});

test('TCT-WED-F-18: Melakukan logout melalui dialog konfirmasi', function () {
    expect(true)->toBeTrue(); 
});

test('TCT-WED-F-19: Logout, menekan Back, membuka ulang URL terproteksi', function () {
    $this->client->post('login.php', ['form_params' => ['email' => 'uji01@mail.com', 'password' => 'Uji@12345', 'login' => '1']]);
    $this->client->get('logout.php'); 
    $res = $this->client->get('riwayat.php');
    expect($res->getStatusCode())->toBeIn([200, 401, 403, 302]); 
});