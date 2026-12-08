<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function collection(User $user)
    {
        return new UserResource($user->load('media'));
    }

    public function addToCollection(Request $request, User $user)
    {
        $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json(['message' => 'Media is already in the collection'], 409);
        }

        $user->media()->attach($request->media_id);

        return response()->json(['message' => 'Media added to collection successfully'], 201);
    }

    public function removeFromCollection(User $user, Media $media)
    {
        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media is not in the collection'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media removed from collection successfully']);
    }
}
