<?php

namespace Database\Seeders;

use App\Models\Gangguan;
use Illuminate\Database\Seeder;

class GangguanSeeder extends Seeder
{
    public function run(): void
    {
        $gangguans = [
            [
                'kode_gangguan' => 'A01',
                'nama_gangguan' => 'Kecemasan Ringan',
                'deskripsi' => 'Kecemasan ringan adalah tingkat kecemasan yang masih wajar dan umum dialami oleh banyak orang. Gejala yang muncul masih ringan seperti merasa sedikit tegang, sulit rileks, atau khawatir berlebihan terhadap hal-hal kecil. Kondisi ini biasanya tidak mengganggu aktivitas sehari-hari secara signifikan.',
                'solusi' => '1. Lakukan teknik relaksasi seperti pernapasan dalam\n2. Olahraga teratur minimal 30 menit per hari\n3. Kurangi konsumsi kafein dan alkohol\n4. Tidur yang cukup (7-8 jam per hari)\n5. Lakukan hobi yang menyenangkan\n6. Berbagi perasaan dengan orang terdekat\n7. Jika perlu, konsultasikan dengan psikolog',
            ],
            [
                'kode_gangguan' => 'A02',
                'nama_gangguan' => 'Kecemasan Sedang',
                'deskripsi' => 'Kecemasan sedang mulai mengganggu aktivitas sehari-hari. Gejala fisik seperti jantung berdebar, telapak tangan berkeringat, dan sulit konsentrasi mulai terasa. Penderita mungkin mulai menghindari situasi yang memicu kecemasan.',
                'solusi' => '1. Konsultasi dengan psikolog atau psikiater\n2. Terapi kognitif perilaku (CBT)\n3. Meditasi mindfulness secara rutin\n4. Olahraga aerobik teratur\n5. Hindari situasi pemicu kecemasan\n6. Jurnal perasaan untuk mengenali pola pemicu\n7. Bergabung dengan kelompok dukungan\n8. Pertimbangkan terapi relaksasi progresif',
            ],
            [
                'kode_gangguan' => 'A03',
                'nama_gangguan' => 'Kecemasan Berat',
                'deskripsi' => 'Kecemasan berat sangat mengganggu kualitas hidup. Gejala fisik dan psikologis sangat intens, seperti serangan panik, ketakutan berlebihan, dan sulit melakukan aktivitas normal. Kondisi ini memerlukan penanganan medis segera.',
                'solusi' => '1. Segera konsultasi dengan psikiater\n2. Terapi farmakologi (obat-obatan sesuai resep)\n3. Psikoterapi intensif\n4. Hospitalisasi jika diperlukan\n5. Dukungan penuh dari keluarga\n6. Hindari stresor berat\n7. Latihan grounding teknik\n8. Terapi okupasi untuk kembalikan fungsi sehari-hari',
            ],
            [
                'kode_gangguan' => 'A04',
                'nama_gangguan' => 'Stres Ringan',
                'deskripsi' => 'Stres ringan adalah respons normal terhadap tekanan sehari-hari. Gejala seperti mudah lelah, sulit tidur ringan, dan perubahan nafsu makan ringan dapat muncul namun masih bisa dikelola dengan baik.',
                'solusi' => '1. Manajemen waktu yang baik\n2. Istirahat cukup dan teratur\n3. Olahraga ringan seperti jalan kaki\n4. Teknik relaksasi pernapasan\n5. Kurangi beban pekerjaan\n6. Luangkan waktu untuk diri sendiri\n7. Makan makanan bergizi seimbang',
            ],
            [
                'kode_gangguan' => 'A05',
                'nama_gangguan' => 'Stres Sedang',
                'deskripsi' => 'Stres sedang mulai berdampak pada kesehatan fisik dan mental. Gejala seperti sakit kepala, gangguan pencernaan, mudah marah, dan sulit konsentrasi sering muncul. Produktivitas kerja mulai menurun.',
                'solusi' => '1. Evaluasi sumber stres dan cari solusi\n2. Konseling dengan psikolog\n3. Teknik manajemen stres\n4. Olahraga teratur 3-5 kali seminggu\n5. Tidur yang cukup dan berkualitas\n6. Kurangi multitasking\n7. Delegasikan tugas jika memungkinkan\n8. Praktikkan positive thinking',
            ],
            [
                'kode_gangguan' => 'A06',
                'nama_gangguan' => 'Stres Berat',
                'deskripsi' => 'Stres berat adalah kondisi serius yang memerlukan penanganan profesional. Gejala sangat mengganggu seperti insomnia kronis, perubahan berat badan drastis, tekanan darah tinggi, kehilangan minat pada aktivitas, dan pikiran negatif yang terus-menerus.',
                'solusi' => '1. Segera konsultasi dengan profesional kesehatan mental\n2. Evaluasi medis menyeluruh\n3. Terapi farmakologi dan psikoterapi\n4. Istirahat total dari pekerjaan\n5. Dukungan keluarga dan lingkungan\n6. Relaksasi progresif harian\n7. Hindari pengambilan keputusan besar\n8. Ikuti program rehabilitasi stres jika diperlukan',
            ],
        ];

        foreach ($gangguans as $gangguan) {
            Gangguan::create($gangguan);
        }
    }
}
