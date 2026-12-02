<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductCatalogManagerRecord;
use App\Models\ProductCatalogManagerParty;
use App\Models\ProductCatalogManagerCash;
use App\Models\ProductCatalogManagerCrew;
use App\Models\ProductCatalogManagerSupply;
use App\Models\ProductCatalogManagerDiary;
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
                'name' => 'Maplelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000009',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@product-catalog-manager.test'],
            [
                'name' => 'Mateo Oliveira Maplelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000000091',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@product-catalog-manager.test'],
            [
                'name' => 'Sofia Santos Maplelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000000092',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Maplelane',
            'legal_name' => 'Maplelane Product Catalog Manager',
            'tagline' => 'Product Catalog Manager in Sao Paulo',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '109 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000009',
            'company_email' => 'hello@product-catalog-manager.test',
            'whatsapp' => '5500000009',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'MAPL-0009',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProductCatalogManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Product Catalog Manager record 1 · Mateo Oliveira · Maplelane'],
            [
                'counter_name' => 'Product Catalog Manager record 1 · Mateo Oliveira · Maplelane',
                'sku_code' => 'Sao Paulo SKU 1',
                'aisle_code' => 'Sao Paulo Aisle 1',
                'on_hand' => 11,
                'opened_on' => '2026-12-10',
                'condition_note' => 'Product Catalog Manager record 1 · Mateo Oliveira · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 211.00 BRL. It belongs on the Product Catalog Manager book and is not reused by another application.'
            ]
        );
        ProductCatalogManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Product Catalog Manager record 2 · Sofia Santos · Maplelane'],
            [
                'counter_name' => 'Product Catalog Manager record 2 · Sofia Santos · Maplelane',
                'sku_code' => 'Sao Paulo SKU 2',
                'aisle_code' => 'Sao Paulo Aisle 2',
                'on_hand' => 16,
                'opened_on' => '2026-12-11',
                'condition_note' => 'Product Catalog Manager record 2 · Sofia Santos · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 235.00 BRL. It belongs on the Product Catalog Manager book and is not reused by another application.'
            ]
        );
        ProductCatalogManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Product Catalog Manager record 3 · Camila Oliveira · Maplelane'],
            [
                'counter_name' => 'Product Catalog Manager record 3 · Camila Oliveira · Maplelane',
                'sku_code' => 'Sao Paulo SKU 3',
                'aisle_code' => 'Sao Paulo Aisle 3',
                'on_hand' => 21,
                'opened_on' => '2026-12-12',
                'condition_note' => 'Product Catalog Manager record 3 · Camila Oliveira · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 259.00 BRL. It belongs on the Product Catalog Manager book and is not reused by another application.'
            ]
        );
        ProductCatalogManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Product Catalog Manager record 4 · Andre Santos · Maplelane'],
            [
                'counter_name' => 'Product Catalog Manager record 4 · Andre Santos · Maplelane',
                'sku_code' => 'Sao Paulo SKU 4',
                'aisle_code' => 'Sao Paulo Aisle 4',
                'on_hand' => 26,
                'opened_on' => '2026-12-13',
                'condition_note' => 'Product Catalog Manager record 4 · Andre Santos · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 283.00 BRL. It belongs on the Product Catalog Manager book and is not reused by another application.'
            ]
        );
        ProductCatalogManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Product Catalog Manager party 1 · Lucia Oliveira · Maplelane'],
            [
                'shopper_name' => 'Product Catalog Manager party 1 · Lucia Oliveira · Maplelane',
                'loyalty_code' => 'Sao Paulo Loyalty code 1',
                'visit_count' => 11,
                'lifetime_spend' => 222.00,
                'credit_ok' => true,
                'owner_name' => 'Lucia Oliveira'
            ]
        );
        ProductCatalogManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Product Catalog Manager party 2 · Diego Santos · Maplelane'],
            [
                'shopper_name' => 'Product Catalog Manager party 2 · Diego Santos · Maplelane',
                'loyalty_code' => 'Sao Paulo Loyalty code 2',
                'visit_count' => 16,
                'lifetime_spend' => 246.00,
                'credit_ok' => false,
                'owner_name' => 'Diego Santos'
            ]
        );
        ProductCatalogManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Product Catalog Manager party 3 · Valentina Oliveira · Maplelane'],
            [
                'shopper_name' => 'Product Catalog Manager party 3 · Valentina Oliveira · Maplelane',
                'loyalty_code' => 'Sao Paulo Loyalty code 3',
                'visit_count' => 21,
                'lifetime_spend' => 270.00,
                'credit_ok' => true,
                'owner_name' => 'Valentina Oliveira'
            ]
        );
        ProductCatalogManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Product Catalog Manager party 4 · Noah Santos · Maplelane'],
            [
                'shopper_name' => 'Product Catalog Manager party 4 · Noah Santos · Maplelane',
                'loyalty_code' => 'Sao Paulo Loyalty code 4',
                'visit_count' => 26,
                'lifetime_spend' => 294.00,
                'credit_ok' => false,
                'owner_name' => 'Noah Santos'
            ]
        );
        ProductCatalogManagerCash::query()->updateOrCreate(
            ['money_title' => 'Product Catalog Manager cash 1 · Isabella Oliveira · Maplelane'],
            [
                'money_title' => 'Product Catalog Manager cash 1 · Isabella Oliveira · Maplelane',
                'payer_name' => 'Isabella Oliveira',
                'due_on' => '2026-12-10',
                'paid_amount' => 233.00,
                'money_state' => 'draft',
                'late_fee' => 233.00
            ]
        );
        ProductCatalogManagerCash::query()->updateOrCreate(
            ['money_title' => 'Product Catalog Manager cash 2 · Leo Santos · Maplelane'],
            [
                'money_title' => 'Product Catalog Manager cash 2 · Leo Santos · Maplelane',
                'payer_name' => 'Leo Santos',
                'due_on' => '2026-12-11',
                'paid_amount' => 257.00,
                'money_state' => 'sent',
                'late_fee' => 257.00
            ]
        );
        ProductCatalogManagerCash::query()->updateOrCreate(
            ['money_title' => 'Product Catalog Manager cash 3 · Maya Oliveira · Maplelane'],
            [
                'money_title' => 'Product Catalog Manager cash 3 · Maya Oliveira · Maplelane',
                'payer_name' => 'Maya Oliveira',
                'due_on' => '2026-12-12',
                'paid_amount' => 281.00,
                'money_state' => 'partial',
                'late_fee' => 281.00
            ]
        );
        ProductCatalogManagerCash::query()->updateOrCreate(
            ['money_title' => 'Product Catalog Manager cash 4 · Owen Santos · Maplelane'],
            [
                'money_title' => 'Product Catalog Manager cash 4 · Owen Santos · Maplelane',
                'payer_name' => 'Owen Santos',
                'due_on' => '2026-12-13',
                'paid_amount' => 305.00,
                'money_state' => 'paid',
                'late_fee' => 305.00
            ]
        );
        ProductCatalogManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Product Catalog Manager crew 1 · Mateo Oliveira Maplelane · Maplelane'],
            [
                'crew_name' => 'Product Catalog Manager crew 1 · Mateo Oliveira Maplelane · Maplelane',
                'role_title' => 'Sao Paulo Role title 1',
                'phone_no' => 'Sao Paulo Phone 1',
                'hired_on' => '2026-12-10',
                'station_name' => 'Mateo Oliveira Maplelane',
                'language_name' => 'Mateo Oliveira Maplelane'
            ]
        );
        ProductCatalogManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Product Catalog Manager crew 2 · Sofia Santos Maplelane · Maplelane'],
            [
                'crew_name' => 'Product Catalog Manager crew 2 · Sofia Santos Maplelane · Maplelane',
                'role_title' => 'Sao Paulo Role title 2',
                'phone_no' => 'Sao Paulo Phone 2',
                'hired_on' => '2026-12-11',
                'station_name' => 'Sofia Santos Maplelane',
                'language_name' => 'Sofia Santos Maplelane'
            ]
        );
        ProductCatalogManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Product Catalog Manager crew 3 · Camila Oliveira Maplelane · Maplelane'],
            [
                'crew_name' => 'Product Catalog Manager crew 3 · Camila Oliveira Maplelane · Maplelane',
                'role_title' => 'Sao Paulo Role title 3',
                'phone_no' => 'Sao Paulo Phone 3',
                'hired_on' => '2026-12-12',
                'station_name' => 'Camila Oliveira Maplelane',
                'language_name' => 'Camila Oliveira Maplelane'
            ]
        );
        ProductCatalogManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Product Catalog Manager crew 4 · Andre Santos Maplelane · Maplelane'],
            [
                'crew_name' => 'Product Catalog Manager crew 4 · Andre Santos Maplelane · Maplelane',
                'role_title' => 'Sao Paulo Role title 4',
                'phone_no' => 'Sao Paulo Phone 4',
                'hired_on' => '2026-12-13',
                'station_name' => 'Andre Santos Maplelane',
                'language_name' => 'Andre Santos Maplelane'
            ]
        );
        ProductCatalogManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Product Catalog Manager supply 1 · Lucia Oliveira Maplelane · Maplelane'],
            [
                'supplier_name' => 'Product Catalog Manager supply 1 · Lucia Oliveira Maplelane · Maplelane',
                'item_name' => 'Lucia Oliveira Maplelane',
                'last_cost' => 255.00,
                'contract_until' => '2026-12-10',
                'tax_number' => 'Sao Paulo Tax number 1',
                'currency_code' => 'Sao Paulo Currency 1'
            ]
        );
        ProductCatalogManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Product Catalog Manager supply 2 · Diego Santos Maplelane · Maplelane'],
            [
                'supplier_name' => 'Product Catalog Manager supply 2 · Diego Santos Maplelane · Maplelane',
                'item_name' => 'Diego Santos Maplelane',
                'last_cost' => 279.00,
                'contract_until' => '2026-12-11',
                'tax_number' => 'Sao Paulo Tax number 2',
                'currency_code' => 'Sao Paulo Currency 2'
            ]
        );
        ProductCatalogManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Product Catalog Manager supply 3 · Valentina Oliveira Maplelane · Maplelane'],
            [
                'supplier_name' => 'Product Catalog Manager supply 3 · Valentina Oliveira Maplelane · Maplelane',
                'item_name' => 'Valentina Oliveira Maplelane',
                'last_cost' => 303.00,
                'contract_until' => '2026-12-12',
                'tax_number' => 'Sao Paulo Tax number 3',
                'currency_code' => 'Sao Paulo Currency 3'
            ]
        );
        ProductCatalogManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Product Catalog Manager supply 4 · Noah Santos Maplelane · Maplelane'],
            [
                'supplier_name' => 'Product Catalog Manager supply 4 · Noah Santos Maplelane · Maplelane',
                'item_name' => 'Noah Santos Maplelane',
                'last_cost' => 327.00,
                'contract_until' => '2026-12-13',
                'tax_number' => 'Sao Paulo Tax number 4',
                'currency_code' => 'Sao Paulo Currency 4'
            ]
        );
        ProductCatalogManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Product Catalog Manager diary 1 · Isabella Oliveira Maplelane · Maplelane'],
            [
                'entry_title' => 'Product Catalog Manager diary 1 · Isabella Oliveira Maplelane · Maplelane',
                'happened_on' => '2026-12-10',
                'closed_flag' => true,
                'entry_body' => 'Product Catalog Manager diary 1 · Isabella Oliveira Maplelane · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 266.00 BRL. It belongs on the Diary · Maplelane book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Isabella Oliveira Maplelane'
            ]
        );
        ProductCatalogManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Product Catalog Manager diary 2 · Leo Santos Maplelane · Maplelane'],
            [
                'entry_title' => 'Product Catalog Manager diary 2 · Leo Santos Maplelane · Maplelane',
                'happened_on' => '2026-12-11',
                'closed_flag' => false,
                'entry_body' => 'Product Catalog Manager diary 2 · Leo Santos Maplelane · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 290.00 BRL. It belongs on the Diary · Maplelane book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Leo Santos Maplelane'
            ]
        );
        ProductCatalogManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Product Catalog Manager diary 3 · Maya Oliveira Maplelane · Maplelane'],
            [
                'entry_title' => 'Product Catalog Manager diary 3 · Maya Oliveira Maplelane · Maplelane',
                'happened_on' => '2026-12-12',
                'closed_flag' => true,
                'entry_body' => 'Product Catalog Manager diary 3 · Maya Oliveira Maplelane · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 314.00 BRL. It belongs on the Diary · Maplelane book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Maya Oliveira Maplelane'
            ]
        );
        ProductCatalogManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Product Catalog Manager diary 4 · Owen Santos Maplelane · Maplelane'],
            [
                'entry_title' => 'Product Catalog Manager diary 4 · Owen Santos Maplelane · Maplelane',
                'happened_on' => '2026-12-13',
                'closed_flag' => false,
                'entry_body' => 'Product Catalog Manager diary 4 · Owen Santos Maplelane · Maplelane is a retail row for Maplelane in Sao Paulo, Brazil. The amount on this row is 338.00 BRL. It belongs on the Diary · Maplelane book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Owen Santos Maplelane'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'product-catalog-manager-open'],
            [
                'title' => 'How Maplelane opens Product Catalog Manager',
                'excerpt' => 'Product Catalog Manager is the operating desk Maplelane uses in Sao Paulo for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Maplelane in Sao Paulo runs Product Catalog Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'product-catalog-manager-monday'],
            [
                'title' => 'Product Catalog Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Product Catalog Manager, then Money · Maplelane, then Diary · Maplelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
