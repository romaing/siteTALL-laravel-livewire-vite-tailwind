<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dances', function (Blueprint $table) {
            $table->foreignId('media_id')->nullable()->after('image')->constrained('media')->onDelete('set null');
        });

        // Migrer les données existantes
        $dances = DB::table('dances')->get();
        foreach ($dances as $dance) {
            if ($dance->image) {
                // Créer ou récupérer le média
                $media = DB::table('media')->where('path', 'images/danses/' . $dance->image)->first();

                if (!$media) {
                    $mediaId = DB::table('media')->insertGetId([
                        'name' => ucfirst(str_replace('.jpg', '', $dance->image)),
                        'file_name' => $dance->image,
                        'mime_type' => 'image/jpeg',
                        'path' => 'images/danses/' . $dance->image,
                        'disk' => 'public',
                        'file_size' => 0, // On ne peut pas déterminer la taille facilement
                        'collection' => 'dances',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $mediaId = $media->id;
                }

                // Mettre à jour la danse
                DB::table('dances')->where('id', $dance->id)->update(['media_id' => $mediaId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dances', function (Blueprint $table) {
            $table->dropForeign(['media_id']);
            $table->dropColumn('media_id');
        });
    }
};
