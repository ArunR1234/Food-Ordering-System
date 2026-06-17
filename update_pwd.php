<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\users::where('email', 'c@gmail.com')->first();
if ($user) {
    $user->password = Hash::make('123456');
    $user->save();
    echo "Password updated successfully\n";
} else {
    echo "User not found\n";
}
