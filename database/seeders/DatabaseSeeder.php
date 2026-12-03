<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VeterinaryClinicOpsRecord;
use App\Models\VeterinaryClinicOpsParty;
use App\Models\VeterinaryClinicOpsCash;
use App\Models\VeterinaryClinicOpsCrew;
use App\Models\VeterinaryClinicOpsSupply;
use App\Models\VeterinaryClinicOpsDiary;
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
                'name' => 'Lanterndock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000838',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@veterinary-clinic-ops.test'],
            [
                'name' => 'Mateo Fernandes Lanterndock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000008381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@veterinary-clinic-ops.test'],
            [
                'name' => 'Sofia Ibarra Lanterndock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000008382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanterndock',
            'legal_name' => 'Lanterndock Veterinary Clinic',
            'tagline' => 'Veterinary Clinic in Medellin',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '938 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000838',
            'company_email' => 'hello@veterinary-clinic-ops.test',
            'whatsapp' => '5700000838',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'LANT-0838',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                VeterinaryClinicOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Veterinary Clinic record 1 · Mateo Fernandes Lanterndock · Lanterndock'],
            [
                'job_title' => 'Veterinary Clinic record 1 · Mateo Fernandes Lanterndock · Lanterndock',
                'booked_for' => '2026-12-02 08:15:00',
                'qty_done' => 30,
                'money_amount' => 1562.00,
                'tax_amount' => 1562.00,
                'approved_flag' => true
            ]
        );
        VeterinaryClinicOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Veterinary Clinic record 2 · Sofia Ibarra Lanterndock · Lanterndock'],
            [
                'job_title' => 'Veterinary Clinic record 2 · Sofia Ibarra Lanterndock · Lanterndock',
                'booked_for' => '2026-12-03 09:15:00',
                'qty_done' => 35,
                'money_amount' => 1586.00,
                'tax_amount' => 1586.00,
                'approved_flag' => false
            ]
        );
        VeterinaryClinicOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Veterinary Clinic record 3 · Camila Fernandes Lanterndock · Lanterndock'],
            [
                'job_title' => 'Veterinary Clinic record 3 · Camila Fernandes Lanterndock · Lanterndock',
                'booked_for' => '2026-12-04 10:15:00',
                'qty_done' => 40,
                'money_amount' => 1610.00,
                'tax_amount' => 1610.00,
                'approved_flag' => true
            ]
        );
        VeterinaryClinicOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Veterinary Clinic record 4 · Andre Ibarra Lanterndock · Lanterndock'],
            [
                'job_title' => 'Veterinary Clinic record 4 · Andre Ibarra Lanterndock · Lanterndock',
                'booked_for' => '2026-12-05 11:15:00',
                'qty_done' => 45,
                'money_amount' => 1634.00,
                'tax_amount' => 1634.00,
                'approved_flag' => false
            ]
        );
        VeterinaryClinicOpsParty::query()->updateOrCreate(
            ['account_name' => 'Veterinary Clinic party 1 · Lucia Fernandes Lanterndock · Lanterndock'],
            [
                'account_name' => 'Veterinary Clinic party 1 · Lucia Fernandes Lanterndock · Lanterndock',
                'contact_name' => 'Lucia Fernandes Lanterndock',
                'quantity_count' => 30,
                'window_start' => '2026-12-02 08:15:00',
                'approved_flag' => true,
                'sequence_no' => 30
            ]
        );
        VeterinaryClinicOpsParty::query()->updateOrCreate(
            ['account_name' => 'Veterinary Clinic party 2 · Diego Ibarra Lanterndock · Lanterndock'],
            [
                'account_name' => 'Veterinary Clinic party 2 · Diego Ibarra Lanterndock · Lanterndock',
                'contact_name' => 'Diego Ibarra Lanterndock',
                'quantity_count' => 35,
                'window_start' => '2026-12-03 09:15:00',
                'approved_flag' => false,
                'sequence_no' => 35
            ]
        );
        VeterinaryClinicOpsParty::query()->updateOrCreate(
            ['account_name' => 'Veterinary Clinic party 3 · Valentina Fernandes Lanterndock · Lanterndock'],
            [
                'account_name' => 'Veterinary Clinic party 3 · Valentina Fernandes Lanterndock · Lanterndock',
                'contact_name' => 'Valentina Fernandes Lanterndock',
                'quantity_count' => 40,
                'window_start' => '2026-12-04 10:15:00',
                'approved_flag' => true,
                'sequence_no' => 40
            ]
        );
        VeterinaryClinicOpsParty::query()->updateOrCreate(
            ['account_name' => 'Veterinary Clinic party 4 · Noah Ibarra Lanterndock · Lanterndock'],
            [
                'account_name' => 'Veterinary Clinic party 4 · Noah Ibarra Lanterndock · Lanterndock',
                'contact_name' => 'Noah Ibarra Lanterndock',
                'quantity_count' => 45,
                'window_start' => '2026-12-05 11:15:00',
                'approved_flag' => false,
                'sequence_no' => 45
            ]
        );
        VeterinaryClinicOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Veterinary Clinic cash 1 · Isabella Fernandes Lanterndock · Lanterndock'],
            [
                'reference_code' => 'Veterinary Clinic cash 1 · Isabella Fernandes Lanterndock · Lanterndock',
                'receipt_sent' => true,
                'due_on' => '2026-12-02',
                'net_amount' => 1584.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        VeterinaryClinicOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Veterinary Clinic cash 2 · Leo Ibarra Lanterndock · Lanterndock'],
            [
                'reference_code' => 'Veterinary Clinic cash 2 · Leo Ibarra Lanterndock · Lanterndock',
                'receipt_sent' => false,
                'due_on' => '2026-12-03',
                'net_amount' => 1608.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        VeterinaryClinicOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Veterinary Clinic cash 3 · Maya Fernandes Lanterndock · Lanterndock'],
            [
                'reference_code' => 'Veterinary Clinic cash 3 · Maya Fernandes Lanterndock · Lanterndock',
                'receipt_sent' => true,
                'due_on' => '2026-12-04',
                'net_amount' => 1632.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        VeterinaryClinicOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Veterinary Clinic cash 4 · Owen Ibarra Lanterndock · Lanterndock'],
            [
                'reference_code' => 'Veterinary Clinic cash 4 · Owen Ibarra Lanterndock · Lanterndock',
                'receipt_sent' => false,
                'due_on' => '2026-12-05',
                'net_amount' => 1656.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        VeterinaryClinicOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Veterinary Clinic crew 1 · Mateo Fernandes Lanterndock · Lanterndock'],
            [
                'phone_no' => 'Veterinary Clinic crew 1 · Mateo Fernandes Lanterndock · Lanterndock',
                'review_on' => '2026-12-02',
                'badge_code' => 'Medellin Badge 1',
                'crew_note' => 'Veterinary Clinic crew 1 · Mateo Fernandes Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1595.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Mateo Fernandes Lanterndock',
                'hourly_rate' => 1595.00
            ]
        );
        VeterinaryClinicOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Veterinary Clinic crew 2 · Sofia Ibarra Lanterndock · Lanterndock'],
            [
                'phone_no' => 'Veterinary Clinic crew 2 · Sofia Ibarra Lanterndock · Lanterndock',
                'review_on' => '2026-12-03',
                'badge_code' => 'Medellin Badge 2',
                'crew_note' => 'Veterinary Clinic crew 2 · Sofia Ibarra Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1619.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Sofia Ibarra Lanterndock',
                'hourly_rate' => 1619.00
            ]
        );
        VeterinaryClinicOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Veterinary Clinic crew 3 · Camila Fernandes Lanterndock · Lanterndock'],
            [
                'phone_no' => 'Veterinary Clinic crew 3 · Camila Fernandes Lanterndock · Lanterndock',
                'review_on' => '2026-12-04',
                'badge_code' => 'Medellin Badge 3',
                'crew_note' => 'Veterinary Clinic crew 3 · Camila Fernandes Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1643.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Camila Fernandes Lanterndock',
                'hourly_rate' => 1643.00
            ]
        );
        VeterinaryClinicOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Veterinary Clinic crew 4 · Andre Ibarra Lanterndock · Lanterndock'],
            [
                'phone_no' => 'Veterinary Clinic crew 4 · Andre Ibarra Lanterndock · Lanterndock',
                'review_on' => '2026-12-05',
                'badge_code' => 'Medellin Badge 4',
                'crew_note' => 'Veterinary Clinic crew 4 · Andre Ibarra Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1667.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Andre Ibarra Lanterndock',
                'hourly_rate' => 1667.00
            ]
        );
        VeterinaryClinicOpsSupply::query()->updateOrCreate(
            ['currency_code' => 'Veterinary Clinic supply 1 · Lucia Fernandes Lanterndock · Lanterndock'],
            [
                'currency_code' => 'Veterinary Clinic supply 1 · Lucia Fernandes Lanterndock · Lanterndock',
                'pack_qty' => 30,
                'lead_days' => 30,
                'preferred' => true,
                'contract_until' => '2026-12-02',
                'quality_ok' => true
            ]
        );
        VeterinaryClinicOpsSupply::query()->updateOrCreate(
            ['currency_code' => 'Veterinary Clinic supply 2 · Diego Ibarra Lanterndock · Lanterndock'],
            [
                'currency_code' => 'Veterinary Clinic supply 2 · Diego Ibarra Lanterndock · Lanterndock',
                'pack_qty' => 35,
                'lead_days' => 35,
                'preferred' => false,
                'contract_until' => '2026-12-03',
                'quality_ok' => false
            ]
        );
        VeterinaryClinicOpsSupply::query()->updateOrCreate(
            ['currency_code' => 'Veterinary Clinic supply 3 · Valentina Fernandes Lanterndock · Lanterndock'],
            [
                'currency_code' => 'Veterinary Clinic supply 3 · Valentina Fernandes Lanterndock · Lanterndock',
                'pack_qty' => 40,
                'lead_days' => 40,
                'preferred' => true,
                'contract_until' => '2026-12-04',
                'quality_ok' => true
            ]
        );
        VeterinaryClinicOpsSupply::query()->updateOrCreate(
            ['currency_code' => 'Veterinary Clinic supply 4 · Noah Ibarra Lanterndock · Lanterndock'],
            [
                'currency_code' => 'Veterinary Clinic supply 4 · Noah Ibarra Lanterndock · Lanterndock',
                'pack_qty' => 45,
                'lead_days' => 45,
                'preferred' => false,
                'contract_until' => '2026-12-05',
                'quality_ok' => false
            ]
        );
        VeterinaryClinicOpsDiary::query()->updateOrCreate(
            ['owner_name' => 'Veterinary Clinic diary 1 · Isabella Fernandes Lanterndock · Lanterndock'],
            [
                'owner_name' => 'Veterinary Clinic diary 1 · Isabella Fernandes Lanterndock · Lanterndock',
                'closed_flag' => true,
                'entry_body' => 'Veterinary Clinic diary 1 · Isabella Fernandes Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1617.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 1',
                'public_flag' => true,
                'diary_note' => 'Veterinary Clinic diary 1 · Isabella Fernandes Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1617.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.'
            ]
        );
        VeterinaryClinicOpsDiary::query()->updateOrCreate(
            ['owner_name' => 'Veterinary Clinic diary 2 · Leo Ibarra Lanterndock · Lanterndock'],
            [
                'owner_name' => 'Veterinary Clinic diary 2 · Leo Ibarra Lanterndock · Lanterndock',
                'closed_flag' => false,
                'entry_body' => 'Veterinary Clinic diary 2 · Leo Ibarra Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1641.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 2',
                'public_flag' => false,
                'diary_note' => 'Veterinary Clinic diary 2 · Leo Ibarra Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1641.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.'
            ]
        );
        VeterinaryClinicOpsDiary::query()->updateOrCreate(
            ['owner_name' => 'Veterinary Clinic diary 3 · Maya Fernandes Lanterndock · Lanterndock'],
            [
                'owner_name' => 'Veterinary Clinic diary 3 · Maya Fernandes Lanterndock · Lanterndock',
                'closed_flag' => true,
                'entry_body' => 'Veterinary Clinic diary 3 · Maya Fernandes Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1665.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 3',
                'public_flag' => true,
                'diary_note' => 'Veterinary Clinic diary 3 · Maya Fernandes Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1665.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.'
            ]
        );
        VeterinaryClinicOpsDiary::query()->updateOrCreate(
            ['owner_name' => 'Veterinary Clinic diary 4 · Owen Ibarra Lanterndock · Lanterndock'],
            [
                'owner_name' => 'Veterinary Clinic diary 4 · Owen Ibarra Lanterndock · Lanterndock',
                'closed_flag' => false,
                'entry_body' => 'Veterinary Clinic diary 4 · Owen Ibarra Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1689.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 4',
                'public_flag' => false,
                'diary_note' => 'Veterinary Clinic diary 4 · Owen Ibarra Lanterndock · Lanterndock is a local business row for Lanterndock in Medellin, Colombia. The amount on this row is 1689.00 COP. It belongs on the Diary · Lanterndock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'veterinary-clinic-ops-open'],
            [
                'title' => 'How Lanterndock opens Veterinary Clinic',
                'excerpt' => 'Medellin is where Lanterndock put Veterinary Clinic. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Lanterndock in Medellin runs Veterinary Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'veterinary-clinic-ops-monday'],
            [
                'title' => 'Veterinary Clinic Monday checklist',
                'category' => 'local business',
                'body' => 'Open Veterinary Clinic, then Money · Lanterndock, then Diary · Lanterndock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
