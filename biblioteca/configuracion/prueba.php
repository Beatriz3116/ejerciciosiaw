<?php
require __DIR__ . '/conexion.php';
echo 'Conectado a MySQL ' . conectar()->query('SELECT VERSION()')->fetchColumn();