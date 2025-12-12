<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SeatMapTemplate;

class SeatTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Sân khấu – 3 khu vực',
                'description' => 'VIP / STANDARD / ECONOMY',
                'note' => 'Template 3 phân khu',
                'layout_data' => [
                    'rows' => 10,
                    'cols' => 20,
                    'areas' => [
                        ['name' => 'VIP', 'from_row' => 1, 'to_row' => 3],
                        ['name' => 'STANDARD', 'from_row' => 4, 'to_row' => 7],
                        ['name' => 'ECONOMY', 'from_row' => 8, 'to_row' => 10],
                    ]
                ],
            ],
            [
                'name' => 'Sân khấu – Vòng cung',
                'description' => 'Layout dạng vòng cung nhiều phân lớp',
                'note' => 'Arc stage',
                'layout_data' => [
                    'shape' => 'arc',
                    'segments' => [
                        ['name' => 'A', 'count' => 50],
                        ['name' => 'B', 'count' => 70],
                        ['name' => 'C', 'count' => 100],
                    ]
                ],
            ],
            [
                'name' => 'Chữ U – Hội thảo',
                'description' => 'Bố cục chữ U cho hội nghị/họp',
                'note' => null,
                'layout_data' => [
                    'shape' => 'U',
                    'rows' => 8,
                    'cols' => 12,
                ]
            ],
            [
                'name' => 'Nhà hát – Balcony + Main Floor',
                'description' => 'Nhà hát 2 tầng',
                'note' => 'Theater',
                'layout_data' => [
                    'sections' => [
                        ['name' => 'Main Floor', 'rows' => 12, 'cols' => 20],
                        ['name' => 'Balcony', 'rows' => 8, 'cols' => 16],
                    ]
                ]
            ],
            [
                'name' => 'Blank Template',
                'description' => 'Sơ đồ trống để tự thiết kế',
                'note' => null,
                'layout_data' => [
                    'rows' => 0,
                    'cols' => 0
                ],
            ],
        ];

        foreach ($templates as $tpl) {
            SeatMapTemplate::create([
                'name' => $tpl['name'],
                'description' => $tpl['description'],
                'note' => $tpl['note'],
                'layout_data' => json_encode($tpl['layout_data']), // chuyển sang JSON
            ]);
        }
    }
}
