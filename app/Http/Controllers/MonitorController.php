<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class MonitorController extends Controller
{
    public function index(): Response
    {
        $clients = Client::query()
            ->orderBy('email')
            ->get(['id', 'email']);

        return Inertia::render('HomePage', [
            'clients' => $clients,
        ]);
    }

    public function websites(Client $client): JsonResponse
    {
        $websites = $client->activeWebsites()->get(['id', 'url']);

        return response()->json($websites);
    }
}
