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
                'phone' => '(602) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ashcroftscene.com'],
            [
                'name' => 'Maya Ortiz',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@ashcroftscene.com'],
            [
                'name' => 'Jordan Blake',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ashcroft Scene Recovery',
            'company_phone' => '(602) 555-0147',
            'company_email' => 'hello@ashcroftscene.com',
            'whatsapp' => '16025550147',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa & Valley cities',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tyvek Coverall Kit (M/L)', 'sku' => 'CSC-PPE-CVL', 'category' => 'ppe', 'unit_cost' => 18, 'unit_price' => 36, 'stock_qty' => 80],
            ['name' => 'Nitrile Glove Case (100)', 'sku' => 'CSC-PPE-NIT', 'category' => 'ppe', 'unit_cost' => 12, 'unit_price' => 24, 'stock_qty' => 120],
            ['name' => 'Hospital Disinfectant — Gallon', 'sku' => 'CSC-DIS-GAL', 'category' => 'disinfectant', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 64],
            ['name' => 'Enzymatic Odor Neutralizer', 'sku' => 'CSC-ODR-ENZ', 'category' => 'odor', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Red Biohazard Bag Bundle', 'sku' => 'CSC-BAG-RED', 'category' => 'waste', 'unit_cost' => 16, 'unit_price' => 32, 'stock_qty' => 90],
            ['name' => 'Sharps Container 5 qt', 'sku' => 'CSC-SHP-5Q', 'category' => 'waste', 'unit_cost' => 9, 'unit_price' => 22, 'stock_qty' => 55],
            ['name' => 'ATP Swab Verification Kit', 'sku' => 'CSC-ATP-10', 'category' => 'verification', 'unit_cost' => 45, 'unit_price' => 85, 'stock_qty' => 24],
            ['name' => 'Electrostatic Sprayer Cartridge', 'sku' => 'CSC-ESP-CAR', 'category' => 'equipment', 'unit_cost' => 38, 'unit_price' => 72, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'kit', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Brooks', 'email' => 'elena@example.com', 'phone' => '(602) 555-3301', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '120 N Central Ave'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@valleyapts.com', 'phone' => '(602) 555-3310', 'company' => 'Valley Apartments', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4040 E Camelback Rd'],
            ['name' => 'Priya Shah', 'email' => 'facilities@scottsdaleclinic.org', 'phone' => '(480) 555-3399', 'company' => 'Scottsdale Family Clinic', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7333 E Shea Blvd'],
            ['name' => 'Noah Reed', 'email' => 'noah.reed@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '920 S Mill Ave'],
            ['name' => 'Tina Alvarez', 'email' => 'claims@sonoranins.com', 'phone' => '(480) 555-3177', 'company' => 'Sonoran Insurance', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '55 N Macdonald'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Crime scene release — apartment 2C', 'service_type' => 'crime', 'status' => 'scheduled', 'sq_ft' => 720, 'quoted_amount' => 4250],
            ['customer' => 1, 'title' => 'Trauma hallway & stair remediation', 'service_type' => 'trauma', 'status' => 'in_progress', 'sq_ft' => 480, 'quoted_amount' => 4600],
            ['customer' => 2, 'title' => 'Blood & fluid suite recovery', 'service_type' => 'blood', 'status' => 'quoted', 'sq_ft' => 900, 'quoted_amount' => 5100],
            ['customer' => 3, 'title' => 'Vehicle crime scene interior', 'service_type' => 'vehicle', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 1650, 'final_amount' => 1720],
            ['customer' => 4, 'title' => 'Unattended death progressive clear', 'service_type' => 'unattended', 'status' => 'invoiced', 'sq_ft' => 1100, 'quoted_amount' => 8900, 'final_amount' => 9250],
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
                    'notes' => 'Seeded demo job for Ashcroft Scene Recovery ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.086, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.086, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.086, 2) : 0,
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
            ['title' => 'Crime scene assess — Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Blood remediation day 1'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(5)->setTime(6, 30),
                'ends_at' => now()->addDays(5)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Happens After Police Release a Crime Scene',
                'excerpt' => 'Containment, removal, disinfection, and documentation — without the mystery.',
                'cover' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1400&q=80',
                'body' => "Crime scene cleanup begins only after law enforcement releases the property. Ashcroft isolates the hot zone, stages PPE, removes contaminated materials, and applies EPA-registered disinfectants with proper dwell times.\n\nFamilies should never attempt DIY cleanup of blood or trauma residue. Call professionals so regulated waste is manifested and the space can be released safely.",
            ],
            [
                'title' => 'Does Homeowners Insurance Cover Crime Scene Cleanup?',
                'excerpt' => 'Often yes for sudden trauma events — documentation is everything.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1400&q=80',
                'body' => "Many homeowners and landlord policies cover trauma and crime scene remediation as a sudden covered loss. Ashcroft prepares photo logs, material inventories, and invoices insurers recognize.\n\nAlways call your adjuster early — and do not discard contaminated items before the scope is documented.",
            ],
            [
                'title' => 'Why Odor Remains After a DIY Wipe-Down',
                'excerpt' => 'Masking sprays fail when organic residue sits in porous materials.',
                'cover' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1400&q=80',
                'body' => "If odor returns after cleaning, residual organic material is usually still in carpet pad, subfloor, drywall cavities, or HVAC pathways. Ashcroft removes the source first, then uses enzymatic and oxidizing treatments.\n\nPerfume and ozone alone are not a crime scene protocol.",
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
            ['category' => 'issues', 'title' => 'Persistent odor after surface cleaning', 'body' => "1. Identify porous materials still holding organic residue.\n2. Probe carpet pad, baseboards, and HVAC returns.\n3. Remove non-restorable materials into regulated waste bags.\n4. Disinfect structural surfaces and apply enzymatic odor control."],
            ['category' => 'issues', 'title' => 'Blood staining on unfinished wood', 'body' => "Unfinished wood can wick fluids deep into grain. Sanding alone is not remediation. Ashcroft isolates, treats with appropriate chemistry, and may remove boards that fail verification."],
            ['category' => 'guides', 'title' => 'Crime scene job timeline', 'body' => "Hour 0: Dispatch intake after police release.\nHour 1: Containment and PPE staging.\nHours 2–8: Removal, disinfection, waste packaging.\nCloseout: Photos, ATP if required, invoice packet for insurer."],
            ['category' => 'guides', 'title' => 'How property managers should prepare', 'body' => "Secure the unit, keep tenants out, notify insurer if applicable, and avoid DIY cleaning. Provide access keys and emergency contacts. Ashcroft handles PPE, chemistry, and waste manifests."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with sq ft and quote.\n3. Schedule appointments for assess/remediate.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting suggestions.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over PPE kit estimate', 'body' => "Check actual room count vs quote. Confirm extra coveralls for multi-tech shifts. Log additional kits on the job notes, create a change-order invoice line, and update inventory stock quantities."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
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
