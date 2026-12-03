<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InventoryMedicalRecord;
use App\Models\InventoryMedicalParty;
use App\Models\InventoryMedicalCash;
use App\Models\InventoryMedicalCrew;
use App\Models\InventoryMedicalSupply;
use App\Models\InventoryMedicalDiary;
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
                'name' => 'Lumenandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2000000304',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inventory-medical.test'],
            [
                'name' => 'Omar Hassan Lumenandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+20000003041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@inventory-medical.test'],
            [
                'name' => 'Layla Aziz Lumenandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+20000003042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenandco',
            'legal_name' => 'Lumenandco Inventory Medical',
            'tagline' => 'Inventory Medical in Cairo',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'address' => '404 Talaat Harb, Cairo, Egypt',
            'timezone' => 'Africa/Cairo',
            'locale' => 'ar_EG',
            'company_phone' => '+2000000304',
            'company_email' => 'hello@inventory-medical.test',
            'whatsapp' => '2000000304',
            'service_area' => 'Cairo, Egypt',
            'tax_name' => 'VAT',
            'tax_rate' => '14',
            'invoice_prefix' => 'LUME-0304',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InventoryMedicalRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical record 1 · Omar Hassan Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical record 1 · Omar Hassan Lumenandco · Lumenandco',
                'bin_code' => 'Cairo Bin 1',
                'on_hand' => 36,
                'location_name' => 'Omar Hassan Lumenandco',
                'balance_due' => 1016.00,
                'condition_note' => 'Inventory Medical record 1 · Omar Hassan Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1016.00 EGP. It belongs on the Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical record 2 · Layla Aziz Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical record 2 · Layla Aziz Lumenandco · Lumenandco',
                'bin_code' => 'Cairo Bin 2',
                'on_hand' => 41,
                'location_name' => 'Layla Aziz Lumenandco',
                'balance_due' => 1040.00,
                'condition_note' => 'Inventory Medical record 2 · Layla Aziz Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1040.00 EGP. It belongs on the Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical record 3 · Hassan Hassan Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical record 3 · Hassan Hassan Lumenandco · Lumenandco',
                'bin_code' => 'Cairo Bin 3',
                'on_hand' => 46,
                'location_name' => 'Hassan Hassan Lumenandco',
                'balance_due' => 1064.00,
                'condition_note' => 'Inventory Medical record 3 · Hassan Hassan Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1064.00 EGP. It belongs on the Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalRecord::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical record 4 · Yara Aziz Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical record 4 · Yara Aziz Lumenandco · Lumenandco',
                'bin_code' => 'Cairo Bin 4',
                'on_hand' => 51,
                'location_name' => 'Yara Aziz Lumenandco',
                'balance_due' => 1088.00,
                'condition_note' => 'Inventory Medical record 4 · Yara Aziz Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1088.00 EGP. It belongs on the Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalParty::query()->updateOrCreate(
            ['patient_name' => 'Inventory Medical party 1 · Karim Hassan Lumenandco · Lumenandco'],
            [
                'patient_name' => 'Inventory Medical party 1 · Karim Hassan Lumenandco · Lumenandco',
                'chart_no' => 'Cairo Chart 1',
                'visit_count' => 36,
                'balance_due' => 1027.00,
                'due_on' => '2026-12-08',
                'window_end' => '2026-12-08 08:15:00'
            ]
        );
        InventoryMedicalParty::query()->updateOrCreate(
            ['patient_name' => 'Inventory Medical party 2 · Hiba Aziz Lumenandco · Lumenandco'],
            [
                'patient_name' => 'Inventory Medical party 2 · Hiba Aziz Lumenandco · Lumenandco',
                'chart_no' => 'Cairo Chart 2',
                'visit_count' => 41,
                'balance_due' => 1051.00,
                'due_on' => '2026-12-09',
                'window_end' => '2026-12-09 09:15:00'
            ]
        );
        InventoryMedicalParty::query()->updateOrCreate(
            ['patient_name' => 'Inventory Medical party 3 · Samir Hassan Lumenandco · Lumenandco'],
            [
                'patient_name' => 'Inventory Medical party 3 · Samir Hassan Lumenandco · Lumenandco',
                'chart_no' => 'Cairo Chart 3',
                'visit_count' => 46,
                'balance_due' => 1075.00,
                'due_on' => '2026-12-10',
                'window_end' => '2026-12-10 10:15:00'
            ]
        );
        InventoryMedicalParty::query()->updateOrCreate(
            ['patient_name' => 'Inventory Medical party 4 · Dina Aziz Lumenandco · Lumenandco'],
            [
                'patient_name' => 'Inventory Medical party 4 · Dina Aziz Lumenandco · Lumenandco',
                'chart_no' => 'Cairo Chart 4',
                'visit_count' => 51,
                'balance_due' => 1099.00,
                'due_on' => '2026-12-11',
                'window_end' => '2026-12-11 11:15:00'
            ]
        );
        InventoryMedicalCash::query()->updateOrCreate(
            ['currency_code' => 'Inventory Medical cash 1 · Rashid Hassan Lumenandco · Lumenandco'],
            [
                'currency_code' => 'Inventory Medical cash 1 · Rashid Hassan Lumenandco · Lumenandco',
                'late_fee' => 1038.00,
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'method_name' => 'cash',
                'receipt_sent' => true
            ]
        );
        InventoryMedicalCash::query()->updateOrCreate(
            ['currency_code' => 'Inventory Medical cash 2 · Salma Aziz Lumenandco · Lumenandco'],
            [
                'currency_code' => 'Inventory Medical cash 2 · Salma Aziz Lumenandco · Lumenandco',
                'late_fee' => 1062.00,
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'method_name' => 'card',
                'receipt_sent' => false
            ]
        );
        InventoryMedicalCash::query()->updateOrCreate(
            ['currency_code' => 'Inventory Medical cash 3 · Farid Hassan Lumenandco · Lumenandco'],
            [
                'currency_code' => 'Inventory Medical cash 3 · Farid Hassan Lumenandco · Lumenandco',
                'late_fee' => 1086.00,
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'method_name' => 'transfer',
                'receipt_sent' => true
            ]
        );
        InventoryMedicalCash::query()->updateOrCreate(
            ['currency_code' => 'Inventory Medical cash 4 · Amira Aziz Lumenandco · Lumenandco'],
            [
                'currency_code' => 'Inventory Medical cash 4 · Amira Aziz Lumenandco · Lumenandco',
                'late_fee' => 1110.00,
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'method_name' => 'credit',
                'receipt_sent' => false
            ]
        );
        InventoryMedicalCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Medical crew 1 · Omar Hassan Lumenandco · Lumenandco'],
            [
                'phone_no' => 'Inventory Medical crew 1 · Omar Hassan Lumenandco · Lumenandco',
                'hired_on' => '2026-12-08',
                'active_crew' => true,
                'skill_name' => 'Omar Hassan Lumenandco',
                'overtime_ok' => true,
                'shift_name' => 'open'
            ]
        );
        InventoryMedicalCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Medical crew 2 · Layla Aziz Lumenandco · Lumenandco'],
            [
                'phone_no' => 'Inventory Medical crew 2 · Layla Aziz Lumenandco · Lumenandco',
                'hired_on' => '2026-12-09',
                'active_crew' => false,
                'skill_name' => 'Layla Aziz Lumenandco',
                'overtime_ok' => false,
                'shift_name' => 'mid'
            ]
        );
        InventoryMedicalCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Medical crew 3 · Hassan Hassan Lumenandco · Lumenandco'],
            [
                'phone_no' => 'Inventory Medical crew 3 · Hassan Hassan Lumenandco · Lumenandco',
                'hired_on' => '2026-12-10',
                'active_crew' => true,
                'skill_name' => 'Hassan Hassan Lumenandco',
                'overtime_ok' => true,
                'shift_name' => 'close'
            ]
        );
        InventoryMedicalCrew::query()->updateOrCreate(
            ['phone_no' => 'Inventory Medical crew 4 · Yara Aziz Lumenandco · Lumenandco'],
            [
                'phone_no' => 'Inventory Medical crew 4 · Yara Aziz Lumenandco · Lumenandco',
                'hired_on' => '2026-12-11',
                'active_crew' => false,
                'skill_name' => 'Yara Aziz Lumenandco',
                'overtime_ok' => false,
                'shift_name' => 'night'
            ]
        );
        InventoryMedicalSupply::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical supply 1 · Karim Hassan Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical supply 1 · Karim Hassan Lumenandco · Lumenandco',
                'last_cost' => 1060.00,
                'next_delivery' => '2026-12-08',
                'min_order' => 36,
                'quality_ok' => true,
                'supply_note' => 'Inventory Medical supply 1 · Karim Hassan Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1060.00 EGP. It belongs on the Suppliers · Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalSupply::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical supply 2 · Hiba Aziz Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical supply 2 · Hiba Aziz Lumenandco · Lumenandco',
                'last_cost' => 1084.00,
                'next_delivery' => '2026-12-09',
                'min_order' => 41,
                'quality_ok' => false,
                'supply_note' => 'Inventory Medical supply 2 · Hiba Aziz Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1084.00 EGP. It belongs on the Suppliers · Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalSupply::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical supply 3 · Samir Hassan Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical supply 3 · Samir Hassan Lumenandco · Lumenandco',
                'last_cost' => 1108.00,
                'next_delivery' => '2026-12-10',
                'min_order' => 46,
                'quality_ok' => true,
                'supply_note' => 'Inventory Medical supply 3 · Samir Hassan Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1108.00 EGP. It belongs on the Suppliers · Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalSupply::query()->updateOrCreate(
            ['sku_code' => 'Inventory Medical supply 4 · Dina Aziz Lumenandco · Lumenandco'],
            [
                'sku_code' => 'Inventory Medical supply 4 · Dina Aziz Lumenandco · Lumenandco',
                'last_cost' => 1132.00,
                'next_delivery' => '2026-12-11',
                'min_order' => 51,
                'quality_ok' => false,
                'supply_note' => 'Inventory Medical supply 4 · Dina Aziz Lumenandco · Lumenandco is a healthcare row for Lumenandco in Cairo, Egypt. The amount on this row is 1132.00 EGP. It belongs on the Suppliers · Inventory Medical book and is not reused by another application.'
            ]
        );
        InventoryMedicalDiary::query()->updateOrCreate(
            ['location_name' => 'Inventory Medical diary 1 · Rashid Hassan Lumenandco · Lumenandco'],
            [
                'location_name' => 'Inventory Medical diary 1 · Rashid Hassan Lumenandco · Lumenandco',
                'witness_name' => 'Rashid Hassan Lumenandco',
                'minutes_spent' => 36,
                'cost_impact' => 1071.00,
                'next_step' => 'Cairo Next step 1',
                'happened_at' => '2026-12-08 08:15:00'
            ]
        );
        InventoryMedicalDiary::query()->updateOrCreate(
            ['location_name' => 'Inventory Medical diary 2 · Salma Aziz Lumenandco · Lumenandco'],
            [
                'location_name' => 'Inventory Medical diary 2 · Salma Aziz Lumenandco · Lumenandco',
                'witness_name' => 'Salma Aziz Lumenandco',
                'minutes_spent' => 41,
                'cost_impact' => 1095.00,
                'next_step' => 'Cairo Next step 2',
                'happened_at' => '2026-12-09 09:15:00'
            ]
        );
        InventoryMedicalDiary::query()->updateOrCreate(
            ['location_name' => 'Inventory Medical diary 3 · Farid Hassan Lumenandco · Lumenandco'],
            [
                'location_name' => 'Inventory Medical diary 3 · Farid Hassan Lumenandco · Lumenandco',
                'witness_name' => 'Farid Hassan Lumenandco',
                'minutes_spent' => 46,
                'cost_impact' => 1119.00,
                'next_step' => 'Cairo Next step 3',
                'happened_at' => '2026-12-10 10:15:00'
            ]
        );
        InventoryMedicalDiary::query()->updateOrCreate(
            ['location_name' => 'Inventory Medical diary 4 · Amira Aziz Lumenandco · Lumenandco'],
            [
                'location_name' => 'Inventory Medical diary 4 · Amira Aziz Lumenandco · Lumenandco',
                'witness_name' => 'Amira Aziz Lumenandco',
                'minutes_spent' => 51,
                'cost_impact' => 1143.00,
                'next_step' => 'Cairo Next step 4',
                'happened_at' => '2026-12-11 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'inventory-medical-open'],
            [
                'title' => 'How Lumenandco opens Inventory Medical',
                'excerpt' => 'For healthcare in Cairo, Lumenandco uses Inventory Medical instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lumenandco in Cairo runs Inventory Medical from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'inventory-medical-monday'],
            [
                'title' => 'Inventory Medical Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Inventory Medical, then Money · Lumenandco, then Diary · Lumenandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
