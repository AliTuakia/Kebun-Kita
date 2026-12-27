<?php

use App\Models\Tanaman;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Photo bytes live in their own table so that listing queries on "tanaman"
     * never drag megabytes of image data along with them.
     *
     * The hosting platform (Wasmer) throws away anything written to the
     * container filesystem once a request ends, so uploads kept under public/
     * disappeared right after being saved. The database is the only storage
     * that survives a restart, so photos go there.
     */
    public function up(): void
    {
        // On MySQL the column has to be MEDIUMBLOB (16 MB): Laravel's binary()
        // maps to a 64 KB BLOB there, which would truncate most uploads. Other
        // drivers (SQLite under test) have no such limit.
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('tanaman_gambar', function (Blueprint $table) use ($mysql) {
            $table->unsignedBigInteger('id_tanaman')->primary();
            $table->string('mime', 100);

            if (! $mysql) {
                $table->binary('data');
            }

            $table->timestamps();

            $table->foreign('id_tanaman')
                ->references('id_tanaman')
                ->on('tanaman')
                ->cascadeOnDelete();
        });

        if ($mysql) {
            DB::statement('ALTER TABLE tanaman_gambar ADD COLUMN data MEDIUMBLOB NOT NULL AFTER mime');
        }

        $this->pindahkanGambarLama();
    }

    public function down(): void
    {
        Schema::dropIfExists('tanaman_gambar');
    }

    /**
     * Copy the photos that still sit in public/uploads/tanaman into the new
     * table, so existing rows keep their picture after this change.
     */
    private function pindahkanGambarLama(): void
    {
        $tipe = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        ];

        $baris = DB::table('tanaman')->select('id_tanaman', 'gambar')->get();

        foreach ($baris as $tanaman) {
            $path = public_path(Tanaman::UPLOAD_DIR.'/'.$tanaman->gambar);

            if (! is_file($path)) {
                continue;
            }

            $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            DB::table('tanaman_gambar')->insert([
                'id_tanaman' => $tanaman->id_tanaman,
                'mime' => $tipe[$ekstensi] ?? 'application/octet-stream',
                'data' => file_get_contents($path),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
