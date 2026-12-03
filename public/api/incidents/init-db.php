<?php declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
try {
    require_once __DIR__ . '/../../../src/db_connection.php';
    $pdo = getDatabaseConnection();

    $sql = "
    CREATE EXTENSION IF NOT EXISTS postgis;

    CREATE TABLE IF NOT EXISTS public.emergency_incidents (
        incident_id SERIAL PRIMARY KEY,
        emergency_type VARCHAR(100) NOT NULL,
        description TEXT NOT NULL,
        persons_affected INTEGER NOT NULL DEFAULT 0,
        latitude DOUBLE PRECISION NOT NULL,
        longitude DOUBLE PRECISION NOT NULL,
        gps_accuracy DOUBLE PRECISION,
        geom GEOMETRY(Point, 4326) NOT NULL,
        status VARCHAR(50) NOT NULL DEFAULT 'reported',
        reported_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
    );

    CREATE INDEX IF NOT EXISTS idx_emergency_incidents_geom ON public.emergency_incidents USING GIST (geom);
    CREATE INDEX IF NOT EXISTS idx_emergency_incidents_status ON public.emergency_incidents (status);
    CREATE INDEX IF NOT EXISTS idx_emergency_incidents_reported_at ON public.emergency_incidents (reported_at DESC);
    ";

    $pdo->exec($sql);

    echo json_encode(['success' => true, 'message' => 'Table emergency_incidents created successfully!']);
} catch (Throwable $e) {
    error_log('INIT DB error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
