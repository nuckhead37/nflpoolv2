<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $users = [
            ['name' => 'Alex', 'email' => 'clive.williams1973@gmail.com', 'password' => 'R4id3rNAt1on', 'winner_image' => 'images/raiders_winner.png']
        ];
        $thisUser = User::create([
            'name' => $user['name'],
            'email' => $user['email'],
            'password' => Hash::make($user['password']),
            'email_verified_at' => NOW()
        ]);

        $thisUser->givePermissionTo(
            [
                'make picks'
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $thisUser = User::where('email', 'clive.williams1973@gmail.com')->first();
        if ($thisUser) {
            DB::statement("SET FOREIGN_KEY_CHECKS = 0");
            DB::statement("DELETE FROM users WHERE id = " . $thisUser->id);
            DB::statement("SET FOREIGN_KEY_CHECKS = 1");
        }
    }
};
