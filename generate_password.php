<?php
// Script untuk generate password hash
echo "=== Password Hash Generator ===\n\n";

// Daftar password yang ingin di-hash
$passwords = [
    'password123',
    'mahasiswa123',
    'admin123',
    'newpassword',
    'john123',
    'jane123'
];

foreach ($passwords as $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "Password: {$password}\n";
    echo "Hash: {$hash}\n\n";
}

echo "=== Cara Pakai ===\n";
echo "1. Copy hash yang diinginkan\n";
echo "2. Update database dengan query:\n";
echo "   UPDATE users SET password = 'HASH_DISINI' WHERE username = 'USERNAME_DISINI';\n\n";
?>