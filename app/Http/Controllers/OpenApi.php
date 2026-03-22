<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Laravel CRUD API",
    version: "1.0.0",
    description: "API para la gestión de estudiantes y productos"
)]
#[OA\Server(
    url: "http://localhost:8000/api",
    description: "Servidor Local"
)]
#[OA\SecurityScheme(
    securityScheme: "ApiKeyAuth",
    type: "apiKey",
    name: "x-api-key",
    in: "header"
)]
class OpenApi
{
}
