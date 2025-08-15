<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proposal;

class ProposalSeeder extends Seeder
{
    public function run(): void
    {
        Proposal::query()->create([
            'title'   => 'Contoh Proposal',
            'content' => "Ini adalah konten proposal.\nSilakan edit dari dua browser untuk uji realtime.",
            'closing' => 'Hormat kami, Tim',
        ]);
    }
}
