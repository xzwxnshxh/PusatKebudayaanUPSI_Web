<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Services\SupabaseStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class AdminItemController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name', 'asc')->get();

        $selectedCategoryId = $request->category_id;
        $selectedStatus = $request->status ?? 'all';
        $search = $request->search ?? '';
        $selectedCategory = null;

        $query = Item::with('category')->orderBy('id', 'desc');

        if ($selectedCategoryId && $selectedCategoryId !== 'all') {
            $selectedCategory = Category::find($selectedCategoryId);
            $query->where('category_id', $selectedCategoryId);
        }

        if ($selectedStatus && $selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_code', 'ilike', '%' . $search . '%')
                  ->orWhere('name', 'ilike', '%' . $search . '%')
                  ->orWhere('description', 'ilike', '%' . $search . '%');
            });
        }

        if ($selectedCategoryId || $selectedStatus !== 'all' || !empty($search)) {
            $items = $query->get();
        } else {
            $items = collect();
        }

        $adminName = env('ADMIN_NAME', 'Admin');

        return view('admin.items', compact(
            'categories',
            'selectedCategoryId',
            'selectedCategory',
            'selectedStatus',
            'search',
            'items',
            'adminName'
        ));
    }

    public function create(Request $request)
    {
        $categories = Category::orderBy('name', 'asc')->get();

        $selectedCategoryId = $request->category_id;
        $selectedCategory = null;

        if ($selectedCategoryId) {
            $selectedCategory = Category::find($selectedCategoryId);
        }

        if (!$selectedCategory) {
            return redirect('/admin/items')
                ->with('error', 'Sila pilih kategori terlebih dahulu sebelum menambah barang.');
        }

        $adminName = env('ADMIN_NAME', 'Admin');

        return view('admin.create-item', compact(
            'categories',
            'selectedCategoryId',
            'selectedCategory',
            'adminName'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('items', 'item_code'),
            ],
            'category_id' => 'required',
            'name' => 'required',
            'description' => 'nullable',
            'original_quantity' => 'required|integer|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required',
            'images' => 'nullable|array|max:4',
            'images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ((int) $request->quantity > (int) $request->original_quantity) {
            return back()
                ->withErrors(['quantity' => 'Kuantiti sedia ada tidak boleh melebihi kuantiti asal.'])
                ->withInput();
        }

        $incomingFiles = $this->getIncomingFiles($request);

        if (count($incomingFiles) > 4) {
            return back()
                ->withErrors(['images' => 'Maksimum hanya 4 gambar sahaja.'])
                ->withInput();
        }

        $originalQuantity = (int) $request->original_quantity;
        $quantity = (int) $request->quantity;

        if ($request->status === 'Not Available') {
            $quantity = 0;
        }

        $imageUrls = $this->uploadImages($request);

        $item = Item::create([
            'item_code' => $request->item_code,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'original_quantity' => $originalQuantity,
            'quantity' => $quantity,
            'status' => $request->status,
            'image_url' => $imageUrls[0] ?? null,
            'image_urls' => $imageUrls,
        ]);

        return redirect('/admin/items/' . $item->id)
            ->with('success', 'Barang berjaya ditambah.');
    }

    public function show($id)
    {
        $item = Item::with('category')->findOrFail($id);
        $adminName = env('ADMIN_NAME', 'Admin');

        return view('admin.item-details', compact(
            'item',
            'adminName'
        ));
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::orderBy('name', 'asc')->get();
        $adminName = env('ADMIN_NAME', 'Admin');

        return view('admin.edit-item', compact(
            'item',
            'categories',
            'adminName'
        ));
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'item_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('items', 'item_code')->ignore($item->id),
            ],
            'category_id' => 'required',
            'name' => 'required',
            'description' => 'nullable',
            'original_quantity' => 'required|integer|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required',
            'images' => 'nullable|array|max:4',
            'images.*' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_images' => 'nullable|array',
        ]);

        if ((int) $request->quantity > (int) $request->original_quantity) {
            return back()
                ->withErrors(['quantity' => 'Kuantiti sedia ada tidak boleh melebihi kuantiti asal.'])
                ->withInput();
        }

        $currentImages = $this->getCurrentImages($item);

        $removeImages = $request->remove_images ?? [];

        if (!is_array($removeImages)) {
            $removeImages = [];
        }

        $remainingImages = array_values(array_filter($currentImages, function ($image) use ($removeImages) {
            return !in_array($image, $removeImages);
        }));

        $incomingFiles = $this->getIncomingFiles($request);

        if (count($remainingImages) + count($incomingFiles) > 4) {
            return back()
                ->withErrors(['images' => 'Jumlah gambar tidak boleh melebihi 4. Padam gambar lama dahulu jika mahu tambah gambar baru.'])
                ->withInput();
        }

        if (count($removeImages) > 0) {
            foreach ($removeImages as $removeImage) {
                $this->deleteImageFile($removeImage);
            }
        }

        $newImages = $this->uploadImages($request);

        $finalImages = array_merge($remainingImages, $newImages);
        $finalImages = array_slice($finalImages, 0, 4);

        $originalQuantity = (int) $request->original_quantity;
        $quantity = (int) $request->quantity;

        if ($request->status === 'Not Available') {
            $quantity = 0;
        }

        $item->update([
            'item_code' => $request->item_code,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'original_quantity' => $originalQuantity,
            'quantity' => $quantity,
            'status' => $request->status,
            'image_url' => $finalImages[0] ?? null,
            'image_urls' => $finalImages,
        ]);

        return redirect('/admin/items/' . $item->id)
            ->with('success', 'Barang berjaya dikemaskini.');
    }

    public function destroy(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $categoryId = $request->category_id ?? $item->category_id;

        $images = $this->getCurrentImages($item);

        foreach ($images as $image) {
            $this->deleteImageFile($image);
        }

        $item->delete();

        return redirect('/admin/items?category_id=' . $categoryId)
            ->with('success', 'Barang berjaya dipadam.');
    }

    private function getIncomingFiles(Request $request)
    {
        $files = [];

        if ($request->hasFile('images')) {
            $files = $request->file('images');
        } elseif ($request->hasFile('image_files')) {
            $files = $request->file('image_files');
        } elseif ($request->hasFile('image_file')) {
            $files = [$request->file('image_file')];
        }

        if (!is_array($files)) {
            $files = [$files];
        }

        return array_values(array_filter($files));
    }

    private function uploadImages(Request $request)
    {
        $imageUrls = [];
        $files = $this->getIncomingFiles($request);
        $supabaseStorage = app(SupabaseStorage::class);
        $requiresRemoteStorage = app()->environment('production');

        if ($requiresRemoteStorage) {
            if (!$supabaseStorage->isConfigured()) {
                throw ValidationException::withMessages([
                    'images' => 'Supabase Storage belum dikonfigurasi di Render. Sila tetapkan SUPABASE_URL, SUPABASE_ANON_KEY dan SUPABASE_SERVICE_ROLE_KEY.',
                ]);
            }

            if (!$supabaseStorage->hasServiceRoleKey()) {
                throw ValidationException::withMessages([
                    'images' => 'SUPABASE_SERVICE_ROLE_KEY belum ditetapkan di Render. Sila tambah service_role key dari Supabase Project Settings > API, kemudian redeploy.',
                ]);
            }
        }

        if (count($files) > 0) {
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $extension = strtolower($file->getClientOriginalExtension());

                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                        continue;
                    }

                    if ($supabaseStorage->isConfigured()) {
                        $uploadedUrl = $supabaseStorage->uploadFile(
                            $file,
                            'item-images',
                            'items',
                            $requiresRemoteStorage ? null : session('admin_supabase_access_token')
                        );

                        if ($uploadedUrl) {
                            $imageUrls[] = $uploadedUrl;
                            continue;
                        }

                        if ($requiresRemoteStorage) {
                            throw ValidationException::withMessages([
                                'images' => $this->supabaseUploadErrorMessage($supabaseStorage),
                            ]);
                        }
                    }

                    $fileName = time() . '_' . uniqid() . '.' . $extension;

                    try {
                        $storedPath = $file->storeAs('items', $fileName, 'public');
                    } catch (\Throwable $e) {
                        report($e);
                        continue;
                    }

                    if ($storedPath) {
                        $imageUrls[] = Storage::disk('public')->url($storedPath);
                    }
                }
            }
        }

        return $imageUrls;
    }

    private function supabaseUploadErrorMessage(SupabaseStorage $storage): string
    {
        $detail = trim((string) $storage->lastUploadError());

        if ($detail !== '') {
            return 'Gagal memuat naik gambar ke Supabase Storage. Butiran Supabase: ' . $detail;
        }

        return 'Gagal memuat naik gambar ke Supabase Storage. Sila semak bucket item-images, storage policy dan SUPABASE_SERVICE_ROLE_KEY di Render.';
    }

    private function getCurrentImages($item)
    {
        $images = $item->image_urls ?? [];

        if (is_string($images)) {
            $decodedImages = json_decode($images, true);
            $images = is_array($decodedImages) ? $decodedImages : [];
        }

        if (!is_array($images)) {
            $images = [];
        }

        if (count($images) == 0 && $item->image_url) {
            $images[] = $item->image_url;
        }

        return $images;
    }

    private function deleteImageFile($imageUrl)
    {
        if (!$imageUrl) {
            return;
        }

        app(SupabaseStorage::class)->deletePublicUrl($imageUrl, session('admin_supabase_access_token'));

        $path = parse_url($imageUrl, PHP_URL_PATH);

        if (!$path) {
            return;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'uploads/items/')) {
            $fullPath = public_path($path);

            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }
}
