<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Festa Junina'],
            [
                'title' => 'Festa Junina',
                'happened_on' => 'June',
                'place' => 'Brazil',
                'summary' => 'Bonfires and square dances for the June saints. São João is strong in the Northeast.',
                'practice' => 'Name the state. A São Paulo street party is not a Campina Grande night.',
                'source' => 'Brazilian June festivals',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Guelaguetza'],
            [
                'title' => 'Guelaguetza',
                'happened_on' => 'The two Mondays after 16 July',
                'place' => 'Oaxaca',
                'summary' => 'A gathering of Oaxaca\'s peoples with their own dress and dance. The Mondays are the public rule of thumb; confirm the year.',
                'practice' => 'Each delegation is a people, not a costume change.',
                'source' => 'State of Oaxaca observance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Pan de muerto'],
            [
                'title' => 'Pan de muerto',
                'happened_on' => 'Late October',
                'place' => 'Mexico',
                'summary' => 'A bread for the ofrenda, with bone-shaped pieces of dough.',
                'practice' => 'Bakeries publish their date. Do not ice it like a birthday cake unless the bakery does.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hallacas and pasteles'],
            [
                'title' => 'Hallacas and pasteles',
                'happened_on' => 'Christmas weeks',
                'place' => 'Venezuela and Puerto Rico',
                'summary' => 'Both are leaf-wrapped dough. The filling and the leaf are not the same.',
                'practice' => 'Name the island or the country.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Son, samba, and cumbia'],
            [
                'title' => 'Son, samba, and cumbia',
                'happened_on' => 'Three dances',
                'place' => 'Cuba, Brazil, the Caribbean coast',
                'summary' => 'Son is Cuban. Samba is Brazilian. Cumbia has Colombian and other coastal histories.',
                'practice' => 'One playlist line, one country.',
                'source' => 'Music history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A pollera and a huipil'],
            [
                'title' => 'A pollera and a huipil',
                'happened_on' => 'Worn by someone',
                'place' => 'Andes and Mesoamerica',
                'summary' => 'A pollera is a full skirt with a region. A huipil is a woven blouse with a community\'s pattern.',
                'practice' => 'Do not buy a sacred pattern as a beach dress.',
                'source' => 'Dress custom',
            ]
        );
    }
}
