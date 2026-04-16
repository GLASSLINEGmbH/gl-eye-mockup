<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Src\Domain\Geo\Entities\Land;
use Src\Domain\Geo\Entities\Postleitzahl;
use Src\Domain\Geo\Entities\Region;
use Src\Domain\Workspace\Entities\Workspace;

class VertriebspartnerSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👥 Seeding Sales Partners (Vertriebspartner)...');

        $workspace = Workspace::first();
        if (! $workspace) {
            $this->command->error('No workspace found. Please run WorkspaceDomainSeeder first.');

            return;
        }

        // 1. Ensure Countries Exist
        $deutschland = $this->ensureLand('DE', 'Deutschland'); // Should match RegionsSeeder
        $oesterreich = $this->ensureLand('AT', 'Österreich');
        $tschechien = $this->ensureLand('CZ', 'Tschechien');
        $slowakei = $this->ensureLand('SK', 'Slowakei');
        $italien = $this->ensureLand('IT', 'Italien');
        $luxemburg = $this->ensureLand('LU', 'Luxemburg');
        $georgien = $this->ensureLand('GE', 'Georgien');
        $serbien = $this->ensureLand('RS', 'Serbien');
        $rumaenien = $this->ensureLand('RO', 'Rumänien');
        $frankreich = $this->ensureLand('FR', 'Frankreich');

        // 2. Ensure Regions Exist
        // German Regions (Try to find existing from RegionsSeeder first)
        $regionNord1 = $this->ensureRegion('Deutschland Nord I', $deutschland);
        $regionNord2 = $this->ensureRegion('Deutschland Nord II', $deutschland);
        $regionMitte = $this->ensureRegion('Deutschland Mitte', $deutschland);
        $regionSuedBW = $this->ensureRegion('Deutschland Süd BA-WÜ', $deutschland);
        $regionSuedBayern = $this->ensureRegion('Deutschland Süd Bayern', $deutschland);

        // Map "Deutschland West & Luxemburg" to existing "Deutschland West" if convenient, or simple create/rename
        // Check if "Deutschland West" exists
        $regionWest = Region::where('name', 'Deutschland West')->first();
        if ($regionWest) {
            $regionWest->update(['name' => 'Deutschland West & Luxemburg']);
            $regionWestLux = $regionWest;
        } else {
            $regionWestLux = $this->ensureRegion('Deutschland West & Luxemburg', $deutschland);
        }

        $regionOst = $this->ensureRegion('Deutschland Ost', $deutschland);
        $regionGesamt = $this->ensureRegion('Vertriebsleitung', $deutschland);

        // Foreign Regions
        $regionAT = $this->ensureRegion('Österreich', $oesterreich);
        $regionCZ = $this->ensureRegion('Tschechien', $tschechien);
        $regionSK = $this->ensureRegion('Slowakei', $slowakei);
        $regionIT = $this->ensureRegion('Italien', $italien);
        $regionLUX = $this->ensureRegion('Luxemburg', $luxemburg);
        $regionGEO = $this->ensureRegion('Georgien', $georgien);
        $regionSRB = $this->ensureRegion('Serbien', $serbien);
        $regionROU = $this->ensureRegion('Rumänien', $rumaenien);
        $regionFR = $this->ensureRegion('Frankreich', $frankreich);

        // Postal code mappings for German regions only
        // Other countries (AT, CZ, SK, IT, LUX, GEO, SRB, ROU, FR) are single territories without regional subdivisions

        // Deutschland Ost (01-16, 39)
        Postleitzahl::create(['start_code' => '01000', 'end_code' => '01999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '02000', 'end_code' => '02999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '03000', 'end_code' => '03999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '04000', 'end_code' => '04999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '06000', 'end_code' => '06999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '07000', 'end_code' => '07999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '08000', 'end_code' => '08999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '09000', 'end_code' => '09999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '10000', 'end_code' => '14999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '15000', 'end_code' => '16999', 'region_id' => $regionOst->id]);
        Postleitzahl::create(['start_code' => '39000', 'end_code' => '39999', 'region_id' => $regionOst->id]);

        // Deutschland Nord I (17-29)
        Postleitzahl::create(['start_code' => '17000', 'end_code' => '17999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '18000', 'end_code' => '18999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '19000', 'end_code' => '19999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '20000', 'end_code' => '20999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '21000', 'end_code' => '21999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '22000', 'end_code' => '22999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '23000', 'end_code' => '23999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '24000', 'end_code' => '24999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '25000', 'end_code' => '25999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '26000', 'end_code' => '26999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '27000', 'end_code' => '27999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '28000', 'end_code' => '28999', 'region_id' => $regionNord1->id]);
        Postleitzahl::create(['start_code' => '29000', 'end_code' => '29999', 'region_id' => $regionNord1->id]);

        // Deutschland Nord II (30-33, 38, 48-49)
        Postleitzahl::create(['start_code' => '30000', 'end_code' => '30999', 'region_id' => $regionNord2->id]);
        Postleitzahl::create(['start_code' => '31000', 'end_code' => '31999', 'region_id' => $regionNord2->id]);
        Postleitzahl::create(['start_code' => '32000', 'end_code' => '32999', 'region_id' => $regionNord2->id]);
        Postleitzahl::create(['start_code' => '33000', 'end_code' => '33999', 'region_id' => $regionNord2->id]);
        Postleitzahl::create(['start_code' => '38000', 'end_code' => '38999', 'region_id' => $regionNord2->id]);
        Postleitzahl::create(['start_code' => '48000', 'end_code' => '48999', 'region_id' => $regionNord2->id]);
        Postleitzahl::create(['start_code' => '49000', 'end_code' => '49999', 'region_id' => $regionNord2->id]);

        // Deutschland Mitte (34-37, 57, 59-61, 63-65, 98-99)
        Postleitzahl::create(['start_code' => '34000', 'end_code' => '34999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '35000', 'end_code' => '35999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '36000', 'end_code' => '36999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '37000', 'end_code' => '37999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '57000', 'end_code' => '57999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '59000', 'end_code' => '59999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '60000', 'end_code' => '60999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '61000', 'end_code' => '61999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '63000', 'end_code' => '63999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '64000', 'end_code' => '64999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '65000', 'end_code' => '65999', 'region_id' => $regionMitte->id]);
        Postleitzahl::create(['start_code' => '98000', 'end_code' => '99999', 'region_id' => $regionMitte->id]);

        // Deutschland West & Luxemburg (40-47, 50-56, 58, 62, 66-67)
        Postleitzahl::create(['start_code' => '40000', 'end_code' => '40999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '41000', 'end_code' => '41999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '42000', 'end_code' => '42999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '43000', 'end_code' => '43999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '44000', 'end_code' => '44999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '45000', 'end_code' => '45999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '46000', 'end_code' => '46999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '47000', 'end_code' => '47999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '50000', 'end_code' => '50999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '51000', 'end_code' => '51999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '52000', 'end_code' => '52999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '53000', 'end_code' => '53999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '54000', 'end_code' => '54999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '55000', 'end_code' => '55999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '56000', 'end_code' => '56999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '58000', 'end_code' => '58999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '62000', 'end_code' => '62999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '66000', 'end_code' => '66999', 'region_id' => $regionWestLux->id]);
        Postleitzahl::create(['start_code' => '67000', 'end_code' => '67999', 'region_id' => $regionWestLux->id]);

        // Deutschland Süd BA-WÜ (68-79, 88-89, 97)
        Postleitzahl::create(['start_code' => '68000', 'end_code' => '68999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '69000', 'end_code' => '69999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '70000', 'end_code' => '70999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '71000', 'end_code' => '71999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '72000', 'end_code' => '72999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '73000', 'end_code' => '73999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '74000', 'end_code' => '74999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '75000', 'end_code' => '75999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '76000', 'end_code' => '76999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '77000', 'end_code' => '77999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '78000', 'end_code' => '78999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '79000', 'end_code' => '79999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '88000', 'end_code' => '88999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '89000', 'end_code' => '89999', 'region_id' => $regionSuedBW->id]);
        Postleitzahl::create(['start_code' => '97000', 'end_code' => '97999', 'region_id' => $regionSuedBW->id]);

        // Deutschland Süd Bayern (80-87, 90-96)
        Postleitzahl::create(['start_code' => '80000', 'end_code' => '80999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '81000', 'end_code' => '81999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '82000', 'end_code' => '82999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '83000', 'end_code' => '83999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '84000', 'end_code' => '84999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '85000', 'end_code' => '85999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '86000', 'end_code' => '86999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '87000', 'end_code' => '87999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '90000', 'end_code' => '90999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '91000', 'end_code' => '91999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '92000', 'end_code' => '92999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '93000', 'end_code' => '93999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '94000', 'end_code' => '94999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '95000', 'end_code' => '95999', 'region_id' => $regionSuedBayern->id]);
        Postleitzahl::create(['start_code' => '96000', 'end_code' => '96999', 'region_id' => $regionSuedBayern->id]);

        // 3. Create Users and Assign to Regions
        $this->createUser('Sebastian Sinn', 'Vertriebsleitung', '+49 151-62960058', 'sebastian.sinn@glassline.de', 'img/profil/Sebastian Sinn.jpg', $regionGesamt, $workspace);
        $this->createUser('Thomas Pietzer', 'Stellv. Vertriebsleitung / Leitung Objektmanagement', '+49 151-27251859', 'thomas.pietzer@glassline.de', 'img/profil/Thomas Pietzer.jpg', $regionGesamt, $workspace);

        $this->createUser('Lothar Maassen', 'Deutschland Nord I', '+49 160-5896197', 'lothar.maassen@glassline.de', 'img/profil/Lothar Maassen.jpg', $regionNord1, $workspace);
        $this->createUser('Tobias Blach', 'Deutschland Nord II', '+49 151-53193541', 'tobias.blach@glassline.de', 'img/profil/Tobias Blach.jpg', $regionNord2, $workspace);
        $this->createUser('Heike Kleba', 'Deutschland Mitte / Schulungsleiterin', '+49 160-5896195', 'heike.kleba@glassline.de', 'img/profil/Heike Kleba.jpg', $regionMitte, $workspace);
        $this->createUser('Stefan Mohr', 'Deutschland Süd BA-WÜ', '+49 160-5896199', 'stefan.mohr@glassline.de', 'img/profil/Stefan Mohr.jpg', $regionSuedBW, $workspace);
        $this->createUser('Andreas Rösser', 'Deutschland Süd Bayern', '+49 151-46255844', 'andreas.roesser@glassline.de', 'img/profil/Andreas Rösser.jpg', $regionSuedBayern, $workspace);
        $this->createUser('Mathias Bürgel', 'Deutschland Ost', '+49 151-54340354', 'mathias.buergel@glassline.de', 'img/profil/Mathias Bürgel.jpg', $regionOst, $workspace);
        $this->createUser('Dirk Mendelin', 'Deutschland West & Luxemburg', '+49 151-23658885', 'dirk.mendelin@glassline.de', 'img/profil/Dirk Mendelin.jpg', $regionWestLux, $workspace);

        // Multi-Region Assignments (Logic: create one user, assign multiple regions)
        // User "Lucie Öller" handles AT, CZ, SK, IT
        // User "Alexander Hettinger" handles AT (overlap?) - User snippet has Hettinger for AT and Oeller for AT, CZ, SK, IT.
        // I will trust the snippet: Both users get assigned.

        $alexH = $this->createUser('Alexander Hettinger', 'Österreich', '+43 664 1076038', 'alexander.hettinger@glassline.de', 'img/profil/Alexander Hettinger.jpg', $regionAT, $workspace);

        $lucie = $this->createUser('Lucie Öller', 'AT, CZ, SK, IT', '+43 664 9255065', 'lucie.oeller@glassline.de', 'img/profil/Lucie Öller.jpg', $regionCZ, $workspace);
        // Assign additional regions to Lucie
        $this->assignRegion($lucie, $regionAT);
        $this->assignRegion($lucie, $regionSK);
        $this->assignRegion($lucie, $regionIT);

        // Explicit single assignments again just in case (Dirk Mendelin also handles LUX)
        $dirk = User::where('email', 'dirk.mendelin@glassline.de')->first();
        if ($dirk) {
            $this->assignRegion($dirk, $regionLUX);
        }

        $this->createUser('Zurab Jintcharadze', 'Sales representative in Georgia', '+995577521202', 'zurab.jintcharadze@glassline.de', null, $regionGEO, $workspace);
        $this->createUser('Vladimir Dobrilovic', 'Sales Representative Serbia', '+381 64 1419999', 'vladimir.dobrilovic@glassline.de', 'img/profil/Vladimir Dobrilovic.jpg', $regionSRB, $workspace);
        $this->createUser('Jérôme Marioneau', 'Responsable Développement & Presription', '+33 6 07 05 39 05', 'jmarionneau@croso-france.fr', 'img/profil/marionneau.jpg', $regionFR, $workspace);
        $this->createUser('Marius Lazar', 'Sales Representative Romania', '+40 723841017', 'marius.lazar@glassline.de', 'img/profil/Marius Lazar.jpg', $regionROU, $workspace);

        $this->command->info('✅ Sales Partners seeded and assigned to regions.');
    }

    private function ensureLand(string $code, string $name)
    {
        return Land::firstOrCreate(
            ['code' => $code],
            ['name' => $name, 'is_active' => true]
        );
    }

    private function ensureRegion(string $name, Land $land)
    {
        return Region::firstOrCreate(
            ['name' => $name],
            ['country_id' => $land->id]
        );
    }

    private function createUser($name, $position, $mobile, $email, $avatar, Region $primaryRegion, Workspace $workspace)
    {
        // Split name
        $parts = explode(' ', $name);
        $lastName = array_pop($parts);
        $firstName = implode(' ', $parts);

        // Check if user exists
        $user = User::where('email', $email)->first();
        if (! $user) {
            $user = User::create([
                'name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => Hash::make('password'), // Default password
                'position' => $position,
                'mobile' => $mobile,
                'avatar' => $avatar,
            ]);

            // Assign 'Sales Representative' role
            $role = \Src\Domain\Authorization\Entities\Role::firstOrCreate(['name' => 'Sales Representative']);
            $user->roles()->syncWithoutDetaching([$role->id]);

            // Assign to workspace
            $user->workspaces()->syncWithoutDetaching([$workspace->id]);
            $user->setActiveWorkspace($workspace->id);
        } else {
            // Ensure existing user has role
            $role = \Src\Domain\Authorization\Entities\Role::firstOrCreate(['name' => 'Sales Representative']);
            $user->roles()->syncWithoutDetaching([$role->id]);
        }

        // Assign Region
        $this->assignRegion($user, $primaryRegion);

        return $user;
    }

    private function assignRegion(User $user, Region $region)
    {
        // Use DB directly for user_territories pivot to avoid Model dependency if relationship not set
        $exists = DB::table('user_territories')
            ->where('user_id', $user->id)
            ->where('region_id', $region->id)
            ->exists();

        if (! $exists) {
            DB::table('user_territories')->insert([
                'user_id' => $user->id,
                'region_id' => $region->id,
                'assigned_at' => now(),
            ]);
        }
    }
}
