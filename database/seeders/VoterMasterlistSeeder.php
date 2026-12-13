<?php

namespace Database\Seeders;

use App\Models\Election;
use App\Models\ElectionVoter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoterMasterlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Target Election (Prefer Election with ID 1 or the active election)
        $election = Election::find(1) ?? Election::where('status', 'active')->first() ?? Election::first();

        if (!$election) {
            $this->command->error('No election found to seed voters into. Please create an election first.');
            return;
        }

        $this->command->info("Seeding 6,000 realistic voter records into: [ID: {$election->id}] {$election->title}...");

        $firstNames = [
            'John', 'Maria', 'James', 'Angela', 'Joshua', 'Patricia', 'Mark', 'Mary', 'Michael', 'Christine',
            'Angelo', 'Grace', 'Christian', 'Sarah', 'Kenneth', 'Nicole', 'Alexander', 'Bea', 'Paul', 'Jasmine',
            'Gabriel', 'Camille', 'Daniel', 'Alyssa', 'David', 'Stephanie', 'Joseph', 'Kaye', 'Matthew', 'Kimberly',
            'Anthony', 'Hannah', 'Richard', 'Maricar', 'Francis', 'Roxanne', 'Christopher', 'Samantha', 'Eduardo', 'Diana',
            'Ryan', 'Erika', 'Carlo', 'Katrina', 'Vincent', 'Paula', 'Jerome', 'Rachel', 'Justin', 'Rochelle',
            'Brian', 'Monique', 'Louie', 'Denise', 'Rafael', 'Shiela', 'Adrian', 'Joanna', 'Ian', 'Rowena',
            'Dennis', 'Aileen', 'Albert', 'Bernadette', 'Alvin', 'Catherine', 'Arnel', 'Daphne', 'Ben', 'Eleanor',
            'Carl', 'Faith', 'Danilo', 'Gillian', 'Edgar', 'Irene', 'Ferdinand', 'Joy', 'Gerald', 'Kristine',
            'Hector', 'Lorna', 'Isidro', 'Melanie', 'Joel', 'Nadine', 'Leo', 'Ophelia', 'Manuel', 'Queenie',
            'Nestor', 'Ruby', 'Orlando', 'Sheryl', 'Peter', 'Theresa', 'Reynaldo', 'Ursula', 'Ramon', 'Valerie'
        ];

        $lastNames = [
            'Santos', 'Reyes', 'Cruz', 'Bautista', 'Ocampo', 'Garcia', 'Mendoza', 'Torres', 'Tomas', 'Andrada',
            'Castillo', 'Flores', 'Villanueva', 'Ramos', 'Castro', 'Rivera', 'Aquino', 'Navarro', 'Salazar', 'Mercado',
            'de la Cruz', 'del Rosario', 'Domingo', 'Gomez', 'Morales', 'Perez', 'Santiago', 'Soriano', 'Tolentino', 'Valdez',
            'Velasco', 'Vergara', 'Agustin', 'Alcantara', 'Alvarez', 'Beltran', 'Bernardo', 'Cabrera', 'Campos', 'Canlas',
            'Corpuz', 'Cortez', 'David', 'Diaz', 'Dizon', 'Enriquez', 'Espiritu', 'Estrella', 'Evangelista', 'Fajardo',
            'Fernandez', 'Ferrer', 'Francisco', 'Guevarra', 'Gutierrez', 'Hernandez', 'Ignacio', 'Ilagan', 'Javier', 'Jimenez',
            'Lacson', 'Lagman', 'Laxamana', 'Legaspi', 'Lim', 'Lopez', 'Lorenzo', 'Macaraeg', 'Magat', 'Magno',
            'Mallari', 'Manalo', 'Manansala', 'Mangahas', 'Manlapaz', 'Manuel', 'Marquez', 'Medina', 'Miranda', 'Montemayor',
            'Natividad', 'Padilla', 'Panganiban', 'Pangilinan', 'Paras', 'Pascual', 'Pineda', 'Quizon', 'Ramos', 'Resurreccion',
            'Robles', 'Roque', 'Rosario', 'Samson', 'San Jose', 'Sanchez', 'Serrano', 'Solis', 'Suarez', 'Tan'
        ];

        $divisions = [
            'OPEC Visayas Division',
            'OPEC Mindanao Division',
            'OPEC Luzon Division',
            'IT Department',
            'Human Resources Division',
            'Finance & Accounting',
            'Marketing & Communications',
            'Operations & Logistics',
            'Executive Office',
            'Compliance & Legal Audit',
        ];

        $existingEmails = ElectionVoter::where('election_id', $election->id)->pluck('email')->flip()->toArray();

        $totalToSeed = 6000;
        $batchSize = 1000;
        $now = now();
        $records = [];
        $seededCount = 0;

        for ($i = 1; $i <= $totalToSeed; $i++) {
            $fn = $firstNames[array_rand($firstNames)];
            $ln = $lastNames[array_rand($lastNames)];
            $fullName = "{$fn} {$ln}";

            // Generate clean unique email
            $cleanName = strtolower(preg_replace('/[^a-z]/', '', "{$fn}.{$ln}"));
            $email = "{$cleanName}.{$i}@mlhuillier.com";

            // Safety check against existing
            while (isset($existingEmails[$email])) {
                $email = "{$cleanName}." . Str::lower(Str::random(4)) . ".{$i}@mlhuillier.com";
            }
            $existingEmails[$email] = true;

            $division = $divisions[array_rand($divisions)];

            // Realistic gender roll
            $gRoll = rand(1, 100);
            if ($gRoll <= 48) {
                $gender = 'Female';
            } elseif ($gRoll <= 94) {
                $gender = 'Male';
            } elseif ($gRoll <= 98) {
                $gender = 'LGBTQ';
            } else {
                $gender = 'Prefer not to say';
            }

            // Realistic age (weighted toward 22–58)
            $ageRoll = rand(1, 100);
            if ($ageRoll <= 20) {
                $age = rand(21, 26);
            } elseif ($ageRoll <= 65) {
                $age = rand(27, 42);
            } elseif ($ageRoll <= 92) {
                $age = rand(43, 56);
            } else {
                $age = rand(57, 65);
            }

            // 65% Voted, 35% In Queue
            $isVoted = (rand(1, 100) <= 65);
            $votedAt = null;
            $ipAddress = null;
            $ballotRef = null;

            if ($isVoted) {
                // Random vote time within past 4 days
                $votedAt = $now->copy()->subMinutes(rand(10, 4 * 24 * 60));
                $ipAddress = '192.168.' . rand(1, 254) . '.' . rand(2, 254);
                $cleanHash = strtoupper(substr(hash('sha256', "SAKO_MOCK_{$election->id}_{$i}_{$votedAt->timestamp}"), 0, 12));
                $ballotRef = sprintf(
                    'COOP-%s-%s-%s-%s',
                    $votedAt->format('Y'),
                    substr($cleanHash, 0, 4),
                    substr($cleanHash, 4, 4),
                    substr($cleanHash, 8, 4)
                );
            }

            $records[] = [
                'election_id' => $election->id,
                'user_id' => null,
                'name' => $fullName,
                'email' => $email,
                'division' => $division,
                'gender' => $gender,
                'age' => $age,
                'voted_at' => $votedAt ? $votedAt->format('Y-m-d H:i:s') : null,
                'ip_address' => $ipAddress,
                'ballot_reference' => $ballotRef,
                'created_at' => $now->copy()->subDays(rand(5, 15))->format('Y-m-d H:i:s'),
                'updated_at' => $now->format('Y-m-d H:i:s'),
            ];

            // Insert in chunks of 1000 for maximum database efficiency
            if (count($records) >= $batchSize) {
                DB::table('election_voters')->insert($records);
                $seededCount += count($records);
                $this->command->info("Inserted {$seededCount} / {$totalToSeed} voters...");
                $records = [];
            }
        }

        // Insert remainder
        if (count($records) > 0) {
            DB::table('election_voters')->insert($records);
            $seededCount += count($records);
            $this->command->info("Inserted {$seededCount} / {$totalToSeed} voters.");
        }

        $this->command->info("Successfully seeded {$seededCount} voters into Election #{$election->id} ({$election->title})!");
    }
}
