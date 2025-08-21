<?php
try {
    $db = new PDO("pgsql:host=localhost;port=5432;dbname=latihan", "postgres", "123");
    echo "✅ Koneksi sukses ke PostgreSQL!";
} catch (PDOException $e) {
    echo "❌ Gagal konek: " . $e->getMessage();
}
