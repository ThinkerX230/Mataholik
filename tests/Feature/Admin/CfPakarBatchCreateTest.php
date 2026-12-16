<?php

namespace Tests\Feature\Admin;

use App\Models\CfPakar;
use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CfPakarBatchCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_rules_for_multiple_diseases_in_one_request(): void
    {
        $this->withoutMiddleware(Authenticate::class);
        $this->createDisease('P01', 'Penyakit Satu');
        $this->createDisease('P02', 'Penyakit Dua');
        $this->createSymptom('G01', 'Gejala Satu');

        $response = $this->post(route('admin.cf-pakar.store'), [
            'penyakit_kode' => ['P01', 'P02'],
            'aturan' => [
                'P01' => [
                    ['gejala_kode' => 'G01', 'cf' => '0.8'],
                ],
                'P02' => [
                    ['gejala_kode' => 'G01', 'cf' => '-0.25'],
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.cf-pakar.index'));
        $this->assertDatabaseHas('cf_pakar', [
            'penyakit_kode' => 'P01',
            'gejala_kode' => 'G01',
            'cf' => 0.8,
        ]);
        $this->assertDatabaseHas('cf_pakar', [
            'penyakit_kode' => 'P02',
            'gejala_kode' => 'G01',
            'cf' => -0.25,
        ]);
        $this->assertDatabaseCount('cf_pakar', 2);
    }

    public function test_duplicate_symptoms_for_one_disease_are_rejected_without_partial_saves(): void
    {
        $this->withoutMiddleware(Authenticate::class);
        $this->createDisease('P01', 'Penyakit Satu');
        $this->createSymptom('G01', 'Gejala Satu');

        $response = $this->post(route('admin.cf-pakar.store'), [
            'penyakit_kode' => ['P01'],
            'aturan' => [
                'P01' => [
                    ['gejala_kode' => 'G01', 'cf' => '0.8'],
                    ['gejala_kode' => 'G01', 'cf' => '0.6'],
                ],
            ],
        ]);

        $response->assertSessionHasErrors('aturan.P01.1.gejala_kode');
        $this->assertDatabaseCount('cf_pakar', 0);
    }

    public function test_existing_disease_symptom_pairs_cannot_be_added_again(): void
    {
        $this->withoutMiddleware(Authenticate::class);
        $this->createDisease('P01', 'Penyakit Satu');
        $this->createSymptom('G01', 'Gejala Satu');
        CfPakar::create([
            'penyakit_kode' => 'P01',
            'gejala_kode' => 'G01',
            'cf' => 0.8,
        ]);

        $response = $this->post(route('admin.cf-pakar.store'), [
            'penyakit_kode' => ['P01'],
            'aturan' => [
                'P01' => [
                    ['gejala_kode' => 'G01', 'cf' => '0.6'],
                ],
            ],
        ]);

        $response->assertSessionHasErrors('aturan.P01.0.gejala_kode');
        $this->assertDatabaseCount('cf_pakar', 1);
    }

    public function test_create_page_displays_existing_values_from_other_diseases(): void
    {
        $this->withoutMiddleware(Authenticate::class);
        $this->createDisease('P01', 'Penyakit Satu');
        $this->createDisease('P02', 'Penyakit Dua');
        $this->createSymptom('G01', 'Gejala Satu');
        CfPakar::create([
            'penyakit_kode' => 'P02',
            'gejala_kode' => 'G01',
            'cf' => 0.8,
        ]);

        $this->get(route('admin.cf-pakar.create'))
            ->assertOk()
            ->assertSee('0.8')
            ->assertSee('Penyakit Dua');
    }

    private function createDisease(string $code, string $name): void
    {
        Penyakit::create([
            'kode' => $code,
            'nama' => $name,
        ]);
    }

    private function createSymptom(string $code, string $name): void
    {
        Gejala::create([
            'kode' => $code,
            'nama' => $name,
        ]);
    }
}
