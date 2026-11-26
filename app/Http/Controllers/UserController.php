<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username'  => 'required|string|max:100|unique:users,username',
            'full_name' => 'required|string|max:255',
            'password'  => 'required|string|min:6',
            'avatar'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->processImage($request->file('avatar'), 'uploads/avatars', 150, 150);
        }

        User::create($data);

        return redirect('/users')->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'username'  => 'required|string|max:100|unique:users,username,' . $user->id,
            'full_name' => 'required|string|max:255',
            'password'  => 'nullable|string|min:6',
            'avatar'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }
            $data['avatar'] = $this->processImage($request->file('avatar'), 'uploads/avatars', 150, 150);
        }

        $user->update($data);

        return redirect('/users')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect('/users')->with('error', 'You cannot delete your own logged-in account.');
        }

        try {
            $avatarPath = $user->avatar;
            $user->delete();

            if ($avatarPath && file_exists(public_path($avatarPath))) {
                unlink(public_path($avatarPath));
            }

            return redirect('/users')->with('success', 'User deleted successfully.');
        } catch (Exception $e) {
            return redirect('/users')->with('error', 'Cannot delete user because they have recorded sales history.');
        }
    }

    private function processImage($file, $folder, $targetW, $targetH)
    {
        $raw = file_get_contents($file->getRealPath());
        $src = imagecreatefromstring($raw);

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        $dst = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $srcW, $srcH);

        $dir = public_path($folder);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = Str::random(20) . '.jpg';
        $relativePath = $folder . '/' . $filename;

        imagejpeg($dst, public_path($relativePath), 85);

        imagedestroy($src);
        imagedestroy($dst);

        return $relativePath;
    }
}
