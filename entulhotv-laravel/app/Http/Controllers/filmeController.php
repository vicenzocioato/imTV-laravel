<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class filmeController extends Controller
{
    public function watch(Request $request)
    {
        $id = $request->validate([
            'id' => ['required', 'regex:/^(tt\d+|\d+)$/'],
        ])['id'];

        $tmdb = Http::withToken(config('services.tmdb.token'))
            ->baseUrl('https://api.themoviedb.org/3');

        if (str_starts_with($id, 'tt')) {
            $filme = $tmdb->get("/find/$id", [
                'external_source' => 'imdb_id',
                'language' => 'pt-BR',
            ])->json('movie_results.0');
        } else {
            $resposta = $tmdb->get("/movie/$id", ['language' => 'pt-BR']);
            $filme = $resposta->successful() ? $resposta->json() : null;
        }

        $review = Review::where('user_id', Auth::id())
            ->where('filme_id', $id)
            ->first();

        return view('feed.stream', compact('id', 'filme', 'review'));
    }

    public function reviews(Request $request)
    {

    }
}