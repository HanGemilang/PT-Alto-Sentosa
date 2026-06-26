<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ServiceSeeder extends Seeder
{

    public function run(): void
    {
        Service::truncate();

        $now = Carbon::now();
        $services = [
            [
                'title' => 'HMI REPAIR', 
                'description' => 'Kami specialis repair HMI untuk segala merk, seperti PROFACE, SIEMENS, OMRON, MITSUBISHI dan lainnya.', 
                'image' => 'hmi.png'
            ],
            [
                'title' => 'INVERTER REPAIR', 
                'description' => 'Dengan karyawan yang kami punya saat ini kami mampu merepair lebih dari 100 inverter perbulannya.', 
                'image' => 'inverter.png'
            ],
            [
                'title' => 'PCB REPAIR', 
                'description' => 'Bila anda mempunyai pcb card yang rusak, kirim ke tempat kami, dan kami akan membantu anda segera.', 
                'image' => 'pcb.png'
            ],
            [
                'title' => 'PLC REPAIR', 
                'description' => 'Kami hadir untuk membantu memperbaiki kerusakan - kerusakan pada PLC anda, didukung dengan fasilitas terbaik.', 
                'image' => 'plc.png'
            ],
            [
                'title' => 'PSU REPAIR', 
                'description' => 'Segera konsultasikan Power Supply anda pada kami untuk mendapatkan fasilitas dan harga yang kompetitif.', 
                'image' => 'psu.png'
            ],
            [
                'title' => 'AC / DC DRIVE REPAIR', 
                'description' => 'Perbaikan unit AC/DC Drive yang berkualitas dengan harga yang kompetitif, Kami Spesialisnya.', 
                'image' => 'drive.png'
            ],
            [
                'title' => 'SERVO DRIVE REPAIR', 
                'description' => 'Kami siap merepair semua Servo Drive, baik tipe terbaru maupun lama untuk kebutuhan Mesin Produksi.', 
                'image' => 'servo.png'
            ],
            [
                'title' => 'SPINDLE DRIVE', 
                'description' => 'Mengalami Masalah dengan Drive Spindle Anda? Kami dapat membantu, layanan yang dapat diandalkan setiap saat.
', 
                'image' => 'spindle.png'
            ],
            [
                'title' => 'PCI REPAIR', 
                'description' => 'Kami dapat memperbaiki semua jenis instrumen proses dan / atau loop kendali: Tekanan, Suhu, Level, Flame Safeguard, dll.', 
                'image' => 'pci.png'
            ],
            [
                'title' => 'AMPLIFIER REPAIR', 
                'description' => 'Kami dapat melakukan perbaikan dan pemeliharaan unit amplifier anda seperti merk Fanuc, Mitsubishi, Honeywell, dll', 
                'image' => 'amplifier.png'
            ],
        ];

        $now = Carbon::now();
        foreach ($services as &$service) {
            $service['created_at'] = $now;
            $service['updated_at'] = $now;
        }

        Service::insert($services);
    }
}