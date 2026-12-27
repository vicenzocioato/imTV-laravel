<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ReviewController extends Controller
{
    public function getById($id)
    {
        $reviews = Review::with('user:id,nome')
            ->where('filme_id', $id)
            ->latest()
            ->get();

        return response()->json($reviews);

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

        $review = Review::find($id);
        $user_id = Auth::user()->id;

        if ($user_id != $review->user_id) {
            return response()->json(['erro' => '401', 'msg' => 'não autorizado']);
        }
        if (!$review) {
            return response()->json(['erro' => '404', 'msg' => 'não encontrado']);
        }



    }

    public function delete($id)
    {

        $review = Review::find($id);
        $user_id = Auth::user()->id;

        if ($user_id != $review->user_id) {
            return response()->json(['erro' => '401', 'msg' => 'não autorizado']);
        }
        if (!$review) {
            return response()->json(['erro' => '404', 'msg' => 'não encontrado']);
        }

    }

    public function populares(){

        $tmdb = fn () => Http::withToken(config('services.tmdb.token'))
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


}
