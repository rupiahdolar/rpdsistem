<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BackupController extends Controller
{
    // Tampilkan halaman utama Backup & Recovery
    public function index()
    {
        return view('admin.backup.index');
    }

    // Proses Download Backup SQL ke Local
    public function download()
    {
        try {
            $databaseName = config('database.connections.mysql.database');
            $tables = DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_' . $databaseName;
            
            $sqlScript  = "-- ==========================================\n";
            $sqlScript .= "-- PT. Rupiah Dollar Valuta - Database Backup\n";
            $sqlScript .= "-- Generated at: " . date('Y-m-d H:i:s') . "\n";
            $sqlScript .= "-- ==========================================\n\n";
            $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $tableObj) {
                $tableName = $tableObj->$tableKey;
                
                // Ambil struktur tabel (DDL)
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $sqlScript .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sqlScript .= $createTable[0]->{'Create Table'} . ";\n\n";

                // Ambil data tabel (DML)
                $rows = DB::table($tableName)->get();
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $columns = array_keys($rowArray);
                    $values = array_values($rowArray);

                    $escapedColumns = array_map(function($col) { return "`{$col}`"; }, $columns);
                    $escapedValues = array_map(function($val) {
                        if (is_null($val)) return 'NULL';
                        return '"' . addslashes($val) . '"';
                    }, $values);

                    $sqlScript .= "INSERT INTO `{$tableName}` (" . implode(', ', $escapedColumns) . ") VALUES (" . implode(', ', $escapedValues) . ");\n";
                }
                $sqlScript .= "\n";
            }

            $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

            $fileName = 'backup_' . $databaseName . '_' . date('Y-m-d_H-i-s') . '.sql';
            
            return response($sqlScript, 200, [
                'Content-Type' => 'application/sql',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan backup: ' . $e->getMessage());
        }
    }

    // Proses Recovery / Restore dengan Anti-Duplikat
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt|max:51200', // Maksimal 50MB
        ]);

        try {
            $file = $request->file('backup_file');
            $content = file_get_contents($file->getRealPath());

            // PENGAMANAN ANTI-DUPLIKAT:
            // Mengubah query INSERT INTO menjadi INSERT IGNORE INTO
            // Ini otomatis mengabaikan data yang sudah ada (berdasarkan Primary Key/Unique Key seperti no_nota)
            $content = str_ireplace('INSERT INTO', 'INSERT IGNORE INTO', $content);

            DB::beginTransaction();
            
            // Nonaktifkan foreign key checks sementara agar proses import lancar
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Eksekusi seluruh skrip SQL secara aman menggunakan unprepared
            DB::unprepared($content);

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            DB::commit();

            return back()->with('success', 'Recovery database berhasil dilakukan! Data duplikat telah dicegah otomatis.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal melakukan recovery: ' . $e->getMessage());
        }
    }
}