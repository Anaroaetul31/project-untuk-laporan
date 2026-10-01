<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\TransaksiGudang;
use App\Models\WilayahPelayanan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BarangMasukKodeTest extends TestCase
{
    private string $token = 'test-token-masuk';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.permintaan.token' => $this->token]);

        Schema::create('activity_log', function (Blueprint $t) {
            $t->id();
            $t->string('log_name')->nullable();
            $t->text('description');
            $t->nullableMorphs('subject', 'subject');
            $t->string('event')->nullable();
            $t->nullableMorphs('causer', 'causer');
            $t->json('attribute_changes')->nullable();
            $t->json('properties')->nullable();
            $t->timestamps();
        });
        Schema::create('wilayah_pelayanans', function (Blueprint $t) {
            $t->id();
            $t->string('nama_wilayah');
            $t->string('kota_kab_code')->nullable();
            $t->string('kota_kab_nama')->nullable();
            $t->timestamps();
        });
        Schema::create('gudangs', function (Blueprint $t) {
            $t->id();
            $t->string('kode_gudang')->unique();
            $t->string('nama_gudang');
            $t->unsignedBigInteger('wilayah_pelayanan_id')->nullable();
            $t->timestamps();
        });
        Schema::create('barang', function (Blueprint $t) {
            $t->id();
            $t->string('kode_barang')->unique();
            $t->string('nama_barang');
            $t->string('satuan')->default('Pcs');
            $t->string('tipe_item')->default('stok');
            $t->integer('stok')->default(0);
            $t->timestamps();
        });
        Schema::create('transaksi_gudang', function (Blueprint $t) {
            $t->id();
            $t->string('kode_transaksi')->unique();
            $t->string('kode_referensi', 100)->nullable()->unique();
            $t->unsignedBigInteger('gudang_id');
            $t->string('jenis_transaksi');
            $t->dateTime('tanggal_transaksi')->nullable();
            $t->text('keterangan')->nullable();
            $t->string('status_transaksi')->nullable();
            $t->string('status_pelabelan')->nullable();
            $t->timestamps();
        });
        Schema::create('detail_transaksi_gudang', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('transaksi_gudang_id');
            $t->unsignedBigInteger('barang_id');
            $t->integer('jumlah');
            $t->string('keterangan_item')->nullable();
            $t->timestamps();
        });
    }

    protected function tearDown(): void
    {
        foreach (['detail_transaksi_gudang', 'transaksi_gudang', 'barang', 'gudangs', 'wilayah_pelayanans', 'activity_log'] as $table) {
            Schema::dropIfExists($table);
        }
        parent::tearDown();
    }

    private function seedMasuk(): array
    {
        $wil = WilayahPelayanan::create(['nama_wilayah' => 'Cirebon', 'kota_kab_code' => '3272', 'kota_kab_nama' => 'Kota Cirebon']);
        $gudang = Gudang::create(['kode_gudang' => 'G-CRB', 'nama_gudang' => 'Gudang Cirebon', 'wilayah_pelayanan_id' => $wil->id]);
        $barang = Barang::create(['kode_barang' => 'KABEL-001', 'nama_barang' => 'Kabel Dropcore', 'tipe_item' => 'stok']);

        return compact('wil', 'gudang', 'barang');
    }

    private function headers(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token, 'Accept' => 'application/json'];
    }

    public function test_store_memakai_kode_bm_dan_menyimpan_referensi_terpisah(): void
    {
        $this->seedMasuk();

        $res = $this->withHeaders($this->headers())->postJson('/api/barang-masuk', [
            'kode_referensi' => 'WO-UD-WO-UP-FBT-2026-09-005-JKT',
            'zone_code' => '3272',
            'items' => [['kode_barang' => 'KABEL-001', 'qty' => 2, 'kondisi' => 'baik']],
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('success', true);

        $kode = $res->json('data.kode_transaksi');
        $this->assertMatchesRegularExpression('#^BM/\d{4}/\d{2}/\d{3}$#', $kode);
        $this->assertSame('WO-UD-WO-UP-FBT-2026-09-005-JKT', $res->json('data.kode_referensi'));

        $trx = TransaksiGudang::where('kode_referensi', 'WO-UD-WO-UP-FBT-2026-09-005-JKT')->first();
        $this->assertNotNull($trx);
        $this->assertSame($kode, $trx->kode_transaksi);
    }

    public function test_store_idempoten_berdasarkan_kode_referensi(): void
    {
        $this->seedMasuk();

        $payload = [
            'kode_referensi' => 'WO-UD-REF-001',
            'zone_code' => '3272',
            'items' => [['kode_barang' => 'KABEL-001', 'qty' => 1]],
        ];

        $pertama = $this->withHeaders($this->headers())->postJson('/api/barang-masuk', $payload);
        $pertama->assertStatus(201);

        $kedua = $this->withHeaders($this->headers())->postJson('/api/barang-masuk', $payload);
        $kedua->assertStatus(409)
            ->assertJsonPath('data.kode_transaksi', $pertama->json('data.kode_transaksi'));

        $this->assertSame(1, TransaksiGudang::where('kode_referensi', 'WO-UD-REF-001')->count());
    }

    public function test_dual_read_format_lama_retur_tetap_409(): void
    {
        $s = $this->seedMasuk();
        TransaksiGudang::create([
            'kode_transaksi' => 'RETUR-TESMASUK-20260930144310',
            'gudang_id' => $s['gudang']->id,
            'jenis_transaksi' => 'MASUK',
            'tanggal_transaksi' => now(),
        ]);

        $this->withHeaders($this->headers())->postJson('/api/barang-masuk', [
            'kode_referensi' => 'TESMASUK-20260930144310',
            'zone_code' => '3272',
            'items' => [['kode_barang' => 'KABEL-001', 'qty' => 1]],
        ])->assertStatus(409);
    }
}
