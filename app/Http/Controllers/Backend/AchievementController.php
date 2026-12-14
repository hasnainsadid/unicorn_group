<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        $achievements = Achievement::ordered()->get();

        return view('backend.pages.achievements.index', compact('achievements'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $path = imageUploadManager($request->file('image'), 'achievement', 'achievements');
        $achievement = Achievement::create([
            'image' => $path,
            'sort_order' => (Achievement::max('sort_order') ?? 0) + 1,
        ]);

        return response()->json([
            'id' => $achievement->id,
            'url' => $achievement->url,
        ]);
    }

    public function destroy(Achievement $achievement): JsonResponse
    {
        imageDeleteManager($achievement->image);
        $achievement->delete();

        return response()->json(['ok' => true]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'integer', 'distinct'],
        ])['ids'];
        $ids = array_map('intval', $ids);

        if (count($ids) !== Achievement::whereIn('id', $ids)->count() || count($ids) !== Achievement::count()) {
            return response()->json(['message' => 'The achievement image order is incomplete or invalid.'], 422);
        }

        DB::transaction(function () use ($ids): void {
            foreach ($ids as $index => $id) {
                Achievement::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        return response()->json(['ok' => true]);
    }
}
