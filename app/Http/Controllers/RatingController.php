<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Rating;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class RatingController extends Controller
{
    /**
     * Store a new rating for a product
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $product
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function storeProductRating(Request $request, $product)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|between:1,5',
            'reviewer_name' => 'required|string|max:100',
            'reviewer_email' => 'required|email|max:150',
            'review_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|max:2000',
        ], [
            'rating.required' => 'Please select a star rating between 1 and 5.',
            'reviewer_name.required' => 'Please enter your name.',
            'reviewer_email.required' => 'Please enter a valid email address.',
            'reviewer_email.email' => 'Please enter a valid email address.',
            'review_image.image' => 'The uploaded file must be an image.',
            'review_image.mimes' => 'Only JPG, JPEG, PNG, and WebP images are allowed.',
            'review_image.max' => 'The review image size must not exceed 2MB.',
            'comment.required' => 'Please enter your review comment.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Resolve product model instance
        $productModel = $product instanceof Product 
            ? $product 
            : Product::where('id', $product)->orWhere('slug', $product)->first();

        if (!$productModel) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }
            return redirect()->back()->with('error', 'Product not found.');
        }

        $user = Auth::user();
        $hasPurchased = false;
        $isAdmin = false;

        if ($user) {
            $hasPurchased = Order::where('user_id', $user->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->where(function($q) use ($productModel) {
                    $q->where('cart_items', 'like', '%"course_id":' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"course_id": ' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"id":' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"id": ' . $productModel->id . '%')
                      ->orWhere('cart_items', 'like', '%"id":"' . $productModel->slug . '"%')
                      ->orWhere('cart_items', 'like', '%"slug":"' . $productModel->slug . '"%');
                })
                ->exists();

            $isAdmin = method_exists($user, 'isAdmin') ? ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole(['Admin', 'Super Admin'])) : false;
        }

        // Process image upload if provided
        $imagePath = null;
        if ($request->hasFile('review_image') && $request->file('review_image')->isValid()) {
            $file = $request->file('review_image');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = \Illuminate\Support\Str::uuid() . '.' . $extension;
            $imagePath = $file->storeAs('reviews', $filename, 'public');

            $pubReviewsDir = public_path('storage/reviews');
            if (!file_exists($pubReviewsDir)) {
                @mkdir($pubReviewsDir, 0755, true);
            }
            @copy(storage_path('app/public/' . $imagePath), $pubReviewsDir . '/' . $filename);
        }

        // Check if logged-in user already submitted a rating for this product
        $existingRating = $user ? $productModel->ratings()->where('user_id', $user->id)->first() : null;

        $hasStatusCol = Schema::hasColumn('ratings', 'status');
        $reviewerName = trim((string) $request->input('reviewer_name'));
        $reviewerEmail = trim((string) $request->input('reviewer_email'));

        if ($existingRating) {
            $updateData = [
                'rating' => (int) $request->rating,
                'comment' => $request->comment,
                'reviewer_name' => $reviewerName,
                'reviewer_email' => $reviewerEmail,
            ];

            if ($imagePath) {
                $updateData['review_image'] = $imagePath;
            }

            if ($hasStatusCol) {
                $updateData['status'] = 'approved';
                $updateData['is_approved'] = true;
                $updateData['show_publicly'] = true;
            } else {
                $updateData['is_approved'] = true;
                $updateData['show_publicly'] = true;
            }

            if (Schema::hasColumn('ratings', 'title')) {
                $updateData['title'] = $request->title ?: null;
            }
            if (Schema::hasColumn('ratings', 'is_verified_purchase')) {
                $updateData['is_verified_purchase'] = $hasPurchased;
            }

            $existingRating->update($updateData);
            $rating = $existingRating;
            $message = 'Your review has been updated successfully.';
        } else {
            $createData = [
                'user_id' => $user ? $user->id : null,
                'reviewer_name' => $reviewerName,
                'reviewer_email' => $reviewerEmail,
                'review_image' => $imagePath,
                'rating' => (int) $request->rating,
                'comment' => $request->comment,
            ];

            if ($hasStatusCol) {
                $createData['status'] = 'approved';
                $createData['is_approved'] = true;
                $createData['show_publicly'] = true;
            } else {
                $createData['is_approved'] = true;
                $createData['show_publicly'] = true;
            }

            if (Schema::hasColumn('ratings', 'title')) {
                $createData['title'] = $request->title ?: null;
            }
            if (Schema::hasColumn('ratings', 'is_verified_purchase')) {
                $createData['is_verified_purchase'] = $hasPurchased;
            }

            $rating = $productModel->ratings()->create($createData);
            $message = 'Thank you! Your review has been added successfully.';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'rating' => $rating,
                'average_rating' => $productModel->average_rating,
                'rating_count' => $productModel->rating_count
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Get ratings for a specific product
     *
     * @param mixed $product
     * @return \Illuminate\Http\Response
     */
    public function getProductRatings($product)
    {
        $productModel = $product instanceof Product 
            ? $product 
            : Product::where('id', $product)->orWhere('slug', $product)->firstOrFail();
        
        $ratings = $productModel->ratings()
            ->where(function($q) {
                if (Schema::hasColumn('ratings', 'status')) {
                    $q->where('status', 'approved');
                }
                $q->orWhere('is_approved', true)
                  ->orWhere('show_publicly', true);
            })
            ->with('user:id,name,email')
            ->latest()
            ->get();
            
        return response()->json([
            'success' => true,
            'average_rating' => $productModel->average_rating,
            'rating_count' => $productModel->rating_count,
            'ratings' => $ratings
        ]);
    }
}
