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
                'phone' => '(615) 555-0263',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@batchlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0263',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@batchlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0263',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Batchlane Meals',
            'company_phone' => '(615) 555-0263',
            'company_email' => 'hello@batchlane.example',
            'whatsapp' => '16155550263',
            'service_area' => 'Nashville, East Nashville, Germantown, Franklin & Davidson County',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Weekly 10-Meal Box', 'sku' => 'MP-WEEK-10', 'category' => 'finished', 'unit_cost' => 42, 'unit_price' => 95, 'stock_qty' => 80],
            ['name' => 'Athlete 12-Meal Pack', 'sku' => 'MP-ATH-12', 'category' => 'finished', 'unit_cost' => 55, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'Corporate Lunch Seat (week)', 'sku' => 'MP-CORP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Family Bulk Tray', 'sku' => 'MP-FAM', 'category' => 'finished', 'unit_cost' => 28, 'unit_price' => 68, 'stock_qty' => 30],
            ['name' => 'Trial 3-Meal Box', 'sku' => 'MP-TRIAL', 'category' => 'finished', 'unit_cost' => 14, 'unit_price' => 32, 'stock_qty' => 50],
            ['name' => 'Compartment Container', 'sku' => 'PKG-CONT', 'category' => 'packaging', 'unit_cost' => 0.55, 'unit_price' => 0, 'stock_qty' => 2000],
            ['name' => 'Chicken Breast (lb)', 'sku' => 'RAW-CHK', 'category' => 'raw', 'unit_cost' => 4.2, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Custom Macro Consult', 'sku' => 'SVC-MACRO', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@example.com', 'phone' => '(615) 555-3301', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1100 Broadway'],
            ['name' => 'Aisha Rahman', 'email' => 'ops@germantownfit.example', 'phone' => '(615) 555-3310', 'company' => 'Germantown Fit', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37208', 'address' => '1400 4th Ave N'],
            ['name' => 'Chris Ortega', 'email' => 'chris@eastnashco.example', 'phone' => '(615) 555-3399', 'company' => 'East Nash Co-working', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37206', 'address' => '700 Woodland St'],
            ['name' => 'Emily Cho', 'email' => 'emily@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '200 Main St'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@musicrowhq.example', 'phone' => '(615) 555-3177', 'company' => 'Music Row HQ', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1600 Division St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Weekly plan — Hale', 'service_type' => 'weekly', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 95],
            ['customer' => 1, 'title' => 'Athlete pack — Germantown Fit', 'service_type' => 'athlete', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 2400],
            ['customer' => 2, 'title' => 'Corporate lunch — Music Row', 'service_type' => 'corporate', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'Family tray — Cho', 'service_type' => 'family', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 136, 'final_amount' => 130],
            ['customer' => 4, 'title' => 'Trial box — East Nash', 'service_type' => 'trial', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 32, 'final_amount' => 32],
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
                    'notes' => 'Seeded demo job for Batchlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Delivery — Hale weekly'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(1)->setTime(17, 0),
                'ends_at' => now()->addDays(1)->setTime(18, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Macro consult — Germantown Fit'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Lock Cook Day Before Delivery Day',
                'excerpt' => 'Menus beat last-minute swaps.',
                'cover' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Batchlane freezes the weekly menu so protein buys and routes stay honest.",
            ],
            [
                'title' => 'Reading a Batchlane Macro Label',
                'excerpt' => 'Protein and allergens on every lid.',
                'cover' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Containers list macros and allergens so desks and gyms can grab without guessing.",
            ],
            [
                'title' => 'Corporate Lunches Without Fridge Chaos',
                'excerpt' => 'Headcount and dietary flags on one order.',
                'cover' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book cooler capacity against seats — not a guess from last month.",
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
            ['category' => 'issues', 'title' => 'Delivery missed the window', 'body' => "1. Check route notes and door codes.
2. Rebook a same-day slot if cold chain allows.
3. Credit or remake per SOP.
4. Log CAPA."],
            ['category' => 'issues', 'title' => 'Macro label mismatch on box', 'body' => "Quarantine the box, remake from recipe card, notify the member, and log the error."],
            ['category' => 'guides', 'title' => 'Prep checklist before cook day', 'body' => "1. Confirm protein stock.
2. Print macro labels.
3. Sanitize line.
4. Lock delivery routes."],
            ['category' => 'guides', 'title' => 'From trial box to weekly plan', 'body' => "Trial.
Macro consult.
Subscribe.
Cook.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add members.
2. Create a meal order.
3. Schedule deliveries.
4. Track protein and containers.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: kitchen notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Container inventory low mid-week', 'body' => "Check open corporate holds. Return unused trays. Reorder if under threshold."],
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
