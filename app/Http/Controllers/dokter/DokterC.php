<?php

namespace App\Http\Controllers\dokter;

use App\Models\User;
use App\Models\Role;
use App\Models\Dokter;
use App\Models\Person;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokterC extends Controller
{
    public function index()
    {
        $dokters = Dokter::with(['person', 'user'])->get();
        return view('backend.pages.people.dokter.table', compact('dokters'));
    }
    public function view($id)
    {
        $dokter = Dokter::with(['person', 'user'])->findOrFail($id);
        return view('backend.pages.people.dokter.view', compact('dokter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string',
            'pob'          => 'required|string',
            'dob'          => 'required|date',
            'sex'          => 'required|in:laki-laki,perempuan',
            'username'     => 'required|string|unique:users,username',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:6',
            'telepon'      => 'required|string',
            'spesialisasi' => 'required|string',
            'no_sip'       => 'required|string',
            'jadwal'       => 'nullable|array',
        ]);

        $jadwalInput = $request->jadwal ?? [];
        $jadwalFiltered = [];
        $errorMessages = [];

        $dokterLain = Dokter::all();

        foreach ($jadwalInput as $hari => $jam) {
            if (empty($jam['mulai']) || empty($jam['selesai'])) continue;

            $mulai   = strtotime($jam['mulai']);
            $selesai = strtotime($jam['selesai']);

            if ($mulai >= $selesai) {
                $errorMessages[] = ucfirst($hari) . ": jam selesai harus lebih besar dari jam mulai.";
                continue;
            }

            $overlap = false;
            foreach ($dokterLain as $d) {
                $jadwalD = json_decode($d->jadwal_praktek ?? '{}', true);
                if (!empty($jadwalD[$hari]['mulai']) && !empty($jadwalD[$hari]['selesai'])) {
                    $mulaiLain   = strtotime($jadwalD[$hari]['mulai']);
                    $selesaiLain = strtotime($jadwalD[$hari]['selesai']);

                    // Cek overlap (waktu saling bersinggungan)
                    if ($mulai < $selesaiLain && $selesai > $mulaiLain) {
                        $overlap = true;
                        $errorMessages[] = ucfirst($hari) . ": jadwal bentrok dengan dokter lain (" . $d->person->name . ").";
                        break;
                    }
                }
            }

            if (!$overlap) {
                $jadwalFiltered[$hari] = $jam;
            }
        }

        // Simpan data
        $person = Person::create([
            'name'           => $request->nama_lengkap,
            'dob'            => $request->dob,
            'pob'            => $request->pob,
            'sex'            => $request->sex,
            'reference_type' => Dokter::class,
            'reference_id'   => 0,
        ]);

        $dokter = Dokter::create([
            'person_id'      => $person->id,
            'sip'            => $request->no_sip,
            'spesialis'      => $request->spesialisasi,
            'no_telepon'     => $request->telepon,
            'status'         => $request->aktif == 1 ? 'aktif' : 'nonaktif',
            'jadwal_praktek' => json_encode($jadwalFiltered),
        ]);

        $person->update(['reference_id' => $dokter->id]);

        $user = User::create([
            'person_id'      => $person->id,
            'username'       => $request->username,
            'email'          => $request->email,
            'password'       => bcrypt($request->password),
            'reference_type' => Dokter::class,
            'reference_id'   => $dokter->id,
        ]);

        $role = Role::where('name', 'dokter')->first();
        if ($role) $user->roles()->syncWithoutDetaching([$role->id]);

        $message = "Dokter berhasil ditambahkan.";
        if (!empty($errorMessages)) {
            $message .= "\n\nCatatan:\n" . implode("\n", $errorMessages);
        }

        return redirect()->route('dokter.table')->with('success', $message);
    }





    public function update(Request $r, $id)
    {
        $dokter = Dokter::with(['user', 'person'])->findOrFail($id);

        $validated = $r->validate([
            'name'       => 'required|string',
            'sip'        => 'required|string',
            'no_telepon' => 'required|string',
            'status'     => 'required|in:aktif,nonaktif',
            'jadwal'     => 'nullable|array',
        ]);

        $jadwalInput    = $validated['jadwal'] ?? [];
        $jadwalFiltered = [];
        $errorMessages  = [];

        foreach ($jadwalInput as $hari => $jam) {
            if (empty($jam['mulai']) || empty($jam['selesai'])) continue;

            $mulai   = strtotime($jam['mulai']);
            $selesai = strtotime($jam['selesai']);

            if ($mulai >= $selesai) {
                $errorMessages[] = ucfirst($hari) . ", jam selesai harus lebih besar dari jam mulai.";
                continue;
            }

            $jadwalFiltered[$hari] = $jam;
        }

        $dokter->update([
            'sip'            => $validated['sip'],
            'no_telepon'     => $validated['no_telepon'],
            'status'         => $validated['status'],
            'jadwal_praktek' => json_encode($jadwalFiltered),
        ]);

        $dokter->person->update(['name' => $validated['name']]);

        $message = "Data dokter berhasil diperbarui.";
        if (!empty($errorMessages)) {
            $message .= "\n\nCatatan:\n" . implode("\n", $errorMessages);
        }

        return redirect()
            ->route('dokter.view', $dokter->id)
            ->with('success', $message);
    }











    public function delete($id)
    {
        $dokter = Dokter::with(['user', 'person'])->findOrFail($id);

        // Hapus user terkait langsung tanpa model event
        if ($dokter->user) {
            DB::table('users')->where('id', $dokter->user->id)->delete();
        }

        // Hapus person terkait
        if ($dokter->person) {
            $dokter->person->delete();
        }

        // Hapus dokter
        $dokter->delete();

        return back()->with('success', 'Data dokter berhasil dihapus');
    }
}
