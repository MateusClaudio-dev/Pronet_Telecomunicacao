<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Conta;

class ContaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(!Conta::where('nome', 'Energia')->first()) {
            Conta::create([
                'nome' => 'Energia',
                'valor' => '147.42',
                'vencimento' => '2023-12-23'
            ]);
        }
        if(!Conta::where('nome', 'Internet')->first()) {
            Conta::create([
                'nome' => 'Internet',
                'valor' => '100.42',
                'vencimento' => '2023-12-24'
            ]);
        }
        if(!Conta::where('nome', 'Gás')->first()) {
            Conta::create([
                'nome' => 'Gás',
                'valor' => '120',
                'vencimento' => '2023-12-20'
            ]);
        }
        if(!Conta::where('nome', 'Condominio')->first()) {
            Conta::create([
                'nome' => 'Condominio',
                'valor' => '190',
                'vencimento' => '2023-12-25'
            ]);
        }
        if(!Conta::where('nome', 'Hapvida')->first()) {
            Conta::create([
                'nome' => 'Hapvida',
                'valor' => '390',
                'vencimento' => '2023-12-15'
            ]);
        }
        if(!Conta::where('nome', 'Academia')->first()) {
            Conta::create([
                'nome' => 'Academia',
                'valor' => '150',
                'vencimento' => '2023-12-10'
            ]);
        }
        if(!Conta::where('nome', 'Aluguel')->first()) {
            Conta::create([
                'nome' => 'Aluguel',
                'valor' => '750',
                'vencimento' => '2023-12-10'
            ]);
        }
        if(!Conta::where('nome', 'Conta de luz')->first()) {
            Conta::create([
                'nome' => 'Conta de luz',
                'valor' => '147.42',
                'vencimento' => '2023-12-23'
            ]);
        }
        if(!Conta::where('nome', 'Conta de água')->first()) {
            Conta::create([
                'nome' => 'Conta de água',
                'valor' => '80.50',
                'vencimento' => '2023-12-20'
            ]);
        }
    }
}
