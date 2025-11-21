<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class CleanStorage extends Command
{
    /**
     *
     * @var string
     */
    protected $signature = 'storage:clean {--db : También refrescar la base de datos}';
    //php artisan storage:clean <- comando para ejecutar eliminacion de archivos

    /**
     *
     * @var string
     */
    protected $description = 'Elimina todos los archivos subidos al almacenamiento público y opcionalmente reinicia la BD.';

    /**
     * Ejecuta el comando.
     */
    public function handle()
    {
        // 1. Lista de carpetas a limpiar
        $folders = [
            'atracciones',
            'eventos/flyers',
            'eventos/galeria',
            'piezas',
            'salas/360',   
            'salas/normal',
            'salas/videos',
            'visitas',
        ];

        $this->info('🧹 Iniciando limpieza del almacenamiento...');

        $count = 0;

        // A. Limpiar el contenido de las carpetas específicas
        foreach ($folders as $folder) {
            // Verifica si la carpeta existe en 'public' disk
            if (Storage::disk('public')->exists($folder)) {
                // Obtener todos los archivos dentro (recursivamente si hubiera subcarpetas)
                $files = Storage::disk('public')->allFiles($folder);
                
                // Eliminamos los archivos
                Storage::disk('public')->delete($files);
                
                $count += count($files);
                $this->line("   - Limpiada carpeta: <comment>{$folder}</comment>");
            }
        }

        // B. Limpiar archivos sueltos en la raíz de 'storage/app/public'
        $rootFiles = Storage::disk('public')->files('/'); 
        $rootCount = 0;
        
        foreach ($rootFiles as $file) {
            if ($file !== '.gitignore') {
                Storage::disk('public')->delete($file);
                $count++;
                $rootCount++;
            }
        }

        if ($rootCount > 0) {
            $this->line("   - Eliminados <comment>{$rootCount}</comment> archivos sueltos en la raíz.");
        }

        $this->info("✨ ¡Listo! Se eliminaron un total de {$count} archivos.");

        // 2. Opción para limpiar la base de datos también
        if ($this->option('db') || $this->confirm('¿Quieres reiniciar también la Base de Datos (migrate:fresh)?')) {
            $this->call('migrate:fresh', ['--seed' => true]);
            $this->info('🗄️  Base de datos reiniciada y sembrada (seed).');
        }
        
        return 0;
    }
}