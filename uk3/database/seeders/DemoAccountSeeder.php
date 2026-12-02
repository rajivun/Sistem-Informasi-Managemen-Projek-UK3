<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;

// Aman dijalankan berulang kali di production: hanya membuat/memperbarui 2 akun demo.
class DemoAccountSeeder extends Seeder {
    public function run(): void {
        foreach ([['bph@uk3.test', 'Pengurus BPH (Demo)', 'bph', 'Kepemimpinan'], ['staff@uk3.test', 'Staf (Demo)', 'staf', 'Kominfo']] as [$e, $n, $r, $d])
            User::updateOrCreate(['email' => $e], ['name' => $n, 'password' => 'password', 'role' => $r, 'department' => $d]);
    }
}
