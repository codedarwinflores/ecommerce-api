<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="E-commerce API - Documentación",
 *     version="1.0.0",
 *     description="API RESTful segura para un e-commerce básico: clientes, catálogo de productos, órdenes de compra y pagos con Stripe. Desarrollada con Laravel 12, autenticación JWT y documentada con Swagger/OpenAPI.",
 *     @OA\Contact(name="Darwin - DF", email="soporte@DF.example.com")
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Servidor de la API"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Ingresar el token JWT obtenido en /api/auth/login o /api/auth/register."
 * )
 *
 * @OA\Tag(name="Autenticación", description="Registro, login, logout y refresco de tokens JWT")
 * @OA\Tag(name="Productos", description="Catálogo de productos (CRUD)")
 * @OA\Tag(name="Órdenes", description="Creación y consulta de órdenes de compra")
 * @OA\Tag(name="Pagos", description="Procesamiento de pagos mediante Stripe")
 *
 * @OA\Schema(
 *     schema="ErrorResponse",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Ocurrió un error."),
 *     @OA\Property(property="errors", type="object", nullable=true)
 * )
 */
abstract class Controller
{
    //
}
