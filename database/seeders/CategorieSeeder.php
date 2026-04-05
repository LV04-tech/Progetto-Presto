<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public $categories = [
        'Elettronica',
        'Abbigliamento',
        'Salute e Bellezza',
        'Casa e Giardinaggio',
        'Giocattoli',
        'Sport',
        'Animali Domestici',
        'Libri e Rivista',
        'Accessori',
        'Motori'
    ];

    public function run(): void
    {
        foreach($this->categories as $category){
            Category::create([
                'name' => $category
            ]);
        }
    }
}
