<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_dashboard_shows_student_statistics_and_recent_students(): void
    {
        $response = $this->withoutVite()->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('statistics', fn (array $statistics): bool => count($statistics) === 4)
            ->assertViewHas('students', fn ($students): bool => $students->count() === 5)
            ->assertSee('Dashboard Mahasiswa')
            ->assertSee('CampusInfo')
            ->assertSee('Profil Rasimin')
            ->assertSee('Selamat datang, Rasimin')
            ->assertSee('Aktif')
            ->assertSee('Nonaktif')
            ->assertSee('Mahasiswa terbaru');
    }

    public function test_student_list_page_shows_all_students_and_active_navigation(): void
    {
        $response = $this->withoutVite()->get(route('mahasiswa.index'));

        $response->assertOk()
            ->assertViewHas('students', fn ($students): bool => $students->total() === 50)
            ->assertSee('Data Mahasiswa')
            ->assertSee('Daftar mahasiswa');
    }

    public function test_student_detail_loads_eager_relationships(): void
    {
        $mahasiswa = Mahasiswa::query()->with('programStudi')->firstOrFail();

        $response = $this->withoutVite()->get(route('mahasiswa.show', $mahasiswa));

        $response->assertOk()
            ->assertSee($mahasiswa->nama)
            ->assertSee($mahasiswa->nim)
            ->assertSee($mahasiswa->email);
    }

    public function test_table_keeps_its_structure_when_showing_an_empty_state(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-table>
                <x-slot:head><th scope="col">Nama mahasiswa</th></x-slot:head>
                <tr>
                    <td>
                        <x-empty-state title="Belum ada mahasiswa" description="Coba lagi nanti" />
                    </td>
                </tr>
            </x-table>
            BLADE);

        $this->assertStringContainsString('<table', $html);
        $this->assertStringContainsString('Belum ada mahasiswa', $html);
        $this->assertStringContainsString('Coba lagi nanti', $html);
    }

    public function test_relational_mahasiswa_create_updates_profile_and_pivot_in_transaction(): void
    {
        $prodi = ProgramStudi::query()->firstOrFail();
        $mataKuliah = MataKuliah::query()->firstOrFail();

        $response = $this->withoutVite()->post(route('mahasiswa.store'), [
            'program_studi_id' => $prodi->id,
            'nim' => '422231999',
            'nama' => 'mahasiswa relasi',
            'email' => 'relasi@example.test',
            'angkatan' => 2026,
            'aktif' => 1,
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2005-01-20',
            'telepon' => '08123456789',
            'alamat' => 'Alamat test',
            'tahun_akademik' => '2026/2027',
            'semester' => 'ganjil',
            'status_pivot' => 'disetujui',
            'mata_kuliah_ids' => [$mataKuliah->id],
        ]);

        $mahasiswa = Mahasiswa::where('nim', '422231999')->firstOrFail();

        $response->assertRedirect(route('mahasiswa.index'));
        $this->assertDatabaseHas('profil_mahasiswas', [
            'mahasiswa_id' => $mahasiswa->id,
            'tempat_lahir' => 'Bandung',
        ]);
        $this->assertDatabaseHas('krs_pivot', [
            'mahasiswa_id' => $mahasiswa->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'tahun_akademik' => '2026/2027',
            'semester' => 'ganjil',
            'status' => 'disetujui',
        ]);

        $this->assertTrue($mahasiswa->profil()->exists());
        $this->assertTrue($mahasiswa->mataKuliahs()->whereKey($mataKuliah->id)->exists());
    }

    public function test_relational_edit_syncs_pivot_and_profile(): void
    {
        $mahasiswa = Mahasiswa::query()->firstOrFail();
        $mataKuliahs = MataKuliah::query()->limit(2)->get();

        $response = $this->withoutVite()->put(route('mahasiswa.update', $mahasiswa), [
            'program_studi_id' => $mahasiswa->program_studi_id,
            'nim' => $mahasiswa->nim,
            'nama' => $mahasiswa->nama,
            'email' => $mahasiswa->email,
            'angkatan' => $mahasiswa->angkatan,
            'aktif' => 1,
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2004-05-10',
            'telepon' => '08129999999',
            'alamat' => 'Alamat diperbarui',
            'tahun_akademik' => '2026/2027',
            'semester' => 'genap',
            'status_pivot' => 'diajukan',
            'mata_kuliah_ids' => $mataKuliahs->pluck('id')->all(),
        ]);

        $response->assertRedirect(route('mahasiswa.show', $mahasiswa));
        $this->assertDatabaseHas('profil_mahasiswas', [
            'mahasiswa_id' => $mahasiswa->id,
            'telepon' => '08129999999',
        ]);
        $this->assertSame(2, $mahasiswa->fresh()->mataKuliahs()->count());
    }

    public function test_deleting_mahasiswa_removes_profile_and_pivot(): void
    {
        $mahasiswa = Mahasiswa::query()->firstOrFail();
        $mahasiswa->profil()->create([
            'tempat_lahir' => 'Solo',
        ]);

        $pivotProfileId = $mahasiswa->profil->id;
        $mataKuliah = MataKuliah::query()->firstOrFail();
        $mahasiswa->mataKuliahs()->attach($mataKuliah->id, [
            'tahun_akademik' => '2026/2027',
            'semester' => 'ganjil',
            'status' => 'draft',
        ]);

        $response = $this->withoutVite()->delete(route('mahasiswa.destroy', $mahasiswa));

        $response->assertRedirect(route('mahasiswa.index'));
        $this->assertDatabaseMissing('profil_mahasiswas', ['id' => $pivotProfileId]);
        $this->assertDatabaseMissing('krs_pivot', ['mahasiswa_id' => $mahasiswa->id]);
        $this->assertDatabaseMissing('mahasiswas', ['id' => $mahasiswa->id]);
    }
}
