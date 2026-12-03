<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessReportingRecord;
use App\Models\BusinessReportingParty;
use App\Models\BusinessReportingCash;
use App\Models\BusinessReportingCrew;
use App\Models\BusinessReportingSupply;
use App\Models\BusinessReportingDiary;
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
                'name' => 'Elmpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000931',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-reporting.test'],
            [
                'name' => 'Mateo Silva Elmpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000009311',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-reporting.test'],
            [
                'name' => 'Sofia Pereira Elmpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000009312',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmpoint',
            'legal_name' => 'Elmpoint Business Reporting',
            'tagline' => 'Business Reporting in Buenos Aires',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '1031 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000931',
            'company_email' => 'hello@business-reporting.test',
            'whatsapp' => '5400000931',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'ELMP-0931',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessReportingRecord::query()->updateOrCreate(
            ['job_title' => 'Business Reporting record 1 · Mateo Silva Elmpoint · Elmpoint'],
            [
                'job_title' => 'Business Reporting record 1 · Mateo Silva Elmpoint · Elmpoint',
                'booked_for' => '2026-12-14 08:15:00',
                'charge_amt' => 3329.00,
                'handler_name' => 'Mateo Silva Elmpoint',
                'window_end' => '2026-12-14 08:15:00',
                'renewal_on' => '2026-12-14'
            ]
        );
        BusinessReportingRecord::query()->updateOrCreate(
            ['job_title' => 'Business Reporting record 2 · Sofia Pereira Elmpoint · Elmpoint'],
            [
                'job_title' => 'Business Reporting record 2 · Sofia Pereira Elmpoint · Elmpoint',
                'booked_for' => '2026-12-15 09:15:00',
                'charge_amt' => 3353.00,
                'handler_name' => 'Sofia Pereira Elmpoint',
                'window_end' => '2026-12-15 09:15:00',
                'renewal_on' => '2026-12-15'
            ]
        );
        BusinessReportingRecord::query()->updateOrCreate(
            ['job_title' => 'Business Reporting record 3 · Camila Silva Elmpoint · Elmpoint'],
            [
                'job_title' => 'Business Reporting record 3 · Camila Silva Elmpoint · Elmpoint',
                'booked_for' => '2026-12-16 10:15:00',
                'charge_amt' => 3377.00,
                'handler_name' => 'Camila Silva Elmpoint',
                'window_end' => '2026-12-16 10:15:00',
                'renewal_on' => '2026-12-16'
            ]
        );
        BusinessReportingRecord::query()->updateOrCreate(
            ['job_title' => 'Business Reporting record 4 · Andre Pereira Elmpoint · Elmpoint'],
            [
                'job_title' => 'Business Reporting record 4 · Andre Pereira Elmpoint · Elmpoint',
                'booked_for' => '2026-12-17 11:15:00',
                'charge_amt' => 3401.00,
                'handler_name' => 'Andre Pereira Elmpoint',
                'window_end' => '2026-12-17 11:15:00',
                'renewal_on' => '2026-12-17'
            ]
        );
        BusinessReportingParty::query()->updateOrCreate(
            ['account_name' => 'Business Reporting party 1 · Lucia Silva Elmpoint · Elmpoint'],
            [
                'account_name' => 'Business Reporting party 1 · Lucia Silva Elmpoint · Elmpoint',
                'phone_no' => 'Buenos Aires Phone 1',
                'city_name' => 'Lucia Silva Elmpoint',
                'reference_code' => 'Buenos Aires Reference 1',
                'money_amount' => 3340.00,
                'window_end' => '2026-12-14 08:15:00'
            ]
        );
        BusinessReportingParty::query()->updateOrCreate(
            ['account_name' => 'Business Reporting party 2 · Diego Pereira Elmpoint · Elmpoint'],
            [
                'account_name' => 'Business Reporting party 2 · Diego Pereira Elmpoint · Elmpoint',
                'phone_no' => 'Buenos Aires Phone 2',
                'city_name' => 'Diego Pereira Elmpoint',
                'reference_code' => 'Buenos Aires Reference 2',
                'money_amount' => 3364.00,
                'window_end' => '2026-12-15 09:15:00'
            ]
        );
        BusinessReportingParty::query()->updateOrCreate(
            ['account_name' => 'Business Reporting party 3 · Valentina Silva Elmpoint · Elmpoint'],
            [
                'account_name' => 'Business Reporting party 3 · Valentina Silva Elmpoint · Elmpoint',
                'phone_no' => 'Buenos Aires Phone 3',
                'city_name' => 'Valentina Silva Elmpoint',
                'reference_code' => 'Buenos Aires Reference 3',
                'money_amount' => 3388.00,
                'window_end' => '2026-12-16 10:15:00'
            ]
        );
        BusinessReportingParty::query()->updateOrCreate(
            ['account_name' => 'Business Reporting party 4 · Noah Pereira Elmpoint · Elmpoint'],
            [
                'account_name' => 'Business Reporting party 4 · Noah Pereira Elmpoint · Elmpoint',
                'phone_no' => 'Buenos Aires Phone 4',
                'city_name' => 'Noah Pereira Elmpoint',
                'reference_code' => 'Buenos Aires Reference 4',
                'money_amount' => 3412.00,
                'window_end' => '2026-12-17 11:15:00'
            ]
        );
        BusinessReportingCash::query()->updateOrCreate(
            ['money_title' => 'Business Reporting cash 1 · Isabella Silva Elmpoint · Elmpoint'],
            [
                'money_title' => 'Business Reporting cash 1 · Isabella Silva Elmpoint · Elmpoint',
                'payer_name' => 'Isabella Silva Elmpoint',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'receipt_sent' => true,
                'currency_code' => 'Buenos Aires Currency 1'
            ]
        );
        BusinessReportingCash::query()->updateOrCreate(
            ['money_title' => 'Business Reporting cash 2 · Leo Pereira Elmpoint · Elmpoint'],
            [
                'money_title' => 'Business Reporting cash 2 · Leo Pereira Elmpoint · Elmpoint',
                'payer_name' => 'Leo Pereira Elmpoint',
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'receipt_sent' => false,
                'currency_code' => 'Buenos Aires Currency 2'
            ]
        );
        BusinessReportingCash::query()->updateOrCreate(
            ['money_title' => 'Business Reporting cash 3 · Maya Silva Elmpoint · Elmpoint'],
            [
                'money_title' => 'Business Reporting cash 3 · Maya Silva Elmpoint · Elmpoint',
                'payer_name' => 'Maya Silva Elmpoint',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'receipt_sent' => true,
                'currency_code' => 'Buenos Aires Currency 3'
            ]
        );
        BusinessReportingCash::query()->updateOrCreate(
            ['money_title' => 'Business Reporting cash 4 · Owen Pereira Elmpoint · Elmpoint'],
            [
                'money_title' => 'Business Reporting cash 4 · Owen Pereira Elmpoint · Elmpoint',
                'payer_name' => 'Owen Pereira Elmpoint',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'receipt_sent' => false,
                'currency_code' => 'Buenos Aires Currency 4'
            ]
        );
        BusinessReportingCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Reporting crew 1 · Mateo Silva Elmpoint · Elmpoint'],
            [
                'crew_name' => 'Business Reporting crew 1 · Mateo Silva Elmpoint · Elmpoint',
                'role_title' => 'Buenos Aires Role title 1',
                'shift_name' => 'open',
                'hours_week' => 33,
                'review_on' => '2026-12-14',
                'overtime_ok' => true
            ]
        );
        BusinessReportingCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Reporting crew 2 · Sofia Pereira Elmpoint · Elmpoint'],
            [
                'crew_name' => 'Business Reporting crew 2 · Sofia Pereira Elmpoint · Elmpoint',
                'role_title' => 'Buenos Aires Role title 2',
                'shift_name' => 'mid',
                'hours_week' => 38,
                'review_on' => '2026-12-15',
                'overtime_ok' => false
            ]
        );
        BusinessReportingCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Reporting crew 3 · Camila Silva Elmpoint · Elmpoint'],
            [
                'crew_name' => 'Business Reporting crew 3 · Camila Silva Elmpoint · Elmpoint',
                'role_title' => 'Buenos Aires Role title 3',
                'shift_name' => 'close',
                'hours_week' => 43,
                'review_on' => '2026-12-16',
                'overtime_ok' => true
            ]
        );
        BusinessReportingCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Reporting crew 4 · Andre Pereira Elmpoint · Elmpoint'],
            [
                'crew_name' => 'Business Reporting crew 4 · Andre Pereira Elmpoint · Elmpoint',
                'role_title' => 'Buenos Aires Role title 4',
                'shift_name' => 'night',
                'hours_week' => 48,
                'review_on' => '2026-12-17',
                'overtime_ok' => false
            ]
        );
        BusinessReportingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Reporting supply 1 · Lucia Silva Elmpoint · Elmpoint'],
            [
                'supplier_name' => 'Business Reporting supply 1 · Lucia Silva Elmpoint · Elmpoint',
                'item_name' => 'Lucia Silva Elmpoint',
                'pack_qty' => 33,
                'last_cost' => 3373.00,
                'contact_name' => 'Lucia Silva Elmpoint',
                'tax_number' => 'Buenos Aires Tax number 1'
            ]
        );
        BusinessReportingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Reporting supply 2 · Diego Pereira Elmpoint · Elmpoint'],
            [
                'supplier_name' => 'Business Reporting supply 2 · Diego Pereira Elmpoint · Elmpoint',
                'item_name' => 'Diego Pereira Elmpoint',
                'pack_qty' => 38,
                'last_cost' => 3397.00,
                'contact_name' => 'Diego Pereira Elmpoint',
                'tax_number' => 'Buenos Aires Tax number 2'
            ]
        );
        BusinessReportingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Reporting supply 3 · Valentina Silva Elmpoint · Elmpoint'],
            [
                'supplier_name' => 'Business Reporting supply 3 · Valentina Silva Elmpoint · Elmpoint',
                'item_name' => 'Valentina Silva Elmpoint',
                'pack_qty' => 43,
                'last_cost' => 3421.00,
                'contact_name' => 'Valentina Silva Elmpoint',
                'tax_number' => 'Buenos Aires Tax number 3'
            ]
        );
        BusinessReportingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Reporting supply 4 · Noah Pereira Elmpoint · Elmpoint'],
            [
                'supplier_name' => 'Business Reporting supply 4 · Noah Pereira Elmpoint · Elmpoint',
                'item_name' => 'Noah Pereira Elmpoint',
                'pack_qty' => 48,
                'last_cost' => 3445.00,
                'contact_name' => 'Noah Pereira Elmpoint',
                'tax_number' => 'Buenos Aires Tax number 4'
            ]
        );
        BusinessReportingDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Reporting diary 1 · Isabella Silva Elmpoint · Elmpoint'],
            [
                'entry_title' => 'Business Reporting diary 1 · Isabella Silva Elmpoint · Elmpoint',
                'happened_on' => '2026-12-14',
                'owner_name' => 'Isabella Silva Elmpoint',
                'entry_body' => 'Business Reporting diary 1 · Isabella Silva Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3384.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.',
                'next_step' => 'Buenos Aires Next step 1',
                'diary_note' => 'Business Reporting diary 1 · Isabella Silva Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3384.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.'
            ]
        );
        BusinessReportingDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Reporting diary 2 · Leo Pereira Elmpoint · Elmpoint'],
            [
                'entry_title' => 'Business Reporting diary 2 · Leo Pereira Elmpoint · Elmpoint',
                'happened_on' => '2026-12-15',
                'owner_name' => 'Leo Pereira Elmpoint',
                'entry_body' => 'Business Reporting diary 2 · Leo Pereira Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3408.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.',
                'next_step' => 'Buenos Aires Next step 2',
                'diary_note' => 'Business Reporting diary 2 · Leo Pereira Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3408.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.'
            ]
        );
        BusinessReportingDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Reporting diary 3 · Maya Silva Elmpoint · Elmpoint'],
            [
                'entry_title' => 'Business Reporting diary 3 · Maya Silva Elmpoint · Elmpoint',
                'happened_on' => '2026-12-16',
                'owner_name' => 'Maya Silva Elmpoint',
                'entry_body' => 'Business Reporting diary 3 · Maya Silva Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3432.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.',
                'next_step' => 'Buenos Aires Next step 3',
                'diary_note' => 'Business Reporting diary 3 · Maya Silva Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3432.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.'
            ]
        );
        BusinessReportingDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Reporting diary 4 · Owen Pereira Elmpoint · Elmpoint'],
            [
                'entry_title' => 'Business Reporting diary 4 · Owen Pereira Elmpoint · Elmpoint',
                'happened_on' => '2026-12-17',
                'owner_name' => 'Owen Pereira Elmpoint',
                'entry_body' => 'Business Reporting diary 4 · Owen Pereira Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3456.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.',
                'next_step' => 'Buenos Aires Next step 4',
                'diary_note' => 'Business Reporting diary 4 · Owen Pereira Elmpoint · Elmpoint is a local business row for Elmpoint in Buenos Aires, Argentina. The amount on this row is 3456.00 ARS. It belongs on the Diary · Elmpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-reporting-open'],
            [
                'title' => 'How Elmpoint opens Business Reporting',
                'excerpt' => 'Elmpoint keeps Business Reporting on one screen so a local business team in Buenos Aires can see jobs, stock, and cash together.',
                'body' => 'Elmpoint in Buenos Aires runs Business Reporting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-reporting-monday'],
            [
                'title' => 'Business Reporting Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Reporting, then Money · Elmpoint, then Diary · Elmpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
