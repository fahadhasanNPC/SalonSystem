<?php

namespace Database\Seeders;

use App\Models\Salon;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo data so the site isn't empty on first run.
 *
 *   php artisan db:seed --class=DemoSeeder
 *
 * Logins (password for all: "password"):
 *   customer@example.com
 *   owner1@example.com, owner2@example.com, owner3@example.com
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Demo Customer', 'password' => 'password', 'role' => User::ROLE_CUSTOMER]
        );

        $salons = [
            [
                'owner' => ['owner1@example.com', 'Amina Rahman'],
                'name' => 'Velvet & Co.',
                'location' => 'Gulshan 2, Dhaka',
                'phone' => '+880 1700 000001',
                'description' => "A calm, modern studio for hair and skin.\nWalk-ins welcome when we have space, but booking guarantees your time.",
                'hours' => ['10:00', '20:00'],
                'closed' => 'Friday',
                'services' => [
                    ['Haircut & Style', 'Wash, cut and blow-dry.', 1200, 45],
                    ['Hair Colour', 'Full colour with toner.', 4500, 120],
                    ['Classic Facial', 'Deep cleanse and hydration.', 2200, 60],
                ],
                'team' => [['Amina Rahman', 'Founder & Stylist'], ['Tariq Hasan', 'Colour Specialist']],
            ],
            [
                'owner' => ['owner2@example.com', 'Nusrat Jahan'],
                'name' => 'The Barber Room',
                'location' => 'Dhanmondi, Dhaka',
                'phone' => '+880 1700 000002',
                'description' => 'Sharp cuts, hot-towel shaves and good conversation.',
                'hours' => ['11:00', '22:00'],
                'closed' => null,
                'services' => [
                    ['Gentleman\'s Cut', 'Cut, wash and styling.', 800, 30],
                    ['Beard Trim', 'Shape and line-up.', 500, 20],
                    ['Hot Towel Shave', 'Traditional straight-razor shave.', 900, 30],
                ],
                'team' => [['Rafi Ahmed', 'Master Barber']],
            ],
            [
                'owner' => ['owner3@example.com', 'Sadia Karim'],
                'name' => 'Lotus Nail Bar',
                'location' => 'Banani, Dhaka',
                'phone' => '+880 1700 000003',
                'description' => 'Manicures, pedicures and nail art in a bright, relaxed space.',
                'hours' => ['10:00', '19:00'],
                'closed' => 'Sunday',
                'services' => [
                    ['Classic Manicure', 'Shape, cuticle care and polish.', 900, 40],
                    ['Gel Pedicure', 'Long-lasting gel finish.', 1500, 60],
                    ['Nail Art (per hand)', 'Custom designs.', 700, 45],
                ],
                'team' => [['Sadia Karim', 'Owner & Nail Artist'], ['Mim Chowdhury', 'Nail Technician']],
            ],
        ];

        foreach ($salons as $data) {
            $owner = User::updateOrCreate(
                ['email' => $data['owner'][0]],
                ['name' => $data['owner'][1], 'password' => 'password', 'role' => User::ROLE_OWNER]
            );

            $salon = Salon::updateOrCreate(
                ['owner_id' => $owner->id],
                [
                    'name' => $data['name'],
                    'location' => $data['location'],
                    'phone' => $data['phone'],
                    'description' => $data['description'],
                    'opening_time' => $data['hours'][0],
                    'closing_time' => $data['hours'][1],
                    'weekly_closing' => $data['closed'],
                ]
            );

            if ($salon->services()->doesntExist()) {
                foreach ($data['services'] as [$name, $description, $price, $duration]) {
                    $salon->services()->create(compact('name', 'description', 'price', 'duration'));
                }
            }

            if ($salon->employees()->doesntExist()) {
                foreach ($data['team'] as [$name, $role]) {
                    $salon->employees()->create([
                        'name' => $name,
                        'role' => $role,
                        'monthly_salary' => 600 + random_int(0, 6) * 100,
                        'joined_on' => today()->subMonths(random_int(2, 18)),
                    ]);
                }
            }

            // Two open roles per salon so the careers page has something to show.
            if ($salon->jobPostings()->doesntExist()) {
                $salon->jobPostings()->create([
                    'title' => 'Senior stylist',
                    'employment_type' => 'full_time',
                    'location' => $salon->location,
                    'salary_min' => 900,
                    'salary_max' => 1400,
                    'openings' => 2,
                    'description' => "Lead appointments from consultation to finish and keep clients coming back.\nYou will work with our friendly team in a bright, modern space.",
                    'requirements' => "3+ years of salon experience\nStrong colour and cutting skills",
                    'benefits' => "Paid leave\nTraining budget\nStaff discounts",
                    'status' => 'open',
                ]);
                $salon->jobPostings()->create([
                    'title' => 'Front desk assistant',
                    'employment_type' => 'part_time',
                    'location' => $salon->location,
                    'salary_min' => 400,
                    'salary_max' => 550,
                    'openings' => 1,
                    'description' => 'Welcome guests, manage the booking calendar and keep the salon running smoothly.',
                    'status' => 'open',
                ]);
            }

            // Hourly slots for the next 7 days, skipping the weekly day off.
            [$open, $close] = [(int) substr($data['hours'][0], 0, 2), (int) substr($data['hours'][1], 0, 2)];

            for ($i = 0; $i < 7; $i++) {
                $date = today()->addDays($i);

                if ($data['closed'] && $date->format('l') === $data['closed']) {
                    continue;
                }

                for ($hour = $open; $hour < $close; $hour++) {
                    $start = sprintf('%02d:00:00', $hour);

                    // whereDate keeps re-runs idempotent on SQLite, which stores dates as datetimes.
                    $exists = $salon->timeSlots()
                        ->whereDate('date', $date)
                        ->where('start_time', $start)
                        ->exists();

                    if (! $exists) {
                        $salon->timeSlots()->create([
                            'date' => $date->toDateString(),
                            'start_time' => $start,
                            'end_time' => sprintf('%02d:00:00', $hour + 1),
                            'is_available' => true,
                        ]);
                    }
                }
            }
        }
    }
}
