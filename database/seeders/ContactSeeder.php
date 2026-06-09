<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            ['division' => 'Sales Jersey',   'contact_name' => 'Admin Jersey',   'whatsapp_number' => '6281318988499', 'email' => 'kebunkembangkode@gmail.com'],
            ['division' => 'Sales Textile',  'contact_name' => 'Admin Textile',  'whatsapp_number' => '6281318988499', 'email' => 'kebunkembangkode@gmail.com'],
            ['division' => 'Sales Hijab',    'contact_name' => 'Admin Hijab',    'whatsapp_number' => '6281318988499', 'email' => 'kebunkembangkode@gmail.com'],
        ];

        foreach ($contacts as $contact) {
            Contact::firstOrCreate(['division' => $contact['division']], array_merge($contact, ['is_active' => true]));
        }
    }
}
