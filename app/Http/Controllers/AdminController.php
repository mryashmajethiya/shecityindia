<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Podcast;
use App\ResourceItem;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    // Podcasts
    public function podcastsIndex()
    {
        $podcasts = Podcast::all();
        return view('admin.podcasts.index', compact('podcasts'));
    }

    public function podcastsCreate()
    {
        return view('admin.podcasts.create');
    }

    public function podcastsStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'episode' => 'required',
            'thumbnail' => 'required',
            'video_id' => 'required',
            'spotify_url' => 'nullable',
            'duration' => 'required',
        ]);

        Podcast::create($request->all());
        return redirect()->route('admin.podcasts.index')->with('success', 'Podcast created successfully.');
    }

    public function podcastsEdit($id)
    {
        $podcast = Podcast::findOrFail($id);
        return view('admin.podcasts.edit', compact('podcast'));
    }

    public function podcastsUpdate(Request $request, $id)
    {
        $podcast = Podcast::findOrFail($id);
        $podcast->update($request->all());
        return redirect()->route('admin.podcasts.index')->with('success', 'Podcast updated successfully.');
    }

    public function podcastsDestroy($id)
    {
        Podcast::destroy($id);
        return redirect()->route('admin.podcasts.index')->with('success', 'Podcast deleted successfully.');
    }

    // Resources
    public function resourcesIndex()
    {
        $resources = ResourceItem::all();
        return view('admin.resources.index', compact('resources'));
    }

    public function resourcesCreate()
    {
        return view('admin.resources.create');
    }

    public function resourcesStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        ResourceItem::create($request->all());
        return redirect()->route('admin.resources.index')->with('success', 'Resource created successfully.');
    }

    public function resourcesEdit($id)
    {
        $resource = ResourceItem::findOrFail($id);
        return view('admin.resources.edit', compact('resource'));
    }

    public function resourcesUpdate(Request $request, $id)
    {
        $resource = ResourceItem::findOrFail($id);
        $resource->update($request->all());
        return redirect()->route('admin.resources.index')->with('success', 'Resource updated successfully.');
    }

    public function resourcesDestroy($id)
    {
        ResourceItem::destroy($id);
        return redirect()->route('admin.resources.index')->with('success', 'Resource deleted successfully.');
    }
}
