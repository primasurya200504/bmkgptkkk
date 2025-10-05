       <?php  // Di PanduanSeeder.php

        namespace Database\Seeders;

        use Illuminate\Database\Seeder;
        use App\Models\Panduan;  // Sesuaikan model

        class PanduanSeeder extends Seeder  // Ganti dari AdminSeeder ke ini
        {
            public function run()
            {
                // Kode seed panduan, e.g.,
                Panduan::create(['judul' => 'Panduan Umum', 'isi' => 'Isi panduan...']);
            }
        }
