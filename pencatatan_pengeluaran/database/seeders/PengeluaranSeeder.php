<?php

namespace Database\Seeders;

use App\Models\Pengeluaran;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'Makanan & Minuman' => [
                ['deskripsi' => 'Makan siang di warung', 'min' => 25000, 'max' => 50000],
                ['deskripsi' => 'Sarapan pagi', 'min' => 15000, 'max' => 30000],
                ['deskripsi' => 'Makan malam', 'min' => 30000, 'max' => 60000],
                ['deskripsi' => 'Kopi dan snack', 'min' => 20000, 'max' => 45000],
                ['deskripsi' => 'Beli gorengan', 'min' => 10000, 'max' => 20000],
                ['deskripsi' => 'Makan di resto', 'min' => 50000, 'max' => 150000],
                ['deskripsi' => 'Pesan delivery', 'min' => 40000, 'max' => 100000],
                ['deskripsi' => 'Beli minuman kekinian', 'min' => 25000, 'max' => 50000],
            ],
            'Transportasi' => [
                ['deskripsi' => 'Ongkos angkot', 'min' => 5000, 'max' => 20000],
                ['deskripsi' => 'Bensin motor', 'min' => 20000, 'max' => 50000],
                ['deskripsi' => 'Parkir', 'min' => 2000, 'max' => 10000],
                ['deskripsi' => 'Ojek online', 'min' => 15000, 'max' => 40000],
                ['deskripsi' => 'Grab/Gojek', 'min' => 20000, 'max' => 60000],
                ['deskripsi' => 'Tol', 'min' => 10000, 'max' => 30000],
            ],
            'Belanja' => [
                ['deskripsi' => 'Beli buku kuliah', 'min' => 50000, 'max' => 200000],
                ['deskripsi' => 'Alat tulis', 'min' => 20000, 'max' => 100000],
                ['deskripsi' => 'Baju dan celana', 'min' => 100000, 'max' => 500000],
                ['deskripsi' => 'Sepatu', 'min' => 150000, 'max' => 800000],
                ['deskripsi' => 'Keperluan mandi', 'min' => 30000, 'max' => 100000],
                ['deskripsi' => 'Obat-obatan', 'min' => 20000, 'max' => 150000],
                ['deskripsi' => 'Aksesoris gadget', 'min' => 50000, 'max' => 300000],
            ],
            'Tagihan' => [
                ['deskripsi' => 'Pulsa dan kuota', 'min' => 50000, 'max' => 150000],
                ['deskripsi' => 'Langganan streaming', 'min' => 50000, 'max' => 100000],
                ['deskripsi' => 'Listrik', 'min' => 100000, 'max' => 300000],
                ['deskripsi' => 'Air', 'min' => 50000, 'max' => 150000],
                ['deskripsi' => 'Internet', 'min' => 300000, 'max' => 500000],
            ],
            'Pendidikan' => [
                ['deskripsi' => 'Fotokopi materi', 'min' => 10000, 'max' => 50000],
                ['deskripsi' => 'Print tugas', 'min' => 5000, 'max' => 30000],
                ['deskripsi' => 'Bayar SPP', 'min' => 1000000, 'max' => 5000000],
                ['deskripsi' => 'Kursus online', 'min' => 100000, 'max' => 500000],
                ['deskripsi' => 'Beli modul', 'min' => 50000, 'max' => 200000],
            ],
            'Hiburan' => [
                ['deskripsi' => 'Nonton bioskop', 'min' => 50000, 'max' => 100000],
                ['deskripsi' => 'Karaoke', 'min' => 50000, 'max' => 200000],
                ['deskripsi' => 'Main game', 'min' => 10000, 'max' => 100000],
                ['deskripsi' => 'Jalan-jalan', 'min' => 50000, 'max' => 300000],
                ['deskripsi' => 'Gym membership', 'min' => 100000, 'max' => 500000],
            ],
            'Kesehatan' => [
                ['deskripsi' => 'Berobat dokter', 'min' => 50000, 'max' => 500000],
                ['deskripsi' => 'Beli vitamin', 'min' => 30000, 'max' => 200000],
                ['deskripsi' => 'Cek kesehatan', 'min' => 100000, 'max' => 1000000],
                ['deskripsi' => 'Obat flu', 'min' => 20000, 'max' => 100000],
            ],
            'Lain-lain' => [
                ['deskripsi' => 'Potong rambut', 'min' => 20000, 'max' => 100000],
                ['deskripsi' => 'Laundry', 'min' => 15000, 'max' => 50000],
                ['deskripsi' => 'Sedekah', 'min' => 5000, 'max' => 50000],
                ['deskripsi' => 'Hadiah teman', 'min' => 50000, 'max' => 300000],
                ['deskripsi' => 'Service laptop', 'min' => 100000, 'max' => 500000],
            ],
        ];

        $catatan = [
            'Makanan & Minuman' => [
                'Makan nasi goreng + es teh manis di warung Pak Joko depan kampus.',
                'Breakfast di warteg langganan deket kost.',
                'Dinner bareng teman di resto favorite.',
                'Nongkrong di kafe sambil ngerjain tugas kelompok.',
                'Beli gorengan sore-sore buat cemilan.',
                'Pesan makanan via GoFood karena hujan deras.',
                'Beli kopi susu kekinian yang lagi viral.',
                'Makan di food court mall sambil nunggu film.',
            ],
            'Transportasi' => [
                'Ongkos dari rumah ke kampus PP, pakai angkot 02.',
                'Isi bensin motor di SPBU terdekat.',
                'Parkir di kampus seharian.',
                'Naik ojol ke rumah teman karena kehujanan.',
                'Pergi ke mall naik Grab Car.',
                'Bayar tol Surabaya-Sidoarjo PP.',
            ],
            'Belanja' => [
                'Beli buku Pemrograman Web di Gramedia.',
                'Beli alat tulis lengkap untuk semester baru.',
                'Belanja baju di mall karena ada diskon.',
                'Beli sepatu baru karena yang lama rusak.',
                'Stok sabun, shampo, dan pasta gigi.',
                'Beli obat di apotik karena sakit.',
                'Beli case HP baru yang lebih bagus.',
            ],
            'Tagihan' => [
                'Isi pulsa 50rb dan beli paket data 50rb.',
                'Langganan Netflix bulan ini.',
                'Bayar token listrik untuk bulan ini.',
                'Bayar tagihan PDAM rumah.',
                'Bayar internet rumah bulanan.',
            ],
            'Pendidikan' => [
                'Fotokopi materi kuliah dan handout dosen.',
                'Print laporan praktikum di rental.',
                'Transfer SPP semester genap ke kampus.',
                'Daftar kursus online di Udemy.',
                'Beli modul praktikum dari senior.',
            ],
            'Hiburan' => [
                'Nonton film terbaru di XXI bareng pacar.',
                'Karaoke bareng teman-teman sampai pagi.',
                'Top up diamond Mobile Legends.',
                'Jalan-jalan ke Malang bareng keluarga.',
                'Bayar membership gym untuk 3 bulan.',
            ],
            'Kesehatan' => [
                'Konsultasi dokter karena demam tinggi.',
                'Beli vitamin C dan multivitamin.',
                'Medical check up tahunan di klinik.',
                'Beli obat flu di apotik Kimia Farma.',
            ],
            'Lain-lain' => [
                'Potong rambut di barbershop langganan.',
                'Cuci baju seminggu di laundry kiloan.',
                'Sedekah ke masjid setiap Jumat.',
                'Beli kado ultah untuk sahabat.',
                'Service laptop yang lemot di toko komputer.',
            ],
        ];

        $startDate = Carbon::now()->subMonths(6);
        $endDate = Carbon::now();
        
        $generatedData = [];

        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $transactionsPerDay = rand(3, 8);
            
            for ($i = 0; $i < $transactionsPerDay; $i++) {
                $kategori = array_rand($kategoris);
                $items = $kategoris[$kategori];
                $item = $items[array_rand($items)];
                
                $jumlah = rand($item['min'], $item['max']);
                
                $catatanList = $catatan[$kategori] ?? ['Transaksi ' . $kategori];
                $selectedCatatan = $catatanList[array_rand($catatanList)];
                
                $generatedData[] = [
                    'tanggal' => $date->format('Y-m-d'),
                    'kategori' => $kategori,
                    'jumlah' => $jumlah,
                    'deskripsi' => $item['deskripsi'],
                    'catatan' => $selectedCatatan,
                    'created_at' => $date->copy(),
                    'updated_at' => $date->copy(),
                ];
            }
        }

        $chunks = array_chunk($generatedData, 100);
        
        foreach ($chunks as $chunk) {
            Pengeluaran::insert($chunk);
        }

        $this->command->info('Berhasil generate ' . count($generatedData) . ' data pengeluaran!');
    }
}