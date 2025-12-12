<?php
namespace Database\Seeders;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\EventSeat;
use Illuminate\Database\Seeder;
class DemoEventsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo sự kiện demo
        $event = Event::create([
            'title'       => 'Demo Event',
            'slug'        => 'demo-event',
            'description' => 'Demo event for testing seatmap.',
            'start_time'  => now()->addDays(7),
            'end_time'    => now()->addDays(7)->addHours(3),
            'has_seatmap' => true,
            'location'    => 'HCM City',
            'capacity'    => 100,
            'status'      => 'published',
        ]);

        // 2. Tạo loại vé
        $ticketType = TicketType::create([
            'event_id' => $event->id,
            'name'     => 'General',
            'price'    => 100.00,
            'stock'    => 100,
        ]);

        // 3. Tạo 100 ghế (A1..J10)
        $rows = range('A', 'J');

        foreach ($rows as $row) {
            for ($col = 1; $col <= 10; $col++) {

                EventSeat::create([
                    'event_id' => $event->id,
                    'seat_code' => $row . $col,   
                    'row' => $row,
                    'col' => $col,
                    'ticket_type_id' => $ticketType->id,        
                    'status' => 'available',
                    'price' => $ticketType->price,
                ]);
            }
        }
    }
}
