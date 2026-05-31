<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Seeder;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        $gejalas = [
            ['kode_gejala' => 'G01', 'nama_gejala' => 'Saya merasa sulit untuk rileks'],
            ['kode_gejala' => 'G02', 'nama_gejala' => 'Saya merasa mulut terasa kering'],
            ['kode_gejala' => 'G03', 'nama_gejala' => 'Saya tidak dapat merasakan perasaan positif sama sekali'],
            ['kode_gejala' => 'G04', 'nama_gejala' => 'Saya mengalami kesulitan bernapas (misalnya napas terlalu cepat, sesak napas tanpa aktivitas fisik)'],
            ['kode_gejala' => 'G05', 'nama_gejala' => 'Saya merasa sulit untuk mengambil inisiatif'],
            ['kode_gejala' => 'G06', 'nama_gejala' => 'Saya cenderung bereaksi berlebihan terhadap suatu situasi'],
            ['kode_gejala' => 'G07', 'nama_gejala' => 'Saya merasa gemetar (misalnya pada tangan)'],
            ['kode_gejala' => 'G08', 'nama_gejala' => 'Saya merasa telah menggunakan banyak energi gugup'],
            ['kode_gejala' => 'G09', 'nama_gejala' => 'Saya khawatir dengan situasi dimana saya mungkin panik dan terlihat bodoh'],
            ['kode_gejala' => 'G10', 'nama_gejala' => 'Saya merasa tidak ada hal yang dapat diharapkan di masa depan'],
            ['kode_gejala' => 'G11', 'nama_gejala' => 'Saya merasa gelisah'],
            ['kode_gejala' => 'G12', 'nama_gejala' => 'Saya merasa sulit untuk bersantai'],
            ['kode_gejala' => 'G13', 'nama_gejala' => 'Saya merasa sedih dan tertekan'],
            ['kode_gejala' => 'G14', 'nama_gejala' => 'Saya tidak sabaran ketika mengalami keterlambatan (misalnya dalam antrian)'],
            ['kode_gejala' => 'G15', 'nama_gejala' => 'Saya merasa hampir panik'],
            ['kode_gejala' => 'G16', 'nama_gejala' => 'Saya tidak dapat antusias dalam hal apapun'],
            ['kode_gejala' => 'G17', 'nama_gejala' => 'Saya merasa tidak berharga sebagai seseorang'],
            ['kode_gejala' => 'G18', 'nama_gejala' => 'Saya merasa mudah tersinggung'],
            ['kode_gejala' => 'G19', 'nama_gejala' => 'Saya merasakan perubahan denyut jantung tanpa aktivitas fisik (misalnya detak jantung meningkat)'],
            ['kode_gejala' => 'G20', 'nama_gejala' => 'Saya merasa takut tanpa alasan yang jelas'],
            ['kode_gejala' => 'G21', 'nama_gejala' => 'Saya merasa hidup tidak berarti'],
            ['kode_gejala' => 'G22', 'nama_gejala' => 'Saya merasa sulit untuk tenang setelah sesuatu mengganggu saya'],
            ['kode_gejala' => 'G23', 'nama_gejala' => 'Saya mengalami kesulitan menelan'],
            ['kode_gejala' => 'G24', 'nama_gejala' => 'Saya tidak dapat menikmati hal-hal yang saya lakukan'],
            ['kode_gejala' => 'G25', 'nama_gejala' => 'Saya merasakan perubahan suhu tubuh (misalnya merasa panas atau dingin)'],
            ['kode_gejala' => 'G26', 'nama_gejala' => 'Saya merasa terlalu banyak berpikir'],
            ['kode_gejala' => 'G27', 'nama_gejala' => 'Saya merasa mudah marah'],
            ['kode_gejala' => 'G28', 'nama_gejala' => 'Saya merasa sulit beristirahat'],
            ['kode_gejala' => 'G29', 'nama_gejala' => 'Saya merasa takut berada di keramaian'],
            ['kode_gejala' => 'G30', 'nama_gejala' => 'Saya merasa sulit untuk tertarik pada apapun'],
            ['kode_gejala' => 'G31', 'nama_gejala' => 'Saya merasa tegang'],
            ['kode_gejala' => 'G32', 'nama_gejala' => 'Saya merasa panik tanpa alasan'],
            ['kode_gejala' => 'G33', 'nama_gejala' => 'Saya merasa gelisah dan tidak bisa diam'],
            ['kode_gejala' => 'G34', 'nama_gejala' => 'Saya merasa takut berlebihan'],
            ['kode_gejala' => 'G35', 'nama_gejala' => 'Saya merasa sulit untuk memulai sesuatu'],
            ['kode_gejala' => 'G36', 'nama_gejala' => 'Saya merasa gugup'],
            ['kode_gejala' => 'G37', 'nama_gejala' => 'Saya merasa putus asa'],
            ['kode_gejala' => 'G38', 'nama_gejala' => 'Saya merasa lesu'],
            ['kode_gejala' => 'G39', 'nama_gejala' => 'Saya merasa jantung berdebar-debar tanpa alasan jelas'],
            ['kode_gejala' => 'G40', 'nama_gejala' => 'Saya merasa bahwa saya tidak berharga'],
            ['kode_gejala' => 'G41', 'nama_gejala' => 'Saya merasa cemas'],
            ['kode_gejala' => 'G42', 'nama_gejala' => 'Saya mudah marah karena hal-hal kecil'],
        ];

        foreach ($gejalas as $gejala) {
            Gejala::create($gejala);
        }
    }
}
