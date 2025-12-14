<?php

namespace App\Services;

use App\Models\Matakuliah;
use App\Models\Ruangan;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Periode;
use Illuminate\Support\Facades\DB;

class GeneticScheduler
{
    protected $populationSize = 100;
    protected $generations = 500;
    protected $mutationRate = 0.1;
    protected $elitismCount = 10; // Jumlah individu terbaik yang dipertahankan
    protected $matakuliah;
    protected $ruang;
    protected $dosen;
    protected $periode;
    
    // Slot waktu terstruktur untuk jam kuliah
    protected $timeSlots = ['06:00', '07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'];
    
    // Durasi kuliah per SKS (dalam jam)
    protected $sksDuration = [
        1 => 1,  // 1 SKS = 1 jam
        2 => 2,  // 2 SKS = 2 jam
        3 => 3,  // 3 SKS = 3 jam
    ];

    public function __construct()
    {
        $this->matakuliah = Matakuliah::all();
        $this->ruang = Ruangan::all();
        $this->dosen = Dosen::all();
        $this->periode = Periode::first(); // Ambil periode aktif (atau bisa disesuaikan)
    }

    /**
     * Membuat populasi awal
     */
    public function initializePopulation()
    {
        $population = [];
        for ($i = 0; $i < $this->populationSize; $i++) {
            $population[] = $this->generateSchedule();
        }
        return $population;
    }

    /**
     * Membuat jadwal acak dengan struktur yang lebih realistis
     */
    public function generateSchedule()
    {
        $schedule = [];
        foreach ($this->matakuliah as $matakuliah) {
            $ruang = $this->ruang->random();
            $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'][rand(0, 4)];
            
            // Gunakan slot waktu terstruktur
            $jam_mulai = $this->timeSlots[array_rand($this->timeSlots)];
            
            // Pilih dosen secara acak (bisa disesuaikan dengan relasi matakuliah-dosen)
            $dosen = $this->dosen->random();
            
            $schedule[] = [
                'matakuliah_id' => $matakuliah->id,
                'ruang_id' => $ruang->id,
                'dosen_id' => $dosen->id,
                'periode_id' => $this->periode ? $this->periode->id : null,
                'hari' => $hari,
                'jam_mulai' => $jam_mulai,
                'sks' => $matakuliah->sks,
                'kapasitas_ruang' => (int)$ruang->kapasitas_ruangan,
                'jumlah_mhs' => rand(20, 50), // Asumsi jumlah mahasiswa (bisa dari data real)
            ];
        }
        return $schedule;
    }

