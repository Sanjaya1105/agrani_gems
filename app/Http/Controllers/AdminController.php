<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function registrationForm(): View
    {
        return view('admin.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $admin = new User($data);
        $admin->is_admin = true;
        $admin->save();

        return redirect()->route('admin.register')->with('success', 'Admin account created.');
    }

    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (Auth::attempt([...$credentials, 'is_admin' => true])) {
            $request->session()->regenerate();

            $request->session()->forget('url.intended');

            return redirect()->route('admin.index');
        }

        return back()->withErrors(['email' => 'The provided admin credentials are incorrect.'])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.index');
    }

    public function createProduct(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.create-product', ['categories' => Category::orderBy('name')->get()]);
    }

    public function products(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.products', ['products' => Product::latest()->paginate(10), 'orders' => DB::table('orders')->join('products', 'orders.product_id', '=', 'products.id')->select('orders.*', 'products.name as product_name')->orderByDesc('orders.created_at')->limit(50)->get()]);
    }

    public function editProduct(Request $request, Product $product): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.edit-product', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()->is_admin, 403);
        $data = $request->validate([
            'product_code' => ['nullable', 'string', 'max:255'],
            'subcategory' => ['nullable', 'string', 'max:255'],
            'weight_carats' => ['nullable', 'numeric', 'gt:0', 'max:9999999.999', 'decimal:0,3'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'video_url' => ['nullable', 'string', 'max:2048', 'url:https', 'regex:~\Ahttps://drive\.google\.com/~i'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'selling_type' => ['required', Rule::in(['bidding', 'fixed', 'offer'])],
            'bidding_hours' => ['nullable', 'integer', 'min:1', 'max:8760'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'additional_images' => ['nullable', 'array', 'max:4'],
            'additional_images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer', 'distinct', Rule::in(array_keys(array_slice($product->images ?? [], 1, null, true)))],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:10240'],
            'remove_video' => ['nullable', 'boolean'],
        ]);

        if ($data['selling_type'] === 'bidding' && empty($data['bidding_hours']) && ($product->selling_type !== 'bidding' || ! $product->bidding_ends_at)) {
            throw ValidationException::withMessages(['bidding_hours' => 'Enter a bidding duration for this product.']);
        }

        $oldImages = $product->images ?? [];
        if (empty($oldImages) && ! $request->hasFile('main_image') && $request->hasFile('additional_images')) {
            throw ValidationException::withMessages(['main_image' => 'Upload a main image before adding gallery images.']);
        }
        $removedIndexes = array_map('intval', $data['remove_images'] ?? []);
        $keptImages = [];
        $removedFiles = [];
        foreach ($oldImages as $index => $path) {
            if (in_array($index, $removedIndexes, true) || ($index === 0 && $request->hasFile('main_image'))) {
                $removedFiles[] = $path;
            } else {
                $keptImages[] = $path;
            }
        }
        if (count($keptImages) + count($request->file('additional_images') ?? []) + ($request->hasFile('main_image') ? 1 : 0) > 5) {
            throw ValidationException::withMessages(['additional_images' => 'A product can have at most five images in total.']);
        }

        $newFiles = [];
        try {
            if ($request->hasFile('certificate')) {
                $path = $request->file('certificate')->store('certificates', 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store the certificate.');
                }
                $newFiles[] = $path;
                $data['certificate_path'] = $path;
                if ($product->certificate_path) {
                    $removedFiles[] = $product->certificate_path;
                }
            }
            if ($request->hasFile('main_image')) {
                $image = $request->file('main_image');
                $path = $image->storeAs('products', Str::slug($data['name']).'-'.now()->format('YmdHis').'-'.Str::uuid().'.'.$image->extension(), 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store the main image.');
                }
                $newFiles[] = $path;
                array_unshift($keptImages, $path);
                $data['image_url'] = null;
            }
            foreach ($request->file('additional_images') ?? [] as $image) {
                $path = $image->storeAs('products', Str::slug($data['name']).'-'.now()->format('YmdHis').'-'.Str::uuid().'.'.$image->extension(), 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store an additional image.');
                }
                $newFiles[] = $path;
                $keptImages[] = $path;
            }
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $path = $video->storeAs('products', Str::slug($data['name']).'-'.now()->format('YmdHis').'-'.Str::uuid().'.'.$video->extension(), 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store the product video.');
                }
                $newFiles[] = $path;
                $data['video_path'] = $path;
                if ($product->video_path) {
                    $removedFiles[] = $product->video_path;
                }
            } elseif ($request->boolean('remove_video')) {
                if ($product->video_path) {
                    $removedFiles[] = $product->video_path;
                }
                $data['video_path'] = null;
            }
            $data['gem_type'] = Category::findOrFail($data['category_id'])->name;
            $data['images'] = $keptImages;
            $data['bidding_ends_at'] = $data['selling_type'] !== 'bidding' ? null : (! empty($data['bidding_hours']) ? now()->addHours((int) $data['bidding_hours']) : $product->bidding_ends_at);
            unset($data['bidding_hours'], $data['main_image'], $data['additional_images'], $data['remove_images'], $data['video'], $data['remove_video'], $data['certificate']);
            $product->update($data);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($newFiles);
            throw $exception;
        }
        Storage::disk('public')->delete($removedFiles);

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function deleteProduct(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()->is_admin, 403);
        $deleted = DB::transaction(function () use ($product): bool {
            $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            if (DB::table('orders')->where('product_id', $lockedProduct->id)->exists()) {
                return false;
            }
            $lockedProduct->delete();

            return true;
        });
        if (! $deleted) {
            return redirect()->route('admin.products.index')->withErrors(['product' => 'This product has orders and cannot be deleted.']);
        }
        Storage::disk('public')->delete([...($product->images ?? []), ...($product->video_path ? [$product->video_path] : []), ...($product->certificate_path ? [$product->certificate_path] : [])]);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function users(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.users', ['admins' => User::where('is_admin', true)->orderBy('name')->get()]);
    }

    public function updateAdmin(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->is_admin, 403);
        abort_unless($user->is_admin, 404);

        $data = $request->validateWithBag('admin'.$user->id, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Admin account updated.');
    }

    public function deleteAdmin(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->is_admin, 403);
        abort_unless($user->is_admin, 404);
        abort_if($request->user()->is($user), 403);

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Admin account removed.');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->is_admin, 403);
        $data = $request->validate([
            'product_code' => ['nullable', 'string', 'max:255'],
            'subcategory' => ['nullable', 'string', 'max:255'],
            'weight_carats' => ['nullable', 'numeric', 'gt:0', 'max:9999999.999', 'decimal:0,3'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'video_url' => ['nullable', 'string', 'max:2048', 'url:https', 'regex:~\Ahttps://drive\.google\.com/~i'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'selling_type' => ['required', Rule::in(['bidding', 'fixed', 'offer'])],
            'bidding_hours' => ['exclude_unless:selling_type,bidding', 'required', 'integer', 'min:1', 'max:8760'],
            'main_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'additional_images' => ['nullable', 'array', 'max:4'],
            'additional_images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:10240'],
        ]);
        $data['gem_type'] = Category::findOrFail($data['category_id'])->name;
        $data['bidding_ends_at'] = $data['selling_type'] === 'bidding' ? now()->addHours((int) $data['bidding_hours']) : null;
        unset($data['bidding_hours'], $data['main_image'], $data['additional_images'], $data['video'], $data['certificate']);
        $paths = [];
        $imagePaths = [];
        try {
            if ($request->hasFile('certificate')) {
                $path = $request->file('certificate')->store('certificates', 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store the certificate.');
                }
                $data['certificate_path'] = $path;
                $paths[] = $path;
            }
            foreach ([$request->file('main_image'), ...($request->file('additional_images') ?? [])] as $image) {
                $filename = Str::slug($data['name']).'-'.now()->format('YmdHis').'-'.Str::uuid().'.'.$image->extension();
                $path = $image->storeAs('products', $filename, 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store the product image.');
                }
                $paths[] = $path;
                $imagePaths[] = $path;
            }
            $data['images'] = $imagePaths;
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $filename = Str::slug($data['name']).'-'.now()->format('YmdHis').'-'.Str::uuid().'.'.$video->extension();
                $data['video_path'] = $video->storeAs('products', $filename, 'public');
                $paths[] = $data['video_path'];
            }
            Product::create($data);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($paths);
            throw $exception;
        }

        return redirect()->route('admin.products.create')->with('success', 'Product added to your collection.');
    }
}
