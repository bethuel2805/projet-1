<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Crème Hydratante Lumière',
                'description' => 'Une crème hydratante légère enrichie en vitamines et en acide hyaluronique pour une peau éclatante et hydratée toute la journée. Convient à tous les types de peau.',
                'price' => 45.90,
                'image' => 'creme-hydratante.svg',
                'category' => 'soins',
                'brand' => 'Élégance Paris',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Sérum Anti-Âge Premium',
                'description' => 'Sérum concentré aux peptides et rétinol pour réduire visiblement les rides et raffermir la peau. Résultats visibles dès 4 semaines d\'utilisation.',
                'price' => 89.00,
                'image' => 'serum-anti-age.svg',
                'category' => 'soins',
                'brand' => 'Élégance Paris',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Rouge à Lèvres Mat Velours',
                'description' => 'Rouge à lèvres longue tenue avec une finition mate veloutée. Formule enrichie en huiles naturelles pour un confort optimal sans desséchement.',
                'price' => 28.50,
                'image' => 'rouge-levres.svg',
                'category' => 'maquillage',
                'brand' => 'BeautyLux',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Palette Ombres à Paupières Nude',
                'description' => 'Palette de 12 teintes nude allant du beige clair au brun profond. Textures mates et satinées hautement pigmentées pour un maquillage des yeux parfait.',
                'price' => 52.00,
                'image' => 'palette-yeux.svg',
                'category' => 'maquillage',
                'brand' => 'BeautyLux',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Mascara Volume Intense',
                'description' => 'Mascara volumateur pour des cils XXL. Sa brosse exclusive capture et enrobe chaque cil pour un volume spectaculaire sans paquets.',
                'price' => 32.90,
                'image' => 'mascara.svg',
                'category' => 'maquillage',
                'brand' => 'BeautyLux',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Parfum Fleur de Jasmin',
                'description' => 'Eau de parfum florale et élégante avec des notes de tête de jasmin, cœur de rose et fond de musc blanc. Tenue longue durée.',
                'price' => 95.00,
                'image' => 'parfum-jasmin.svg',
                'category' => 'parfums',
                'brand' => 'Senteurs d\'Orient',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Parfum Bois de Santal',
                'description' => 'Eau de parfum boisée et sensuelle aux notes de santal, cèdre et vanille. Une fragrance envoûtante pour une présence inoubliable.',
                'price' => 110.00,
                'image' => 'parfum-santal.svg',
                'category' => 'parfums',
                'brand' => 'Senteurs d\'Orient',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Masque Purifiant Argile',
                'description' => 'Masque à l\'argile verte pour purifier et matifier la peau. Absorbe l\'excès de sébum et resserre les pores en 10 minutes.',
                'price' => 24.90,
                'image' => 'masque-argile.svg',
                'category' => 'soins',
                'brand' => 'Élégance Paris',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Fond de Teint Liquide HD',
                'description' => 'Fond de teint haute définition pour une peau parfaite. Couvrance modulable, fini naturel et tenue 24h. Disponible en 20 teintes.',
                'price' => 42.00,
                'image' => 'fond-teint.svg',
                'category' => 'maquillage',
                'brand' => 'BeautyLux',
                'in_stock' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Huile Précieuse Visage',
                'description' => 'Huile sèche multi-usage aux 7 huiles précieuses. Nourrit intensément, illumine et protège la peau. Peut aussi être utilisée sur les cheveux.',
                'price' => 38.50,
                'image' => 'huile-visage.svg',
                'category' => 'soins',
                'brand' => 'Élégance Paris',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Eau Micellaire Démaquillante',
                'description' => 'Eau micellaire tout-en-un qui démaquille, nettoie et tonifie en un seul geste. Convient aux peaux sensibles et au contour des yeux.',
                'price' => 18.90,
                'image' => 'eau-micellaire.svg',
                'category' => 'soins',
                'brand' => 'Élégance Paris',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Blush Poudre Naturel',
                'description' => 'Blush poudre ultra-fin pour une touche de couleur naturelle. Texture soyeuse, facile à estomper pour un effet bonne mine instantané.',
                'price' => 26.00,
                'image' => 'blush.svg',
                'category' => 'maquillage',
                'brand' => 'BeautyLux',
                'in_stock' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}

