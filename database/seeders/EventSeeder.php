<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\TicketTier;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::first();

        $events = [
            [
                'title'       => 'Arthur Nery: Live in Manila',
                'description' => "Experience the soulful voice of Arthur Nery in an intimate evening of R&B and ballads. Featuring hits like 'Pagsamo', 'Binhi', and more. A night of heartfelt music you won't forget.",
                'category'    => 'Music',
                'venue'       => 'SM Mall of Asia Arena',
                'event_date'  => '2026-07-12 20:00:00',
                'status'      => 'sold_out',
                'image'       => 'events/arthur.nery.jpg',
                'tiers'       => [
                    ['name' => 'General Admission', 'price' => 1500, 'total_seats' => 500],
                    ['name' => 'VIP',               'price' => 3500, 'total_seats' => 150],
                ],
            ],
            [
                'title'       => 'Ben&Ben: Sa Susunod Na Lang',
                'description' => "Join the biggest folk-pop band in the Philippines for a magical night of storytelling and music. Hear your favorite songs like 'Leaves', 'Kathang Isip', and 'Sa Susunod Na Lang' performed live.",
                'category'    => 'Music',
                'venue'       => 'SM Mall of Asia Arena',
                'event_date'  => '2026-07-22 20:00:00',
                'status'      => 'on_sale',
                'image'       => 'events/ben&ben.jpg',
                'tiers'       => [
                    ['name' => 'General Admission', 'price' => 1200, 'total_seats' => 600],
                    ['name' => 'VIP',               'price' => 3200, 'total_seats' => 200],
                    ['name' => 'Patron',             'price' => 5000, 'total_seats' => 80],
                ],
            ],
            [
                'title'       => 'Flow G: Rap Flow',
                'description' => "The King of Filipino rap takes the stage at the Philippine Arena for his biggest concert yet. Witness Flow G perform his greatest hits including 'Rapstar', 'Papel', and brand-new tracks in an epic production.",
                'category'    => 'Music',
                'venue'       => 'Philippine Arena',
                'event_date'  => '2026-08-15 20:00:00',
                'status'      => 'on_sale',
                'image'       => 'events/flowg.jpg',
                'tiers'       => [
                    ['name' => 'General Admission', 'price' => 1000, 'total_seats' => 4000],
                    ['name' => 'VIP',               'price' => 2800, 'total_seats' => 500],
                    ['name' => 'Patron',             'price' => 4500, 'total_seats' => 200],
                ],
            ],
            [
                'title'       => 'BINI: Kumuha ng Bituin',
                'description' => "The Nation's Girl Group BINI returns to the Smart Araneta Coliseum for a spectacular concert! Watch them perform hits like 'Salamin, Salamin', 'Pantropiko', and 'Karera' live on stage with stunning production.",
                'category'    => 'Music',
                'venue'       => 'Smart Araneta Coliseum',
                'event_date'  => '2026-08-29 20:00:00',
                'status'      => 'on_sale',
                'image'       => 'events/bini.jpeg',
                'tiers'       => [
                    ['name' => 'General Admission', 'price' => 1500, 'total_seats' => 3000],
                    ['name' => 'VIP',               'price' => 3500, 'total_seats' => 400],
                    ['name' => 'Patron',             'price' => 5500, 'total_seats' => 150],
                ],
            ],
        ];

        foreach ($events as $eventData) {
            $tiers = $eventData['tiers'];
            unset($eventData['tiers']);

            $event = Event::create(array_merge($eventData, [
                'user_id' => $organizer->id,
            ]));

            foreach ($tiers as $tier) {
                TicketTier::create([
                    'event_id'        => $event->id,
                    'name'            => $tier['name'],
                    'price'           => $tier['price'],
                    'total_seats'     => $tier['total_seats'],
                    'available_seats' => $tier['total_seats'],
                ]);
            }
        }
    }
}