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
                'phone' => '(614) 555-0815',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@laurelcrownawards.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0815',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@laurelcrownawards.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0815',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Laurelcrown Awards',
            'company_phone' => '(614) 555-0815',
            'company_email' => 'hello@laurelcrownawards.example',
            'whatsapp' => '16145550815',
            'service_area' => 'Columbus, Dublin, Westerville, Grove City & Central Ohio',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Custom Trophy Assembly', 'sku' => 'TA-TRO', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Plaque Award 8x10', 'sku' => 'TA-PLQ', 'category' => 'product', 'unit_cost' => 22, 'unit_price' => 65, 'stock_qty' => 60],
            ['name' => 'Medal Set of 10', 'sku' => 'TA-MED', 'category' => 'product', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 40],
            ['name' => 'Acrylic Award Etch', 'sku' => 'TA-ACR', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Column Kit Stock', 'sku' => 'SUP-COL', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 150],
            ['name' => 'Engraving Plate Blank', 'sku' => 'SUP-PLT', 'category' => 'supplies', 'unit_cost' => 3.5, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Laser Slot Hour', 'sku' => 'EQ-LAS', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 70, 'stock_qty' => 4],
            ['name' => 'Banquet Kit Setup', 'sku' => 'TA-BAN', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Weiss', 'email' => 'dana@example.com', 'phone' => '(614) 555-9001', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '50 W Broad St'],
            ['name' => 'Kevin Ortiz', 'email' => 'kevin@cbusathletics.example', 'phone' => '(614) 555-9010', 'company' => 'CBUS Athletics', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43201', 'address' => '2000 N High St'],
            ['name' => 'Amelia Fox', 'email' => 'ops@dublinschools.org', 'phone' => '(614) 555-9099', 'company' => 'Dublin Schools PTA', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5800 Shier Rings'],
            ['name' => 'Paul Nguyen', 'email' => 'paul.nguyen@example.com', 'phone' => '(614) 555-9088', 'company' => null, 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '21 S State St'],
            ['name' => 'Rita Alvarez', 'email' => 'rita@grovecityclub.example', 'phone' => '(614) 555-9077', 'company' => 'Grove City Club', 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '4035 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Trophies — Weiss banquet', 'service_type' => 'trophy', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 1152],
            ['customer' => 1, 'title' => 'Plaques — CBUS Athletics', 'service_type' => 'plaque', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 1170],
            ['customer' => 2, 'title' => 'Banquet kit — Dublin Schools', 'service_type' => 'banquet', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 3, 'title' => 'Medals — Nguyen meet', 'service_type' => 'medal', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 380, 'final_amount' => 380],
            ['customer' => 4, 'title' => 'Acrylic awards — Grove City Club', 'service_type' => 'acrylic', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 1020, 'final_amount' => 1020],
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
                    'notes' => 'Seeded demo job for Laurelcrown ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Name-list review — Dana Weiss'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Engraving proof — CBUS Athletics'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Engraving Proofs Prevent Banquet Panic',
                'excerpt' => 'Spellings matter on stage.',
                'cover' => 'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=1200&q=80',
                'body' => "Laurelcrown closes name-list proofs before the laser runs.",
            ],
            [
                'title' => 'Column Kits Are Inventory',
                'excerpt' => 'Missing lids stall assemblies.',
                'cover' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track columns, figures, and lids before ceremony week.",
            ],
            [
                'title' => 'Banquet Kits Need Ceremony Dates',
                'excerpt' => 'Ship windows fail without dates.',
                'cover' => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Banquet kits batch SKUs with ERP-tracked event days.",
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
            ['category' => 'issues', 'title' => 'Misspelled name on engraved plate', 'body' => "1. Hold shipping.
2. Recheck proof PDF.
3. Re-engrave plate.
4. Update the order log."],
            ['category' => 'issues', 'title' => 'Wrong trophy figure pulled', 'body' => "Quarantine kit, match ticket SKU, and reassemble before engraving."],
            ['category' => 'guides', 'title' => 'Prep a name list for awards', 'body' => "1. Share spreadsheet.
2. Confirm spellings.
3. Pick award type.
4. Note ceremony date."],
            ['category' => 'guides', 'title' => 'From proof to banquet delivery', 'body' => "Proof.
Kit.
Engrave.
Assemble.
Pack.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create award orders.
3. Schedule engraving slots.
4. Track kits and plates.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: engraving updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Column kits show zero mid-order', 'body' => "Check open jobs holding kits. Release unused stock. Reorder under min."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
