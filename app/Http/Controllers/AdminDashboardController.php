<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Intake;
use App\Models\Batch;
use App\Models\TrainingClass;
use App\Models\HomepageImage;

class AdminDashboardController extends Controller
{
    /**
     * The defined homepage image slots matching the legacy system.
     *
     * @var array<string, string>
     */
    private array $slots = [
        'main_group' => 'Main Committee Image',
        'card1'      => 'Profile Card 1',
        'card2'      => 'Profile Card 2',
        'card3'      => 'Profile Card 3',
        'card4'      => 'Profile Card 4',
        'card5'      => 'Profile Card 5',
        'card6'      => 'Profile Card 6',
    ];

    /**
     * Default fallback images that were copied from the legacy project.
     * These must never be deleted, only overridden in the database record.
     *
     * @var array<string>
     */
    private array $protectedImages = [
        'Image/homepage_uploads/main_group_1781158862.png',
        'Image/homepage_uploads/card1_1781158869.jpg',
        'Image/homepage_uploads/card2_1781158877.jpg',
        'Image/homepage_uploads/card3_1781158882.jpg',
        'Image/homepage_uploads/card4_1781158896.jpg',
        'Image/homepage_uploads/card5_1782445727.jpg',
    ];

    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Summary counts
        $totalUsers    = User::count();
        $totalStudents = Student::count();
        $totalIntakes  = Intake::count();
        $totalBatches  = Batch::count();
        $totalClasses  = TrainingClass::count();

        // Build the images array from DB, falling back to empty string per slot
        $images = [];
        foreach ($this->slots as $key => $title) {
            $images[$key] = ['title' => $title, 'image_path' => ''];
        }

        try {
            $dbImages = HomepageImage::all();
            foreach ($dbImages as $img) {
                if (isset($images[$img->image_key])) {
                    $images[$img->image_key]['image_path'] = $img->image_path;
                }
            }
        } catch (\Exception $e) {
            // Silently fall back to empty image paths if table is missing
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalStudents',
            'totalIntakes',
            'totalBatches',
            'totalClasses',
            'images',
        ));
    }

    /**
     * Handle homepage image uploads.
     */
    public function updateImage(Request $request)
    {
        $imageKey = $request->input('image_key', '');

        if (!array_key_exists($imageKey, $this->slots)) {
            return back()->with('image_error', 'Invalid image slot.');
        }

        $request->validate([
            'image' => ['required', 'image', 'max:5120'], // max 5MB in kilobytes
        ], [
            'image.required' => 'Please choose an image to upload.',
            'image.image'    => 'Only image files (JPG, PNG, WEBP, GIF) are allowed.',
            'image.max'      => 'Image size must not exceed 5MB.',
        ]);

        $file = $request->file('image');

        // Build a unique timestamped filename
        $extension   = $file->getClientOriginalExtension();
        $newFileName = $imageKey . '_' . time() . '.' . $extension;
        $uploadDir   = public_path('Image/homepage_uploads');
        $publicPath  = 'Image/homepage_uploads/' . $newFileName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Retrieve the existing record to delete the old physical file
        $existing = HomepageImage::where('image_key', $imageKey)->first();

        if ($existing && !empty($existing->image_path)) {
            $this->deleteImageFile($existing->image_path);
        }

        // Move the new uploaded file
        $file->move($uploadDir, $newFileName);

        // Upsert the database record
        HomepageImage::updateOrCreate(
            ['image_key' => $imageKey],
            ['title' => $this->slots[$imageKey], 'image_path' => $publicPath]
        );

        return back()->with('image_success', $this->slots[$imageKey] . ' updated successfully.');
    }

    /**
     * Handle clearing a homepage image slot.
     */
    public function clearImage(Request $request)
    {
        $imageKey = $request->input('image_key');

        if (empty($imageKey)) {
            return back()->with('image_error', 'Image key not found.');
        }

        // Ambil record gambar yang dipilih sahaja
        $image = DB::table('homepage_images')
            ->where('image_key', $imageKey)
            ->first();

        if (!$image) {
            return back()->with('image_error', 'Image record not found.');
        }

        $imagePath = $image->image_path ?? '';

        // File default yang jangan delete
        $protectedFiles = [
            'committee-showcase',
            'main-group-img',
            'profile-unavailable',
        ];

        // Delete file gambar yang dipilih sahaja
        if (!empty($imagePath)) {
            $fullPath = public_path($imagePath);

            if (File::exists($fullPath)) {
                $fileName = strtolower(pathinfo($fullPath, PATHINFO_FILENAME));

                $isProtected = false;

                foreach ($protectedFiles as $protected) {
                    if ($fileName === strtolower($protected)) {
                        $isProtected = true;
                        break;
                    }
                }

                if (!$isProtected) {
                    File::delete($fullPath);
                }
            }
        }

        // Delete database record untuk image ini sahaja
        DB::table('homepage_images')
            ->where('image_key', $imageKey)
            ->delete();

        return back()->with('image_success', 'Selected image cleared successfully.');
    }
    

    
}

