<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicAccountingRecord;
use App\Models\ClinicAccountingParty;
use App\Models\ClinicAccountingCash;
use App\Models\ClinicAccountingCrew;
use App\Models\ClinicAccountingSupply;
use App\Models\ClinicAccountingDiary;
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
                'name' => 'Orchardyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000291',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-accounting.test'],
            [
                'name' => 'Elena Berg Orchardyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000002911',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-accounting.test'],
            [
                'name' => 'Jonas Rossi Orchardyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000002912',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardyard',
            'legal_name' => 'Orchardyard Clinic Accounting',
            'tagline' => 'Clinic Accounting in Berlin',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '391 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000291',
            'company_email' => 'hello@clinic-accounting.test',
            'whatsapp' => '4900000291',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'ORCH-0291',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicAccountingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Accounting record 1 · Elena Berg Orchardyard · Orchardyard'],
            [
                'chart_no' => 'Clinic Accounting record 1 · Elena Berg Orchardyard · Orchardyard',
                'clinician_name' => 'Elena Berg Orchardyard',
                'fee_amount' => 769.00,
                'clinical_note' => 'Clinic Accounting record 1 · Elena Berg Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 769.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.',
                'tax_amount' => 769.00,
                'condition_note' => 'Clinic Accounting record 1 · Elena Berg Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 769.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.'
            ]
        );
        ClinicAccountingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Accounting record 2 · Jonas Rossi Orchardyard · Orchardyard'],
            [
                'chart_no' => 'Clinic Accounting record 2 · Jonas Rossi Orchardyard · Orchardyard',
                'clinician_name' => 'Jonas Rossi Orchardyard',
                'fee_amount' => 793.00,
                'clinical_note' => 'Clinic Accounting record 2 · Jonas Rossi Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 793.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.',
                'tax_amount' => 793.00,
                'condition_note' => 'Clinic Accounting record 2 · Jonas Rossi Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 793.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.'
            ]
        );
        ClinicAccountingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Accounting record 3 · Ines Berg Orchardyard · Orchardyard'],
            [
                'chart_no' => 'Clinic Accounting record 3 · Ines Berg Orchardyard · Orchardyard',
                'clinician_name' => 'Ines Berg Orchardyard',
                'fee_amount' => 817.00,
                'clinical_note' => 'Clinic Accounting record 3 · Ines Berg Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 817.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.',
                'tax_amount' => 817.00,
                'condition_note' => 'Clinic Accounting record 3 · Ines Berg Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 817.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.'
            ]
        );
        ClinicAccountingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Accounting record 4 · Hugo Rossi Orchardyard · Orchardyard'],
            [
                'chart_no' => 'Clinic Accounting record 4 · Hugo Rossi Orchardyard · Orchardyard',
                'clinician_name' => 'Hugo Rossi Orchardyard',
                'fee_amount' => 841.00,
                'clinical_note' => 'Clinic Accounting record 4 · Hugo Rossi Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 841.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.',
                'tax_amount' => 841.00,
                'condition_note' => 'Clinic Accounting record 4 · Hugo Rossi Orchardyard · Orchardyard is a healthcare row for Orchardyard in Berlin, Germany. The amount on this row is 841.00 EUR. It belongs on the Clinic Accounting book and is not reused by another application.'
            ]
        );
        ClinicAccountingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Accounting party 1 · Greta Berg Orchardyard · Orchardyard'],
            [
                'patient_name' => 'Clinic Accounting party 1 · Greta Berg Orchardyard · Orchardyard',
                'chart_no' => 'Berlin Chart 1',
                'visit_count' => 23,
                'balance_due' => 780.00,
                'account_name' => 'Greta Berg Orchardyard',
                'window_start' => '2026-12-22 08:15:00'
            ]
        );
        ClinicAccountingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Accounting party 2 · Luca Rossi Orchardyard · Orchardyard'],
            [
                'patient_name' => 'Clinic Accounting party 2 · Luca Rossi Orchardyard · Orchardyard',
                'chart_no' => 'Berlin Chart 2',
                'visit_count' => 28,
                'balance_due' => 804.00,
                'account_name' => 'Luca Rossi Orchardyard',
                'window_start' => '2026-12-23 09:15:00'
            ]
        );
        ClinicAccountingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Accounting party 3 · Freya Berg Orchardyard · Orchardyard'],
            [
                'patient_name' => 'Clinic Accounting party 3 · Freya Berg Orchardyard · Orchardyard',
                'chart_no' => 'Berlin Chart 3',
                'visit_count' => 33,
                'balance_due' => 828.00,
                'account_name' => 'Freya Berg Orchardyard',
                'window_start' => '2026-12-24 10:15:00'
            ]
        );
        ClinicAccountingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Accounting party 4 · Mateo Rossi Orchardyard · Orchardyard'],
            [
                'patient_name' => 'Clinic Accounting party 4 · Mateo Rossi Orchardyard · Orchardyard',
                'chart_no' => 'Berlin Chart 4',
                'visit_count' => 38,
                'balance_due' => 852.00,
                'account_name' => 'Mateo Rossi Orchardyard',
                'window_start' => '2026-12-25 11:15:00'
            ]
        );
        ClinicAccountingCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Accounting cash 1 · Clara Berg Orchardyard · Orchardyard'],
            [
                'currency_code' => 'Clinic Accounting cash 1 · Clara Berg Orchardyard · Orchardyard',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'tax_amount' => 791.00,
                'paid_amount' => 791.00,
                'chase_on' => '2026-12-22'
            ]
        );
        ClinicAccountingCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Accounting cash 2 · Soren Rossi Orchardyard · Orchardyard'],
            [
                'currency_code' => 'Clinic Accounting cash 2 · Soren Rossi Orchardyard · Orchardyard',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'tax_amount' => 815.00,
                'paid_amount' => 815.00,
                'chase_on' => '2026-12-23'
            ]
        );
        ClinicAccountingCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Accounting cash 3 · Petra Berg Orchardyard · Orchardyard'],
            [
                'currency_code' => 'Clinic Accounting cash 3 · Petra Berg Orchardyard · Orchardyard',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 839.00,
                'paid_amount' => 839.00,
                'chase_on' => '2026-12-24'
            ]
        );
        ClinicAccountingCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Accounting cash 4 · Nolan Rossi Orchardyard · Orchardyard'],
            [
                'currency_code' => 'Clinic Accounting cash 4 · Nolan Rossi Orchardyard · Orchardyard',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'tax_amount' => 863.00,
                'paid_amount' => 863.00,
                'chase_on' => '2026-12-25'
            ]
        );
        ClinicAccountingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Accounting crew 1 · Elena Berg Orchardyard · Orchardyard'],
            [
                'station_name' => 'Clinic Accounting crew 1 · Elena Berg Orchardyard · Orchardyard',
                'skill_name' => 'Elena Berg Orchardyard',
                'language_name' => 'Elena Berg Orchardyard',
                'shift_name' => 'open',
                'hourly_rate' => 802.00,
                'hours_week' => 23
            ]
        );
        ClinicAccountingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Accounting crew 2 · Jonas Rossi Orchardyard · Orchardyard'],
            [
                'station_name' => 'Clinic Accounting crew 2 · Jonas Rossi Orchardyard · Orchardyard',
                'skill_name' => 'Jonas Rossi Orchardyard',
                'language_name' => 'Jonas Rossi Orchardyard',
                'shift_name' => 'mid',
                'hourly_rate' => 826.00,
                'hours_week' => 28
            ]
        );
        ClinicAccountingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Accounting crew 3 · Ines Berg Orchardyard · Orchardyard'],
            [
                'station_name' => 'Clinic Accounting crew 3 · Ines Berg Orchardyard · Orchardyard',
                'skill_name' => 'Ines Berg Orchardyard',
                'language_name' => 'Ines Berg Orchardyard',
                'shift_name' => 'close',
                'hourly_rate' => 850.00,
                'hours_week' => 33
            ]
        );
        ClinicAccountingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Accounting crew 4 · Hugo Rossi Orchardyard · Orchardyard'],
            [
                'station_name' => 'Clinic Accounting crew 4 · Hugo Rossi Orchardyard · Orchardyard',
                'skill_name' => 'Hugo Rossi Orchardyard',
                'language_name' => 'Hugo Rossi Orchardyard',
                'shift_name' => 'night',
                'hourly_rate' => 874.00,
                'hours_week' => 38
            ]
        );
        ClinicAccountingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Accounting supply 1 · Greta Berg Orchardyard · Orchardyard'],
            [
                'sku_code' => 'Clinic Accounting supply 1 · Greta Berg Orchardyard · Orchardyard',
                'pack_qty' => 23,
                'contact_name' => 'Greta Berg Orchardyard',
                'contract_until' => '2026-12-22',
                'tax_number' => 'Berlin Tax number 1',
                'currency_code' => 'Berlin Currency 1'
            ]
        );
        ClinicAccountingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Accounting supply 2 · Luca Rossi Orchardyard · Orchardyard'],
            [
                'sku_code' => 'Clinic Accounting supply 2 · Luca Rossi Orchardyard · Orchardyard',
                'pack_qty' => 28,
                'contact_name' => 'Luca Rossi Orchardyard',
                'contract_until' => '2026-12-23',
                'tax_number' => 'Berlin Tax number 2',
                'currency_code' => 'Berlin Currency 2'
            ]
        );
        ClinicAccountingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Accounting supply 3 · Freya Berg Orchardyard · Orchardyard'],
            [
                'sku_code' => 'Clinic Accounting supply 3 · Freya Berg Orchardyard · Orchardyard',
                'pack_qty' => 33,
                'contact_name' => 'Freya Berg Orchardyard',
                'contract_until' => '2026-12-24',
                'tax_number' => 'Berlin Tax number 3',
                'currency_code' => 'Berlin Currency 3'
            ]
        );
        ClinicAccountingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Accounting supply 4 · Mateo Rossi Orchardyard · Orchardyard'],
            [
                'sku_code' => 'Clinic Accounting supply 4 · Mateo Rossi Orchardyard · Orchardyard',
                'pack_qty' => 38,
                'contact_name' => 'Mateo Rossi Orchardyard',
                'contract_until' => '2026-12-25',
                'tax_number' => 'Berlin Tax number 4',
                'currency_code' => 'Berlin Currency 4'
            ]
        );
        ClinicAccountingDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Accounting diary 1 · Clara Berg Orchardyard · Orchardyard'],
            [
                'location_name' => 'Clinic Accounting diary 1 · Clara Berg Orchardyard · Orchardyard',
                'follow_up_on' => '2026-12-22',
                'witness_name' => 'Clara Berg Orchardyard',
                'attachment_ref' => 'Berlin File reference 1',
                'minutes_spent' => 23,
                'happened_at' => '2026-12-22 08:15:00'
            ]
        );
        ClinicAccountingDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Accounting diary 2 · Soren Rossi Orchardyard · Orchardyard'],
            [
                'location_name' => 'Clinic Accounting diary 2 · Soren Rossi Orchardyard · Orchardyard',
                'follow_up_on' => '2026-12-23',
                'witness_name' => 'Soren Rossi Orchardyard',
                'attachment_ref' => 'Berlin File reference 2',
                'minutes_spent' => 28,
                'happened_at' => '2026-12-23 09:15:00'
            ]
        );
        ClinicAccountingDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Accounting diary 3 · Petra Berg Orchardyard · Orchardyard'],
            [
                'location_name' => 'Clinic Accounting diary 3 · Petra Berg Orchardyard · Orchardyard',
                'follow_up_on' => '2026-12-24',
                'witness_name' => 'Petra Berg Orchardyard',
                'attachment_ref' => 'Berlin File reference 3',
                'minutes_spent' => 33,
                'happened_at' => '2026-12-24 10:15:00'
            ]
        );
        ClinicAccountingDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Accounting diary 4 · Nolan Rossi Orchardyard · Orchardyard'],
            [
                'location_name' => 'Clinic Accounting diary 4 · Nolan Rossi Orchardyard · Orchardyard',
                'follow_up_on' => '2026-12-25',
                'witness_name' => 'Nolan Rossi Orchardyard',
                'attachment_ref' => 'Berlin File reference 4',
                'minutes_spent' => 38,
                'happened_at' => '2026-12-25 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-accounting-open'],
            [
                'title' => 'How Orchardyard opens Clinic Accounting',
                'excerpt' => 'Orchardyard keeps Clinic Accounting on one screen so a healthcare team in Berlin can see jobs, stock, and cash together.',
                'body' => 'Orchardyard in Berlin runs Clinic Accounting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-accounting-monday'],
            [
                'title' => 'Clinic Accounting Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Accounting, then Money · Orchardyard, then Diary · Orchardyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
