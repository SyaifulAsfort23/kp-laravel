<?php


namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Hari;
use App\Models\Jam;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class SchedulerController extends Controller
{
    private $population_size = 50;
    private $mutation_rate = 0.1;
    private $generations = 100;

    // Metode untuk memulai jadwal
    public function schedule(Request $request)
    {
        // Jalankan algoritma genetika
        $result = $this->runGeneticAlgorithm();
        return view('scheduler.index', ['schedule' => $result['schedule'], 'generation' => $result['generation']]);
    }

    // Generate Random Chromosome
    private function generateChromosome()
    {
        // Ambil data secara acak dari model
        $ruangan = Ruangan::inRandomOrder()->first();
        $hari = Hari::inRandomOrder()->first();
        $jam = Jam::inRandomOrder()->first();
        $jadwal = Jadwal::inRandomOrder()->first();

        // Pastikan semua data ada
        if (!$ruangan || !$hari || !$jam || !$jadwal) {
            throw new \Exception('Data tidak lengkap untuk membuat kromosom.');
        }

        return [
            'ruangan' => $ruangan,
            'hari' => $hari,
            'jam' => $jam,
            'jadwal' => $jadwal,
            'dosen' => $jadwal->dosen,  // Mengambil dosen terkait jadwal
        ];
    }

    // Generate Initial Population
    private function generatePopulation()
    {
        $population = [];
        for ($i = 0; $i < $this->population_size; $i++) {
            $population[] = $this->generateChromosome();
        }
        return $population;
    }

    // Fitness Function
    private function calculateFitness($chromosome, $population)
    {
        $conflicts = 0;

        foreach ($population as $other) {
            if ($chromosome === $other) {
                continue;
            }

            // Periksa konflik berdasarkan ruangan, hari, dan jam
            if (
                $chromosome['ruangan']->id === $other['ruangan']->id &&
                $chromosome['hari']->id === $other['hari']->id &&
                $chromosome['jam']->id === $other['jam']->id
            ) {
                $conflicts++;
            }

            // Periksa konflik berdasarkan jadwal
            if (
                $chromosome['jadwal']->id === $other['jadwal']->id &&
                $chromosome['hari']->id === $other['hari']->id &&
                $chromosome['jam']->id === $other['jam']->id
            ) {
                $conflicts++;
            }
        }

        return $conflicts;
    }

    // Selection (Tournament Selection)
    private function selectParents($population, $fitnesses)
    {
        $tournament = collect($population)->zip($fitnesses)->random(5);
        $sorted = $tournament->sortBy(fn($item) => $item[1]); // Sort by fitness
        return $sorted->first()[0];
    }

    // Crossover
    private function crossover($parent1, $parent2)
    {
        // Ambil point acak untuk crossover
        $point = rand(1, min(count($parent1), count($parent2)) - 1); // Crossover point

        // Kombinasikan kedua parent untuk membentuk 2 child
        $child1 = array_merge(array_slice($parent1, 0, $point), array_slice($parent2, $point));
        $child2 = array_merge(array_slice($parent2, 0, $point), array_slice($parent1, $point));

        return [$child1, $child2];
    }

    // Mutation
    private function mutate($chromosome)
    {
        if (rand(0, 100) / 100 < $this->mutation_rate) {
            $index = rand(0, 3);
            switch ($index) {
                case 0:
                    $chromosome['ruangan'] = Ruangan::inRandomOrder()->first();
                    break;
                case 1:
                    $chromosome['hari'] = Hari::inRandomOrder()->first();
                    break;
                case 2:
                    $chromosome['jam'] = Jam::inRandomOrder()->first();
                    break;
                case 3:
                    $chromosome['jadwal'] = Jadwal::inRandomOrder()->first();
                    break;
            }
        }
        return $chromosome;
    }

    // Run Genetic Algorithm
    public function runGeneticAlgorithm()
    {
        try {
            $population = $this->generatePopulation();

            for ($generation = 0; $generation < $this->generations; $generation++) {
                $fitnesses = array_map(
                    fn($chromo) => $this->calculateFitness($chromo, $population),
                    $population
                );

                // Jika sudah tidak ada konflik, selesai
                if (min($fitnesses) === 0) {
                    $bestSolution = $population[array_search(0, $fitnesses)];
                    // Mengembalikan data jadwal terbaik dan generasi
                    return ['schedule' => $bestSolution, 'generation' => $generation];
                }

                // Buat populasi baru
                $new_population = [];
                for ($i = 0; $i < $this->population_size / 2; $i++) {
                    $parent1 = $this->selectParents($population, $fitnesses);
                    $parent2 = $this->selectParents($population, $fitnesses);
                    [$child1, $child2] = $this->crossover($parent1, $parent2);
                    $new_population[] = $this->mutate($child1);
                    $new_population[] = $this->mutate($child2);
                }

                $population = $new_population;
            }

            // Jika tidak ada solusi ditemukan, ambil yang terbaik
            $fitnesses = array_map(
                fn($chromo) => $this->calculateFitness($chromo, $population),
                $population
            );
            $bestSolution = $population[array_search(min($fitnesses), $fitnesses)];

            return ['schedule' => $bestSolution, 'generation' => $this->generations];
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
