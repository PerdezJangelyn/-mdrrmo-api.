# Libagon MDRRMO Backend API & GIS Assets.

PHP 8.3 + PostgreSQL API and QGIS-exported GeoJSON layers for Libagon, Southern Leyte.

## Render Deployment
1. Create a **PostgreSQL** database on Render and copy its Internal/External Connection String.
2. Create a **Web Service** from `PerdezJangelyn/-mdrrmo-api.` using the `Dockerfile`.
3. Add environment variable `DATABASE_URL` with your PostgreSQL connection string.
4. Tables (`public.emergency_incidents` and `public.incident_photos`) are created automatically on first request.

## Endpoints
- `GET /` — API health status (`?db=check` for safe database diagnostics)
- `POST /api/incidents/create.php` — Submit incident (`emergency_type`, `description`, `persons_affected`, `latitude`, `longitude`, optional `gps_accuracy`, optional `photo`)
- `GET /api/incidents/list.php` — List recent incidents with photo metadata
- `GET /api/incidents/view.php?id=<id>` — Single incident details with photo metadata
- `GET /api/incidents/photo.php?id=<id>` — Stream stored incident photo (`BYTEA`)
- `GET /gis/libagon_*.geojson` — 9 Libagon QGIS GeoJSON layers
