<?php

namespace App\Http\Controllers\resepsionis;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Resepsionis;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResepsionisC extends Controller
{
    public function index()
    {
        $resepsionis = Resepsionis::with('person')->get();
        return view('backend.pages.people.resepsionis.table', compact('resepsionis'));
    }

    public function view($id)
    {
        $res = Resepsionis::with(['person', 'user'])->findOrFail($id);
        return view('backend.pages.people.resepsionis.view', compact('res'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string',
            'pob'          => 'required|string',
            'dob'          => 'required|date',
            'sex'          => 'required|in:laki-laki,perempuan',
            'username'     => 'required|unique:users,username',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'alamat'       => 'required|string',
            'shift'        => 'required|in:pagi,siang,malam',
            'status'       => 'required|in:aktif,nonaktif',
        ]);

        // ✅ Cek apakah shift sudah dipakai resepsionis aktif lain
        $existingShift = Resepsionis::where('shift', $request->shift)
            ->where('status', 'aktif')
            ->first();

        if ($existingShift) {
            // Kirim pesan error flash ke session
            return redirect()->back()
                ->withInput()
                ->with('error', 'Shift ' . ucfirst($request->shift) . ' telah digunakan oleh resepsionis lain.');
        }

        // Simpan data (lanjutkan seperti biasa)
        $person = Person::create([
            'name'           => $request->nama_lengkap,
            'pob'            => $request->pob,
            'dob'            => $request->dob,
            'sex'            => $request->sex,
            'reference_type' => Resepsionis::class,
            'reference_id'   => 0,
        ]);

        $resepsionis = Resepsionis::create([
            'person_id'  => $person->id,
            'alamat'     => $request->alamat,
            'shift'      => $request->shift,
            'no_telepon' => $request->no_telepon,
            'status'     => $request->status,
        ]);

        $person->update(['reference_id' => $resepsionis->id]);

        $user = User::create([
            'person_id'      => $person->id,
            'username'       => $request->username,
            'email'          => $request->email,
            'password'       => bcrypt($request->password),
            'reference_type' => Resepsionis::class,
            'reference_id'   => $resepsionis->id,
        ]);

        $resepsionisRole = Role::where('name', 'resepsionis')->first();
        if ($resepsionisRole) {
            $user->roles()->syncWithoutDetaching([$resepsionisRole->id]);
        }

        return redirect()->route('resepsionis.table')->with('success', 'Data resepsionis berhasil ditambahkan');
    }





    // ==================== UPDATE ====================
    public function update(Request $request, $id)
    {
        $res = Resepsionis::with(['person', 'user'])->findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'pob' => 'nullable|string',
            'dob' => 'nullable|date',
            'sex' => 'nullable|in:laki-laki,perempuan',
            'email' => 'nullable|email|unique:users,email,' . $res->user->id,
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string',
            'shift' => 'nullable|in:pagi,siang,malam',
            'status' => 'nullable|in:aktif,nonaktif',
        ]);

        // ✅ Cek apakah shift sudah digunakan resepsionis lain yang aktif
        if ($request->filled('shift')) {
            $existingShift = Resepsionis::where('shift', $request->shift)
                ->where('status', 'aktif')
                ->where('id', '!=', $res->id)
                ->first();

            if ($existingShift) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Shift ' . ucfirst($request->shift) . ' telah digunakan oleh resepsionis lain.');
            }
        }

        // ✅ Update person
        $res->person->update([
            'name' => $request->name,
        ]);

        // ✅ Update resepsionis
        $res->update([
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'shift' => $request->shift,
            'status' => $request->status,
        ]);

        // ✅ Update email user (jika ada)
        if ($request->email) {
            $res->user->update([
                'email' => $request->email,
            ]);
        }

        return redirect()->route('resepsionis.view', $id)
            ->with('success', 'Data resepsionis berhasil diperbarui');
    }



    public function delete($id)
    {
        $res = Resepsionis::with(['person', 'user'])->findOrFail($id);

        // Hapus user langsung via query builder
        if ($res->user) {
            DB::table('users')->where('id', $res->user->id)->delete();
        }

        // Hapus person terkait
        if ($res->person) {
            $res->person->delete();
        }

        // Hapus resepsionis
        $res->delete();

        return redirect()->route('resepsionis.table')->with('success', 'Data resepsionis berhasil dihapus');
    }
}
