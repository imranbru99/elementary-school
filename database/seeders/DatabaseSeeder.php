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
                'phone' => '(614) 555-4102',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@maplewickelementary.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-4102',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'office@maplewickelementary.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-4102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Maplewick Elementary',
            'company_phone' => '(614) 555-4102',
            'company_email' => 'hello@maplewickelementary.example',
            'whatsapp' => '16145554102',
            'service_area' => 'Columbus, Dublin, Westerville, Grove City & Franklin County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'K-5 Annual Enrollment', 'sku' => 'MWE-ENR', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 7600, 'stock_qty' => 999],
            ['name' => 'STEM Lab Rotation (term)', 'sku' => 'MWE-STEM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'IEP Coordination Session', 'sku' => 'MWE-IEP', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Field Trip Package', 'sku' => 'MWE-TRIP', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Extracurricular Club (term)', 'sku' => 'MWE-CLUB', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Family Resource Night', 'sku' => 'MWE-FRN', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'STEM Kit Refill', 'sku' => 'MWE-KIT', 'category' => 'supplies', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Student Planner Pack', 'sku' => 'MWE-PLN', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Robert Gaines', 'email' => 'robert.gaines@example.com', 'phone' => '(614) 555-9201', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '800 Neil Ave'],
            ['name' => 'Dublin PTO Council', 'email' => 'pto@dublinpto.example', 'phone' => '(614) 555-9210', 'company' => 'Dublin PTO Council', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5200 Post Rd'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha.r@example.com', 'phone' => '(614) 555-9299', 'company' => null, 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '300 County Line Rd'],
            ['name' => 'Evan Morris', 'email' => 'evan.morris@example.com', 'phone' => '(614) 555-9188', 'company' => null, 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '2100 Broadway'],
            ['name' => 'Franklin Family Network', 'email' => 'network@franklinfn.example', 'phone' => '(614) 555-9177', 'company' => 'Franklin Family Network', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43201', 'address' => '1200 Olentangy River Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'K-2 enrollment — Gaines', 'service_type' => 'enrollment', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 7600],
            ['customer' => 1, 'title' => 'STEM term — Dublin PTO', 'service_type' => 'stem', 'status' => 'in_progress', 'sq_ft' => 32, 'quoted_amount' => 3840],
            ['customer' => 2, 'title' => 'IEP cycle — Rahman', 'service_type' => 'iep', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Field trip — Morris grade 4', 'service_type' => 'fieldtrip', 'status' => 'completed', 'sq_ft' => 28, 'quoted_amount' => 1260, 'final_amount' => 1260],
            ['customer' => 4, 'title' => 'Club roster — Family Network', 'service_type' => 'club', 'status' => 'invoiced', 'sq_ft' => 15, 'quoted_amount' => 1425, 'final_amount' => 1425],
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
                    'notes' => 'Seeded demo job for Maplewick ERP.',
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
            ['title' => 'Intake visit — Robert Gaines'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'IEP meeting — Aisha Rahman'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'iep',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'STEM Labs Need Inventory, Not Improvisation',
                'excerpt' => 'Missing beakers stop entire grade blocks.',
                'cover' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Maplewick tracks lab kits in ERP so rotations start on time across Columbus homerooms.",
            ],
            [
                'title' => 'IEP Meetings Deserve a Single Source of Truth',
                'excerpt' => 'Accommodation drift frustrates teachers and parents.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Specialist notes sit beside homeroom data so everyone sees the same plan.",
            ],
            [
                'title' => 'Field Trip Fees Without Permission Slip Pileups',
                'excerpt' => 'Digital forms and fees on one record speed approvals.',
                'cover' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Parents sign and pay through the portal; buses leave with a complete roster.",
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
            ['category' => 'issues', 'title' => 'Club roster over cap', 'body' => "1. Close registration in ERP.
2. Notify waitlist families.
3. Offer alternate club slot.
4. Log decision on enrollment."],
            ['category' => 'issues', 'title' => 'STEM kit shortage before lab day', 'body' => "Pull reserve stock; mark kit maintenance ticket; notify STEM coach with substitute activity."],
            ['category' => 'guides', 'title' => 'New family first six weeks', 'body' => "1. Complete enrollment checklist.
2. Meet homeroom teacher.
3. Review pathway electives.
4. Set portal notifications."],
            ['category' => 'guides', 'title' => 'From intake to first STEM rotation', 'body' => "Intake.
Placement.
Orientation.
Kit assignment.
First lab.
Parent summary."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add pupils and guardians.
2. Manage class rosters.
3. Schedule IEP and intake visits.
4. Track STEM inventory.
5. Invoice fees and tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rosters, inventory, invoices, events.
Staff: classroom and meeting updates."],
            ['category' => 'troubleshoot', 'title' => 'Planner pack stock mismatch', 'body' => "Recount packs. Check unfulfilled enrollment lines. Adjust stock counts."],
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
    }
}
