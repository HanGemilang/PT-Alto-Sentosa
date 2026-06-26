<?php

namespace Database\Seeders;

use App\Models\Article; 
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $articles = [
            [
                'title'       => 'Pentingnya Preventive Maintenance pada Inverter',
                'kategori'    => 'Tips Industri',
                'description' => 'Preventive maintenance secara rutin dapat mencegah kerusakan fatal pada mesin produksi Anda. Ketahui langkah-langkah awalnya di sini.',
                'content'     => 'Preventive maintenance secara rutin dapat mencegah kerusakan fatal pada mesin produksi Anda. Inverter adalah otak penggerak motor. Jika kotoran menumpuk pada heatsink, mesin tidak bisa membuang panas sehingga overheat bisa terjadi. Lakukan pembersihan berkala dan pengecekan tegangan secara rutin agar umur inverter lebih panjang dan pabrik Anda terhindar dari downtime mendadak.',
                'image'       => 'pm3.png',
                'tags'        => 'Maintenance, Inverter, Industri',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Cara Mendeteksi Kerusakan Awal pada Layar HMI',
                'kategori'    => 'Troubleshooting',
                'description' => 'Layar sentuh tidak merespon atau blank screen? Ini adalah tanda awal HMI Anda butuh perbaikan segera.',
                'content'     => 'Layar sentuh tidak merespon atau blank screen? Ini adalah tanda awal HMI Anda butuh perbaikan. Jangan memukul atau menekan layar terlalu keras karena dapat merusak panel LCD di dalamnya. Segera matikan power, cek kabel komunikasi PLC, dan jika masih bermasalah, segera hubungi layanan servis profesional kami untuk dilakukan kalibrasi ulang.',
                'image'       => 'hmi2.png',
                'tags'        => 'HMI, Touchscreen, Error',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Mengenal Servo Drive dan Fungsinya di Pabrik',
                'kategori'    => 'Edukasi',
                'description' => 'Pelajari bagaimana Servo Drive bekerja untuk mengontrol kecepatan, torsi, dan posisi dengan sangat presisi.',
                'content'     => 'Servo Drive bekerja dengan menerima sinyal umpan balik (feedback) dari motor untuk mengontrol kecepatan, torsi, dan posisi dengan sangat presisi. Perangkat ini sangat vital untuk mesin CNC, robotika, dan mesin kemasan. Pastikan parameter Servo Anda di-setting dengan benar oleh ahlinya untuk menghindari putaran motor yang tidak stabil.',
                'image'       => 'servo2.png',
                'tags'        => 'Servo Drive, CNC, Robotika',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Mengenal Fungsi UPS Industrial di Pabrik',
                'kategori'    => 'Edukasi',
                'description' => 'UPS bukan hanya untuk komputer kantor. Di pabrik, UPS menjaga agar proses produksi tidak terhenti mendadak.',
                'content'     => 'UPS (Uninterruptible Power Supply) industrial dirancang untuk menangani beban induktif yang besar. Di PT Alto Sentosa, kami menyediakan unit UPS yang mampu menjaga stabilitas daya pada mesin PLC dan Inverter saat terjadi pemadaman listrik atau lonjakan tegangan (spike). Tanpa UPS, mesin yang mati mendadak dapat mengalami kerusakan firmware atau patah pada komponen mekanis.',
                'image'       => 'ups2.png',
                'tags'        => 'UPS, Power, Factory',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Solusi Repair Inverter NIDEC Control Techniques',
                'kategori'    => 'Layanan',
                'description' => 'Sebagai authorized service center, kami menangani repair unit NIDEC dengan suku cadang original.',
                'content'     => 'Inverter NIDEC Control Techniques dikenal dengan presisi tingginya. Namun, penggunaan beban yang terus-menerus dapat mengakibatkan degradasi pada kapasitor DC Bus. Tim teknisi kami melakukan pengecekan menyeluruh mulai dari rectifier hingga modul IGBT. Dengan menggunakan sparepart original, unit Anda akan kembali memiliki performa seperti baru dengan garansi resmi dari kami.',
                'image'       => 'nidec2.png',
                'tags'        => 'NIDEC, Repair, Inverter',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]
        ];

        Article::insert($articles);
    }
}