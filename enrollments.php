<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes_lib.php';

require_role('member');                 // 1. quem pode ver isto?
$db   = open_gym_database();
$user = current_user();

// 2. ler parâmetros do URL (?day=2026-12-01) e validar
$day = $_GET['day'] ?? date('Y-m-d');

// 3. consultar a BD (sempre prepare + execute, nunca concatenar variáveis)
$stmt = $db->prepare('SELECT ... FROM Class_session WHERE ... AND date_start >= ?');
$stmt->execute([$start_of_day]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$flash = take_flash();                  // 4. mensagem da ação anterior

require __DIR__ . '/templates/header_tpl.php';
require __DIR__ . '/templates/enrollments_tpl.php';
require __DIR__ . '/templates/footer_tpl.php'; ?>