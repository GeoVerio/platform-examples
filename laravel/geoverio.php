<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Client\ConnectionException;

Route::post('/address-suggestions', function (Request $request) {
    $query = $request->validate(['q' => 'required|string|min:3|max:200'])['q'];
    $key = config('services.geoverio.key');
    abort_unless(is_string($key) && trim($key) !== '', 503);
    try {
        $response = Http::withToken($key)->timeout(8)->withoutRedirecting()
            ->get('https://autocomplete.geoverio.com/v1/autocomplete', ['q' => $query, 'limit' => 5]);
    } catch (ConnectionException $e) {
        abort(502, 'Address service unavailable.');
    }
    abort_unless($response->ok() && is_array($response->json('suggestions')), 502);
    $labels = collect($response->json('suggestions'))->pluck('label')
        ->filter(fn ($label) => is_string($label))->take(5)->values();
    return response()->json(['rows' => $labels])->header('Cache-Control', 'private, no-store');
})->middleware(['auth', 'throttle:20,1'])->name('geoverio.addresses');
