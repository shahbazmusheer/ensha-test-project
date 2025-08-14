<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Jenssegers\ImageHash\Hash;
use Jenssegers\ImageHash\ImageHash; // <-- Import the new library
use Jenssegers\ImageHash\Implementations\DifferenceHash; // <-- Import the hashing implementation

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::all();
        if(isset($request->user_id) && $request->user_id > -1)
        {
            $filtered_user = User::findORFail($request->user_id);
            $products = $filtered_user->products;
            return view('products.index', compact('products', 'users','filtered_user'));
        }else
        {
            $products = Product::all();
            return view('products.index', compact('products', 'users'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|min:3|unique:products,name',
            'qty'   => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Good to have validation
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->qty = $request->qty;
        $product->price = $request->price;
        $product->user_id = Auth::user()->id;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image_path = public_path('uploads/images/'.$image_name);

            // Initialize ImageManager
            $manager = ImageManager::gd();

            // Process the image, add watermark, and save
            $manager->read($image)->place(public_path('watermark.png'), 'center', 10, 10)
                ->save($image_path);

            // --- NEW: GENERATE AND STORE THE IMAGE HASH ---
            $hasher = new ImageHash(new DifferenceHash());
            $hash = $hasher->hash($image_path);
            $product->image_hash = $hash;
            // --- END NEW ---

            $product->image = $image_name;
        } else {
            $product->image = "no-image.jpg";
        }

        $product->stock_value = $request->qty * $request->price;
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store_old(Request $request)
    {
        $request->validate([
            'name'=> 'required|min:3|unique:products,name',
            'qty' => 'required'
        ]);
        $product = new Product();
        $product->name = $request->name;
        $product->qty = $request->qty;
        $product->price = $request->price;
        $image_name = "no-image.jpg";
        $product->user_id = Auth::user()->id;
        if(!empty($request->image)){
            $image = $request->file('image');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            // Initialize ImageManager
            $manager = ImageManager::gd();

            // Process the image, add watermark, and save
            $manager->read($image)->place(public_path('watermark.png'), 'center', 10, 10)
            // ->place(public_path('watermark-white.png'), 'top-left', 10, 10)
            // ->place(public_path('watermark-white.png'), 'bottom-left', 10, 10)
            // ->place(public_path('watermark-white.png'), 'top-right', 10, 10)
            // ->place(public_path('watermark-white.png'), 'bottom-right', 10, 10)
                ->save(public_path('uploads/images/'.$image_name));
        }

        $product->image = $image_name;
        $stock_value = $request->qty * $request->price;
        $product->stock_value = $stock_value;
        $product->save();

        return redirect('/products');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);
        $product->name = $request->name;
        $product->qty = $request->qty;
        $product->price = $request->price;

        $stock_value = $request->qty * $request->price;
        $product->stock_value = $stock_value;
        $product->update();

        return redirect('/products');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect('/products');
    }

    /**
     * Show the form for searching by image.
     */
    public function searchByImageForm()
    {
        return view('products.search_form');
    }
    

    /**
     * Find and display images similar to the uploaded one.
     */
    public function findSimilarImages(Request $request)
    {
        $request->validate([
            'search_image' => 'required|image'
        ]);

        $file = $request->file('search_image');

        $hasher = new ImageHash(new DifferenceHash());
        $searchHash = $hasher->hash($file->getRealPath());

        $products = Product::whereNotNull('image_hash')->get(['id', 'image_hash']);

        $threshold = 10;
        $matches = [];

        foreach ($products as $product) {
            $hex = $product->image_hash;

            // --- THIS IS THE FIX ---
            // If the length of the hex string is odd, pad it with a leading zero.
            if (strlen($hex) % 2 !== 0) {
                $hex = '0' . $hex;
            }
            // --- END FIX ---

            // Now, we can safely convert it to binary.
            $binaryString = hex2bin($hex);

            // The rest of the logic remains the same.
            $bytes = unpack('C*', $binaryString);
            $bits = [];
            foreach ($bytes as $byte) {
                $byteBits = str_split(str_pad(decbin($byte), 8, '0', STR_PAD_LEFT));
                $bits = array_merge($bits, $byteBits);
            }

            $databaseHash = Hash::fromBits($bits);
            $distance = $searchHash->distance($databaseHash);

            if ($distance <= $threshold) {
                $matches[] = [
                    'product_id' => $product->id,
                    'distance' => $distance
                ];
            }
        }

        // ... (The rest of the method remains the same) ...
        usort($matches, function ($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        $matchIds = array_column($matches, 'product_id');

        if (empty($matchIds)) {
            $similarProducts = collect();
        } else {
            $similarProducts = Product::with('user')->whereIn('id', $matchIds)->get()
                ->sortBy(function($product) use ($matchIds){
                    return array_search($product->id, $matchIds);
                });
        }

        $searchImageBase64 = 'data:'.$file->getClientMimeType().';base64,'.base64_encode(file_get_contents($file));

        return view('products.search_results', compact('similarProducts', 'searchImageBase64', 'threshold'));
    }
}
