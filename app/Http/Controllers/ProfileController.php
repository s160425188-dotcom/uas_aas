<?php
namespace App\Http\Controllers;

use App\Helpers\SecureUpload;
use App\Http\Requests\ProfileRequest;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(ProfileRequest $request)
    {
        $user = $request->user();   // selalu user yang sedang login, tidak pernah dari parameter request
        $data = $request->validated();

        $user->fill(collect($data)->only(['name', 'phone', 'address'])->all());

        if (! empty($data['password'])) {
            $user->password = $data['password'];
            $request->session()->regenerate();   // [A07] ganti session setelah ubah password
        }

        if ($request->hasFile('avatar')) {
            $old = $user->avatar;
            $user->avatar = SecureUpload::storeImage($request->file('avatar'), 'avatars');
            SecureUpload::delete($old);
        }

        $user->save();
        return back()->with('success', 'Profil diperbarui.');
    }
}