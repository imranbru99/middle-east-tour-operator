<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(713) 555-1305',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oasisfoldme.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-1305',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@oasisfoldme.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-1305',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oasisfold Middle East Travel',
            'company_phone' => '(713) 555-1305',
            'company_email' => 'hello@oasisfoldme.example',
            'whatsapp' => '17135551305',
            'service_area' => 'Houston, Texas Gulf Coast & US Middle East heritage travelers',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Middle East Brief', 'sku' => 'OF-BRIEF', 'category' => 'service', 'unit_cost' => 84, 'unit_price' => 315, 'stock_qty' => 999],
            ['name' => 'Desert Desk', 'sku' => 'OF-DES', 'category' => 'service', 'unit_cost' => 98, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Souk Stack', 'sku' => 'OF-SOUK', 'category' => 'service', 'unit_cost' => 108, 'unit_price' => 740, 'stock_qty' => 999],
            ['name' => 'Heritage Itinerary', 'sku' => 'OF-PLAN', 'category' => 'service', 'unit_cost' => 74, 'unit_price' => 375, 'stock_qty' => 999],
            ['name' => 'Desert-Kit Routing', 'sku' => 'OF-KIT', 'category' => 'service', 'unit_cost' => 44, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Hydration Credit Pack', 'sku' => 'OF-HYD', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'OF-INS', 'category' => 'service', 'unit_cost' => 31, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Tour-Week Support Day', 'sku' => 'OF-SUP', 'category' => 'service', 'unit_cost' => 27, 'unit_price' => 130, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(713) 555-3301', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '1000 Main St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@gulfme.example', 'phone' => '(281) 555-3310', 'company' => 'Gulf ME Club', 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77479', 'address' => '1600 Highway 6'],
            ['name' => 'Priya Singh', 'email' => 'ops@desertnet.example', 'phone' => '(832) 555-3399', 'company' => 'Desert Travel Net', 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '1201 Lake Woodlands Dr'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(713) 555-3188', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77019', 'address' => '1900 Westheimer Rd'],
            ['name' => 'Grace Kim', 'email' => 'grace@dunevoyage.example', 'phone' => '(713) 555-3177', 'company' => 'Dune Voyage League', 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '23501 Cinco Ranch Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 315],
            ['customer' => 1, 'title' => 'Desert - Gulf ME', 'service_type' => 'desert', 'status' => 'in_progress', 'sq_ft' => 11, 'quoted_amount' => 560],
            ['customer' => 2, 'title' => 'Itinerary - Desert Net', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 9, 'quoted_amount' => 375],
            ['customer' => 3, 'title' => 'Souk - Navarro', 'service_type' => 'souk', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 740, 'final_amount' => 740],
            ['customer' => 4, 'title' => 'Desert kit - Dune Voyage', 'service_type' => 'kit', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 160, 'final_amount' => 160],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Oasisfold ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Desert - Gulf ME'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'desert',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Middle East Briefs Need Heat Windows on Day One',
                'excerpt' => 'A vague city list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1466442929977-17f833a4aeae?auto=format&fit=crop&w=1200&q=80',
                'body' => "Oasisfold keeps desert legs and souk holds on one Houston board.",
            ],
            [
                'title' => 'Heritage Itineraries Fail Without Mosque Buffer Times',
                'excerpt' => 'A souk name alone is not a travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1530521954072-e5deaf04f0c0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Itinerary jobs attach meal windows before desert legs.",
            ],
            [
                'title' => 'Desert Kits Need Hand-Off Calendars',
                'excerpt' => 'Group chats lose hydration-pack counts.',
                'cover' => 'https://images.unsplash.com/photo-1545128485-c400e77081a1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish pickup windows per tour day.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Souk hold expired after flights booked', 'body' => "Open the souk stack, rebook the market guide, then rebalance desert legs."],
            ['category' => 'issues', 'title' => 'Desert camp window missing mid-planning', 'body' => "Pull the desert desk, republish camp contacts, then update guide call times."],
            ['category' => 'guides', 'title' => 'First Middle East brief checklist', 'body' => "1. List regions and season.
2. Note party size.
3. Share souk priorities.
4. Flag desert budget band."],
            ['category' => 'guides', 'title' => 'From brief to dune sunset', 'body' => "Brief.
Desert desk.
Souk stack.
Heritage itinerary.
Desert kit.
Tour-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create Middle East tours.
3. Schedule briefs.
4. Track hydration packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Hydration inventory shows zero mid-season', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
