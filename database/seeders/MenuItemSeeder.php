<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            // Entradas
            [
                'name' => 'Carpaccio de Salmón', 
                'description' => 'Láminas de salmón fresco con alcaparras y aceite de oliva.', 
                'price' => 12.50, 
                'category' => 'Entradas', 
                'is_available' => true
            ],
            [
                'name' => 'Bruschetta Clásica', 
                'description' => 'Pan rústico tostado con tomate cherry, albahaca y ajo.', 
                'price' => 7.00, 
                'category' => 'Entradas', 
                'is_available' => true
            ],
            
            // Platos Fuertes
            [
                'name' => 'Risotto de Hongos Silvestres', 
                'description' => 'Arroz cremoso con mezcla de hongos trufados y queso parmesano.', 
                'price' => 18.75, 
                'category' => 'Platos Fuertes', 
                'is_available' => true
            ],
            [
                'name' => 'Lomo en Salsa de Vino Tinto', 
                'description' => 'Corte fino de res bañado en reducción de vino, acompañado de puré rústico.', 
                'price' => 24.00, 
                'category' => 'Platos Fuertes', 
                'is_available' => true
            ],
            
            // Postres
            [
                'name' => 'Tiramisú de la Casa', 
                'description' => 'Bizcocho bañado en café espresso, mascarpone y cacao.', 
                'price' => 6.50, 
                'category' => 'Postres', 
                'is_available' => true
            ],
            [
                'name' => 'Cheesecake de Frutos Rojos', 
                'description' => 'Tarta de queso horneada con mermelada artesanal de moras y fresas.', 
                'price' => 7.50, 
                'category' => 'Postres', 
                'is_available' => true
            ],
        ];

        foreach ($items as $item) {
            MenuItem::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}