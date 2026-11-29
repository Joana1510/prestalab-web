<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Laboratorio;
use App\Models\Solicitante;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios de prueba (uno por rol). La contraseña se hashea sola (cast 'hashed').
        $usuarios = [
            ['Administrador PrestaLab', 'admin@prestalab.test', User::ROL_ADMIN],
            ['Laboratorista PrestaLab', 'laboratorista@prestalab.test', User::ROL_LABORATORISTA],
            ['Consulta PrestaLab', 'consulta@prestalab.test', User::ROL_CONSULTA],
        ];
        foreach ($usuarios as [$nombre, $correo, $rol]) {
            User::updateOrCreate(
                ['email' => $correo],
                ['name' => $nombre, 'password' => 'Prestalab2026*', 'rol' => $rol, 'activo' => true]
            );
        }

        // Catálogo de laboratorios y aulas (lugares de uso)
        $lugares = [
            ['Laboratorio de Redes', 'laboratorio', 'Edificio DTIC, planta baja'],
            ['Laboratorio de Cómputo 1', 'laboratorio', 'Edificio DTIC, planta alta'],
            ['Laboratorio de Cómputo 2', 'laboratorio', 'Edificio DTIC, planta alta'],
            ['Aula 101', 'aula', 'Edificio A'],
            ['Aula 202', 'aula', 'Edificio B'],
            ['Sala de Maestros', 'aula', 'Edificio A'],
        ];
        foreach ($lugares as [$nombre, $tipo, $ubicacion]) {
            Laboratorio::firstOrCreate(['nombre' => $nombre], ['tipo' => $tipo, 'ubicacion' => $ubicacion]);
        }

        // Categorías
        foreach (['Proyector', 'Laptop', 'Router', 'Switch', 'Kit de cableado', 'Tableta'] as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre]);
        }

        // Solicitantes
        $solicitantes = [
            ['2524260108', 'Ana López Hernández', 'alumno', '9IDS2', '2221000001'],
            ['2524260115', 'Luis Pérez Martínez', 'alumno', '9IDS2', '2221000002'],
            ['2524260121', 'María Torres Ruiz', 'alumno', '7IRC1', '2221000003'],
            ['2524260133', 'Jorge Ramírez Soto', 'alumno', '7IRC1', '2221000004'],
            ['EMP-0012', 'Mtra. Laura Gómez Díaz', 'docente', null, '2221000005'],
            ['EMP-0027', 'Ing. Carlos Vega Ortiz', 'docente', null, '2221000006'],
        ];
        foreach ($solicitantes as [$clave, $nombre, $tipo, $grupo, $tel]) {
            Solicitante::firstOrCreate(
                ['clave' => $clave],
                ['nombre' => $nombre, 'tipo' => $tipo, 'grupo' => $grupo, 'telefono' => $tel]
            );
        }

        // Equipos
        $cat = Categoria::pluck('id', 'nombre');
        $lab = Laboratorio::pluck('id', 'nombre');
        $equipos = [
            ['PRY-001', 'Proyector Epson', 'Proyector', 'Epson', 'X49', 'SN-PRY-001', 'Laboratorio de Cómputo 1'],
            ['PRY-002', 'Proyector BenQ', 'Proyector', 'BenQ', 'MH550', 'SN-PRY-002', 'Laboratorio de Cómputo 2'],
            ['LAP-001', 'Laptop Dell', 'Laptop', 'Dell', 'Latitude 3420', 'SN-LAP-001', 'Laboratorio de Cómputo 1'],
            ['LAP-002', 'Laptop HP', 'Laptop', 'HP', 'ProBook 450', 'SN-LAP-002', 'Laboratorio de Cómputo 1'],
            ['LAP-003', 'Laptop Lenovo', 'Laptop', 'Lenovo', 'ThinkPad E14', 'SN-LAP-003', 'Laboratorio de Cómputo 2'],
            ['RTR-001', 'Router Cisco', 'Router', 'Cisco', 'ISR 1100', 'SN-RTR-001', 'Laboratorio de Redes'],
            ['RTR-002', 'Router MikroTik', 'Router', 'MikroTik', 'hAP ac2', 'SN-RTR-002', 'Laboratorio de Redes'],
            ['SWT-001', 'Switch Cisco', 'Switch', 'Cisco', 'Catalyst 2960', 'SN-SWT-001', 'Laboratorio de Redes'],
            ['SWT-002', 'Switch TP-Link', 'Switch', 'TP-Link', 'TL-SG108', 'SN-SWT-002', 'Laboratorio de Redes'],
            ['KIT-001', 'Kit de cableado estructurado', 'Kit de cableado', 'Panduit', 'Kit básico', null, 'Laboratorio de Redes'],
            ['TAB-001', 'Tableta Samsung', 'Tableta', 'Samsung', 'Galaxy Tab A8', 'SN-TAB-001', 'Laboratorio de Cómputo 2'],
            ['TAB-002', 'Tableta Apple', 'Tableta', 'Apple', 'iPad 9', 'SN-TAB-002', 'Laboratorio de Cómputo 2'],
        ];
        foreach ($equipos as [$codigo, $nombre, $categoria, $marca, $modelo, $serie, $laboratorio]) {
            Equipo::firstOrCreate(
                ['codigo_inventario' => $codigo],
                [
                    'nombre' => $nombre,
                    'categoria_id' => $cat[$categoria],
                    'marca' => $marca,
                    'modelo' => $modelo,
                    'num_serie' => $serie,
                    'laboratorio_id' => $lab[$laboratorio],
                    'estado' => Equipo::DISPONIBLE,
                ]
            );
        }
    }
}