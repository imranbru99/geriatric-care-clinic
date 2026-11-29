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
                'phone' => '(480) 555-0913',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oakspancare.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0913',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@oakspancare.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0913',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakspan Geriatric Care',
            'company_phone' => '(480) 555-0913',
            'company_email' => 'hello@oakspancare.example',
            'whatsapp' => '14805550913',
            'service_area' => 'Scottsdale, Phoenix, Mesa & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Comprehensive Geriatric Assessment', 'sku' => 'OS-CGA', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Medication Reconciliation Visit', 'sku' => 'OS-MED', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Cognitive Screening', 'sku' => 'OS-COG', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Fall-Risk Program', 'sku' => 'OS-FALL', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Chronic Care Management Month', 'sku' => 'OS-CCM', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Caregiver Coaching Visit', 'sku' => 'OS-CGV', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Home Safety Kit', 'sku' => 'OS-SAFE', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Med Organizer Pack', 'sku' => 'OS-ORG', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(480) 555-7401', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85250', 'address' => '7800 E Camelback Rd'],
            ['name' => 'Robert Kim', 'email' => 'robert@eastvalleycare.example', 'phone' => '(480) 555-7410', 'company' => 'East Valley Care Network', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '1200 S Country Club Dr'],
            ['name' => 'Anita Desai', 'email' => 'ops@phoenixseniors.org', 'phone' => '(602) 555-7499', 'company' => 'Phoenix Seniors Alliance', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4545 N 36th St'],
            ['name' => 'Frank Morales', 'email' => 'frank.morales@example.com', 'phone' => '(480) 555-4188', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 W University Dr'],
            ['name' => 'Grace Okonkwo', 'email' => 'grace@desertwillow.example', 'phone' => '(480) 555-4177', 'company' => 'Desert Willow Assisted', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85260', 'address' => '15000 N 78th Way'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'CGA — Vargas', 'service_type' => 'cga', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 520],
            ['customer' => 1, 'title' => 'Meds + CCM — East Valley Care', 'service_type' => 'meds', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 410],
            ['customer' => 2, 'title' => 'Fall-risk — Phoenix Seniors', 'service_type' => 'falls', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 340],
            ['customer' => 3, 'title' => 'Cognitive screen — Morales', 'service_type' => 'cognitive', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 280, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'Caregiver coaching — Desert Willow', 'service_type' => 'caregiver', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Oakspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'CGA intake — Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Med recon — East Valley Care'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'followup',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Medication Lists Belong on One Board',
                'excerpt' => 'Bottle photos beat memory.',
                'cover' => 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Oakspan keeps reconciliations on the care-plan job before the next visit.",
            ],
            [
                'title' => 'Fall-Risk Plans Families Can Follow',
                'excerpt' => 'Rugs and night lights matter.',
                'cover' => 'https://images.unsplash.com/photo-1526256262350-7b537303c061?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track hazards and PT referrals beside the invoice file.",
            ],
            [
                'title' => 'Caregiver Clinics Without Mystery Agendas',
                'excerpt' => 'Education needs a schedule.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tuesday/Thursday clinics publish topics early.",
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
            ['category' => 'issues', 'title' => 'Caregiver missed med recon visit', 'body' => "1. Pause plan update.
2. WhatsApp reschedule.
3. Keep bottle photos on file.
4. Note on care job."],
            ['category' => 'issues', 'title' => 'Fall after home visit', 'body' => "Confirm fall-risk board, escalate PT, schedule urgent clinic slot."],
            ['category' => 'guides', 'title' => 'First geriatric visit checklist', 'body' => "1. All medication bottles.
2. Caregiver present if possible.
3. Prior records.
4. Arrive 20 minutes early."],
            ['category' => 'guides', 'title' => 'From assessment to CCM', 'body' => "Assessment.
Goals.
Med recon.
Fall plan.
CCM enrollment.
Caregiver clinic.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/caregivers.
2. Create care-plan jobs.
3. Schedule visits.
4. Track safety kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Home safety kit stock shows zero', 'body' => "Check open plans still holding kits. Return on completed plans. Adjust after count."],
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
