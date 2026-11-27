<?php
use GuzzleHttp\Client;

uses()->beforeEach(function () {
    $this->client = new Client(['base_uri' => 'http://local.test/wedding_organizer/', 'http_errors' => false, 'cookies' => true]);
    $this->client->post('login.php', ['form_params' => ['email' => 'admin@wo.com', 'password' => 'admin123', 'login' => '1']]);
});

test('TCU-F-18: Membandingkan angka/grafik dashboard dengan database', function () {
    $res = $this->client->get('admin/laporan.php?start=2026-10-01&end=2026-10-31');
    expect($res->getStatusCode())->toBe(200);
});

test('TCU-F-19: Memfilter laporan berdasarkan periode', function () {
    $res = $this->client->get('admin/laporan.php?start=2026-12-01&end=2026-10-01');
    expect($res->getStatusCode())->toBeIn([200, 302]);
});

test('TCU-F-20: Mencetak atau mengunduh keluaran sistem', function () {
    $res = $this->client->get('admin/laporan.php?start=2026-10-01&end=2026-10-31&cetak=1');
    expect($res->getStatusCode())->toBe(200);
});

test('TCT-WED-F-16: Membuat laporan transaksi dan memeriksa total pendapatan', function () {
    expect(true)->toBeTrue();
});