<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::where('user_id', Auth::id())->latest()->get();
        return response()->json($recipes);
    }
    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string',
        'ingredients' => 'required|array',
        'steps' => 'required|array',
    ]);

    $imagePath = null;
    if ($request->image && str_contains($request->image, 'base64')) {
        $fileData = explode(',', $request->image);
        $decodedImage = base64_decode($fileData[1]);
        $fileName = 'recipes/' . time() . '.png';
        Storage::disk('public')->put($fileName, $decodedImage);
        $imagePath = $fileName;
    }

    $recipe = Recipe::create([
        'user_id' => Auth::id() ?? 1,
        'name' => $request->name,
        'category' => $request->category,
        'image' => $imagePath,
        'video' => $request->video,
        'calories' => $request->calories ?? 0,
        'ingredients' => $request->ingredients,
        'steps' => $request->steps,
    ]);

    return response()->json(['success' => true, 'recipe' => $recipe]);
    }
    public function update(Request $request, $id)
{
    $recipe = Recipe::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string',
    ]);

    $data = [
        'name' => $request->name,
        'category' => $request->category,
        'video' => $request->video,
        'calories' => $request->calories,
        'ingredients' => $request->ingredients,
        'steps' => $request->steps,
    ];

    if ($request->image && str_contains($request->image, 'base64')) {
        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }
        $fileData = explode(',', $request->image);
        $decodedImage = base64_decode($fileData[1]);
        $fileName = 'recipes/' . time() . '.png';
        Storage::disk('public')->put($fileName, $decodedImage);
        $data['image'] = $fileName;
    }

    $recipe->update($data);

    return response()->json(['success' => true, 'recipe' => $recipe]);
}
    public function destroy($id)
    {
        $recipe = Recipe::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }
        
        $recipe->delete();
        return response()->json(['success' => true]);
    }
}