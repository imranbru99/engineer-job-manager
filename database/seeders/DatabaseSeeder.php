<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EngineerJobManagerRecord;
use App\Models\EngineerJobManagerParty;
use App\Models\EngineerJobManagerCash;
use App\Models\EngineerJobManagerCrew;
use App\Models\EngineerJobManagerSupply;
use App\Models\EngineerJobManagerDiary;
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
                'name' => 'Vividgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000648',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@engineer-job-manager.test'],
            [
                'name' => 'Amina Ahmed Vividgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000006481',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@engineer-job-manager.test'],
            [
                'name' => 'Yusuf Chowdhury Vividgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000006482',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividgate',
            'legal_name' => 'Vividgate Engineer Job Manager',
            'tagline' => 'Engineer Job Manager in Kathmandu',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '748 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000648',
            'company_email' => 'hello@engineer-job-manager.test',
            'whatsapp' => '97700000648',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'VIVI-0648',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EngineerJobManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Engineer Job Manager record 1 · Amina Ahmed Vividgate · Vividgate'],
            [
                'matter_code' => 'Engineer Job Manager record 1 · Amina Ahmed Vividgate · Vividgate',
                'opened_on' => '2026-12-01',
                'hours_logged' => 2752.00,
                'due_on' => '2026-12-01',
                'tax_amount' => 2752.00,
                'approved_flag' => true
            ]
        );
        EngineerJobManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Engineer Job Manager record 2 · Yusuf Chowdhury Vividgate · Vividgate'],
            [
                'matter_code' => 'Engineer Job Manager record 2 · Yusuf Chowdhury Vividgate · Vividgate',
                'opened_on' => '2026-12-02',
                'hours_logged' => 2776.00,
                'due_on' => '2026-12-02',
                'tax_amount' => 2776.00,
                'approved_flag' => false
            ]
        );
        EngineerJobManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Engineer Job Manager record 3 · Noor Ahmed Vividgate · Vividgate'],
            [
                'matter_code' => 'Engineer Job Manager record 3 · Noor Ahmed Vividgate · Vividgate',
                'opened_on' => '2026-12-03',
                'hours_logged' => 2800.00,
                'due_on' => '2026-12-03',
                'tax_amount' => 2800.00,
                'approved_flag' => true
            ]
        );
        EngineerJobManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Engineer Job Manager record 4 · Farid Chowdhury Vividgate · Vividgate'],
            [
                'matter_code' => 'Engineer Job Manager record 4 · Farid Chowdhury Vividgate · Vividgate',
                'opened_on' => '2026-12-04',
                'hours_logged' => 2824.00,
                'due_on' => '2026-12-04',
                'tax_amount' => 2824.00,
                'approved_flag' => false
            ]
        );
        EngineerJobManagerParty::query()->updateOrCreate(
            ['account_name' => 'Engineer Job Manager party 1 · Hana Ahmed Vividgate · Vividgate'],
            [
                'account_name' => 'Engineer Job Manager party 1 · Hana Ahmed Vividgate · Vividgate',
                'contact_name' => 'Hana Ahmed Vividgate',
                'owner_name' => 'Hana Ahmed Vividgate',
                'opened_on' => '2026-12-01',
                'location_name' => 'Hana Ahmed Vividgate',
                'source_name' => 'Hana Ahmed Vividgate'
            ]
        );
        EngineerJobManagerParty::query()->updateOrCreate(
            ['account_name' => 'Engineer Job Manager party 2 · Imran Chowdhury Vividgate · Vividgate'],
            [
                'account_name' => 'Engineer Job Manager party 2 · Imran Chowdhury Vividgate · Vividgate',
                'contact_name' => 'Imran Chowdhury Vividgate',
                'owner_name' => 'Imran Chowdhury Vividgate',
                'opened_on' => '2026-12-02',
                'location_name' => 'Imran Chowdhury Vividgate',
                'source_name' => 'Imran Chowdhury Vividgate'
            ]
        );
        EngineerJobManagerParty::query()->updateOrCreate(
            ['account_name' => 'Engineer Job Manager party 3 · Sadia Ahmed Vividgate · Vividgate'],
            [
                'account_name' => 'Engineer Job Manager party 3 · Sadia Ahmed Vividgate · Vividgate',
                'contact_name' => 'Sadia Ahmed Vividgate',
                'owner_name' => 'Sadia Ahmed Vividgate',
                'opened_on' => '2026-12-03',
                'location_name' => 'Sadia Ahmed Vividgate',
                'source_name' => 'Sadia Ahmed Vividgate'
            ]
        );
        EngineerJobManagerParty::query()->updateOrCreate(
            ['account_name' => 'Engineer Job Manager party 4 · Rahim Chowdhury Vividgate · Vividgate'],
            [
                'account_name' => 'Engineer Job Manager party 4 · Rahim Chowdhury Vividgate · Vividgate',
                'contact_name' => 'Rahim Chowdhury Vividgate',
                'owner_name' => 'Rahim Chowdhury Vividgate',
                'opened_on' => '2026-12-04',
                'location_name' => 'Rahim Chowdhury Vividgate',
                'source_name' => 'Rahim Chowdhury Vividgate'
            ]
        );
        EngineerJobManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Engineer Job Manager cash 1 · Lamia Ahmed Vividgate · Vividgate'],
            [
                'payer_name' => 'Engineer Job Manager cash 1 · Lamia Ahmed Vividgate · Vividgate',
                'issued_on' => '2026-12-01',
                'net_amount' => 2774.00,
                'tax_amount' => 2774.00,
                'chase_on' => '2026-12-01',
                'receipt_sent' => true
            ]
        );
        EngineerJobManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Engineer Job Manager cash 2 · Kabir Chowdhury Vividgate · Vividgate'],
            [
                'payer_name' => 'Engineer Job Manager cash 2 · Kabir Chowdhury Vividgate · Vividgate',
                'issued_on' => '2026-12-02',
                'net_amount' => 2798.00,
                'tax_amount' => 2798.00,
                'chase_on' => '2026-12-02',
                'receipt_sent' => false
            ]
        );
        EngineerJobManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Engineer Job Manager cash 3 · Nusrat Ahmed Vividgate · Vividgate'],
            [
                'payer_name' => 'Engineer Job Manager cash 3 · Nusrat Ahmed Vividgate · Vividgate',
                'issued_on' => '2026-12-03',
                'net_amount' => 2822.00,
                'tax_amount' => 2822.00,
                'chase_on' => '2026-12-03',
                'receipt_sent' => true
            ]
        );
        EngineerJobManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Engineer Job Manager cash 4 · Tariq Chowdhury Vividgate · Vividgate'],
            [
                'payer_name' => 'Engineer Job Manager cash 4 · Tariq Chowdhury Vividgate · Vividgate',
                'issued_on' => '2026-12-04',
                'net_amount' => 2846.00,
                'tax_amount' => 2846.00,
                'chase_on' => '2026-12-04',
                'receipt_sent' => false
            ]
        );
        EngineerJobManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Engineer Job Manager crew 1 · Amina Ahmed Vividgate · Vividgate'],
            [
                'role_title' => 'Engineer Job Manager crew 1 · Amina Ahmed Vividgate · Vividgate',
                'shift_name' => 'open',
                'phone_no' => 'Kathmandu Phone 1',
                'badge_code' => 'Kathmandu Badge 1',
                'crew_note' => 'Engineer Job Manager crew 1 · Amina Ahmed Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2785.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Amina Ahmed Vividgate'
            ]
        );
        EngineerJobManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Engineer Job Manager crew 2 · Yusuf Chowdhury Vividgate · Vividgate'],
            [
                'role_title' => 'Engineer Job Manager crew 2 · Yusuf Chowdhury Vividgate · Vividgate',
                'shift_name' => 'mid',
                'phone_no' => 'Kathmandu Phone 2',
                'badge_code' => 'Kathmandu Badge 2',
                'crew_note' => 'Engineer Job Manager crew 2 · Yusuf Chowdhury Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2809.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Yusuf Chowdhury Vividgate'
            ]
        );
        EngineerJobManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Engineer Job Manager crew 3 · Noor Ahmed Vividgate · Vividgate'],
            [
                'role_title' => 'Engineer Job Manager crew 3 · Noor Ahmed Vividgate · Vividgate',
                'shift_name' => 'close',
                'phone_no' => 'Kathmandu Phone 3',
                'badge_code' => 'Kathmandu Badge 3',
                'crew_note' => 'Engineer Job Manager crew 3 · Noor Ahmed Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2833.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Noor Ahmed Vividgate'
            ]
        );
        EngineerJobManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Engineer Job Manager crew 4 · Farid Chowdhury Vividgate · Vividgate'],
            [
                'role_title' => 'Engineer Job Manager crew 4 · Farid Chowdhury Vividgate · Vividgate',
                'shift_name' => 'night',
                'phone_no' => 'Kathmandu Phone 4',
                'badge_code' => 'Kathmandu Badge 4',
                'crew_note' => 'Engineer Job Manager crew 4 · Farid Chowdhury Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2857.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Farid Chowdhury Vividgate'
            ]
        );
        EngineerJobManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Engineer Job Manager supply 1 · Hana Ahmed Vividgate · Vividgate'],
            [
                'item_name' => 'Engineer Job Manager supply 1 · Hana Ahmed Vividgate · Vividgate',
                'sku_code' => 'Kathmandu Supplier SKU 1',
                'next_delivery' => '2026-12-01',
                'preferred' => true,
                'min_order' => 20,
                'contract_until' => '2026-12-01'
            ]
        );
        EngineerJobManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Engineer Job Manager supply 2 · Imran Chowdhury Vividgate · Vividgate'],
            [
                'item_name' => 'Engineer Job Manager supply 2 · Imran Chowdhury Vividgate · Vividgate',
                'sku_code' => 'Kathmandu Supplier SKU 2',
                'next_delivery' => '2026-12-02',
                'preferred' => false,
                'min_order' => 25,
                'contract_until' => '2026-12-02'
            ]
        );
        EngineerJobManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Engineer Job Manager supply 3 · Sadia Ahmed Vividgate · Vividgate'],
            [
                'item_name' => 'Engineer Job Manager supply 3 · Sadia Ahmed Vividgate · Vividgate',
                'sku_code' => 'Kathmandu Supplier SKU 3',
                'next_delivery' => '2026-12-03',
                'preferred' => true,
                'min_order' => 30,
                'contract_until' => '2026-12-03'
            ]
        );
        EngineerJobManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Engineer Job Manager supply 4 · Rahim Chowdhury Vividgate · Vividgate'],
            [
                'item_name' => 'Engineer Job Manager supply 4 · Rahim Chowdhury Vividgate · Vividgate',
                'sku_code' => 'Kathmandu Supplier SKU 4',
                'next_delivery' => '2026-12-04',
                'preferred' => false,
                'min_order' => 35,
                'contract_until' => '2026-12-04'
            ]
        );
        EngineerJobManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Engineer Job Manager diary 1 · Lamia Ahmed Vividgate · Vividgate'],
            [
                'next_step' => 'Engineer Job Manager diary 1 · Lamia Ahmed Vividgate · Vividgate',
                'diary_note' => 'Engineer Job Manager diary 1 · Lamia Ahmed Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2807.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'happened_on' => '2026-12-01',
                'happened_at' => '2026-12-01 08:15:00',
                'entry_body' => 'Engineer Job Manager diary 1 · Lamia Ahmed Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2807.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'cost_impact' => 2807.00
            ]
        );
        EngineerJobManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Engineer Job Manager diary 2 · Kabir Chowdhury Vividgate · Vividgate'],
            [
                'next_step' => 'Engineer Job Manager diary 2 · Kabir Chowdhury Vividgate · Vividgate',
                'diary_note' => 'Engineer Job Manager diary 2 · Kabir Chowdhury Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2831.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'happened_on' => '2026-12-02',
                'happened_at' => '2026-12-02 09:15:00',
                'entry_body' => 'Engineer Job Manager diary 2 · Kabir Chowdhury Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2831.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'cost_impact' => 2831.00
            ]
        );
        EngineerJobManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Engineer Job Manager diary 3 · Nusrat Ahmed Vividgate · Vividgate'],
            [
                'next_step' => 'Engineer Job Manager diary 3 · Nusrat Ahmed Vividgate · Vividgate',
                'diary_note' => 'Engineer Job Manager diary 3 · Nusrat Ahmed Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2855.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 10:15:00',
                'entry_body' => 'Engineer Job Manager diary 3 · Nusrat Ahmed Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2855.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'cost_impact' => 2855.00
            ]
        );
        EngineerJobManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Engineer Job Manager diary 4 · Tariq Chowdhury Vividgate · Vividgate'],
            [
                'next_step' => 'Engineer Job Manager diary 4 · Tariq Chowdhury Vividgate · Vividgate',
                'diary_note' => 'Engineer Job Manager diary 4 · Tariq Chowdhury Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2879.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 11:15:00',
                'entry_body' => 'Engineer Job Manager diary 4 · Tariq Chowdhury Vividgate · Vividgate is a professional services row for Vividgate in Kathmandu, Nepal. The amount on this row is 2879.00 NPR. It belongs on the Diary · Vividgate book and is not reused by another application.',
                'cost_impact' => 2879.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'engineer-job-manager-open'],
            [
                'title' => 'How Vividgate opens Engineer Job Manager',
                'excerpt' => 'Vividgate in Kathmandu: For professional services in Kathmandu, Vividgate uses Engineer Job Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Vividgate in Kathmandu runs Engineer Job Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'engineer-job-manager-monday'],
            [
                'title' => 'Engineer Job Manager Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Engineer Job Manager, then Money · Vividgate, then Diary · Vividgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
