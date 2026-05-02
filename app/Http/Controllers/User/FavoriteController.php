<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favoriteItems = Favorite::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.favorites.index', compact('favoriteItems'));
    }

    public function toggle(Product $product, Request $request)
    {
        if (!Auth::check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $user = Auth::user();

        \Log::info('Favorite toggle requested', ['user_id' => $user->id, 'product_id' => $product->id]);

        $existing = Favorite::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Product removed from favorites';
            $added = false;
        } else {
            try {
                Favorite::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to create favorite entry', ['error' => $e->getMessage(), 'user_id' => $user->id, 'product_id' => $product->id]);
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Failed to add to favorites'], 500);
                }
                return back()->with('error', 'Failed to add to favorites');
            }
            $message = 'Product added to favorites';
            $added = true;
        }

        \Log::info('Favorite toggle result', ['user_id' => $user->id, 'product_id' => $product->id, 'added' => $added]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'added' => $added,
                'favorites_count' => $user->favorites()->count()
            ]);
        }

        return back()->with('success', $message);
    }

    public function destroy(Favorite $favorite, Request $request)
    {
        if ($favorite->user_id !== Auth::id()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action'
                ], 403);
            }
            return back()->with('error', 'Unauthorized action');
        }

        $favorite->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product removed from favorites',
                'favorites_count' => Auth::user()->favorites()->count()
            ]);
        }

        return back()->with('success', 'Product removed from favorites');
    }

    public function getFavoritesCount()
    {
        $count = Auth::check() ? Auth::user()->favorites()->count() : 0;

        return response()->json([
            'count' => $count
        ]);
    }
}
