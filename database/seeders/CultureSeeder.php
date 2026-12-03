<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Yennayer'],
            [
                'title' => 'Yennayer',
                'happened_on' => '12 January',
                'place' => 'Amazigh communities',
                'summary' => 'The Amazigh new year. Algeria marks 12 January as a public day. Tables and dress are local.',
                'practice' => 'Say Amazigh, not Arab, when that is the house.',
                'source' => 'National calendar',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Sham el-Nessim'],
            [
                'title' => 'Sham el-Nessim',
                'happened_on' => 'Monday after Coptic Easter',
                'place' => 'Egypt',
                'summary' => 'A spring day outdoors, with salted fish and onion. The Monday depends on the Coptic date.',
                'practice' => 'Do not fix it to a Gregorian day in this app until the year\'s Easter is published.',
                'source' => 'Egyptian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The right hand'],
            [
                'title' => 'The right hand',
                'happened_on' => 'Food and gifts',
                'place' => 'Many houses',
                'summary' => 'The right hand gives and eats where that is the custom. The left is not an insult in every country, but it is a mistake at some tables.',
                'practice' => 'Watch the host for one minute before you reach.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ramadan 2026'],
            [
                'title' => 'Ramadan 2026',
                'happened_on' => 'From about 18–20 February',
                'place' => 'Muslim communities',
                'summary' => 'The fast month. Listings used here put the start around 18–20 February 2026. The night is local.',
                'practice' => 'Suhoor before dawn, iftar at maghrib. A guest does not eat in front of a fasting person in their house.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Eid al-Fitr'],
            [
                'title' => 'Eid al-Fitr',
                'happened_on' => 'About 19–20 March 2026',
                'place' => 'Muslim communities',
                'summary' => 'The feast that ends Ramadan. Many 2026 listings fall on 19–20 March, still subject to the moon.',
                'practice' => 'Wear what the family wears. Visit in the order the elders set.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Nowruz'],
            [
                'title' => 'Nowruz',
                'happened_on' => '21 March 2026',
                'place' => 'Iran and the wider new-year belt',
                'summary' => 'The spring equinox new year. A haft-sin table is Iranian. Nauryz in Kazakhstan and Newroz in Kurdish cities are related and not copies.',
                'practice' => 'Name the country. Do not put a haft-sin in a house that keeps a different table.',
                'source' => 'timeanddate.com Nowruz 2026; national listings',
            ]
        );
    }
}