    /**
     * Fungsi fitness komprehensif untuk mengevaluasi jadwal
     * Semakin kecil nilai fitness, semakin baik
     */
    public function fitnessFunction($schedule)
    {
        $conflicts = 0;
        $conflictTime = 0;      // Konflik waktu (hari & jam sama)
        $conflictRoom = 0;      // Konflik ruangan (ruang sama, waktu sama)
        $conflictDosen = 0;     // Konflik dosen (dosen sama, waktu sama)
        $capacityViolation = 0; // Pelanggaran kapasitas ruang
        $timeViolation = 0;     // Pelanggaran waktu (di luar jam kerja)
        
        $scheduleCount = count($schedule);
        
        for ($i = 0; $i < $scheduleCount; $i++) {
            $jadwal1 = $schedule[$i];
            
            // Cek pelanggaran waktu (harus dalam rentang 08:00 - 17:00)
            $jam1 = (int)substr($jadwal1['jam_mulai'], 0, 2);
            $durasi1 = $this->sksDuration[$jadwal1['sks']] ?? 2;
            $jam_selesai1 = $jam1 + $durasi1;
            
            if ($jam1 < 8 || $jam_selesai1 > 17) {
                $timeViolation++;
            }
            
            // Cek pelanggaran kapasitas
            if ($jadwal1['jumlah_mhs'] > $jadwal1['kapasitas_ruang']) {
                $capacityViolation++;
            }
            
            for ($j = $i + 1; $j < $scheduleCount; $j++) {
                $jadwal2 = $schedule[$j];
                
                // Cek konflik waktu (hari & jam sama)
                if ($jadwal1['hari'] == $jadwal2['hari'] && 
                    $jadwal1['jam_mulai'] == $jadwal2['jam_mulai']) {
                    $conflictTime++;
                }
                
                // Cek konflik waktu overlap (hari sama, jam overlap)
                if ($jadwal1['hari'] == $jadwal2['hari']) {
                    $jam1_start = (int)substr($jadwal1['jam_mulai'], 0, 2);
                    $jam2_start = (int)substr($jadwal2['jam_mulai'], 0, 2);
                    $durasi1 = $this->sksDuration[$jadwal1['sks']] ?? 2;
                    $durasi2 = $this->sksDuration[$jadwal2['sks']] ?? 2;
                    $jam1_end = $jam1_start + $durasi1;
                    $jam2_end = $jam2_start + $durasi2;
                    
                    // Cek overlap
                    if (($jam1_start < $jam2_end && $jam1_end > $jam2_start)) {
                        // Konflik ruangan jika ruang sama
                        if ($jadwal1['ruang_id'] == $jadwal2['ruang_id']) {
                            $conflictRoom++;
                        }
                        
                        // Konflik dosen jika dosen sama
                        if ($jadwal1['dosen_id'] == $jadwal2['dosen_id']) {
                            $conflictDosen++;
                        }
                    }
                }
            }
        }
        
        // Kombinasi weighted fitness
        // Beri bobot lebih tinggi untuk konflik yang lebih kritis
        $conflicts = 
            (10 * $conflictTime) +      // Konflik waktu sangat kritis
            (15 * $conflictRoom) +       // Konflik ruangan sangat kritis
            (12 * $conflictDosen) +      // Konflik dosen sangat kritis
            (5 * $capacityViolation) +   // Pelanggaran kapasitas cukup kritis
            (3 * $timeViolation);        // Pelanggaran waktu kurang kritis
        
        return $conflicts;
    }

    /**
     * Seleksi: memilih individu berdasarkan fitness
     * Menggunakan tournament selection untuk variasi lebih baik
     */
    public function selection($population, $tournamentSize = 5)
    {
        // Tournament selection
        $selected = [];
        for ($i = 0; $i < 2; $i++) {
            $tournament = [];
            for ($j = 0; $j < $tournamentSize; $j++) {
                $tournament[] = $population[array_rand($population)];
            }
            
            // Pilih yang terbaik dari tournament
            usort($tournament, function ($a, $b) {
                return $this->fitnessFunction($a) <=> $this->fitnessFunction($b);
            });
            $selected[] = $tournament[0];
        }
        
        return $selected;
    }

    /**
     * Crossover untuk menghasilkan individu baru
     * Menggunakan uniform crossover untuk variasi lebih baik
     */
    public function crossover($parent1, $parent2)
    {
        $child = [];
        $crossoverPoint = rand(0, count($parent1) - 1);
        
        // Single-point crossover
        $child = array_merge(
            array_slice($parent1, 0, $crossoverPoint),
            array_slice($parent2, $crossoverPoint)
        );
        
        return $child;
    }

    /**
     * Mutasi yang lebih kuat dengan variasi lebih banyak
     */
    public function mutate($schedule)
    {
        if (mt_rand() / mt_getrandmax() < $this->mutationRate) {
            $randomIndex = array_rand($schedule);
            
            // Mutasi dengan berbagai kemungkinan
            $mutationType = rand(0, 3);
            
            switch ($mutationType) {
                case 0: // Mutasi ruang
                    $newRuang = $this->ruang->random();
                    $schedule[$randomIndex]['ruang_id'] = $newRuang->id;
                    $schedule[$randomIndex]['kapasitas_ruang'] = (int)$newRuang->kapasitas_ruangan;
                    break;
                    
                case 1: // Mutasi hari
                    $schedule[$randomIndex]['hari'] = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'][rand(0, 4)];
                    break;
                    
                case 2: // Mutasi jam
                    $schedule[$randomIndex]['jam_mulai'] = $this->timeSlots[array_rand($this->timeSlots)];
                    break;
                    
                case 3: // Mutasi dosen
                    $schedule[$randomIndex]['dosen_id'] = $this->dosen->random()->id;
                    break;
            }
        }
       
        return $schedule;
    }

