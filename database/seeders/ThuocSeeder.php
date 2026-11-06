<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThuocSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $thuocs = [
            ['TH001', 'Paracetamol 500mg', 'Viên'],
            ['TH002', 'Vitamin C 500mg', 'Viên'],
            ['TH003', 'Nước muối sinh lý 0.9%', 'Chai'],
            ['TH004', 'Men vi sinh', 'Gói'],
            ['TH005', 'Vitamin B1 100mg', 'Viên'],
            ['TH006', 'Vitamin B6 50mg', 'Viên'],
            ['TH007', 'Vitamin B12', 'Viên'],
            ['TH008', 'Canxi', 'Viên'],
            ['TH009', 'Kẽm', 'Viên'],
            ['TH010', 'Sắt', 'Viên'],

            ['TH011', 'Amoxicillin 500mg', 'Viên'],
            ['TH012', 'Azithromycin 500mg', 'Viên'],
            ['TH013', 'Cephalexin 500mg', 'Viên'],
            ['TH014', 'Metronidazole 250mg', 'Viên'],
            ['TH015', 'Cefixime 200mg', 'Viên'],
            ['TH016', 'Loratadine 10mg', 'Viên'],
            ['TH017', 'Cetirizine 10mg', 'Viên'],
            ['TH018', 'Fexofenadine 180mg', 'Viên'],
            ['TH019', 'Dextromethorphan', 'Viên'],
            ['TH020', 'Acetylcysteine 200mg', 'Gói'],

            ['TH021', 'Omeprazole 20mg', 'Viên'],
            ['TH022', 'Esomeprazole 20mg', 'Viên'],
            ['TH023', 'Aluminium hydroxide', 'Gói'],
            ['TH024', 'Smecta', 'Gói'],
            ['TH025', 'Loperamide 2mg', 'Viên'],
            ['TH026', 'Domperidone 10mg', 'Viên'],
            ['TH027', 'Simethicone', 'Viên'],
            ['TH028', 'ORS', 'Gói'],
            ['TH029', 'Ibuprofen 200mg', 'Viên'],
            ['TH030', 'Diclofenac 50mg', 'Viên'],

            ['TH031', 'Natri clorid 0.9%', 'Ống'],
            ['TH032', 'Dung dịch sát khuẩn', 'Chai'],
            ['TH033', 'Cồn y tế 70 độ', 'Chai'],
            ['TH034', 'Băng gạc y tế', 'Cuộn'],
            ['TH035', 'Bông y tế', 'Gói'],
            ['TH036', 'Băng cá nhân', 'Hộp'],
            ['TH037', 'Nhiệt kế y tế', 'Cái'],
            ['TH038', 'Khẩu trang y tế', 'Hộp'],
            ['TH039', 'Găng tay y tế', 'Hộp'],
            ['TH040', 'Nước sát khuẩn tay', 'Chai'],
        ];

        foreach ($thuocs as $thuoc) {
            DB::table('THUOC')->updateOrInsert(
                ['ma_thuoc' => $thuoc[0]],
                [
                    'ten_thuoc' => $thuoc[1],
                    'don_vi' => $thuoc[2],
                    'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử đồ án.',
                    'trang_thai' => 'con_dung',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
