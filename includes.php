<?php
declare(strict_types=1);

const TASKS_FILE = __DIR__ . '/data/tasks.json';

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function load_tasks(): array {
    if (!is_file(TASKS_FILE)) {
        return [];
    }
    $json = file_get_contents(TASKS_FILE);
    if ($json === false || trim($json) === '') {
        return [];
    }
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function save_tasks(array $tasks): void {
    $json = json_encode(array_values($tasks), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents(TASKS_FILE, $json, LOCK_EX) === false) {
        http_response_code(500);
        exit('Could not save tasks. Check write permissions for the data folder.');
    }
}
