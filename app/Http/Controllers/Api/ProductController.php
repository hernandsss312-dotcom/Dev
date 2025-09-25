<?php 
namespace App\Http\Controllers\Api; 
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use App\Models\Product; 
class ProductController extends Controller 
{ 
/** 
* Display a listing of the resource. 
*/ 
public function index() 
{ 
return Product::with('category')->get(); // Eager load category 
} 
/** 
* Store a newly created resource in storage. 
*/ 
public function store(Request $request) 
{ 
$data = $request->validate([ // Validate input 
'name' => 'required|string', 
'price' => 'required|numeric|min:0', 
'stock' => 'required|integer|min:0', 
'category_id' => 'required|exists:categories,id', 
]); 
$product = Product::create($data); // Create product 
return response()->json($product, 201); // Return created product with 201 status 
} 
/** 
* Display the specified resource. 
*/ 
public function show(string $id) // Show specific product 
{ 
$product = Product::find($id); // Find product by ID 
if (!$product) { 
return response()->json(['message' => 'Product not found'], 404); 
} 
return $product; 
} 
/** 
* Update the specified resource in storage. 
*/ 
public function update(Request $request, string $id) // Update specific product 
{ 
$data = $request->validate([ // Validate input 
'name' => 'sometimes|required|string', 
'price' => 'sometimes|required|numeric|min:0', 
'stock' => 'sometimes|required|integer|min:0', 
'category_id' => 'sometimes|required|exists:categories,id', 
]); 
$product = Product::find($id); // Find product by ID 
if (!$product) { 
return response()->json(['message' => 'Product not found'], 404); 
} 
$product->update($data); // Update product 
return $product; 
} 
/** 
* Remove the specified resource from storage. 
*/ 
public function destroy(string $id) // Delete specific product 
{ 
$product = Product::find($id); // Find product by ID 
if (!$product) { 
return response()->json(['message' => 'Product not found'], 404); 
} 
$product->delete(); 
return response()->json(['message' => 'Product deleted successfully']); 
} 
}