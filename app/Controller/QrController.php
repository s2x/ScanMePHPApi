<?php
namespace App\Controller;

use support\Request;
use support\Response;

class QrController
{
    public function index(Request $request): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], json_encode(['status' => 'ok']));
    }
}
