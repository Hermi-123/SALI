<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('user');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active')) {
            $query->where('is_active', (bool) $request->query('is_active'));
        }

        $products = $query->orderByDesc('created_at')->paginate(20);

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:2048',
            'category' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['is_active'] = $request->boolean('is_active', true);

        $validated['image'] = $this->storeUploadedImage($request, $validated['image'] ?? null);

        $product = Product::create($validated);

        return response()->json($product->load('user'), 201);
    }

    public function show(Product $product)
    {
        return response()->json($product->load('user'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:2048',
            'category' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($request->has('is_featured')) {
            $validated['is_featured'] = $request->boolean('is_featured');
        }
        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }

        if ($request->hasFile('image_file')) {
            $this->deleteImage($product->image);
            $validated['image'] = $this->storeUploadedImage($request);
        } else {
            $validated['image'] = $product->image;
        }

        $product->update($validated);

        return response()->json($product->load('user'));
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->image);

        $product->delete();

        return response()->json(null, 204);
    }

    private function storeUploadedImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'products/' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

            if ($this->isS3Configured()) {
                $path = $file->storeAs('products', basename($filename), 's3');
                return Storage::disk('s3')->url($path);
            }

            $path = $file->storeAs('products', basename($filename), 'public');
            return '/storage/' . $path;
        }

        if ($currentImage && is_string($currentImage) && strlen($currentImage) > 0) {
            return $currentImage;
        }

        if ($request->filled('image')) {
            return $request->input('image');
        }

        return null;
    }

    private function deleteImage(?string $imagePath): void
    {
        if (!$imagePath) return;

        if ($this->isS3Configured() && Str::startsWith($imagePath, ['http://', 'https://'])) {
            try {
                $path = parse_url($imagePath, PHP_URL_PATH);
                $path = ltrim(str_replace(Storage::disk('s3')->url(''), '', $path), '/');
                Storage::disk('s3')->delete($path);
            } catch (\Throwable $e) {
                \Log::warning('S3 image delete failed: ' . $e->getMessage());
            }
            return;
        }

        if (Str::startsWith($imagePath, '/storage/')) {
            $relative = str_replace('/storage/', '', $imagePath);
            if (Storage::disk('public')->exists($relative)) {
                Storage::disk('public')->delete($relative);
            }
        }
    }

    private function isS3Configured(): bool
    {
        return (bool) env('AWS_ACCESS_KEY_ID')
            && (bool) env('AWS_SECRET_ACCESS_KEY')
            && (bool) env('AWS_BUCKET');
    }
}
