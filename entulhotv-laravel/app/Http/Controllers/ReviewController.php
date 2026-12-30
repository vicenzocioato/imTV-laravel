<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ReviewController extends Controller
{
    public function getById(Request $request)
    {
        $id = $request->validate(['id' => ['required', 'regex:/^(tt\d+|\d+)$/']])['id'];

        $tmdb = Http::withToken(config('services.tmdb.token'))
            ->baseUrl('https://api.themoviedb.org/3');

        $filme = str_starts_with($id, 'tt')
            ? $tmdb->get("/find/{$id}", ['external_source' => 'imdb_id', 'language' => 'pt-BR'])
                ->json('movie_results.0')
            : $tmdb->get("/movie/{$id}", ['language' => 'pt-BR'])->json();

        abort_if(empty($filme['title']), 404, 'Filme não encontrado');

        $reviews = Review::with('user:id,nome')
            ->where('filme_id', $id)
            ->latest()
            ->get();

        $minha = $reviews->firstWhere('user_id', Auth::id());

        return view('reviews.show', compact('filme', 'reviews', 'minha', 'id'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'filme_id' => ['required', 'regex:/^(tt\d+|\d+)$/'],
            'estrelas' => ['required', 'integer', 'between:1,5'],
            'texto' => ['required', 'string', 'max:1000'],
        ]);

        $review = Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'filme_id' => $dados['filme_id']],
            ['estrelas' => $dados['estrelas'], 'texto' => $dados['texto']]
        );

        return response()->json($review);
    }

    public function edit(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        abort_if($review->user_id !== $request->user()->id, 403);

        $review->update($request->validate([
            'estrelas' => ['required', 'integer', 'between:1,5'],
            'texto' => ['required', 'string', 'max:1000'],
        ]));

        return response()->json($review);
    }

    public function delete(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        abort_if($review->user_id !== $request->user()->id, 403);

        $review->delete();

        return response()->json(['ok' => true]);
    }

    public function populares()
    {

        $tmdb = fn() => Http::withToken(config('services.tmdb.token'))
            ->baseUrl('https://api.themoviedb.org/3');

        $populares = $tmdb()->get('/movie/popular', ['language' => 'pt-BR'])
            ->json('results', []);

        $filmes = [];

        foreach ($populares as $filme) {
            $imdbId = $tmdb()->get("/movie/{$filme['id']}/external_ids")->json('imdb_id');

            if ($imdbId) {
                $filmes[] = [...$filme, 'imdb_id' => $imdbId];
            }

            if (count($filmes) === 9) {
                break;
            }
        }

        return view('reviews.explore', compact('filmes'));
    }

    public function getMine()
    {

        $id = Auth::user()->id;
        $reviews = Review::where('user_id', $id)->get();
    }

}