    /**
     * Algoritma Genetika utama dengan perbaikan
     */
    public function run($saveToDatabase = false)
    {
        $population = $this->initializePopulation();
        $bestFitness = PHP_INT_MAX;
        $bestSchedule = null;
        $generationReached = 0;
        
        for ($generation = 0; $generation < $this->generations; $generation++) {
            $generationReached = $generation;
            
            // Hitung fitness untuk semua individu
            $fitnesses = [];
            foreach ($population as $index => $individual) {
                $fitness = $this->fitnessFunction($individual);
                $fitnesses[$index] = $fitness;
                
                // Update best schedule
                if ($fitness < $bestFitness) {
                    $bestFitness = $fitness;
                    $bestSchedule = $individual;
                }
            }
            
            // Early stopping: jika fitness optimal (0) tercapai
            if ($bestFitness == 0) {
                break;
            }
            
            // Elitism: simpan individu terbaik
            $sortedPopulation = $population;
            usort($sortedPopulation, function ($a, $b) {
                return $this->fitnessFunction($a) <=> $this->fitnessFunction($b);
            });
            
            $newPopulation = array_slice($sortedPopulation, 0, $this->elitismCount);
            
            // Generate populasi baru dengan crossover dan mutasi
            while (count($newPopulation) < $this->populationSize) {
                $parents = $this->selection($population);
                $child = $this->crossover($parents[0], $parents[1]);
                $child = $this->mutate($child);
                $newPopulation[] = $child;
            }
            
            $population = $newPopulation;
        }
        
        // Jika belum ada best schedule, ambil yang terbaik dari populasi terakhir
        if (!$bestSchedule) {
            usort($population, function ($a, $b) {
                return $this->fitnessFunction($a) <=> $this->fitnessFunction($b);
            });
            $bestSchedule = $population[0];
            $bestFitness = $this->fitnessFunction($bestSchedule);
        }
        
        // Simpan ke database jika diminta
        if ($saveToDatabase) {
            $this->saveScheduleToDatabase($bestSchedule);
        }
        
        return [
            'schedule' => $bestSchedule,
            'fitness' => $bestFitness,
            'generation' => $generationReached,
            'population' => $population
        ];
    }

    /**
     * Menyimpan jadwal terbaik ke database
     */
    public function saveScheduleToDatabase($schedule)
    {
        // Hapus jadwal lama jika ada (optional)
        // Jadwal::truncate(); // Hati-hati dengan ini!
        
        DB::beginTransaction();
        try {
            foreach ($schedule as $item) {
                Jadwal::create([
                    'matakuliah_id' => $item['matakuliah_id'],
                    'dosen_id' => $item['dosen_id'],
                    'periode_id' => $item['periode_id'],
                    'jumlah_mhs' => $item['jumlah_mhs'],
                    // Note: Jika struktur Jadwal memerlukan hari_id dan jam_id,
                    // perlu disesuaikan dengan model Hari dan Jam
                ]);
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Setter untuk parameter algoritma
     */
    public function setPopulationSize($size)
    {
        $this->populationSize = $size;
        return $this;
    }

    public function setGenerations($generations)
    {
        $this->generations = $generations;
        return $this;
    }

    public function setMutationRate($rate)
    {
        $this->mutationRate = $rate;
        return $this;
    }

    public function setElitismCount($count)
    {
        $this->elitismCount = $count;
        return $this;
    }
}
