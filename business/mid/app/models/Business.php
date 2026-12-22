<?php
require_once __DIR__ . '/../config/Database.php';

class Business
{
    public static function findByEmail($email)
    {
        $stmt = Database::connect()->prepare('SELECT * FROM businesses WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO businesses (business_name, business_type, city, address, full_name, phone, email, password_hash)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['business'], $data['type'], $data['city'], $data['address'],
            $data['name'], $data['phone'], $data['email'],
            password_hash($data['pass'], PASSWORD_DEFAULT),
        ]);
    }
}
