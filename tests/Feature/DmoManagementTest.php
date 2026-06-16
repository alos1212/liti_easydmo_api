<?php

namespace Tests\Feature;

use App\Models\Dmo;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DmoManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_dmo_with_logo_and_colors(): void
    {
        Storage::fake('public');
        $geography = $this->seedGeography();

        $adminRole = $this->createRoleWithPermissions('admin', ['dmos.create']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        Sanctum::actingAs($admin, ['dmos.create']);

        $response = $this
            ->withHeader('Accept', 'application/json')
            ->post('/api/dmos', [
                'name' => 'EASY DMO Caribe',
                'entity_type' => 'DMO',
                'continent_id' => $geography['continent_id'],
                'country_id' => $geography['country_id'],
                'state_id' => $geography['state_id'],
                'city_id' => $geography['city_id'],
                'contact_email' => 'info@easydmo.test',
                'contact_phone' => '+57 300 000 0000',
                'website' => 'https://easydmo.test',
                'primary_color' => '#0A2E68',
                'secondary_color' => '#C98506',
                'title_color' => '#FFF4D6',
                'description' => 'Entidad gestora de destino para pruebas.',
                'logo' => UploadedFile::fake()->image('logo.png', 120, 120),
                'icon' => UploadedFile::fake()->image('icon.png', 120, 120),
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'EASY DMO Caribe')
            ->assertJsonPath('data.primary_color', '#0A2E68')
            ->assertJsonPath('data.secondary_color', '#C98506')
            ->assertJsonPath('data.title_color', '#FFF4D6')
            ->assertJsonPath('data.country.name', 'Colombia')
            ->assertJsonPath('data.city.name', 'Cartagena')
            ->assertJsonMissingPath('data.destination_name');

        $this->assertIsString($response->json('data.icon_url'));

        $this->assertDatabaseHas('dmos', [
            'name' => 'EASY DMO Caribe',
            'entity_type' => 'DMO',
            'country_id' => $geography['country_id'],
            'state_id' => $geography['state_id'],
            'city_id' => $geography['city_id'],
            'title_color' => '#FFF4D6',
        ]);

        Storage::disk('public')->assertExists('dmos/'.basename((string) str($response->json('data.logo_url'))->afterLast('/')));
        Storage::disk('public')->assertExists('dmos/'.basename((string) str($response->json('data.icon_url'))->afterLast('/')));
    }

    public function test_admin_can_remove_the_logo_and_icon_from_a_dmo(): void
    {
        Storage::fake('public');

        $adminRole = $this->createRoleWithPermissions('admin', ['dmos.update']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        $dmo = Dmo::factory()->create([
            'name' => 'DMO Original',
            'logo_path' => 'dmos/original-logo.png',
            'icon_path' => 'dmos/original-icon.png',
            'primary_color' => '#112233',
            'secondary_color' => '#445566',
            'title_color' => '#FFFFFF',
        ]);

        Storage::disk('public')->put($dmo->logo_path, 'old-logo');
        Storage::disk('public')->put($dmo->icon_path, 'old-icon');

        Sanctum::actingAs($admin, ['dmos.update']);

        $response = $this->putJson('/api/dmos/'.$dmo->id, [
            'name' => 'DMO Actualizado',
            'entity_type' => 'Municipio',
            'contact_email' => 'nuevo@dmo.test',
            'contact_phone' => '+57 301 111 1111',
            'website' => 'https://nuevo.test',
            'primary_color' => '#0A2E68',
            'secondary_color' => '#C98506',
            'title_color' => '#F9E19F',
            'description' => 'Actualizado',
            'remove_logo' => true,
            'remove_icon' => true,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.name', 'DMO Actualizado')
            ->assertJsonPath('data.logo_url', null)
            ->assertJsonPath('data.icon_url', null)
            ->assertJsonPath('data.title_color', '#F9E19F')
            ->assertJsonMissingPath('data.destination_name');

        Storage::disk('public')->assertMissing('dmos/original-logo.png');
        Storage::disk('public')->assertMissing('dmos/original-icon.png');
    }

    public function test_admin_can_view_a_single_dmo_detail(): void
    {
        $adminRole = $this->createRoleWithPermissions('admin', ['dmos.view']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);
        $dmo = Dmo::factory()->create([
            'name' => 'DMO Detalle',
            'entity_type' => 'DMO',
            'primary_color' => '#0A2E68',
            'secondary_color' => '#C98506',
            'title_color' => '#FFFFFF',
        ]);

        Sanctum::actingAs($admin, ['dmos.view']);

        $this->getJson('/api/dmos/'.$dmo->id)
            ->assertOk()
            ->assertJsonPath('data.id', $dmo->id)
            ->assertJsonPath('data.name', 'DMO Detalle')
            ->assertJsonPath('data.title_color', '#FFFFFF');
    }

    public function test_admin_can_list_location_catalog_with_parent_filters(): void
    {
        $geography = $this->seedGeography();

        $adminRole = $this->createRoleWithPermissions('admin', ['dmos.view']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        Sanctum::actingAs($admin, ['dmos.view']);

        $this->getJson('/api/location-catalog/continents')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Sudamerica');

        $this->getJson('/api/location-catalog/countries?continent_id='.$geography['continent_id'])
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Colombia');

        $this->getJson('/api/location-catalog/states?country_id='.$geography['country_id'])
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Bolivar');

        $this->getJson('/api/location-catalog/cities?state_id='.$geography['state_id'])
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Cartagena');
    }

    /**
     * @return array<string, int>
     */
    private function seedGeography(): array
    {
        DB::table('continent')->insert([
            'id' => 6,
            'name' => 'Sudamerica',
        ]);

        DB::table('country')->insert([
            'id' => 1,
            'continent' => 6,
            'name' => 'Colombia',
            'image' => null,
            'trm' => null,
            'code' => '+57',
            'iso_code' => 'CO',
        ]);

        DB::table('state')->insert([
            'id' => 1001,
            'name' => 'Bolivar',
            'country' => 1,
        ]);

        DB::table('city')->insert([
            'id' => 5001,
            'name' => 'Cartagena',
            'state' => 1001,
        ]);

        return [
            'continent_id' => 6,
            'country_id' => 1,
            'state_id' => 1001,
            'city_id' => 5001,
        ];
    }

    /**
     * @param  array<string>  $permissionNames
     */
    private function createRoleWithPermissions(string $roleName, array $permissionNames): Role
    {
        $role = Role::query()->create([
            'name' => $roleName,
            'description' => 'Role for DMO tests.',
        ]);

        foreach ($permissionNames as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
            ], [
                'description' => $permissionName,
            ]);
        }

        $role->syncPermissions($permissionNames);

        return $role;
    }
}
