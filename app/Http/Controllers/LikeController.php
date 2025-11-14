<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Gallery;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Gallery $gallery)
    {
        $ipAddress = $request->ip();
        
        $existingLike = Like::where('gallery_id', $gallery->id)
            ->where('ip_address', $ipAddress)
            ->first();

        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $liked = false;
        } else {
            // Like
            Like::create([
                'gallery_id' => $gallery->id,
                'ip_address' => $ipAddress,
                'user_agent' => $request->userAgent(),
            ]);
            $liked = true;
        }

        $likesCount = $gallery->likesCount();

        if ($request->ajax()) {
            return response()->json([
                'liked' => $liked,
                'likesCount' => $likesCount,
                'message' => $liked ? 'Gallery disukai!' : 'Like dihapus!'
            ]);
        }

        return back()->with('success', $liked ? 'Gallery disukai!' : 'Like dihapus!');
    }
}
