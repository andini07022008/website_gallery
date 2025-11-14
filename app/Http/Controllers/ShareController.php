<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function share(Gallery $gallery, $platform)
    {
        $url = route('gallery.show', $gallery);
        $title = $gallery->title;
        $description = $gallery->description;
        
        switch ($platform) {
            case 'facebook':
                $shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($url);
                break;
            case 'twitter':
                $shareUrl = 'https://twitter.com/intent/tweet?url=' . urlencode($url) . '&text=' . urlencode($title);
                break;
            case 'whatsapp':
                $shareUrl = 'https://wa.me/?text=' . urlencode($title . ' - ' . $url);
                break;
            case 'telegram':
                $shareUrl = 'https://t.me/share/url?url=' . urlencode($url) . '&text=' . urlencode($title);
                break;
            case 'copy':
                return response()->json([
                    'success' => true,
                    'url' => $url,
                    'message' => 'Link berhasil disalin ke clipboard!'
                ]);
            default:
                return redirect()->back()->with('error', 'Platform share tidak valid.');
        }
        
        return redirect($shareUrl);
    }
}