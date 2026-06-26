<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyProfile;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'PT ALTO SENTOSA',
                'email' => 'sales@alto-sentosa.com',
                'phone' => '(021) - 5010 1875',
                'address' => 'Head Office & Workshop: Jalur Sutera Timur Kav 7A No. 3 / Kav 6B No.26, Alam Sutera, Tangerang',
                'about' => 'PT Alto Sentosa adalah perusahaan yang bergerak di bidang Repair dan Service untuk Industrial Electronic Repair yang memberikan jasa perbaikan seperti : Inverter Drives, Servo Drives, Control Card, HMI, Touchscreen, Alat Instrumentasi, PLC, dsb. Dengan team teknisi yang handal, sistem management yang dikelola secara professional, simulasi test, serta penggunaan sparepart yang berkualitas, Kami mampu memberikan jasa service yang berkualitas serta harga yang kompetitif. Komitmen kami adalah Profesional, Good Service & dipercaya dalam Industrial Electronic Repair & maintenance bisnis.',
                'visi' => 'Menjadi mitra utama industri dalam penyedia jasa perbaikan (electronic repair industrial) yang terpercaya, profesional, presisi, dan unggul di Indonesia.',
                'misi' => "1. Memberikan layanan perbaikan presisi dengan quality control terjamin.\n2. Membantu meminimalkan downtime mesin industri melalui solusi cepat dan efisien.\n3. Mengutamakan profesionalisme, suku cadang berkualitas, dan kepuasan pelanggan.",
                'logo' => 'logo.png',
            ]
        );
    }
}
