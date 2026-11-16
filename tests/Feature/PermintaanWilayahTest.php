<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\KategoriBarang;
use App\Models\PermintaanBarang;
use App\Models\WilayahPelayanan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PermintaanWilayahTest extends TestCase
{
    private string $token = 'test-token-wilayah';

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
            $t->text('keterangan')->nullable();
            $t->string('provinsi_code')->nullable();
            $t->string('provinsi_nama')->nullable();
            $t->string('kota_kab_code')->nullable();
            $t->string('kota_kab_nama')->nullable();
            $t->string('server_radius')->nullable();
            $t->text('kota_kab_alamat')->nullable();
            $t->timestamps();
        });
        Schema::create('gudangs', function (Blueprint $t) {
            $t->id();
            $t->string('kode_gudang')->unique();
            $t->string('nama_gudang');
            $t->string('alamat_lokasi')->nullable();
            $t->text('keterangan')->nullable();
            $t->unsignedBigInteger('wilayah_pelayanan_id')->nullable();
            $t->timestamps();
        });
        Schema::create('kategori_barangs', function (Blueprint $t) {
            $t->id();
            $t->string('kode_kategori')->nullable();
            $t->string('nama_kategori');
            $t->text('deskripsi')->nullable();
            $t->timestamps();
        });
        Schema::create('barang', function (Blueprint $t) {
            $t->id();
            $t->string('kode_barang')->unique();
            $t->string('nama_barang');
            $t->unsignedBigInteger('kategori_barang_id')->nullable();
            $t->string('satuan')->default('Pcs');
            $t->decimal('harga_beli', 15, 2)->default(0);
            $t->integer('stok')->default(0);
            $t->timestamps();
        });
        Schema::create('gudang_barang', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('gudang_id');
            $t->unsignedBigInteger('barang_id');
            $t->integer('stok_awal')->default(0);
            $t->integer('stok')->default(0);
            $t->integer('stok_minimum')->default(5);
            $t->decimal('harga_beli', 15, 2)->default(0);
            $t->string('lokasi_rak')->nullable();
            $t->timestamps();
            $t->unique(['gudang_id', 'barang_id']);
        });
        Schema::create('permintaan_barangs', function (Blueprint $t) {
            $t->id();
            $t->string('kode_permintaan')->unique();
            $t->date('tanggal_permintaan')->nullable();
            $t->string('referensi_pemasangan_id')->nullable();
            $t->string('zone_code', 50)->nullable();
            $t->unsignedBigInteger('wilayah_pelayanan_id')->nullable();
            $t->unsignedBigInteger('gudang_id')->nullable();
            $t->string('nama_teknisi')->nullable();
            $t->text('keterangan')->nullable();
            $t->string('status')->default('Menunggu');
            $t->timestamps();
        });
        Schema::create('permintaan_barang_details', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('permintaan_barang_id');
            $t->unsignedBigInteger('barang_id');
            $t->integer('qty_diminta');
            $t->integer('qty_dikirim')->default(0);
            $t->timestamps();
        });
        Schema::create('transaksi_gudang', function (Blueprint $t) {
            $t->id();
            $t->string('kode_transaksi')->unique();
            $t->unsignedBigInteger('gudang_id');
            $t->string('jenis_transaksi');
            $t->dateTime('tanggal_transaksi')->nullable();
            $t->text('keterangan')->nullable();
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
        foreach (['detail_transaksi_gudang', 'transaksi_gudang', 'permintaan_barang_details', 'permintaan_barangs', 'gudang_barang', 'barang', 'kategori_barangs', 'gudangs', 'wilayah_pelayanans', 'activity_log'] as $table) {
            Schema::dropIfExists($table);
        }
        parent::tearDown();
    }

    private function authHeaders(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token, 'Accept' => 'application/json'];
    }

    private function seedWilayahGudang(): array
    {
        $cirebon = WilayahPelayanan::create(['nama_wilayah' => 'Cirebon', 'kota_kab_code' => '3272', 'kota_kab_nama' => 'Kota Cirebon']);
        $bandung = WilayahPelayanan::create(['nama_wilayah' => 'Bandung', 'kota_kab_code' => '3273', 'kota_kab_nama' => 'Kota Bandung']);
        $gudangCirebon = Gudang::create(['kode_gudang' => 'G-CRB', 'nama_gudang' => 'Gudang Cirebon', 'wilayah_pelayanan_id' => $cirebon->id]);
        $gudangBandung = Gudang::create(['kode_gudang' => 'G-BDG', 'nama_gudang' => 'Gudang Bandung', 'wilayah_pelayanan_id' => $bandung->id]);
        $barang = Barang::create(['kode_barang' => 'ONT-001', 'nama_barang' => 'Huawei HG8245H']);

        return compact('cirebon', 'bandung', 'gudangCirebon', 'gudangBandung', 'barang');
    }

    private function setStok(int $gudangId, int $barangId, int $stok): void
    {
        DB::table('gudang_barang')->updateOrInsert(
            ['gudang_id' => $gudangId, 'barang_id' => $barangId],
            ['stok' => $stok, 'stok_awal' => $stok, 'created_at' => now(), 'updated_at' => now()]
        );
    }

    public function test_katalog_barang_tanpa_relasi_fiktif(): void
    {
        $s = $this->seedWilayahGudang();
        $this->setStok($s['gudangCirebon']->id, $s['barang']->id, 4);
        config(['services.inventory.token' => 'test-token-inventory']);

        $this->withHeaders(['Authorization' => 'Bearer test-token-inventory', 'Accept' => 'application/json'])
            ->getJson('/api/barang?per_page=100')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['kode_barang' => 'ONT-001'])
            ->assertJsonFragment(['kategori_nama' => null]);
    }

    public function test_katalog_barang_mengembalikan_kategori_asli(): void
    {
        $kategori = KategoriBarang::create(['kode_kategori' => 'KTG-01', 'nama_kategori' => 'Perangkat Jaringan']);
        $barang = Barang::create([
            'kode_barang' => 'ONT-002',
            'nama_barang' => 'ZTE F660',
            'kategori_barang_id' => $kategori->id,
        ]);
        config(['services.inventory.token' => 'test-token-inventory']);

        $this->withHeaders(['Authorization' => 'Bearer test-token-inventory', 'Accept' => 'application/json'])
            ->getJson('/api/barang?per_page=100')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment([
                'kode_barang' => 'ONT-002',
                'kategori_id' => $kategori->id,
                'kategori_nama' => 'Perangkat Jaringan',
            ]);

        // Endpoint detail satu barang juga mengirim kategori asli.
        $this->withHeaders(['Authorization' => 'Bearer test-token-inventory', 'Accept' => 'application/json'])
            ->getJson('/api/barang/' . $barang->id)
            ->assertOk()
            ->assertJsonPath('data.kategori_nama', 'Perangkat Jaringan');
    }

    public function test_store_menyimpan_zone_code_dan_wilayah(): void
    {
        $this->seedWilayahGudang();

        $res = $this->withHeaders($this->authHeaders())->postJson('/api/permintaan-barang', [
            'kode_permintaan' => 'REQ-WIL-001',
            'zone_code' => '3272',
            'items' => [['kode_barang' => 'ONT-001', 'qty_diminta' => 2]],
        ]);

        $res->assertStatus(201)->assertJsonPath('data.zone_code', '3272');
        $p = PermintaanBarang::where('kode_permintaan', 'REQ-WIL-001')->first();
        $this->assertNotNull($p);
        $this->assertSame('3272', $p->zone_code);
        $this->assertNotNull($p->wilayah_pelayanan_id);
    }

    public function test_store_zone_code_tak_dikenal_ditolak_422(): void
    {
        $this->seedWilayahGudang();

        $this->withHeaders($this->authHeaders())->postJson('/api/permintaan-barang', [
            'kode_permintaan' => 'REQ-WIL-002',
            'zone_code' => '9999',
            'items' => [['kode_barang' => 'ONT-001', 'qty_diminta' => 1]],
        ])->assertStatus(422);
    }

    public function test_acc_memilih_gudang_sewilayah(): void
    {
        $s = $this->seedWilayahGudang();
        $this->setStok($s['gudangBandung']->id, $s['barang']->id, 10);
        $this->setStok($s['gudangCirebon']->id, $s['barang']->id, 0);

        $this->withHeaders($this->authHeaders())->postJson('/api/permintaan-barang', [
            'kode_permintaan' => 'REQ-WIL-003',
            'zone_code' => '3272',
            'items' => [['kode_barang' => 'ONT-001', 'qty_diminta' => 2]],
        ])->assertStatus(201);

        $p = PermintaanBarang::where('kode_permintaan', 'REQ-WIL-003')->first();

        // Stok hanya di Bandung → ACC untuk Cirebon harus gagal, tanpa fallback diam-diam.
        $this->withHeaders($this->authHeaders())
            ->postJson("/api/permintaan-barang/{$p->id}/acc")
            ->assertStatus(422);

        $this->setStok($s['gudangCirebon']->id, $s['barang']->id, 5);

        $this->withHeaders($this->authHeaders())
            ->postJson("/api/permintaan-barang/{$p->id}/acc")
            ->assertOk()
            ->assertJsonPath('data.gudang_id', $s['gudangCirebon']->id);

        $this->assertSame(3, (int) DB::table('gudang_barang')->where('gudang_id', $s['gudangCirebon']->id)->where('barang_id', $s['barang']->id)->value('stok'));
        $this->assertSame(10, (int) DB::table('gudang_barang')->where('gudang_id', $s['gudangBandung']->id)->where('barang_id', $s['barang']->id)->value('stok'));
        $this->assertSame($s['gudangCirebon']->id, (int) PermintaanBarang::find($p->id)->gudang_id);
    }

    public function test_stok_bisa_difilter_zone_code(): void
    {
        $s = $this->seedWilayahGudang();
        $this->setStok($s['gudangCirebon']->id, $s['barang']->id, 4);
        $this->setStok($s['gudangBandung']->id, $s['barang']->id, 10);

        $this->withHeaders($this->authHeaders())->getJson('/api/stok?zone_code=3272')
            ->assertOk()
            ->assertJsonFragment(['kode_barang' => 'ONT-001', 'total_stok' => 4]);

        $this->withHeaders($this->authHeaders())->getJson('/api/stok')
            ->assertOk()
            ->assertJsonFragment(['kode_barang' => 'ONT-001', 'total_stok' => 14]);
    }
}
