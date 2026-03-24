<?php
require_once 'includes/db.php';

$admin = fetch_single("SELECT user_id, email, role, status FROM users WHERE role='admin'");
echo "Admin user:\n";
print_r($admin);

echo "\nAll users:\n";
$all = fetch_all("SELECT user_id, email, role, status FROM users");
print_r($all);
