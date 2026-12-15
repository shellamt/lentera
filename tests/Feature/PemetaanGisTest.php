<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\TitikPju;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class PemetaanGisTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    }

    public function test_guest_cannot_access_pemetaan()
    {
        $response = $this->get(route('upt.pemetaan.index'));
        $response->assertRedirect(route('login'));

        $dataResponse = $this->get(route('upt.pemetaan.data'));
        $dataResponse->assertRedirect(route('login'));
    }

    public function test_admin_can_access_pemetaan_view()
    {
        $response = $this->actingAs($this->adminUser)->get(route('upt.pemetaan.index'));
        $response->assertStatus(200);
        $response->assertSee('Pemetaan Titik PJU Kota Cirebon');
        $response->assertSee('id="gisMap"', false);
        $response->assertSee('detailPanel');
    }

    public function test_admin_can_fetch_pemetaan_data_ajax()
    {
        $response = $this->actingAs($this->adminUser)->get(route('upt.pemetaan.data'));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'count',
            'kategori_tiang',
            'status_foto',
            'data' => [
                '*' => ['id', 'no', 'jl', 'kc', 'kl', 'kd', 'jp', 'jt', 'ft', 'lat', 'lng', 'pr', 'ps', 'pno', 'pj', 'pid']
            ]
        ]);

        $json = $response->json();
        $this->assertEquals('pju', $json['kategori_tiang']);
        $this->assertEquals('ada', $json['status_foto']);
        // Pastikan tidak merender seluruh 11rb data mentah secara default
        $this->assertLessThanOrEqual(TitikPju::count(), $json['count']);
        $this->assertGreaterThan(0, $json['count']);

        // Pastikan panel APP tidak termasuk dalam default Tiang PJU
        foreach (array_slice($json['data'], 0, 50) as $item) {
            $this->assertNotEquals('APP', $item['jt']);
            $this->assertEquals(1, $item['ft']); // Ada foto
        }
    }

    public function test_admin_can_filter_khusus_tiang_pju()
    {
        $response = $this->actingAs($this->adminUser)->get(route('upt.pemetaan.data', [
            'kategori_tiang' => 'khusus_pju'
        ]));
        $response->assertStatus(200);
        $json = $response->json();
        $this->assertEquals('khusus_pju', $json['kategori_tiang']);
        foreach (array_slice($json['data'], 0, 30) as $item) {
            $this->assertStringStartsWith('PJU', $item['jt']);
        }
    }

    public function test_admin_can_filter_by_pengaduan_priority()
    {
        $response = $this->actingAs($this->adminUser)->get(route('upt.pemetaan.data', [
            'prioritas' => 'high'
        ]));
        $response->assertStatus(200);
        $json = $response->json();
        $this->assertEquals('high', $json['prioritas']);
        foreach ($json['data'] as $item) {
            $this->assertEquals('high', $item['pr']);
        }
    }

    public function test_admin_can_search_pemetaan_ajax()
    {
        $sample = TitikPju::whereNotNull('nama_jalan')->first();
        $query = $sample ? substr($sample->nama_jalan, 0, 5) : 'jalan';

        $response = $this->actingAs($this->adminUser)->get(route('upt.pemetaan.search', ['q' => $query]));
        $response->assertStatus(200);
        $this->assertIsArray($response->json());
    }

    public function test_admin_can_fetch_single_pemetaan_detail()
    {
        $sample = TitikPju::first();
        if ($sample) {
            $response = $this->actingAs($this->adminUser)->get(route('upt.pemetaan.show', $sample->id));
            $response->assertStatus(200);
            $response->assertJsonStructure([
                'id',
                'no_survey',
                'nama_jalan',
                'kelurahan',
                'kecamatan',
                'lat',
                'lng',
                'detail_url',
                'edit_url'
            ]);
        }
    }
}

