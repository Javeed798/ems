<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management System API Documentation</title>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/swagger-ui-dist@5.9.0/swagger-ui.css" />
    <link rel="icon" type="image/png" href="https://unpkg.com/swagger-ui-dist@5.9.0/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="https://unpkg.com/swagger-ui-dist@5.9.0/favicon-16x16.png" sizes="16x16" />
    <style>
        html {
            box-sizing: border-box;
            overflow: -moz-scrollbars-vertical;
            overflow-y: scroll;
        }
        *, *:before, *:after {
            box-sizing: inherit;
        }
        body {
            margin: 0;
            background: #fafafa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        
        /* Custom styling for professional look */
        .swagger-ui .topbar {
            background-color: #1f2937;
            border-bottom: 3px solid #3b82f6;
        }
        
        .swagger-ui .topbar .download-url-wrapper {
            display: none;
        }
        
        .swagger-ui .info {
            margin: 50px 0;
        }
        
        .swagger-ui .info .title {
            color: #1f2937;
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .swagger-ui .info .description {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
        }
        
        .swagger-ui .scheme-container {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .swagger-ui .opblock.opblock-get {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.1);
        }
        
        .swagger-ui .opblock.opblock-post {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }
        
        .swagger-ui .opblock.opblock-put {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.1);
        }
        
        .swagger-ui .opblock.opblock-delete {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }
        
        .custom-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .custom-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .custom-header p {
            margin: 10px 0 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .api-info {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin: 20px auto;
            max-width: 1200px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .feature-card {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        
        .feature-card h3 {
            color: #1f2937;
            margin-bottom: 10px;
        }
        
        .feature-card p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .endpoint-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin: 2px;
        }
        
        .badge-get { background: #dcfce7; color: #166534; }
        .badge-post { background: #dbeafe; color: #1e40af; }
        .badge-put { background: #fef3c7; color: #92400e; }
        .badge-delete { background: #fecaca; color: #991b1b; }
    </style>
</head>
<body>
    <div class="custom-header">
        <h1>🎯 Event Management System API</h1>
        <p>Professional REST API for Event & Attendee Management with Timezone Support</p>
    </div>

    <div class="api-info">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #1f2937; margin-bottom: 15px;">API Features</h2>
            <p style="color: #6b7280; font-size: 16px; max-width: 600px; margin: 0 auto;">
                A comprehensive REST API built with Laravel for managing events and attendees. 
                Features timezone conversion, pagination, validation, and professional error handling.
            </p>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <h3>🌍 Timezone Support</h3>
                <p>Full timezone conversion support. Create events in any timezone and view them in any other timezone automatically.</p>
            </div>
            <div class="feature-card">
                <h3>📊 Pagination</h3>
                <p>Built-in pagination for all list endpoints with customizable page sizes and comprehensive metadata.</p>
            </div>
            <div class="feature-card">
                <h3>✅ Validation</h3>
                <p>Comprehensive request validation with detailed error messages and proper HTTP status codes.</p>
            </div>
            <div class="feature-card">
                <h3>🎫 Event Management</h3>
                <p>Full CRUD operations for events with capacity management and availability tracking.</p>
            </div>
            <div class="feature-card">
                <h3>👥 Attendee System</h3>
                <p>Complete attendee registration system with confirmation status and detailed information.</p>
            </div>
            <div class="feature-card">
                <h3>🔄 Real-time Updates</h3>
                <p>Live capacity updates and registration status changes with immediate API responses.</p>
            </div>
        </div>

        <div style="margin: 30px 0; text-align: center;">
            <h3 style="color: #1f2937; margin-bottom: 15px;">Available Endpoints</h3>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 8px;">
                <span class="endpoint-badge badge-get">GET /events</span>
                <span class="endpoint-badge badge-post">POST /events</span>
                <span class="endpoint-badge badge-get">GET /events/{id}</span>
                <span class="endpoint-badge badge-put">PUT /events/{id}</span>
                <span class="endpoint-badge badge-delete">DELETE /events/{id}</span>
                <span class="endpoint-badge badge-post">POST /events/{event_id}/register</span>
                <span class="endpoint-badge badge-get">GET /events/{event_id}/attendees</span>
                <span class="endpoint-badge badge-get">GET /events/{event_id}/attendees/{attendee_id}</span>
                <span class="endpoint-badge badge-put">PUT /events/{event_id}/attendees/{attendee_id}</span>
                <span class="endpoint-badge badge-delete">DELETE /events/{event_id}/attendees/{attendee_id}</span>
                <span class="endpoint-badge badge-post">POST /events/{event_id}/attendees/{attendee_id}/confirm</span>
            </div>
        </div>

        <div style="background: #f0f9ff; border: 1px solid #0ea5e9; border-radius: 8px; padding: 20px; margin: 20px 0;">
            <h4 style="color: #0c4a6e; margin: 0 0 10px 0;">🚀 Quick Start</h4>
            <p style="color: #075985; margin: 0; font-size: 14px;">
                <strong>Base URL:</strong> <code>{{ url('/api') }}</code><br>
                <strong>Content-Type:</strong> <code>application/json</code><br>
                <strong>Response Format:</strong> JSON with consistent structure
            </p>
        </div>
    </div>

    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5.9.0/swagger-ui-bundle.js"></script>
    <script src="https://unpkg.com/swagger-ui-dist@5.9.0/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function() {
            const ui = SwaggerUIBundle({
                url: '{{ url("/api/api-docs.json") }}',
                dom_id: '#swagger-ui',
                deepLinking: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                plugins: [
                    SwaggerUIBundle.plugins.DownloadUrl
                ],
                layout: "StandaloneLayout",
                defaultModelsExpandDepth: 1,
                defaultModelExpandDepth: 1,
                docExpansion: "list",
                filter: true,
                showRequestHeaders: true,
                showCommonExtensions: true,
                tryItOutEnabled: true
            });
        };
    </script>
</body>
</html>
