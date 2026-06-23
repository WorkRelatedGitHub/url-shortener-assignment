<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
 
    public function dashboard()
    {
      
        $member = Auth::user();
        $shortUrls = ShortUrl::where('user_id', $member->id)
            ->latest()
            ->paginate(10);

        return view('member.dashboard', compact('shortUrls'));
    }
}
