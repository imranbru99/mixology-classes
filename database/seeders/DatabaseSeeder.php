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
                'phone' => '(503) 555-0164',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shakerlanemixology.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0164',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@shakerlanemixology.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0164',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Shakerlane Mixology Studio',
            'company_phone' => '(503) 555-0164',
            'company_email' => 'hello@shakerlanemixology.example',
            'whatsapp' => '15035550164',
            'service_area' => 'Portland, Beaverton, Lake Oswego & greater Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intro Cocktail Lab Seat', 'sku' => 'MX-INTRO', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Advanced Spirit Track Seat', 'sku' => 'MX-ADV', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Private Party Package (8)', 'sku' => 'MX-PRIV8', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Corporate Team Build (12)', 'sku' => 'MX-CORP12', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 920, 'stock_qty' => 999],
            ['name' => 'Bar Tool Starter Kit', 'sku' => 'KIT-TOOL', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 72, 'stock_qty' => 60],
            ['name' => 'Garnish Mise Pack', 'sku' => 'KIT-GARN', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 24, 'stock_qty' => 90],
            ['name' => 'Spirit Allotment Flight', 'sku' => 'KIT-SPRT', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Glassware Rental Set', 'sku' => 'EQ-GLASS', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@example.com', 'phone' => '(503) 555-3401', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '210 SE 11th Ave'],
            ['name' => 'Jordan Hale', 'email' => 'jordan@riveroakhr.com', 'phone' => '(503) 555-3410', 'company' => 'River Oak HR', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4800 SW Griffith Dr'],
            ['name' => 'Mei Tanaka', 'email' => 'events@lakeoswegoclub.org', 'phone' => '(503) 555-3499', 'company' => 'Lake Oswego Events Club', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Chris Nguyen', 'email' => 'chris.nguyen@example.com', 'phone' => '(971) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '920 SE Belmont St'],
            ['name' => 'Ava Brooks', 'email' => 'ava@willamettecater.co', 'phone' => '(503) 555-3177', 'company' => 'Willamette Cater Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '415 NW 11th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intro lab — Lena Ortiz', 'service_type' => 'intro', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 85],
            ['customer' => 1, 'title' => 'Corporate build — River Oak', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 920],
            ['customer' => 2, 'title' => 'Private party — LO Events', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Bartender intensive — Chris', 'service_type' => 'bartender', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 145, 'final_amount' => 145],
            ['customer' => 4, 'title' => 'Kit workshop — Willamette Cater', 'service_type' => 'kit', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Shakerlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Intro lab — Lena Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(20, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate — River Oak'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'event',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(20, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Stir vs Shake: When Dilution Matters',
                'excerpt' => 'Technique choices change the glass.',
                'cover' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shakerlane teaches when aeration helps and when it ruins texture — with timed drills, not vibes.",
            ],
            [
                'title' => 'Hosting a Private Mixology Night',
                'excerpt' => 'Seat counts and kits beat last-minute shopping.',
                'cover' => 'https://images.unsplash.com/photo-1551024709-8f23befc0f44?auto=format&fit=crop&w=1200&q=80',
                'body' => "We lock headcount, spirit allotments, and deposits on one class job before the party.",
            ],
            [
                'title' => 'Bartender Skills Without the Chaos',
                'excerpt' => 'Speed rails need pacing, not panic.',
                'cover' => 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1200&q=80',
                'body' => "Intensives practice ticket order and recovery so new bartenders stop guessing.",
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
            ['category' => 'issues', 'title' => 'Class kit short on glassware', 'body' => "1. Check inventory on the class job.
2. Pull rental sets.
3. Update seat kit counts.
4. Note shortage for reorder."],
            ['category' => 'issues', 'title' => 'Guest arrives without ID for tasting', 'body' => "Pause pours for that guest, document on the appointment, and offer non-alcoholic builds."],
            ['category' => 'guides', 'title' => 'Prep for your first intro lab', 'body' => "1. Eat beforehand.
2. Bring photo ID.
3. Wear closed-toe shoes.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From deposit to class night', 'body' => "Quote.
Deposit.
Kit pull.
Class run.
Invoice close.
Feedback logged."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a class/event job.
3. Schedule sessions.
4. Track kits and glassware.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: classes, inventory, invoices, scheduling.
Staff: check-in and kit prep."],
            ['category' => 'troubleshoot', 'title' => 'Double-booked instructor slot', 'body' => "Check appointment overlaps, reassign the later class, and confirm instructor on the job."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
