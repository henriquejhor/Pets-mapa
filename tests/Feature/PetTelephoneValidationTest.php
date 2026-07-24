<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pet;
use App\Http\Livewire\PetsMap;
use App\Http\Livewire\MyPets;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PetTelephoneValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pets_map_validation_accepts_valid_brazilian_phone_numbers()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Formatos válidos de telefone brasileiro
        $validNumbers = [
            '11999999999',  // Apenas números celular com DDD
            '1199999-9999', // Celular com hífen
            '(11) 99999-9999', // Celular completo com parênteses e hífen
            '1188888888',   // Fixo apenas números
            '(11) 8888-8888', // Fixo completo
            '11 98888-8888',  // Celular com espaço e hífen
        ];

        foreach ($validNumbers as $number) {
            Livewire::test(PetsMap::class)
                ->set('name', 'Bidu')
                ->set('type', 'perdido')
                ->set('telefone', $number)
                ->set('latitude', -22.888)
                ->set('longitude', -48.450)
                ->call('submit')
                ->assertHasNoErrors(['telefone']);
        }
    }

    public function test_pets_map_validation_rejects_invalid_phone_numbers()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Formatos inválidos
        $invalidNumbers = [
            '12345',         // Muito curto
            'abcdefghijk',   // Letras
            '1199999999999', // Muito longo
            '000',           // Muito curto
        ];

        foreach ($invalidNumbers as $number) {
            Livewire::test(PetsMap::class)
                ->set('name', 'Bidu')
                ->set('type', 'perdido')
                ->set('telefone', $number)
                ->set('latitude', -22.888)
                ->set('longitude', -48.450)
                ->call('submit')
                ->assertHasErrors(['telefone']);
        }
    }

    public function test_my_pets_validation_accepts_valid_brazilian_phone_numbers_on_update()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $pet = Pet::create([
            'user_id' => $user->id,
            'name' => 'Bidu',
            'type' => 'perdido',
            'telefone' => '11999999999',
            'latitude' => -22.888,
            'longitude' => -48.450,
            'expires_at' => now()->addDays(30),
        ]);

        Livewire::test(MyPets::class)
            ->call('edit', $pet->id)
            ->set('telefone', '(11) 98888-7777')
            ->call('update')
            ->assertHasNoErrors(['telefone']);

        $this->assertEquals('(11) 98888-7777', $pet->fresh()->telefone);
    }

    public function test_my_pets_validation_rejects_invalid_phone_numbers_on_update()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $pet = Pet::create([
            'user_id' => $user->id,
            'name' => 'Bidu',
            'type' => 'perdido',
            'telefone' => '11999999999',
            'latitude' => -22.888,
            'longitude' => -48.450,
            'expires_at' => now()->addDays(30),
        ]);

        Livewire::test(MyPets::class)
            ->call('edit', $pet->id)
            ->set('telefone', 'invalido123')
            ->call('update')
            ->assertHasErrors(['telefone']);

        $this->assertEquals('11999999999', $pet->fresh()->telefone);
    }
}
