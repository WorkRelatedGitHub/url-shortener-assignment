<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShortUrlController extends Controller
{
   
    public function create()
    {
        return view('urls.create');
    }

   
    public function store(Request $request)
    {
      
        $user = Auth::user();

      
        if (! $user->canCreateShortUrls()) {
            abort(403, 'You are not authorized to create short URLs.');
        }

        $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        $shortUrl = ShortUrl::create([
            'company_id'   => $user->company_id,
            'user_id'      => $user->id,
            'original_url' => $request->original_url,
        ]);

        return back()->with('success', 'Short URL created: ' . $shortUrl->short_url);
    }

   
    public function resolve(string $code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();

       
        $shortUrl->increment('clicks');

        return redirect()->away($shortUrl->original_url);
    }
}
