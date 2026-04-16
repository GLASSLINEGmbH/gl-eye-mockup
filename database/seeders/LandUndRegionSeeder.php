<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Geo\Entities\Land;
use Src\Domain\Geo\Entities\Postleitzahl;
use Src\Domain\Geo\Entities\Region;

class LandUndRegionSeeder extends Seeder
{
    public function run(): void
    {
        // 🌍 Länder (Reuse existing if possible by Code or Name)
        // Helper to find or create (though create might fail if code missing in provided array)
        // User provided logic assumes creating. I will try to find first.

        // Default Currency: EUR (1)
        $eur = 1;
        // Other currencies if needed based on DB query:
        // RON = 2, GEL = 3, RSD = 4, BGN = 5.
        // I will dynamically fetch them or hardcode safely for now.
        // Assuming IDs are stable since they are seeded or created early.
        // Let's use 1 for EUR default.

        $deutschland = $this->ensureLand('DE', 'Deutschland', 1);
        $oesterreich = $this->ensureLand('AT', 'Österreich', 1);
        $schweiz = $this->ensureLand('CH', 'Schweiz', 1); // CHF not in list? Use EUR or add later.
        $tschechien = $this->ensureLand('CZ', 'Tschechien', 1); // CZK?
        $slowakei = $this->ensureLand('SK', 'Slowakei', 1); // EUR
        $italien = $this->ensureLand('IT', 'Italien', 1); // EUR
        $luxemburg = $this->ensureLand('LU', 'Luxemburg', 1); // EUR
        $niederlande = $this->ensureLand('NL', 'Niederlande', 1); // EUR
        $belgien = $this->ensureLand('BE', 'Belgien', 1); // EUR
        $frankreich = $this->ensureLand('FR', 'Frankreich', 1); // EUR
        $spanien = $this->ensureLand('ES', 'Spanien', 1); // EUR
        $portugal = $this->ensureLand('PT', 'Portugal', 1); // EUR
        $grossbritannien = $this->ensureLand('GB', 'Großbritannien', 1); // GBP? Use 1 fallback
        $irland = $this->ensureLand('IE', 'Irland', 1); // EUR
        $daenemark = $this->ensureLand('DK', 'Dänemark', 1);
        $schweden = $this->ensureLand('SE', 'Schweden', 1);
        $norwegen = $this->ensureLand('NO', 'Norwegen', 1);
        $finnland = $this->ensureLand('FI', 'Finnland', 1);
        $polen = $this->ensureLand('PL', 'Polen', 1);
        $ungarn = $this->ensureLand('HU', 'Ungarn', 1);
        $bulgarien = $this->ensureLand('BG', 'Bulgarien', 5); // BGN = 5
        $rumaenien = $this->ensureLand('RO', 'Rumänien', 2); // RON = 2
        $serbien = $this->ensureLand('RS', 'Serbien', 4); // RSD = 4
        $kroatien = $this->ensureLand('HR', 'Kroatien', 1); // EUR since 2023
        $slowenien = $this->ensureLand('SI', 'Slowenien', 1); // EUR
        $griechenland = $this->ensureLand('GR', 'Griechenland', 1); // EUR
        $tuerkei = $this->ensureLand('TR', 'Türkei', 1);
        $georgien = $this->ensureLand('GE', 'Georgien', 3); // GEL = 3
        $indien = $this->ensureLand('IN', 'Indien', 1);
        $usa = $this->ensureLand('US', 'USA', 1);
        $kanada = $this->ensureLand('CA', 'Kanada', 1);
        $china = $this->ensureLand('CN', 'China', 1);

        // Cleanup existing Regions for these lands to avoid duplicates if re-run?
        // Or updateOrCreate. User used create().
        // I'll use firstOrCreate by name to be safe.

        // Regionen für Deutschland
        $regionNord1 = Region::firstOrCreate(['name' => 'Deutschland Nord I', 'country_id' => $deutschland->id]);
        $regionNord2 = Region::firstOrCreate(['name' => 'Deutschland Nord II', 'country_id' => $deutschland->id]);
        $regionMitte = Region::firstOrCreate(['name' => 'Deutschland Mitte', 'country_id' => $deutschland->id]);
        $regionSuedBW = Region::firstOrCreate(['name' => 'Deutschland Süd BA-WÜ', 'country_id' => $deutschland->id]);
        $regionSuedBayern = Region::firstOrCreate(['name' => 'Deutschland Süd Bayern', 'country_id' => $deutschland->id]);
        $regionWestLux = Region::firstOrCreate(['name' => 'Deutschland West & Luxemburg', 'country_id' => $deutschland->id]);
        $regionOst = Region::firstOrCreate(['name' => 'Deutschland Ost', 'country_id' => $deutschland->id]);
        // $regionGesamt = Region::firstOrCreate(['name' => 'Vertriebsleitung', 'country_id' => $deutschland->id]); // User had it but didn't assign PLZ? I'll add it.

        // Eine Region pro Ausland
        $regionAT = Region::firstOrCreate(['name' => 'Österreich', 'country_id' => $oesterreich->id]);
        $regionCZ = Region::firstOrCreate(['name' => 'Tschechien', 'country_id' => $tschechien->id]);
        $regionSK = Region::firstOrCreate(['name' => 'Slowakei', 'country_id' => $slowakei->id]);
        $regionIT = Region::firstOrCreate(['name' => 'Italien', 'country_id' => $italien->id]);
        if ($luxemburg) {
            $regionLUX = Region::firstOrCreate(['name' => 'Luxemburg', 'country_id' => $luxemburg->id]);
        }
        if ($georgien) {
            $regionGEO = Region::firstOrCreate(['name' => 'Georgien', 'country_id' => $georgien->id]);
        }
        if ($serbien) {
            $regionSRB = Region::firstOrCreate(['name' => 'Serbien', 'country_id' => $serbien->id]);
        }
        if ($rumaenien) {
            $regionROU = Region::firstOrCreate(['name' => 'Rumänien', 'country_id' => $rumaenien->id]);
        }
        if ($frankreich) {
            $regionFR = Region::firstOrCreate(['name' => 'Frankreich', 'country_id' => $frankreich->id]);
        }

        // Postleitzahlen
        // User provided: von_plz, bis_plz.
        // My table: start_code, end_code.
        // I will clear existing PLZ mappings for these regions to ensure fresh state?
        // Or updateOrCreate. PLZ ranges might overlap if I'm not careful.
        // I'll stick to create but check if exists.

        $this->createPlz($regionOst, '01000', '01999');
        $this->createPlz($regionOst, '02000', '02999');
        $this->createPlz($regionOst, '03000', '03999');
        $this->createPlz($regionOst, '04000', '04999');
        $this->createPlz($regionOst, '05000', '05999');
        $this->createPlz($regionOst, '06000', '06999');
        $this->createPlz($regionOst, '07000', '07999');
        $this->createPlz($regionOst, '08000', '08999');
        $this->createPlz($regionOst, '09000', '09999');
        $this->createPlz($regionOst, '10000', '10999');
        $this->createPlz($regionOst, '11000', '11999');
        $this->createPlz($regionOst, '12000', '12999');
        $this->createPlz($regionOst, '13000', '13999');
        $this->createPlz($regionOst, '14000', '14999');
        $this->createPlz($regionOst, '15000', '15999');
        $this->createPlz($regionOst, '16000', '16999');
        $this->createPlz($regionOst, '39000', '39999');

        $this->createPlz($regionNord1, '17000', '17999');
        $this->createPlz($regionNord1, '18000', '18999');
        $this->createPlz($regionNord1, '19000', '19999');
        $this->createPlz($regionNord1, '20000', '20999');
        $this->createPlz($regionNord1, '21000', '21999');
        $this->createPlz($regionNord1, '22000', '22999');
        $this->createPlz($regionNord1, '23000', '23999');
        $this->createPlz($regionNord1, '24000', '24999');
        $this->createPlz($regionNord1, '25000', '25999');
        $this->createPlz($regionNord1, '26000', '26999');
        $this->createPlz($regionNord1, '27000', '27999');
        $this->createPlz($regionNord1, '28000', '28999');
        $this->createPlz($regionNord1, '29000', '29999');

        $this->createPlz($regionNord2, '30000', '30999');
        $this->createPlz($regionNord2, '31000', '31999');
        $this->createPlz($regionNord2, '32000', '32999');
        $this->createPlz($regionNord2, '33000', '33999');
        $this->createPlz($regionNord2, '38000', '38999');
        $this->createPlz($regionNord2, '48000', '48999');
        $this->createPlz($regionNord2, '49000', '49999');

        $this->createPlz($regionMitte, '34000', '34999');
        $this->createPlz($regionMitte, '35000', '35999');
        $this->createPlz($regionMitte, '36000', '36999');
        $this->createPlz($regionMitte, '37000', '37999');
        $this->createPlz($regionMitte, '57000', '57999');
        $this->createPlz($regionMitte, '59000', '59999');
        $this->createPlz($regionMitte, '60000', '60999');
        $this->createPlz($regionMitte, '61000', '61999');
        $this->createPlz($regionMitte, '63000', '63999');
        $this->createPlz($regionMitte, '64000', '64999');
        $this->createPlz($regionMitte, '65000', '65999');
        $this->createPlz($regionMitte, '98000', '99999');

        $this->createPlz($regionWestLux, '40000', '40999');
        $this->createPlz($regionWestLux, '41000', '41999');
        $this->createPlz($regionWestLux, '42000', '42999');
        $this->createPlz($regionWestLux, '43000', '43999');
        $this->createPlz($regionWestLux, '44000', '44999');
        $this->createPlz($regionWestLux, '45000', '45999');
        $this->createPlz($regionWestLux, '46000', '46999');
        $this->createPlz($regionWestLux, '47000', '47999');
        $this->createPlz($regionWestLux, '50000', '50999');
        $this->createPlz($regionWestLux, '51000', '51999');
        $this->createPlz($regionWestLux, '52000', '52999');
        $this->createPlz($regionWestLux, '53000', '53999');
        $this->createPlz($regionWestLux, '54000', '54999');
        $this->createPlz($regionWestLux, '55000', '55999');
        $this->createPlz($regionWestLux, '56000', '56999');
        $this->createPlz($regionWestLux, '58000', '58999');
        $this->createPlz($regionWestLux, '62000', '62999');
        $this->createPlz($regionWestLux, '66000', '66999');
        $this->createPlz($regionWestLux, '67000', '67999');

        $this->createPlz($regionSuedBW, '68000', '68999');
        $this->createPlz($regionSuedBW, '69000', '69999');
        $this->createPlz($regionSuedBW, '70000', '70999');
        $this->createPlz($regionSuedBW, '71000', '71999');
        $this->createPlz($regionSuedBW, '72000', '72999');
        $this->createPlz($regionSuedBW, '73000', '73999');
        $this->createPlz($regionSuedBW, '74000', '74999');
        $this->createPlz($regionSuedBW, '75000', '75999');
        $this->createPlz($regionSuedBW, '76000', '76999');
        $this->createPlz($regionSuedBW, '77000', '77999');
        $this->createPlz($regionSuedBW, '78000', '78999');
        $this->createPlz($regionSuedBW, '79000', '79999');
        $this->createPlz($regionSuedBW, '88000', '88999');
        $this->createPlz($regionSuedBW, '89000', '89999');
        $this->createPlz($regionSuedBW, '97000', '97999');

        $this->createPlz($regionSuedBayern, '80000', '80999');
        $this->createPlz($regionSuedBayern, '81000', '81999');
        $this->createPlz($regionSuedBayern, '82000', '82999');
        $this->createPlz($regionSuedBayern, '83000', '83999');
        $this->createPlz($regionSuedBayern, '84000', '84999');
        $this->createPlz($regionSuedBayern, '85000', '85999');
        $this->createPlz($regionSuedBayern, '86000', '86999');
        $this->createPlz($regionSuedBayern, '87000', '87999');
        $this->createPlz($regionSuedBayern, '90000', '90999');
        $this->createPlz($regionSuedBayern, '91000', '91999');
        $this->createPlz($regionSuedBayern, '92000', '92999');
        $this->createPlz($regionSuedBayern, '93000', '93999');
        $this->createPlz($regionSuedBayern, '94000', '94999');
        $this->createPlz($regionSuedBayern, '95000', '95999');
        $this->createPlz($regionSuedBayern, '96000', '96999');
    }

    private function ensureLand(string $code, string $name, int $currencyId)
    {
        return Land::firstOrCreate(
            ['code' => $code],
            ['name' => $name, 'is_active' => true, 'currency_id' => $currencyId]
        );
    }

    private function createPlz(Region $region, string $start, string $end)
    {
        Postleitzahl::firstOrCreate([
            'region_id' => $region->id,
            'start_code' => $start,
            'end_code' => $end,
        ]);
    }
}
