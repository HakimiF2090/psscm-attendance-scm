<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageImage;

class HomeController extends Controller
{
    /**
     * Display the public portal homepage.
     */
    public function index()
    {
        // Default legacy fallback images if DB table is empty
        $defaultImages = [
            'main_group' => 'Image/homepage_uploads/main_group_1781158862.png',
            'card1' => 'Image/homepage_uploads/card1_1781158869.jpg',
            'card2' => 'Image/homepage_uploads/card2_1781158877.jpg',
            'card3' => 'Image/homepage_uploads/card3_1781158882.jpg',
            'card4' => 'Image/homepage_uploads/card4_1781158896.jpg',
            'card5' => 'Image/homepage_uploads/card5_1782445727.jpg',
            'card6' => '',
        ];

        $homepageImages = $defaultImages;

        try {
            // Retrieve uploaded images from database
            $dbImages = HomepageImage::all()->pluck('image_path', 'image_key')->toArray();
            
            foreach ($homepageImages as $key => $defaultPath) {
                if (isset($dbImages[$key]) && !empty($dbImages[$key])) {
                    $homepageImages[$key] = $dbImages[$key];
                }
            }
        } catch (\Exception $e) {
            // Fallback to default arrays if query fails
        }

        return view('home', compact('homepageImages'));
    }

    /**
     * Display the About PSSCM page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the Academic/Team Credits page.
     */
    public function credit()
    {
        return view('credit');
    }
}
