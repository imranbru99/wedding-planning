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
                'phone' => '(512) 555-0715',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vowspanplanning.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0715',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@vowspanplanning.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0715',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vowspan Planning',
            'company_phone' => '(512) 555-0715',
            'company_email' => 'hello@vowspanplanning.example',
            'whatsapp' => '15125550715',
            'service_area' => 'Austin, Round Rock, Dripping Springs, Lakeway & Central Texas venues',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full-Service Planning Package', 'sku' => 'WP-FULL', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 6500, 'stock_qty' => 999],
            ['name' => 'Month-Of Coordination', 'sku' => 'WP-MOC', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Day-Of Management', 'sku' => 'WP-DAY', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Elopement Planning', 'sku' => 'WP-ELO', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1100, 'stock_qty' => 999],
            ['name' => 'Vendor Sourcing Block', 'sku' => 'WP-VEN', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Design + Styling Package', 'sku' => 'WP-DES', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Signage Prop Kit Rental', 'sku' => 'PROP-SGN', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 12],
            ['name' => 'Emergency Kit Credit', 'sku' => 'SUP-EMR', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Avery Collins', 'email' => 'avery.collins@example.com', 'phone' => '(512) 555-8501', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 Congress Ave'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@leeweddings.example', 'phone' => '(512) 555-8510', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Samira Patel', 'email' => 'samira.patel@example.com', 'phone' => '(512) 555-8599', 'company' => null, 'city' => 'Dripping Springs', 'state' => 'TX', 'zip' => '78620', 'address' => '500 Mercer St'],
            ['name' => 'Chris Morgan', 'email' => 'chris@morganand.co.example', 'phone' => '(512) 555-8588', 'company' => 'Morgan & Co', 'city' => 'Lakeway', 'state' => 'TX', 'zip' => '78734', 'address' => '900 Ranch Road 620'],
            ['name' => 'Taylor Brooks', 'email' => 'taylor.brooks@example.com', 'phone' => '(512) 555-8577', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Lamar Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full-service wedding — Collins', 'service_type' => 'full', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 6500],
            ['customer' => 1, 'title' => 'Month-of — Lee', 'service_type' => 'monthof', 'status' => 'in_progress', 'sq_ft' => 90, 'quoted_amount' => 2400],
            ['customer' => 2, 'title' => 'Elopement — Patel', 'service_type' => 'elopement', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 1100],
            ['customer' => 3, 'title' => 'Day-of — Morgan & Co client', 'service_type' => 'dayof', 'status' => 'completed', 'sq_ft' => 150, 'quoted_amount' => 1400, 'final_amount' => 1400],
            ['customer' => 4, 'title' => 'Design styling — Brooks', 'service_type' => 'design', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 1800, 'final_amount' => 1800],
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
                    'notes' => 'Seeded demo job for Vowspan ERP.',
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
            ['title' => 'Planning consult — Avery Collins'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Venue walkthrough — Jordan Lee'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Day-Of Timelines Need Named Owners',
                'excerpt' => 'Cues fail without accountability.',
                'cover' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vowspan assigns every ceremony and reception cue to a person on the run sheet.",
            ],
            [
                'title' => 'Month-Of Is Not a Soft Full-Service',
                'excerpt' => 'Confirmations are the product.',
                'cover' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1200&q=80',
                'body' => "We inherit vendors, lock deposits, and pressure-test rain plans in the final weeks.",
            ],
            [
                'title' => 'Budgets Belong Beside Vendor Files',
                'excerpt' => 'Surprises live in forgotten deposits.',
                'cover' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP invoices and vendor quotes share one wedding project so couples see the real number.",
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
            ['category' => 'issues', 'title' => 'Vendor no-show risk on ceremony day', 'body' => "1. Call backup from vendor file.
2. Adjust timeline cues.
3. Notify couple calmly.
4. Log incident on the project."],
            ['category' => 'issues', 'title' => 'Budget overrun after floral upgrade', 'body' => "Update quote lines, get written approval, and reissue invoice before ordering."],
            ['category' => 'guides', 'title' => 'What to bring to a planning consult', 'body' => "1. Guest estimate.
2. Venue shortlist.
3. Budget range.
4. Must-have vendors."],
            ['category' => 'guides', 'title' => 'From consult to day-of run sheet', 'body' => "Consult.
Retainer.
Vendors.
Design.
Timeline.
Rehearsal.
Day-of.
Invoice closeout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add couples.
2. Create wedding projects.
3. Schedule consults/site visits.
4. Track prop inventory.
5. Invoice packages.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: weddings, inventory, invoices, scheduling.
Staff: timeline updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Run sheet missing rehearsal time', 'body' => "Open the wedding project, add rehearsal appointment, and sync day-of timeline."],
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
