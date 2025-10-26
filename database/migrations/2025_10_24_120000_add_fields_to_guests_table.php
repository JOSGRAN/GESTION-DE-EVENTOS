<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->string('tipo_invitado', 20)->default('Familiar')->after('email'); // Familiar|Amigo|Otro
            $table->string('lado_pareja', 20)->nullable()->after('tipo_invitado'); // Novio|Novia
            $table->string('parentesco', 50)->nullable()->after('lado_pareja'); // Padre|Madre|Hermano|Tío|Primo|Amigo
            $table->text('mensaje_personalizado')->nullable()->after('estado_invitacion');
            $table->string('invitation_image_path')->nullable()->after('mensaje_personalizado');
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['tipo_invitado','lado_pareja','parentesco','mensaje_personalizado','invitation_image_path']);
        });
    }
};