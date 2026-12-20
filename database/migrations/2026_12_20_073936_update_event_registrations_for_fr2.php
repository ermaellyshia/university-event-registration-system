<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Change request Inc2: FR2 memerlukan pelajar MENGISI nama acara,
    // tarikh pendaftaran dan maklumat peserta (bukan pilih dari senarai).
    public function up(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('event_id');

            $table->string('event_name', 150)->nullable()->after('user_id');
            $table->string('student_id', 20)->nullable()->after('event_name');
            $table->text('participant_info')->nullable()->after('participant_email');
        });
    }

    public function down(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropColumn(['event_name', 'student_id', 'participant_info']);
            $table->foreignId('event_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }
};