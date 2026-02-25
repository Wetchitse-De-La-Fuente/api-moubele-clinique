<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use Faker\Factory as Faker;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        for ($i = 0; $i < 75; $i++) {

            Patient::create([
                'noms_prenoms' => $faker->name,
                'date_de_naissance' => $faker->date(),
                'lieu_de_naissance' => $faker->city,
                'sexe' => $faker->randomElement(['Homme', 'Femme']),
                'profession' => $faker->jobTitle,
                'adresse' => $faker->address,
                'ethnie' => $faker->randomElement(['Wolof', 'Peul', 'Sérère', 'Diola', 'Mandinka']),
                'situation_matrimoniale' => $faker->randomElement(['Célibataire', 'Marié(e)', 'Divorcé(e)']),

                'motif_de_consultation' => $faker->sentence,
                'histoire_de_la_maladie' => $faker->paragraph,
                'antecedents' => $faker->sentence,

                'te' => rand(36, 40),
                'poids' => rand(50, 110),
                'taille' => number_format(rand(150, 195) / 100, 2), // m
                'pouls' => rand(60, 120),
                'tension_arterielle' => rand(10, 18) . '/' . rand(6, 12),
                'glycemie' => rand(70, 180),

                'examen_clinique' => $faker->paragraph,
                'resume_syndromique' => $faker->sentence,
                'hypothese_diagnostic' => $faker->sentence,
                'paraclinique' => $faker->sentence,
                'biologie' => $faker->sentence,
                'imagerie' => $faker->sentence,
                'anopath' => $faker->sentence,
                'diagnostic_positif' => $faker->sentence,
                'conduite_a_tenir' => $faker->sentence,
            ]);
        }
    }
}