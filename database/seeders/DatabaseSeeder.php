<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailSalesTrackerRecord;
use App\Models\RetailSalesTrackerParty;
use App\Models\RetailSalesTrackerCash;
use App\Models\RetailSalesTrackerCrew;
use App\Models\RetailSalesTrackerSupply;
use App\Models\RetailSalesTrackerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Copperlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000007',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-sales-tracker.test'],
            [
                'name' => 'Mateo Almeida Copperlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000000071',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-sales-tracker.test'],
            [
                'name' => 'Sofia Costa Copperlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000000072',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperlane',
            'legal_name' => 'Copperlane Retail Sales Tracker',
            'tagline' => 'Retail Sales Tracker in Toronto',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Canada',
            'city' => 'Toronto',
            'currency' => 'CAD',
            'address' => '107 Queen Street, Toronto, Canada',
            'timezone' => 'America/Toronto',
            'locale' => 'en_CA',
            'company_phone' => '+100000007',
            'company_email' => 'hello@retail-sales-tracker.test',
            'whatsapp' => '100000007',
            'service_area' => 'Toronto, Canada',
            'tax_name' => 'HST',
            'tax_rate' => '13',
            'invoice_prefix' => 'COPP-0007',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailSalesTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Sales Tracker record 1 · Mateo Almeida · Copperlane'],
            [
                'counter_name' => 'Retail Sales Tracker record 1 · Mateo Almeida · Copperlane',
                'sku_code' => 'Toronto SKU 1',
                'aisle_code' => 'Toronto Aisle 1',
                'on_hand' => 9,
                'reference_code' => 'Toronto Reference 1',
                'renewal_on' => '2026-12-08'
            ]
        );
        RetailSalesTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Sales Tracker record 2 · Sofia Costa · Copperlane'],
            [
                'counter_name' => 'Retail Sales Tracker record 2 · Sofia Costa · Copperlane',
                'sku_code' => 'Toronto SKU 2',
                'aisle_code' => 'Toronto Aisle 2',
                'on_hand' => 14,
                'reference_code' => 'Toronto Reference 2',
                'renewal_on' => '2026-12-09'
            ]
        );
        RetailSalesTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Sales Tracker record 3 · Camila Almeida · Copperlane'],
            [
                'counter_name' => 'Retail Sales Tracker record 3 · Camila Almeida · Copperlane',
                'sku_code' => 'Toronto SKU 3',
                'aisle_code' => 'Toronto Aisle 3',
                'on_hand' => 19,
                'reference_code' => 'Toronto Reference 3',
                'renewal_on' => '2026-12-10'
            ]
        );
        RetailSalesTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Sales Tracker record 4 · Andre Costa · Copperlane'],
            [
                'counter_name' => 'Retail Sales Tracker record 4 · Andre Costa · Copperlane',
                'sku_code' => 'Toronto SKU 4',
                'aisle_code' => 'Toronto Aisle 4',
                'on_hand' => 24,
                'reference_code' => 'Toronto Reference 4',
                'renewal_on' => '2026-12-11'
            ]
        );
        RetailSalesTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Sales Tracker party 1 · Lucia Almeida · Copperlane'],
            [
                'shopper_name' => 'Retail Sales Tracker party 1 · Lucia Almeida · Copperlane',
                'loyalty_code' => 'Toronto Loyalty code 1',
                'visit_count' => 9,
                'lifetime_spend' => 184.00,
                'open_balance' => 184.00,
                'window_start' => '2026-12-08 08:15:00'
            ]
        );
        RetailSalesTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Sales Tracker party 2 · Diego Costa · Copperlane'],
            [
                'shopper_name' => 'Retail Sales Tracker party 2 · Diego Costa · Copperlane',
                'loyalty_code' => 'Toronto Loyalty code 2',
                'visit_count' => 14,
                'lifetime_spend' => 208.00,
                'open_balance' => 208.00,
                'window_start' => '2026-12-09 09:15:00'
            ]
        );
        RetailSalesTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Sales Tracker party 3 · Valentina Almeida · Copperlane'],
            [
                'shopper_name' => 'Retail Sales Tracker party 3 · Valentina Almeida · Copperlane',
                'loyalty_code' => 'Toronto Loyalty code 3',
                'visit_count' => 19,
                'lifetime_spend' => 232.00,
                'open_balance' => 232.00,
                'window_start' => '2026-12-10 10:15:00'
            ]
        );
        RetailSalesTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Sales Tracker party 4 · Noah Costa · Copperlane'],
            [
                'shopper_name' => 'Retail Sales Tracker party 4 · Noah Costa · Copperlane',
                'loyalty_code' => 'Toronto Loyalty code 4',
                'visit_count' => 24,
                'lifetime_spend' => 256.00,
                'open_balance' => 256.00,
                'window_start' => '2026-12-11 11:15:00'
            ]
        );
        RetailSalesTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Sales Tracker cash 1 · Isabella Almeida · Copperlane'],
            [
                'money_title' => 'Retail Sales Tracker cash 1 · Isabella Almeida · Copperlane',
                'payer_name' => 'Isabella Almeida',
                'due_on' => '2026-12-08',
                'tax_amount' => 195.00,
                'money_state' => 'draft',
                'money_note' => 'Retail Sales Tracker cash 1 · Isabella Almeida · Copperlane is a retail row for Copperlane in Toronto, Canada. The amount on this row is 195.00 CAD. It belongs on the Money · Copperlane book and is not reused by another application.'
            ]
        );
        RetailSalesTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Sales Tracker cash 2 · Leo Costa · Copperlane'],
            [
                'money_title' => 'Retail Sales Tracker cash 2 · Leo Costa · Copperlane',
                'payer_name' => 'Leo Costa',
                'due_on' => '2026-12-09',
                'tax_amount' => 219.00,
                'money_state' => 'sent',
                'money_note' => 'Retail Sales Tracker cash 2 · Leo Costa · Copperlane is a retail row for Copperlane in Toronto, Canada. The amount on this row is 219.00 CAD. It belongs on the Money · Copperlane book and is not reused by another application.'
            ]
        );
        RetailSalesTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Sales Tracker cash 3 · Maya Almeida · Copperlane'],
            [
                'money_title' => 'Retail Sales Tracker cash 3 · Maya Almeida · Copperlane',
                'payer_name' => 'Maya Almeida',
                'due_on' => '2026-12-10',
                'tax_amount' => 243.00,
                'money_state' => 'partial',
                'money_note' => 'Retail Sales Tracker cash 3 · Maya Almeida · Copperlane is a retail row for Copperlane in Toronto, Canada. The amount on this row is 243.00 CAD. It belongs on the Money · Copperlane book and is not reused by another application.'
            ]
        );
        RetailSalesTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Sales Tracker cash 4 · Owen Costa · Copperlane'],
            [
                'money_title' => 'Retail Sales Tracker cash 4 · Owen Costa · Copperlane',
                'payer_name' => 'Owen Costa',
                'due_on' => '2026-12-11',
                'tax_amount' => 267.00,
                'money_state' => 'paid',
                'money_note' => 'Retail Sales Tracker cash 4 · Owen Costa · Copperlane is a retail row for Copperlane in Toronto, Canada. The amount on this row is 267.00 CAD. It belongs on the Money · Copperlane book and is not reused by another application.'
            ]
        );
        RetailSalesTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Sales Tracker crew 1 · Mateo Almeida Copperlane · Copperlane'],
            [
                'crew_name' => 'Retail Sales Tracker crew 1 · Mateo Almeida Copperlane · Copperlane',
                'role_title' => 'Toronto Role title 1',
                'hourly_rate' => 206.00,
                'review_on' => '2026-12-08',
                'emergency_name' => 'Mateo Almeida Copperlane',
                'language_name' => 'Mateo Almeida Copperlane'
            ]
        );
        RetailSalesTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Sales Tracker crew 2 · Sofia Costa Copperlane · Copperlane'],
            [
                'crew_name' => 'Retail Sales Tracker crew 2 · Sofia Costa Copperlane · Copperlane',
                'role_title' => 'Toronto Role title 2',
                'hourly_rate' => 230.00,
                'review_on' => '2026-12-09',
                'emergency_name' => 'Sofia Costa Copperlane',
                'language_name' => 'Sofia Costa Copperlane'
            ]
        );
        RetailSalesTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Sales Tracker crew 3 · Camila Almeida Copperlane · Copperlane'],
            [
                'crew_name' => 'Retail Sales Tracker crew 3 · Camila Almeida Copperlane · Copperlane',
                'role_title' => 'Toronto Role title 3',
                'hourly_rate' => 254.00,
                'review_on' => '2026-12-10',
                'emergency_name' => 'Camila Almeida Copperlane',
                'language_name' => 'Camila Almeida Copperlane'
            ]
        );
        RetailSalesTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Sales Tracker crew 4 · Andre Costa Copperlane · Copperlane'],
            [
                'crew_name' => 'Retail Sales Tracker crew 4 · Andre Costa Copperlane · Copperlane',
                'role_title' => 'Toronto Role title 4',
                'hourly_rate' => 278.00,
                'review_on' => '2026-12-11',
                'emergency_name' => 'Andre Costa Copperlane',
                'language_name' => 'Andre Costa Copperlane'
            ]
        );
        RetailSalesTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Sales Tracker supply 1 · Lucia Almeida Copperlane · Copperlane'],
            [
                'supplier_name' => 'Retail Sales Tracker supply 1 · Lucia Almeida Copperlane · Copperlane',
                'item_name' => 'Lucia Almeida Copperlane',
                'last_cost' => 217.00,
                'contact_name' => 'Lucia Almeida Copperlane',
                'quality_ok' => true,
                'warehouse_name' => 'Lucia Almeida Copperlane'
            ]
        );
        RetailSalesTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Sales Tracker supply 2 · Diego Costa Copperlane · Copperlane'],
            [
                'supplier_name' => 'Retail Sales Tracker supply 2 · Diego Costa Copperlane · Copperlane',
                'item_name' => 'Diego Costa Copperlane',
                'last_cost' => 241.00,
                'contact_name' => 'Diego Costa Copperlane',
                'quality_ok' => false,
                'warehouse_name' => 'Diego Costa Copperlane'
            ]
        );
        RetailSalesTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Sales Tracker supply 3 · Valentina Almeida Copperlane · Copperlane'],
            [
                'supplier_name' => 'Retail Sales Tracker supply 3 · Valentina Almeida Copperlane · Copperlane',
                'item_name' => 'Valentina Almeida Copperlane',
                'last_cost' => 265.00,
                'contact_name' => 'Valentina Almeida Copperlane',
                'quality_ok' => true,
                'warehouse_name' => 'Valentina Almeida Copperlane'
            ]
        );
        RetailSalesTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Sales Tracker supply 4 · Noah Costa Copperlane · Copperlane'],
            [
                'supplier_name' => 'Retail Sales Tracker supply 4 · Noah Costa Copperlane · Copperlane',
                'item_name' => 'Noah Costa Copperlane',
                'last_cost' => 289.00,
                'contact_name' => 'Noah Costa Copperlane',
                'quality_ok' => false,
                'warehouse_name' => 'Noah Costa Copperlane'
            ]
        );
        RetailSalesTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Sales Tracker diary 1 · Isabella Almeida Copperlane · Copperlane'],
            [
                'entry_title' => 'Retail Sales Tracker diary 1 · Isabella Almeida Copperlane · Copperlane',
                'happened_on' => '2026-12-08',
                'follow_up_on' => '2026-12-08',
                'witness_name' => 'Isabella Almeida Copperlane',
                'attachment_ref' => 'Toronto File reference 1',
                'cost_impact' => 228.00
            ]
        );
        RetailSalesTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Sales Tracker diary 2 · Leo Costa Copperlane · Copperlane'],
            [
                'entry_title' => 'Retail Sales Tracker diary 2 · Leo Costa Copperlane · Copperlane',
                'happened_on' => '2026-12-09',
                'follow_up_on' => '2026-12-09',
                'witness_name' => 'Leo Costa Copperlane',
                'attachment_ref' => 'Toronto File reference 2',
                'cost_impact' => 252.00
            ]
        );
        RetailSalesTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Sales Tracker diary 3 · Maya Almeida Copperlane · Copperlane'],
            [
                'entry_title' => 'Retail Sales Tracker diary 3 · Maya Almeida Copperlane · Copperlane',
                'happened_on' => '2026-12-10',
                'follow_up_on' => '2026-12-10',
                'witness_name' => 'Maya Almeida Copperlane',
                'attachment_ref' => 'Toronto File reference 3',
                'cost_impact' => 276.00
            ]
        );
        RetailSalesTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Sales Tracker diary 4 · Owen Costa Copperlane · Copperlane'],
            [
                'entry_title' => 'Retail Sales Tracker diary 4 · Owen Costa Copperlane · Copperlane',
                'happened_on' => '2026-12-11',
                'follow_up_on' => '2026-12-11',
                'witness_name' => 'Owen Costa Copperlane',
                'attachment_ref' => 'Toronto File reference 4',
                'cost_impact' => 300.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-sales-tracker-open'],
            [
                'title' => 'How Copperlane opens Retail Sales Tracker',
                'excerpt' => 'Copperlane\'s Retail Sales Tracker is the retail record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Copperlane in Toronto runs Retail Sales Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-sales-tracker-monday'],
            [
                'title' => 'Retail Sales Tracker Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Sales Tracker, then Money · Copperlane, then Diary · Copperlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
