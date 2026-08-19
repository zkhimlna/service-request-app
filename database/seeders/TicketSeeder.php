<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        Ticket::create([
            'customer_name'     => 'Budi Handayono',
            'phone_number'      => '081234590699',
            'issue_description' => 'Koneksi internet sering terputus sejak pagi.',
            'status'            => 'pending'
        ]);

        Ticket::create([
            'customer_name'     => 'Siti ummamiyah',
            'phone_number'      => '089876543210',
            'issue_description' => 'Aplikasi tidak bisa login/masuk nih, muncul pesan error 404.',
            'status'            => 'process'
        ]);
    }
}
