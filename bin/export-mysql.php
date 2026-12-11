<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../app/bootstrap.php';

// A first-install snapshot for phpMyAdmin. Keep IDs, slugs and password hashes verbatim.
$db = db();
$db->beginTransaction();
try {
    $tables = studio_tables(true);
    $sql = "-- Creative by Chance | MySQL / MariaDB first-install snapshot\n"
        ."-- Select the site's database in phpMyAdmin before importing.\n"
        ."-- Data is copied only when all five application tables are empty.\nSET NAMES utf8mb4;\n";
    foreach ($tables as $table=>$columns) {
        if ($table==='entries') $columns .= ', UNIQUE KEY entry_slug_unique (kind,slug)';
        $sql .= "CREATE TABLE IF NOT EXISTS `$table` ($columns)".studio_table_suffix(true).";\n";
    }
    $empty = array_map(fn($t)=>"NOT EXISTS (SELECT 1 FROM `$t`)",array_keys($tables));
    $sql .= "\nSTART TRANSACTION;\nSET @cbc_import_empty = ".implode(' AND ',$empty).";\n";
    foreach ($tables as $table=>$_) {
        $order = $table==='settings' ? 'setting_key' : 'id';
        foreach ($db->query("SELECT * FROM `$table` ORDER BY $order") as $row) {
            $columns = implode(', ',array_map(fn($k)=>'`'.str_replace('`','``',$k).'`',array_keys($row)));
            $values = array_map(static function ($v): string {
                if ($v===null) return 'NULL';
                if (is_int($v)) return (string)$v;
                // Hex is independent of SQL modes for backslashes and control bytes.
                if (preg_match('/[\\\\\\x00-\\x1F\\x7F]/',$v)) return "UNHEX('".bin2hex($v)."')";
                return "'".str_replace("'","''",$v)."'";
            },array_values($row));
            $sql .= "INSERT INTO `$table` ($columns) SELECT ".implode(', ',$values)." WHERE @cbc_import_empty = 1;\n";
        }
    }
    $db->commit();
    echo $sql."COMMIT;\n";
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    throw $e;
}
