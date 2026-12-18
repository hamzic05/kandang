<?php

namespace App\Http\Controllers\Admin\Feed;

use App\Http\Controllers\Controller;
use App\Models\Feed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));
        $category = $request->query('category', 'all');

        $feeds = Feed::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'LIKE', "%{$search}%")
                        ->orWhere('name', 'LIKE', "%{$search}%")
                        ->orWhere('brand', 'LIKE', "%{$search}%")
                        ->orWhere('feed_type', 'LIKE', "%{$search}%");
                });
            })
            ->when($category !== 'all', function ($query) use ($category) {
                $query->where('feed_type', $category);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Feed::query()->distinct()->orderBy('feed_type')->pluck('feed_type');

        return view('admin.feed.feed', compact('feeds', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.feed.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:feeds,code',
            'name' => 'required|string|max:100',
            'brand' => 'nullable|string|max:100',
            'feed_type' => 'required|in:starter,grower,pre_layer,layer',
            'protein_percent' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('feed', 'public');
        }

        Feed::create($data);

        return redirect()->route('admin.feed.index')->with('success', 'Data pakan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Feed $feed)
    {
        $data = $feed->only(['code', 'name', 'brand', 'feed_type', 'protein_percent', 'description']);
        return view('admin.feed.show', compact('feed', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Feed $feed)
    {
        return view('admin.feed.edit', compact('feed'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $feed = Feed::findOrFail($id);

        $validate = $request->validate([
            'code' => 'required|string|max:30|unique:feeds,code,' . $feed->id,
            'name' => 'required|string|max:100',
            'brand' => 'nullable|string|max:100',
            'feed_type' => 'required|in:starter,grower,pre_layer,layer',
            'protein_percent' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($feed->image && Storage::disk('public')->exists($feed->image)) {
                Storage::disk('public')->delete($feed->image);
            }

            $validate['image'] = $request->file('image')->store('feed', 'public');
        }

        $feed->update($validate);

        return redirect()->route('admin.feed.index')->with('success', 'Data pakan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feed = Feed::findOrFail($id);

        if ($feed->image && Storage::disk('public')->exists($feed->image)) {
            Storage::disk('public')->delete($feed->image);
        }

        $feed->delete();

        return redirect()->route('admin.feed.index')->with('success', 'Data pakan berhasil dihapus');
    }

    /**
     * Remove multiple resources from storage.
     */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', $request->input('selected_feeds', []));
        $request->merge(['ids' => $ids]);

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:feeds,id',
        ]);

        $feeds = Feed::whereIn('id', $validated['ids'])->get();

        foreach ($feeds as $feed) {
            if ($feed->image && Storage::disk('public')->exists($feed->image)) {
                Storage::disk('public')->delete($feed->image);
            }
            $feed->delete();
        }

        return redirect()->route('admin.feed.index')->with('success', 'Data pakan terpilih berhasil dihapus');
    }
}