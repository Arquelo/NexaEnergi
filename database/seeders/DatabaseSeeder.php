<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Cotizaciones\TarifaVerano;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([SysUsuariosSeeder::class]);
        $this->call([CotServiciosSeeder::class]);
        // $this->call([CotTipoProducto::class]);
        // $this->call([CotTipoReciboSeeder::class]);
        // $this->call([CotTipoTarifaSeeder::class]);
        // $this->call([CotTarifaSeeder::class]);
        // $this->call([TarifaDetalleSeeder::class]);
        // $this->call([TarifaInformacionDacSeeder::class]);
        // $this->call([TarifaFueraVeranoSeeder::class]);
        // $this->call([CotCategoriaSeeder::class]);
        // $this->call([CotMoneda::class]);
        // $this->call([CotProducto::class]);
        // $this->call([CotProductosInicialesSeeder::class]);
        // $this->call([CatClienteSeeder::class]);
        // $this->call([CotStatusCotizacionesSeeder::class]);
        // $this->call([CotTarifaEmpresarialConfiguracionSeeder::class]);
        // $this->call([CotTarifaResidencialConfiguracionSeeder::class]);
        // $this->call([TarifaVeranoSeeder::class]);
        // $this->call([FactorProduccionSolarSeeder::class]);
    }
}
