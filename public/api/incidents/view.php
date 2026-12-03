<?php declare(strict_types=1);
/**
 * MDRRMO Emergency Reporting API
 * GET /api/incidents/view.php?id=1
 * Returns one emergency report from public.emergency_incidents
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://mdrrmo-emergency-uyf0.hatchable.site');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

function respond(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    // Use the SAME connection file as create.php
    require_once __DIR__ . '/../../../src/db_connection.php';

    if (!function_exists('getDatabaseConnection')) {
        throw new RuntimeException('Database connection helper was not loaded.');
    }

    if (!isset($_GET['id'])) {
        respond(400, [
            'success' => false,
            'message' => 'Incident ID is required.'
        ]);
    }

    $id = (int) $_GET['id'];

    if ($id <= 0) {
        respond(400, [
            'success' => false,
            'message' => 'Invalid Incident ID.'
        ]);
    }

    $pdo = getDatabaseConnection();

    $sql = " SELECT
                incident_id,
                emergency_type,
                description,
                persons_affected,
                latitude,
                longitude,
                gps_accuracy,
                ST_AsGeoJSON(geom) AS geom,
                status,
                reported_at,
                updated_at
            FROM public.emergency_incidents
            WHERE incident_id = :id ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $incident = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$incident) {
        respond(404, [
            'success' => false,
            'message' => 'Incident not found.'
        ]);
    }

    respond(200, [
        'success' => true,
        'data' => $incident
    ]);

} catch (Throwable $e) {
    error_log('MDRRMO view incident API error: ' . get_class($e) . ': ' . $e->getMessage());
    respond(500, [
        'success' => false,
        'message' => 'Unable to retrieve incident report. Check the Render server logs.'
    ]);
}
