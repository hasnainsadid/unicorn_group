<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectImageController extends Controller
{
    public function store(Request $request, Project $project): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $path = imageUploadManager($request->file('image'), $project->slug, 'projects/'.$project->slug);
        $image = $project->images()->create([
            'image' => $path,
            'sort_order' => ($project->images()->max('sort_order') ?? 0) + 1,
        ]);

        return response()->json([
            'id' => $image->id,
            'url' => $image->url,
        ]);
    }

    public function destroy(ProjectImage $image): JsonResponse
    {
        imageDeleteManager($image->image);
        $image->delete();

        return response()->json(['ok' => true]);
    }

    public function reorder(Request $request, Project $project): JsonResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'integer', 'distinct'],
        ])['ids'];

        $ids = array_map('intval', $ids);
        if (
            count($ids) !== $project->images()->whereIn('id', $ids)->count()
            || count($ids) !== $project->images()->count()
        ) {
            return response()->json(['message' => 'The image order is incomplete or invalid.'], 422);
        }

        DB::transaction(function () use ($ids, $project): void {
            foreach ($ids as $index => $id) {
                $project->images()->whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        return response()->json(['ok' => true]);
    }
}
