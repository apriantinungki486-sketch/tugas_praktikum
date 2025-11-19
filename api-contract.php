<?php
$api_contract = [

    // Autentikasi user (login)
    [
        "endpoint" => "/api/v1/auth/login",
        "method" => "POST",
        "description" => "Autentikasi user menggunakan email dan password",
        "request_body" => [
            "email" => "string",
            "password" => "string",
        ],
        "response" => [
            "status" => "success",
            "token" => "string",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],

    // Menampilkan daftar user
    [
        "endpoint" => "/api/v1/users",
        "method" => "GET",
        "description" => "Menampilkan daftar semua user",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],

    // Menampilkan detail user berdasarkan ID
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "GET",
        "description" => "Menampilkan detail user berdasarkan ID",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "object user",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],

    // Menambahkan user baru
    [
        "endpoint" => "/api/v1/users",
        "method" => "POST",
        "description" => "Menambahkan data user baru",
        "request_body" => [
            "name" => "string",
            "email" => "string",
            "password" => "string",
        ],
        "response" => [
            "status" => "success",
            "message" => "User berhasil ditambahkan",
        ],
        "status_code" => 201,
        "version" => "v1"
    ],

    // Memperbarui data user
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "PUT",
        "description" => "Memperbarui data user berdasarkan ID",
        "request_body" => [
            "name" => "string",
            "email" => "string",
            "password" => "string (optional)",
        ],
        "response" => [
            "status" => "success",
            "message" => "User berhasil diperbarui",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],

    // Menghapus user
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "DELETE",
        "description" => "Menghapus data user berdasarkan ID",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "message" => "User berhasil dihapus",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],

    // Upload file
    [
        "endpoint" => "/api/v1/upload",
        "method" => "POST",
        "description" => "Mengunggah file ke server",
        "request_body" => [
            "file" => "binary",
        ],
        "response" => [
            "status" => "success",
            "message" => "File berhasil diunggah",
            "url" => "string (path file)",
        ],
        "status_code" => 201,
        "version" => "v1"
    ],

    // Mengecek status API
    [
        "endpoint" => "/api/v1/health",
        "method" => "GET",
        "description" => "Menampilkan status API (health check)",
        "request_body" => [],
        "response" => [
            "status" => "ok",
            "message" => "API berjalan normal",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],

    // Menampilkan versi API
    [
        "endpoint" => "/api/v1/version",
        "method" => "GET",
        "description" => "Menampilkan versi API yang sedang digunakan",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "version" => "v1.0.0",
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
];

header('Content-Type: application/json');
echo json_encode($api_contract, JSON_PRETTY_PRINT);
?>