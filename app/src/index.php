
<?php

$host = getenv('DB_HOST') ?: 'proxysql';

$port = getenv('DB_PORT') ?: '6033';

$db   = getenv('DB_NAME') ?: 'db_desa';

$user = getenv('DB_USER') ?: 'desa_user';

$pass = getenv('DB_PASS') ?: 'desa_pass123';



$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass, [

    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION

]);



$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("INSERT INTO layanan_warga (nama_warga, nik, jenis_layanan, keterangan) VALUES (?, ?, ?, ?)");

    $stmt->execute([$_POST['nama'], $_POST['nik'], $_POST['jenis'], $_POST['keterangan']]);

    $pesan = "Permohonan layanan berhasil dikirim dan tercatat di sistem desa.";

}



$berita = $pdo->query("SELECT * FROM berita ORDER BY tanggal DESC")->fetchAll(PDO::FETCH_ASSOC);

$layanan = $pdo->query("SELECT * FROM layanan_warga ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="id">cat << 'EOF' > ~/web-desa/proxysql/proxysql.cnf

datadir="/var/lib/proxysql"



admin_variables=

{

    admin_credentials="admin:admin"

    mysql_ifaces="0.0.0.0:6032"

}



mysql_variables=

{

    threads=2

    max_connections=1024

    interfaces="0.0.0.0:6033"

    default_schema="db_desa"

    monitor_username="monitor"

    monitor_password="monitor_password"

}



mysql_servers =

(

    {

        address="mysql"

        port=3306

        hostgroup=10

        max_connections=200

    }

)



mysql_users =

(

    {

        username="desa_user"

        password="desa_pass123"

        default_hostgroup=10

        active=1

    }

)



mysql_query_rules =

(

    {

        rule_id=1

        active=1

        match_pattern=".*"

        destination_hostgroup=10

        apply=1

    }

)

