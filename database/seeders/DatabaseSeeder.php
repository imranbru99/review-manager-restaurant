<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ReviewManagerRestaurantRecord;
use App\Models\ReviewManagerRestaurantParty;
use App\Models\ReviewManagerRestaurantCash;
use App\Models\ReviewManagerRestaurantCrew;
use App\Models\ReviewManagerRestaurantSupply;
use App\Models\ReviewManagerRestaurantDiary;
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
                'name' => 'Silverdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000122',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@review-manager-restaurant.test'],
            [
                'name' => 'Amara Mensah Silverdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000001221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@review-manager-restaurant.test'],
            [
                'name' => 'Chika Nkrumah Silverdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000001222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverdesk',
            'legal_name' => 'Silverdesk Review Manager Restaurant',
            'tagline' => 'Review Manager Restaurant in Nairobi',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '222 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000122',
            'company_email' => 'hello@review-manager-restaurant.test',
            'whatsapp' => '25400000122',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'SILV-0122',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ReviewManagerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Review Manager Restaurant record 1 · Amara Mensah Silverdesk · Silverdesk'],
            [
                'ticket_no' => 'Review Manager Restaurant record 1 · Amara Mensah Silverdesk · Silverdesk',
                'table_code' => 'Nairobi Table 1',
                'cover_count' => 34,
                'quantity_count' => 34,
                'tax_amount' => 2358.00,
                'source_name' => 'Amara Mensah Silverdesk'
            ]
        );
        ReviewManagerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Review Manager Restaurant record 2 · Chika Nkrumah Silverdesk · Silverdesk'],
            [
                'ticket_no' => 'Review Manager Restaurant record 2 · Chika Nkrumah Silverdesk · Silverdesk',
                'table_code' => 'Nairobi Table 2',
                'cover_count' => 39,
                'quantity_count' => 39,
                'tax_amount' => 2382.00,
                'source_name' => 'Chika Nkrumah Silverdesk'
            ]
        );
        ReviewManagerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Review Manager Restaurant record 3 · Kwame Mensah Silverdesk · Silverdesk'],
            [
                'ticket_no' => 'Review Manager Restaurant record 3 · Kwame Mensah Silverdesk · Silverdesk',
                'table_code' => 'Nairobi Table 3',
                'cover_count' => 44,
                'quantity_count' => 44,
                'tax_amount' => 2406.00,
                'source_name' => 'Kwame Mensah Silverdesk'
            ]
        );
        ReviewManagerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Review Manager Restaurant record 4 · Amina Nkrumah Silverdesk · Silverdesk'],
            [
                'ticket_no' => 'Review Manager Restaurant record 4 · Amina Nkrumah Silverdesk · Silverdesk',
                'table_code' => 'Nairobi Table 4',
                'cover_count' => 49,
                'quantity_count' => 49,
                'tax_amount' => 2430.00,
                'source_name' => 'Amina Nkrumah Silverdesk'
            ]
        );
        ReviewManagerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Review Manager Restaurant party 1 · Jelani Mensah Silverdesk · Silverdesk'],
            [
                'guest_name' => 'Review Manager Restaurant party 1 · Jelani Mensah Silverdesk · Silverdesk',
                'favourite_dish' => 'Nairobi Favourite dish 1',
                'cover_count' => 34,
                'account_name' => 'Jelani Mensah Silverdesk',
                'contact_name' => 'Jelani Mensah Silverdesk',
                'opened_on' => '2026-12-15'
            ]
        );
        ReviewManagerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Review Manager Restaurant party 2 · Zuri Nkrumah Silverdesk · Silverdesk'],
            [
                'guest_name' => 'Review Manager Restaurant party 2 · Zuri Nkrumah Silverdesk · Silverdesk',
                'favourite_dish' => 'Nairobi Favourite dish 2',
                'cover_count' => 39,
                'account_name' => 'Zuri Nkrumah Silverdesk',
                'contact_name' => 'Zuri Nkrumah Silverdesk',
                'opened_on' => '2026-12-16'
            ]
        );
        ReviewManagerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Review Manager Restaurant party 3 · Kofi Mensah Silverdesk · Silverdesk'],
            [
                'guest_name' => 'Review Manager Restaurant party 3 · Kofi Mensah Silverdesk · Silverdesk',
                'favourite_dish' => 'Nairobi Favourite dish 3',
                'cover_count' => 44,
                'account_name' => 'Kofi Mensah Silverdesk',
                'contact_name' => 'Kofi Mensah Silverdesk',
                'opened_on' => '2026-12-17'
            ]
        );
        ReviewManagerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Review Manager Restaurant party 4 · Ayo Nkrumah Silverdesk · Silverdesk'],
            [
                'guest_name' => 'Review Manager Restaurant party 4 · Ayo Nkrumah Silverdesk · Silverdesk',
                'favourite_dish' => 'Nairobi Favourite dish 4',
                'cover_count' => 49,
                'account_name' => 'Ayo Nkrumah Silverdesk',
                'contact_name' => 'Ayo Nkrumah Silverdesk',
                'opened_on' => '2026-12-18'
            ]
        );
        ReviewManagerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Review Manager Restaurant cash 1 · Imani Mensah Silverdesk · Silverdesk'],
            [
                'money_title' => 'Review Manager Restaurant cash 1 · Imani Mensah Silverdesk · Silverdesk',
                'net_amount' => 2380.00,
                'tax_amount' => 2380.00,
                'chase_on' => '2026-12-15',
                'late_fee' => 2380.00,
                'money_note' => 'Review Manager Restaurant cash 1 · Imani Mensah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2380.00 KES. It belongs on the Money · Silverdesk book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Review Manager Restaurant cash 2 · Thabo Nkrumah Silverdesk · Silverdesk'],
            [
                'money_title' => 'Review Manager Restaurant cash 2 · Thabo Nkrumah Silverdesk · Silverdesk',
                'net_amount' => 2404.00,
                'tax_amount' => 2404.00,
                'chase_on' => '2026-12-16',
                'late_fee' => 2404.00,
                'money_note' => 'Review Manager Restaurant cash 2 · Thabo Nkrumah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2404.00 KES. It belongs on the Money · Silverdesk book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Review Manager Restaurant cash 3 · Nia Mensah Silverdesk · Silverdesk'],
            [
                'money_title' => 'Review Manager Restaurant cash 3 · Nia Mensah Silverdesk · Silverdesk',
                'net_amount' => 2428.00,
                'tax_amount' => 2428.00,
                'chase_on' => '2026-12-17',
                'late_fee' => 2428.00,
                'money_note' => 'Review Manager Restaurant cash 3 · Nia Mensah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2428.00 KES. It belongs on the Money · Silverdesk book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Review Manager Restaurant cash 4 · Sefu Nkrumah Silverdesk · Silverdesk'],
            [
                'money_title' => 'Review Manager Restaurant cash 4 · Sefu Nkrumah Silverdesk · Silverdesk',
                'net_amount' => 2452.00,
                'tax_amount' => 2452.00,
                'chase_on' => '2026-12-18',
                'late_fee' => 2452.00,
                'money_note' => 'Review Manager Restaurant cash 4 · Sefu Nkrumah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2452.00 KES. It belongs on the Money · Silverdesk book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Review Manager Restaurant crew 1 · Amara Mensah Silverdesk · Silverdesk'],
            [
                'crew_name' => 'Review Manager Restaurant crew 1 · Amara Mensah Silverdesk · Silverdesk',
                'phone_no' => 'Nairobi Phone 1',
                'active_crew' => true,
                'skill_name' => 'Amara Mensah Silverdesk',
                'emergency_name' => 'Amara Mensah Silverdesk',
                'language_name' => 'Amara Mensah Silverdesk'
            ]
        );
        ReviewManagerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Review Manager Restaurant crew 2 · Chika Nkrumah Silverdesk · Silverdesk'],
            [
                'crew_name' => 'Review Manager Restaurant crew 2 · Chika Nkrumah Silverdesk · Silverdesk',
                'phone_no' => 'Nairobi Phone 2',
                'active_crew' => false,
                'skill_name' => 'Chika Nkrumah Silverdesk',
                'emergency_name' => 'Chika Nkrumah Silverdesk',
                'language_name' => 'Chika Nkrumah Silverdesk'
            ]
        );
        ReviewManagerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Review Manager Restaurant crew 3 · Kwame Mensah Silverdesk · Silverdesk'],
            [
                'crew_name' => 'Review Manager Restaurant crew 3 · Kwame Mensah Silverdesk · Silverdesk',
                'phone_no' => 'Nairobi Phone 3',
                'active_crew' => true,
                'skill_name' => 'Kwame Mensah Silverdesk',
                'emergency_name' => 'Kwame Mensah Silverdesk',
                'language_name' => 'Kwame Mensah Silverdesk'
            ]
        );
        ReviewManagerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Review Manager Restaurant crew 4 · Amina Nkrumah Silverdesk · Silverdesk'],
            [
                'crew_name' => 'Review Manager Restaurant crew 4 · Amina Nkrumah Silverdesk · Silverdesk',
                'phone_no' => 'Nairobi Phone 4',
                'active_crew' => false,
                'skill_name' => 'Amina Nkrumah Silverdesk',
                'emergency_name' => 'Amina Nkrumah Silverdesk',
                'language_name' => 'Amina Nkrumah Silverdesk'
            ]
        );
        ReviewManagerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Restaurant supply 1 · Jelani Mensah Silverdesk · Silverdesk'],
            [
                'supplier_name' => 'Review Manager Restaurant supply 1 · Jelani Mensah Silverdesk · Silverdesk',
                'lead_days' => 34,
                'next_delivery' => '2026-12-15',
                'contact_name' => 'Jelani Mensah Silverdesk',
                'quality_ok' => true,
                'supply_note' => 'Review Manager Restaurant supply 1 · Jelani Mensah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2402.00 KES. It belongs on the Suppliers · Review Manager Restaurant book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Restaurant supply 2 · Zuri Nkrumah Silverdesk · Silverdesk'],
            [
                'supplier_name' => 'Review Manager Restaurant supply 2 · Zuri Nkrumah Silverdesk · Silverdesk',
                'lead_days' => 39,
                'next_delivery' => '2026-12-16',
                'contact_name' => 'Zuri Nkrumah Silverdesk',
                'quality_ok' => false,
                'supply_note' => 'Review Manager Restaurant supply 2 · Zuri Nkrumah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2426.00 KES. It belongs on the Suppliers · Review Manager Restaurant book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Restaurant supply 3 · Kofi Mensah Silverdesk · Silverdesk'],
            [
                'supplier_name' => 'Review Manager Restaurant supply 3 · Kofi Mensah Silverdesk · Silverdesk',
                'lead_days' => 44,
                'next_delivery' => '2026-12-17',
                'contact_name' => 'Kofi Mensah Silverdesk',
                'quality_ok' => true,
                'supply_note' => 'Review Manager Restaurant supply 3 · Kofi Mensah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2450.00 KES. It belongs on the Suppliers · Review Manager Restaurant book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Restaurant supply 4 · Ayo Nkrumah Silverdesk · Silverdesk'],
            [
                'supplier_name' => 'Review Manager Restaurant supply 4 · Ayo Nkrumah Silverdesk · Silverdesk',
                'lead_days' => 49,
                'next_delivery' => '2026-12-18',
                'contact_name' => 'Ayo Nkrumah Silverdesk',
                'quality_ok' => false,
                'supply_note' => 'Review Manager Restaurant supply 4 · Ayo Nkrumah Silverdesk · Silverdesk is a restaurant row for Silverdesk in Nairobi, Kenya. The amount on this row is 2474.00 KES. It belongs on the Suppliers · Review Manager Restaurant book and is not reused by another application.'
            ]
        );
        ReviewManagerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Restaurant diary 1 · Imani Mensah Silverdesk · Silverdesk'],
            [
                'entry_title' => 'Review Manager Restaurant diary 1 · Imani Mensah Silverdesk · Silverdesk',
                'follow_up_on' => '2026-12-15',
                'severity' => 'info',
                'cost_impact' => 2413.00,
                'public_flag' => true,
                'next_step' => 'Nairobi Next step 1'
            ]
        );
        ReviewManagerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Restaurant diary 2 · Thabo Nkrumah Silverdesk · Silverdesk'],
            [
                'entry_title' => 'Review Manager Restaurant diary 2 · Thabo Nkrumah Silverdesk · Silverdesk',
                'follow_up_on' => '2026-12-16',
                'severity' => 'watch',
                'cost_impact' => 2437.00,
                'public_flag' => false,
                'next_step' => 'Nairobi Next step 2'
            ]
        );
        ReviewManagerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Restaurant diary 3 · Nia Mensah Silverdesk · Silverdesk'],
            [
                'entry_title' => 'Review Manager Restaurant diary 3 · Nia Mensah Silverdesk · Silverdesk',
                'follow_up_on' => '2026-12-17',
                'severity' => 'act',
                'cost_impact' => 2461.00,
                'public_flag' => true,
                'next_step' => 'Nairobi Next step 3'
            ]
        );
        ReviewManagerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Restaurant diary 4 · Sefu Nkrumah Silverdesk · Silverdesk'],
            [
                'entry_title' => 'Review Manager Restaurant diary 4 · Sefu Nkrumah Silverdesk · Silverdesk',
                'follow_up_on' => '2026-12-18',
                'severity' => 'stop',
                'cost_impact' => 2485.00,
                'public_flag' => false,
                'next_step' => 'Nairobi Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'review-manager-restaurant-open'],
            [
                'title' => 'How Silverdesk opens Review Manager Restaurant',
                'excerpt' => 'In Nairobi, Silverdesk runs Review Manager Restaurant as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Silverdesk in Nairobi runs Review Manager Restaurant from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'review-manager-restaurant-monday'],
            [
                'title' => 'Review Manager Restaurant Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Review Manager Restaurant, then Money · Silverdesk, then Diary · Silverdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
