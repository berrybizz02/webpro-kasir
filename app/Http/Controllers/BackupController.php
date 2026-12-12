<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

class BackupController extends Controller
{
    public function index()
    {
        return view('backend.backup.index', ['judul' => 'Backup & Restore']);
    }

    public function download()
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZIP diperlukan untuk membuat backup.');
        }

        $tables = array_values(array_filter(
            DB::connection()->getSchemaBuilder()->getTableListing(),
            fn ($table) => $table !== 'migrations'
        ));
        $data = [];

        foreach ($tables as $table) {
            $data[$table] = DB::table($table)->get()->toArray();
        }

        $filename = 'backup-gegares-'.now()->format('Ymd-His').'.zip';
        $temporaryFile = tempnam(sys_get_temp_dir(), 'gegares-backup-');

        if ($temporaryFile === false) {
            throw new RuntimeException('Tidak dapat menyiapkan file backup.');
        }

        $archive = new ZipArchive;
        if ($archive->open($temporaryFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($temporaryFile);
            throw new RuntimeException('Tidak dapat membuat arsip backup.');
        }

        try {
            $backup = [
                'created_at' => now()->toIso8601String(),
                'database' => config('database.default'),
                'tables' => $data,
            ];

            if (! $archive->addFromString(
                'database.json',
                json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
            )) {
                throw new RuntimeException('Tidak dapat menambahkan data database ke backup.');
            }

            foreach (DB::table('produk')->whereNotNull('image_path')->pluck('image_path') as $imagePath) {
                if (! preg_match('~\Aproduk/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp)\z~i', $imagePath)) {
                    throw new RuntimeException('Lokasi gambar produk tidak valid untuk backup.');
                }

                if (! Storage::disk('public')->exists($imagePath)) {
                    throw new RuntimeException('Gambar produk tidak ditemukan; backup dibatalkan.');
                }

                if (! $archive->addFromString('storage/'.$imagePath, Storage::disk('public')->get($imagePath))) {
                    throw new RuntimeException('Tidak dapat menambahkan gambar produk ke backup.');
                }
            }
        } catch (\Throwable $exception) {
            $archive->close();
            @unlink($temporaryFile);
            throw $exception;
        }

        if (! $archive->close()) {
            @unlink($temporaryFile);
            throw new RuntimeException('Tidak dapat menyelesaikan arsip backup.');
        }

        return response()->download($temporaryFile, $filename, [
            'Content-Type' => 'application/zip',
        ])->deleteFileAfterSend(true);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:zip|max:51200',
            'confirmation' => 'required|accepted',
        ]);

        if (! class_exists(ZipArchive::class)) {
            return back()->with('error', 'Ekstensi PHP ZIP diperlukan untuk memulihkan backup.');
        }

        $archive = new ZipArchive;
        if ($archive->open($request->file('backup_file')->getRealPath(), ZipArchive::RDONLY) !== true) {
            return back()->with('error', 'File backup bukan arsip ZIP yang valid.');
        }

        try {
            $json = $archive->getFromName('database.json');
            if ($json === false) {
                return back()->with('error', 'Data database tidak ditemukan di dalam file backup.');
            }

            try {
                $backup = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                return back()->with('error', 'Data database di dalam file backup rusak.');
            }

            if (! is_array($backup) || ! is_array($backup['tables'] ?? null)) {
                return back()->with('error', 'Struktur file backup tidak valid.');
            }

            if (($backup['database'] ?? null) !== config('database.default')) {
                return back()->with('error', 'Jenis database file backup tidak sesuai dengan aplikasi ini.');
            }

            $tables = $backup['tables'];
            unset($tables['migrations']);
            $schema = DB::connection()->getSchemaBuilder();
            $currentTables = array_values(array_filter(
                $schema->getTableListing(),
                fn ($table) => $table !== 'migrations'
            ));
            $backupTableNames = array_keys($tables);
            sort($currentTables);
            sort($backupTableNames);

            if ($currentTables !== $backupTableNames) {
                return back()->with('error', 'Struktur database berbeda. Gunakan backup dari versi aplikasi yang sama.');
            }

            foreach ($tables as $table => $rows) {
                if (! is_array($rows) || ! array_is_list($rows)) {
                    return back()->with('error', 'Isi tabel di dalam file backup tidak valid.');
                }

                $columns = $schema->getColumnListing($table);
                foreach ($rows as $row) {
                    if (! is_array($row) || array_is_list($row) || array_diff(array_keys($row), $columns)) {
                        return back()->with('error', 'Kolom data di dalam file backup tidak sesuai.');
                    }
                }
            }

            $images = [];
            for ($index = 0; $index < $archive->numFiles; $index++) {
                $entry = $archive->getNameIndex($index);
                if ($entry === 'database.json') {
                    continue;
                }

                if (! preg_match('~\Astorage/(produk/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp))\z~i', $entry, $matches)) {
                    return back()->with('error', 'File gambar di dalam backup tidak valid.');
                }

                if (array_key_exists($matches[1], $images)) {
                    return back()->with('error', 'File backup berisi gambar duplikat.');
                }

                $contents = $archive->getFromIndex($index);
                if ($contents === false) {
                    return back()->with('error', 'Gambar di dalam file backup tidak dapat dibaca.');
                }

                $images[$matches[1]] = $contents;
            }

            foreach ($tables['produk'] ?? [] as $product) {
                $imagePath = $product['image_path'] ?? null;
                if ($imagePath !== null && ! array_key_exists($imagePath, $images)) {
                    return back()->with('error', 'Ada gambar produk yang tidak tersedia di dalam file backup.');
                }
            }

            $this->restoreData($tables, $images);

            return back()->with('success', 'Backup berhasil dipulihkan.');
        } catch (\Throwable $exception) {
            Log::error('Pemulihan backup gagal.', ['exception' => $exception]);

            return back()->with('error', 'Pemulihan backup gagal. Periksa log aplikasi sebelum melanjutkan.');
        } finally {
            $archive->close();
        }
    }

    private function restoreData(array $tables, array $images): void
    {
        $disk = Storage::disk('public');
        $previousFiles = [];
        foreach ($disk->allFiles('produk') as $path) {
            $previousFiles[$path] = $disk->get($path);
        }

        $schema = DB::connection()->getSchemaBuilder();
        $schema->disableForeignKeyConstraints();

        try {
            try {
                DB::transaction(function () use ($tables, $images, $disk, $previousFiles) {
                    foreach (array_keys($tables) as $table) {
                        DB::table($table)->delete();
                    }

                    foreach ($tables as $table => $rows) {
                        foreach (array_chunk($rows, 500) as $chunk) {
                            DB::table($table)->insert($chunk);
                        }
                    }

                    foreach (array_keys($previousFiles) as $path) {
                        if (! $disk->delete($path)) {
                            throw new RuntimeException('Tidak dapat mengganti gambar produk lama.');
                        }
                    }

                    foreach ($images as $path => $contents) {
                        if (! $disk->put($path, $contents)) {
                            throw new RuntimeException('Tidak dapat memulihkan gambar produk.');
                        }
                    }
                });
            } catch (\Throwable $exception) {
                try {
                    foreach ($disk->allFiles('produk') as $path) {
                        if (! $disk->delete($path)) {
                            throw new RuntimeException('Tidak dapat membersihkan gambar saat rollback.');
                        }
                    }

                    foreach ($previousFiles as $path => $contents) {
                        if (! $disk->put($path, $contents)) {
                            throw new RuntimeException('Tidak dapat mengembalikan gambar saat rollback.');
                        }
                    }
                } catch (\Throwable $rollbackException) {
                    throw new RuntimeException('Pemulihan gagal dan gambar lama tidak dapat dikembalikan.', 0, $rollbackException);
                }

                throw $exception;
            }
        } finally {
            $schema->enableForeignKeyConstraints();
        }
    }
}
