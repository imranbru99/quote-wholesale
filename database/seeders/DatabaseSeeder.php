<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QuoteWholesaleRecord;
use App\Models\QuoteWholesaleParty;
use App\Models\QuoteWholesaleCash;
use App\Models\QuoteWholesaleCrew;
use App\Models\QuoteWholesaleSupply;
use App\Models\QuoteWholesaleDiary;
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
                'name' => 'Fielddock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000808',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quote-wholesale.test'],
            [
                'name' => 'Omar Khan Fielddock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000008081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quote-wholesale.test'],
            [
                'name' => 'Layla Nasser Fielddock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000008082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fielddock',
            'legal_name' => 'Fielddock Quote Wholesale',
            'tagline' => 'Quote Wholesale in Riyadh',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '908 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000808',
            'company_email' => 'hello@quote-wholesale.test',
            'whatsapp' => '96600000808',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'FIEL-0808',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QuoteWholesaleRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Wholesale record 1 · Omar Khan Fielddock · Fielddock'],
            [
                'quote_no' => 'Quote Wholesale record 1 · Omar Khan Fielddock · Fielddock',
                'prospect_name' => 'Omar Khan Fielddock',
                'margin_pct' => 90,
                'pick_note' => 'Quote Wholesale record 1 · Omar Khan Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 992.00 SAR. It belongs on the Quote Wholesale book and is not reused by another application.',
                'handler_name' => 'Omar Khan Fielddock',
                'balance_due' => 992.00
            ]
        );
        QuoteWholesaleRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Wholesale record 2 · Layla Nasser Fielddock · Fielddock'],
            [
                'quote_no' => 'Quote Wholesale record 2 · Layla Nasser Fielddock · Fielddock',
                'prospect_name' => 'Layla Nasser Fielddock',
                'margin_pct' => 5,
                'pick_note' => 'Quote Wholesale record 2 · Layla Nasser Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1016.00 SAR. It belongs on the Quote Wholesale book and is not reused by another application.',
                'handler_name' => 'Layla Nasser Fielddock',
                'balance_due' => 1016.00
            ]
        );
        QuoteWholesaleRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Wholesale record 3 · Hassan Khan Fielddock · Fielddock'],
            [
                'quote_no' => 'Quote Wholesale record 3 · Hassan Khan Fielddock · Fielddock',
                'prospect_name' => 'Hassan Khan Fielddock',
                'margin_pct' => 10,
                'pick_note' => 'Quote Wholesale record 3 · Hassan Khan Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1040.00 SAR. It belongs on the Quote Wholesale book and is not reused by another application.',
                'handler_name' => 'Hassan Khan Fielddock',
                'balance_due' => 1040.00
            ]
        );
        QuoteWholesaleRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Wholesale record 4 · Yara Nasser Fielddock · Fielddock'],
            [
                'quote_no' => 'Quote Wholesale record 4 · Yara Nasser Fielddock · Fielddock',
                'prospect_name' => 'Yara Nasser Fielddock',
                'margin_pct' => 15,
                'pick_note' => 'Quote Wholesale record 4 · Yara Nasser Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1064.00 SAR. It belongs on the Quote Wholesale book and is not reused by another application.',
                'handler_name' => 'Yara Nasser Fielddock',
                'balance_due' => 1064.00
            ]
        );
        QuoteWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Quote Wholesale party 1 · Karim Khan Fielddock · Fielddock'],
            [
                'account_name' => 'Quote Wholesale party 1 · Karim Khan Fielddock · Fielddock',
                'contact_name' => 'Karim Khan Fielddock',
                'channel_name' => 'Karim Khan Fielddock',
                'window_start' => '2026-12-26 08:15:00',
                'approved_flag' => true,
                'external_ref' => 'Riyadh External reference 1'
            ]
        );
        QuoteWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Quote Wholesale party 2 · Hiba Nasser Fielddock · Fielddock'],
            [
                'account_name' => 'Quote Wholesale party 2 · Hiba Nasser Fielddock · Fielddock',
                'contact_name' => 'Hiba Nasser Fielddock',
                'channel_name' => 'Hiba Nasser Fielddock',
                'window_start' => '2026-12-27 09:15:00',
                'approved_flag' => false,
                'external_ref' => 'Riyadh External reference 2'
            ]
        );
        QuoteWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Quote Wholesale party 3 · Samir Khan Fielddock · Fielddock'],
            [
                'account_name' => 'Quote Wholesale party 3 · Samir Khan Fielddock · Fielddock',
                'contact_name' => 'Samir Khan Fielddock',
                'channel_name' => 'Samir Khan Fielddock',
                'window_start' => '2026-12-01 10:15:00',
                'approved_flag' => true,
                'external_ref' => 'Riyadh External reference 3'
            ]
        );
        QuoteWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Quote Wholesale party 4 · Dina Nasser Fielddock · Fielddock'],
            [
                'account_name' => 'Quote Wholesale party 4 · Dina Nasser Fielddock · Fielddock',
                'contact_name' => 'Dina Nasser Fielddock',
                'channel_name' => 'Dina Nasser Fielddock',
                'window_start' => '2026-12-02 11:15:00',
                'approved_flag' => false,
                'external_ref' => 'Riyadh External reference 4'
            ]
        );
        QuoteWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Quote Wholesale cash 1 · Rashid Khan Fielddock · Fielddock'],
            [
                'reference_code' => 'Quote Wholesale cash 1 · Rashid Khan Fielddock · Fielddock',
                'chase_on' => '2026-12-26',
                'approved_flag' => true,
                'issued_on' => '2026-12-26',
                'tax_amount' => 1014.00,
                'money_state' => 'draft'
            ]
        );
        QuoteWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Quote Wholesale cash 2 · Salma Nasser Fielddock · Fielddock'],
            [
                'reference_code' => 'Quote Wholesale cash 2 · Salma Nasser Fielddock · Fielddock',
                'chase_on' => '2026-12-27',
                'approved_flag' => false,
                'issued_on' => '2026-12-27',
                'tax_amount' => 1038.00,
                'money_state' => 'sent'
            ]
        );
        QuoteWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Quote Wholesale cash 3 · Farid Khan Fielddock · Fielddock'],
            [
                'reference_code' => 'Quote Wholesale cash 3 · Farid Khan Fielddock · Fielddock',
                'chase_on' => '2026-12-01',
                'approved_flag' => true,
                'issued_on' => '2026-12-01',
                'tax_amount' => 1062.00,
                'money_state' => 'partial'
            ]
        );
        QuoteWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Quote Wholesale cash 4 · Amira Nasser Fielddock · Fielddock'],
            [
                'reference_code' => 'Quote Wholesale cash 4 · Amira Nasser Fielddock · Fielddock',
                'chase_on' => '2026-12-02',
                'approved_flag' => false,
                'issued_on' => '2026-12-02',
                'tax_amount' => 1086.00,
                'money_state' => 'paid'
            ]
        );
        QuoteWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Quote Wholesale crew 1 · Omar Khan Fielddock · Fielddock'],
            [
                'station_name' => 'Quote Wholesale crew 1 · Omar Khan Fielddock · Fielddock',
                'skill_name' => 'Omar Khan Fielddock',
                'overtime_ok' => true,
                'language_name' => 'Omar Khan Fielddock',
                'shift_name' => 'open',
                'hours_week' => 90
            ]
        );
        QuoteWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Quote Wholesale crew 2 · Layla Nasser Fielddock · Fielddock'],
            [
                'station_name' => 'Quote Wholesale crew 2 · Layla Nasser Fielddock · Fielddock',
                'skill_name' => 'Layla Nasser Fielddock',
                'overtime_ok' => false,
                'language_name' => 'Layla Nasser Fielddock',
                'shift_name' => 'mid',
                'hours_week' => 5
            ]
        );
        QuoteWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Quote Wholesale crew 3 · Hassan Khan Fielddock · Fielddock'],
            [
                'station_name' => 'Quote Wholesale crew 3 · Hassan Khan Fielddock · Fielddock',
                'skill_name' => 'Hassan Khan Fielddock',
                'overtime_ok' => true,
                'language_name' => 'Hassan Khan Fielddock',
                'shift_name' => 'close',
                'hours_week' => 10
            ]
        );
        QuoteWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Quote Wholesale crew 4 · Yara Nasser Fielddock · Fielddock'],
            [
                'station_name' => 'Quote Wholesale crew 4 · Yara Nasser Fielddock · Fielddock',
                'skill_name' => 'Yara Nasser Fielddock',
                'overtime_ok' => false,
                'language_name' => 'Yara Nasser Fielddock',
                'shift_name' => 'night',
                'hours_week' => 15
            ]
        );
        QuoteWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Wholesale supply 1 · Karim Khan Fielddock · Fielddock'],
            [
                'sku_code' => 'Quote Wholesale supply 1 · Karim Khan Fielddock · Fielddock',
                'preferred' => true,
                'warehouse_name' => 'Karim Khan Fielddock',
                'supply_note' => 'Quote Wholesale supply 1 · Karim Khan Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1036.00 SAR. It belongs on the Suppliers · Quote Wholesale book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 1',
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        QuoteWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Wholesale supply 2 · Hiba Nasser Fielddock · Fielddock'],
            [
                'sku_code' => 'Quote Wholesale supply 2 · Hiba Nasser Fielddock · Fielddock',
                'preferred' => false,
                'warehouse_name' => 'Hiba Nasser Fielddock',
                'supply_note' => 'Quote Wholesale supply 2 · Hiba Nasser Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1060.00 SAR. It belongs on the Suppliers · Quote Wholesale book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 2',
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        QuoteWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Wholesale supply 3 · Samir Khan Fielddock · Fielddock'],
            [
                'sku_code' => 'Quote Wholesale supply 3 · Samir Khan Fielddock · Fielddock',
                'preferred' => true,
                'warehouse_name' => 'Samir Khan Fielddock',
                'supply_note' => 'Quote Wholesale supply 3 · Samir Khan Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1084.00 SAR. It belongs on the Suppliers · Quote Wholesale book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 3',
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        QuoteWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Quote Wholesale supply 4 · Dina Nasser Fielddock · Fielddock'],
            [
                'sku_code' => 'Quote Wholesale supply 4 · Dina Nasser Fielddock · Fielddock',
                'preferred' => false,
                'warehouse_name' => 'Dina Nasser Fielddock',
                'supply_note' => 'Quote Wholesale supply 4 · Dina Nasser Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1108.00 SAR. It belongs on the Suppliers · Quote Wholesale book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 4',
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        QuoteWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Wholesale diary 1 · Rashid Khan Fielddock · Fielddock'],
            [
                'owner_name' => 'Quote Wholesale diary 1 · Rashid Khan Fielddock · Fielddock',
                'location_name' => 'Rashid Khan Fielddock',
                'follow_up_on' => '2026-12-26',
                'severity' => 'info',
                'attachment_ref' => 'Riyadh File reference 1',
                'diary_note' => 'Quote Wholesale diary 1 · Rashid Khan Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1047.00 SAR. It belongs on the Diary · Fielddock book and is not reused by another application.'
            ]
        );
        QuoteWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Wholesale diary 2 · Salma Nasser Fielddock · Fielddock'],
            [
                'owner_name' => 'Quote Wholesale diary 2 · Salma Nasser Fielddock · Fielddock',
                'location_name' => 'Salma Nasser Fielddock',
                'follow_up_on' => '2026-12-27',
                'severity' => 'watch',
                'attachment_ref' => 'Riyadh File reference 2',
                'diary_note' => 'Quote Wholesale diary 2 · Salma Nasser Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1071.00 SAR. It belongs on the Diary · Fielddock book and is not reused by another application.'
            ]
        );
        QuoteWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Wholesale diary 3 · Farid Khan Fielddock · Fielddock'],
            [
                'owner_name' => 'Quote Wholesale diary 3 · Farid Khan Fielddock · Fielddock',
                'location_name' => 'Farid Khan Fielddock',
                'follow_up_on' => '2026-12-01',
                'severity' => 'act',
                'attachment_ref' => 'Riyadh File reference 3',
                'diary_note' => 'Quote Wholesale diary 3 · Farid Khan Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1095.00 SAR. It belongs on the Diary · Fielddock book and is not reused by another application.'
            ]
        );
        QuoteWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Wholesale diary 4 · Amira Nasser Fielddock · Fielddock'],
            [
                'owner_name' => 'Quote Wholesale diary 4 · Amira Nasser Fielddock · Fielddock',
                'location_name' => 'Amira Nasser Fielddock',
                'follow_up_on' => '2026-12-02',
                'severity' => 'stop',
                'attachment_ref' => 'Riyadh File reference 4',
                'diary_note' => 'Quote Wholesale diary 4 · Amira Nasser Fielddock · Fielddock is a wholesale row for Fielddock in Riyadh, Saudi Arabia. The amount on this row is 1119.00 SAR. It belongs on the Diary · Fielddock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quote-wholesale-open'],
            [
                'title' => 'How Fielddock opens Quote Wholesale',
                'excerpt' => 'For wholesale in Riyadh, Fielddock uses Quote Wholesale instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Fielddock in Riyadh runs Quote Wholesale from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quote-wholesale-monday'],
            [
                'title' => 'Quote Wholesale Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Quote Wholesale, then Money · Fielddock, then Diary · Fielddock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
