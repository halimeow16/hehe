<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require 'config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);

        if (($input['action'] ?? '') !== 'record') {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            exit();
        }

        $sessionId = trim($input['session_id'] ?? '');
        $command = strtoupper(trim($input['command'] ?? ''));
        $speed = (int)($input['speed'] ?? 230);
        $delayMs = max(0, (int)($input['delay_ms'] ?? 0));
        $allowedCommands = ['UP', 'DOWN', 'LEFT', 'RIGHT', 'STOP'];

        if ($sessionId === '' || !in_array($command, $allowedCommands, true)) {
            http_response_code(422);
            echo json_encode(['error' => 'Invalid movement']);
            exit();
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'INSERT INTO movement_sessions (session_id, user_id) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE updated_at = current_timestamp()'
        );
        $stmt->execute([$sessionId, $_SESSION['user_id'] ?? null]);

        $stmt = $pdo->prepare(
            'INSERT INTO movement_steps (session_id, command, speed, delay_ms) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$sessionId, $command, $speed, $delayMs]);

        $pdo->commit();

        echo json_encode(['ok' => true]);
        exit();
    }

    if ($method === 'GET' && ($_GET['action'] ?? '') === 'latest') {
        $stmt = $pdo->prepare(
            'SELECT session_id FROM movement_sessions WHERE user_id = ? ORDER BY updated_at DESC, id DESC LIMIT 1'
        );
        $stmt->execute([$_SESSION['user_id'] ?? null]);
        $session = $stmt->fetch();

        if (!$session) {
            echo json_encode(['movements' => []]);
            exit();
        }

        $stmt = $pdo->prepare(
            'SELECT command, speed, delay_ms FROM movement_steps WHERE session_id = ? ORDER BY id ASC'
        );
        $stmt->execute([$session['session_id']]);

        echo json_encode([
            'session_id' => $session['session_id'],
            'movements' => $stmt->fetchAll()
        ]);
        exit();
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);
    echo json_encode(['error' => 'Movement API failed']);
}
?>
