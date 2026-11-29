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
                'phone' => '(612) 555-0252',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@crownforgelab.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0252',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cases@crownforgelab.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0252',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownforge Dental Lab',
            'company_phone' => '(612) 555-0252',
            'company_email' => 'hello@crownforgelab.example',
            'whatsapp' => '16125550252',
            'service_area' => 'Minneapolis, St. Paul, Rochester & Twin Cities practices',
            'tax_rate' => '8.03',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Zirconia Crown — Single', 'sku' => 'LAB-ZIRC', 'category' => 'service', 'unit_cost' => 42, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Bridge — Per Unit', 'sku' => 'LAB-BRG', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Custom Abutment', 'sku' => 'LAB-ABUT', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Night Guard — Hard', 'sku' => 'LAB-NG', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Diagnostic Wax-Up Arch', 'sku' => 'LAB-WAX', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Zirconia Disc 98mm', 'sku' => 'MAT-ZIRC', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Implant Analog Kit', 'sku' => 'MAT-IMP', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Rush Fee — 24hr', 'sku' => 'FEE-RUSH', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Amy Cho', 'email' => 'amy@northloopdental.example', 'phone' => '(612) 555-3301', 'company' => 'North Loop Dental', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '200 N 1st St'],
            ['name' => 'Dr. Luis Ortega', 'email' => 'luis@stpaulsmiles.example', 'phone' => '(651) 555-3310', 'company' => 'St. Paul Smiles', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '500 Grand Ave'],
            ['name' => 'Dr. Nora Singh', 'email' => 'ops@rochestersmiles.org', 'phone' => '(507) 555-3399', 'company' => 'Rochester Smiles Group', 'city' => 'Rochester', 'state' => 'MN', 'zip' => '55901', 'address' => '1200 2nd St SW'],
            ['name' => 'Dr. Ben Harper', 'email' => 'ben.harper@example.com', 'phone' => '(612) 555-3188', 'company' => 'Harper Family Dentistry', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '3900 France Ave'],
            ['name' => 'Dr. Maya Brooks', 'email' => 'maya@lakesidedds.example', 'phone' => '(612) 555-3177', 'company' => 'Lakeside DDS', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Lyndale Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Zirconia #14 — North Loop', 'service_type' => 'crown', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 145],
            ['customer' => 1, 'title' => '3-unit bridge — St. Paul Smiles', 'service_type' => 'bridge', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 495],
            ['customer' => 2, 'title' => 'Custom abutment — Rochester', 'service_type' => 'abutment', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Night guard — Harper', 'service_type' => 'guard', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 110, 'final_amount' => 110],
            ['customer' => 4, 'title' => 'Rush remake shade — Lakeside', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Crownforge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.03/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2) : 0,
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
            ['title' => 'Scan review — North Loop #14'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'design',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — St. Paul bridge'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Makes a Crown Case Remake-Proof',
                'excerpt' => 'Photos, contacts, and opposing notes beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1200&q=80',
                'body' => "Crownforge cases require shade tabs and occlusal photos before milling whenever chairside images exist.",
            ],
            [
                'title' => 'Implant Abutments Without Platform Guessing',
                'excerpt' => 'Scan bodies and screw channels need explicit notes.',
                'cover' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log implant system and emergence preferences so custom abutments seat predictably.",
            ],
            [
                'title' => 'Rush Cases Without Chaos',
                'excerpt' => 'Rush fees only work when the board shows capacity.',
                'cover' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP rush flags show milling load so Twin Cities offices know when 24-hour is realistic.",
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
            ['category' => 'issues', 'title' => 'Crown too high on delivery', 'body' => "1. Confirm opposing model accuracy.
2. Check design contact strength.
3. Log remake cause.
4. Adjust next design before milling."],
            ['category' => 'issues', 'title' => 'Scan incomplete at margins', 'body' => "Request a rescans or traditional impression; do not mill from ambiguous margins."],
            ['category' => 'guides', 'title' => 'How to submit a digital crown case', 'body' => "1. Export IOS scan.
2. Add shade and photos.
3. Note material preference.
4. Confirm due date.
5. Watch case status in updates."],
            ['category' => 'guides', 'title' => 'From scan to seat', 'body' => "Intake.
Design approval.
Mill/finish.
QC.
Ship or pickup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add referring practices.
2. Create case jobs.
3. Schedule design/delivery.
4. Track discs and analogs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: bench-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Zirconia disc stock shows zero', 'body' => "Check open cases still allocating discs. Adjust after physical count. Close completed mills."],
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
