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
                'phone' => '(307) 555-2301',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@windrail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(307) 555-2301',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@windrail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(307) 555-2301',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Windrail Ranch Escapes',
            'company_phone' => '(307) 555-2301',
            'company_email' => 'hello@windrail.example',
            'whatsapp' => '13075552301',
            'service_area' => 'Cody, Absaroka foothills & Greater Yellowstone ranch vacation corridors',
            'tax_rate' => '5.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ranch Brief', 'sku' => 'WR-BRIEF', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Cabin Match Desk', 'sku' => 'WR-CABIN', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Pasture Stack', 'sku' => 'WR-PAST', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'WR-KIT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 70, 'stock_qty' => 999],
            ['name' => 'Meal Logistics', 'sku' => 'WR-MEAL', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Gear Credit Pack', 'sku' => 'WR-GEAR', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Private Wrangler Add-On', 'sku' => 'WR-PRIV', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'WR-SUP', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(307) 555-3401', 'company' => null, 'city' => 'Cody', 'state' => 'WY', 'zip' => '82414', 'address' => '1230 Sheridan Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@corralclub.example', 'phone' => '(307) 555-3410', 'company' => 'Corral Club Guests', 'city' => 'Powell', 'state' => 'WY', 'zip' => '82435', 'address' => '50 N Absaroka St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@yellowstoneserve.example', 'phone' => '(307) 555-3499', 'company' => 'Yellowstone Serve Collective', 'city' => 'Cody', 'state' => 'WY', 'zip' => '82414', 'address' => '100 Stampede Ave'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(307) 555-3188', 'company' => null, 'city' => 'Billings', 'state' => 'MT', 'zip' => '59101', 'address' => '222 N 29th St'],
            ['name' => 'Avery Ng', 'email' => 'avery@windrailnet.example', 'phone' => '(307) 555-3177', 'company' => 'Windrail Network', 'city' => 'Cody', 'state' => 'WY', 'zip' => '82414', 'address' => '1701 Beck Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 240],
            ['customer' => 1, 'title' => 'Cabin - Corral Club', 'service_type' => 'cabin', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Pasture - Yellowstone Serve', 'service_type' => 'pasture', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 195],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 70, 'final_amount' => 70],
            ['customer' => 4, 'title' => 'Meal - Windrail Net', 'service_type' => 'meal', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 155, 'final_amount' => 155],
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
                    'notes' => 'Seeded demo job for Windrail ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.00/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cabin - Corral Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'cabin',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Ranch Briefs Need Cabin Windows on Day One',
                'excerpt' => 'A vague cabin list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1454497403536-31047c4ead11?auto=format&fit=crop&w=1200&q=80',
                'body' => "Windrail keeps pasture holds and kit counts on one Cody board.",
            ],
            [
                'title' => 'Pasture Stacks Fail Without Backup Corrals',
                'excerpt' => 'A trail name alone is not a stay plan.',
                'cover' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pasture jobs attach trail notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose boot sizes.',
                'cover' => 'https://images.unsplash.com/photo-1592919505780-303950717480?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Cabin cancelled after meals locked', 'body' => "Open the cabin desk, hold meals, then update the stay with alternate cabins."],
            ['category' => 'issues', 'title' => 'Gear kit short mid-stay', 'body' => "Pull the kit board, reissue kit notes, then confirm with the ranch desk."],
            ['category' => 'guides', 'title' => 'First ranch stay brief checklist', 'body' => "1. List dates and guest count.
2. Note cabin preferences.
3. Share pasture windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last corral morning', 'body' => "Brief.
Cabin match.
Pasture stack.
Kit routing.
Meal logistics.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create ranch stays.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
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
