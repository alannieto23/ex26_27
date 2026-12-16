<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->value('id');

        // Usuari d'inici
        $user = User::create([
            'first_name'      => 'admin',
            'last_name'  => 'admin',
            'dni'       => '00000000A',
            'email'     => 'admin@footbaallIB.com',
            'email_verified_at' => now(),
            'phone'     => '971123456',
            'password'  => Hash::make('12345678'),
            'role_id'   => $adminRole,
        ]);

        $jsonData = file_get_contents(env('APP_TEMP') . '/EX2627.json');
        $users = json_decode($jsonData, true);
        foreach ($users['usuaris']['usuari'] as $user) {
            try {
                $user = User::create([
                    'first_name' => $user['first_name'],
                    'last_name'  => $user['last_name'],
                    'dni'        => $user['dni'],
                    'email'      => $user['email'],
                    'phone'      => $user['phone'],
                    'password'   => $user['password'],
                    'role_id'    => $adminRole,
                ]);

                foreach ($user['incidents'] as $incident) {

                    $category = Category::firstOrCreate(['name' => $incident['category']]);

                    $user->categories()->attach($category->id, [
                        'description' => $incident['description'],
                        'priority'    => $incident['priority'],
                        'status'      => 'pending',
                    ]);
                }
            } catch (\Exception $e) {
                $this->command->info("Error amb l'usuari {$user['email']}: " . $e->getMessage());
            }
        }


        User::factory(100)->create([
            'role_id' => Role::where('name', 'visitant')->value('id'),
        ]);
    }
}
