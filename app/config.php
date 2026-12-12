<?php

function getDatabaseConnection(): PDO
{
    $databasePath = __DIR__ . '/../database/gargote.sqlite';

    $db = new PDO('sqlite:' . $databasePath);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Active les clés étrangères SQLite
    $db->exec('PRAGMA foreign_keys = ON');

    return $db;
}