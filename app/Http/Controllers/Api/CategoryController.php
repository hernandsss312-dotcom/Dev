<?php 
namespace App\Http\Controllers\Api; 
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use App\Models\Category; 
class CategoryController extends Controller 
{ 
/** 
* Display a listing of the resource. 
*/ 
public function index() 
{ 
return Category::with('products')->get(); // Eager load products 
} 
/** 
* Store a newly created resource in storage. 
*/ 
public function store(Request $request) 
{ 
$data = $request->validate([ 
'name' => 'required|string|unique:categories,name', 
'description' => 'nullable|string', 
]); 
$category = Category::create($data); 
return response()->json($category, 201); 
} 
/** 
* Display the specified resource. 
*/ 
public function show(string $id) 
{ 
$category = Category::with('products')->find($id); 
if (!$category) { 
return response()->json(['message' => 'Category not found'], 404); 
} 
return $category; 
} 
/** 
* Update the specified resource in storage. 
*/ 
public function update(Request $request, string $id) 
{ 
$data = $request->validate([ 
'name' => 'required|string|unique:categories,name,' . $id, 
'description' => 'nullable|string', 
]); 
$category = Category::find($id); 
if (!$category) { 
return response()->json(['message' => 'Category not found'], 404); 
} 
$category->update($data); 
return $category; 
} 
/** 
* Remove the specified resource from storage. 
*/ 
public function destroy(string $id) 
{ 
$category = Category::find($id); 
if (!$category) { 
return response()->json(['message' => 'Category not found'], 404); 
} 
$category->delete(); 
return response()->json(['message' => 'Category deleted successfully']); 
} 
} 