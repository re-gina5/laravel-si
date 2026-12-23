<?php

namespace App\Http\Controllers;

use App\Services\ExternalPostService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExternalPostController extends Controller
{
    public function index(Request $request, ExternalPostService $service): View
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer', 'between:1,10'],
        ]);

        $userId = isset($validated['user_id'])
            ? (int) $validated['user_id']
            : null;

        $result = $service->all($userId);

        return view('external-posts.index', [
            'posts' => $result['ok'] ? $result['data'] : [],
            'error' => $result['message'],
            'userId' => $userId,
        ]);
    }

    public function show(int $id, ExternalPostService $service): View
    {
        $result = $service->find($id);

        abort_if($result['status'] === 404, 404);

        return view('external-posts.show', [
            'post' => $result['data'],
            'error' => $result['message'],
        ]);
    }
}