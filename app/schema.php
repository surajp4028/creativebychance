<?php
declare(strict_types=1);

require_once __DIR__.'/studio-defaults.php';
require_once __DIR__.'/portfolio-import.php';

// The initial hosting schema is also used to write portable MySQL snapshots.
function studio_tables(bool $mysql): array {
    $id = $mysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    return [
        'settings'=>'setting_key VARCHAR(64) PRIMARY KEY, value TEXT NOT NULL',
        'admins'=>'id INTEGER PRIMARY KEY, username VARCHAR(100) NOT NULL UNIQUE, hash VARCHAR(255) NOT NULL',
        'entries'=>"id $id, kind VARCHAR(20) NOT NULL, title VARCHAR(200) NOT NULL, category VARCHAR(100) NOT NULL, description TEXT NOT NULL, image VARCHAR(255) NOT NULL, video VARCHAR(255) NOT NULL DEFAULT '', url TEXT NOT NULL, position INTEGER NOT NULL, published INTEGER NOT NULL, deliverables TEXT NULL, slug VARCHAR(180) NULL",
        'media'=>"id $id, label VARCHAR(200) NOT NULL, path VARCHAR(255) NOT NULL UNIQUE, mime VARCHAR(80) NOT NULL",
        'enquiries'=>"id $id, name VARCHAR(120) NOT NULL, email VARCHAR(254) NOT NULL, service VARCHAR(200) NOT NULL, message TEXT NOT NULL, created_at VARCHAR(32) NOT NULL",
    ];
}
function studio_table_suffix(bool $mysql): string {
    return $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
}
function migrate_studio_baseline(PDO $db, bool $mysql): void {
    foreach (studio_tables($mysql) as $name=>$columns) {
        $db->exec("CREATE TABLE IF NOT EXISTS $name ($columns)".studio_table_suffix($mysql));
    }
    $fields = $mysql ? $db->query('SHOW COLUMNS FROM entries')->fetchAll(PDO::FETCH_COLUMN)
        : array_column($db->query('PRAGMA table_info(entries)')->fetchAll(), 'name');
    foreach (['video'=>"VARCHAR(255) NOT NULL DEFAULT ''", 'deliverables'=>'TEXT NULL', 'slug'=>'VARCHAR(180) NULL'] as $field=>$type) {
        if (!in_array($field,$fields,true)) $db->exec("ALTER TABLE entries ADD COLUMN $field $type");
    }
    if (!$mysql || !$db->query("SHOW INDEX FROM entries WHERE Key_name='entry_slug_unique'")->fetch()) {
        $db->exec('CREATE UNIQUE INDEX '.($mysql?'':'IF NOT EXISTS ').'entry_slug_unique ON entries(kind,slug)');
    }
    backfill_slugs();
    if ($db->query('SELECT COUNT(*) FROM settings')->fetchColumn() && !$db->query("SELECT setting_key FROM settings WHERE setting_key='whatsapp'")->fetchColumn()) {
        $db->exec("INSERT INTO settings(setting_key,value) VALUES('whatsapp','')");
    }
}
function migrate_studio(PDO $db): void {
    // Append a new numbered, retryable step for each release that changes the schema.
    $steps = [1=>'migrate_studio_baseline', 2=>'update_studio_contact', 3=>'import_portfolio_boards'];
    $mysql = $db->getAttribute(PDO::ATTR_DRIVER_NAME)==='mysql';
    try {
        $applied = $db->query('SELECT version FROM cbc_schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
        if (!array_diff(array_keys($steps),$applied)) return;
    } catch (PDOException $e) {
        $missing = $mysql ? $e->getCode()==='42S02' : str_contains($e->getMessage(),'no such table: cbc_schema_migrations');
        if (!$missing) throw $e;
    }
    if ($mysql) {
        $lockName = 'cbc.schema.'.substr(hash('sha256',(string)$db->query('SELECT DATABASE()')->fetchColumn()),0,40);
        $lock = $db->prepare('SELECT GET_LOCK(?,30)');
        $lock->execute([$lockName]);
        if ((int)$lock->fetchColumn() !== 1) throw new RuntimeException('Database upgrade is busy. Retry shortly.');
    } else {
        $db->exec('BEGIN IMMEDIATE');
    }
    try {
        $db->exec('CREATE TABLE IF NOT EXISTS cbc_schema_migrations (version INTEGER PRIMARY KEY)'.studio_table_suffix($mysql));
        $applied = $db->query('SELECT version FROM cbc_schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
        foreach (array_diff_key($steps,array_flip($applied)) as $version=>$step) {
            // A hosting request can arrive before the first SQL import.
            if ($version===2 && !$db->query("SELECT COUNT(*) FROM settings WHERE setting_key='site_name'")->fetchColumn()) break;
            $step($db,$mysql);
            $db->prepare('INSERT INTO cbc_schema_migrations (version) VALUES (?)')->execute([$version]);
        }
        if (!$mysql) $db->exec('COMMIT');
    } catch (Throwable $e) {
        if (!$mysql) $db->exec('ROLLBACK');
        throw $e;
    } finally {
        if ($mysql) $db->prepare('SELECT RELEASE_LOCK(?)')->execute([$lockName]);
    }
}
