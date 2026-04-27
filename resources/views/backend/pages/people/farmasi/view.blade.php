@extends('backend.master')

@section('title')
    <title>Dashboard | Aplikasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div class="d-flex flex-grow-1 flex-stack flex-wrap gap-2 mb-n10">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                            Account Overview
                        </h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted"><a href="/"
                                    class="text-muted text-hover-primary">Home</a></li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Account</li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-gray-900">Overview</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div class="card shadow-sm p-5">
                    <div class="d-flex flex-column align-items-center text-center">
                        <!-- Avatar -->
                        <div class="symbol symbol-150px position-relative mb-4">
                            <img src="{{ asset('assets/media/avatars/300-3.jpg') }}" alt="image"
                                class="border border-white border-4 rounded-3 shadow-sm" />
                            <div
                                class="position-absolute bottom-0 end-0 bg-success rounded-circle h-15px w-15px border border-white">
                            </div>
                        </div>

                        <!-- Nama & Info -->
                        <h2 class="fw-bold text-gray-800 mb-1">{{ $farmasi->person->name ?? 'Nama tidak tersedia' }}</h2>
                        <span class="text-muted mb-1">Jenis Kelamin: {{ $farmasi->person->sex ?? '-' }}</span>
                        <span class="text-muted mb-1">TTL: {{ $farmasi->person->pob ?? '-' }},
                            {{ $farmasi->person->dob ?? '-' }}</span>
                        <span class="text-muted mb-1">Email: {{ $farmasi->user->email ?? '-' }}</span>

                        <!-- Shift -->
                        <span class="text-muted mb-1">
                            Shift:
                            @if ($farmasi->shift === 'pagi')
                                <span class="badge bg-warning text-dark">Pagi</span>
                            @elseif ($farmasi->shift === 'siang')
                                <span class="badge bg-primary">Siang</span>
                            @elseif ($farmasi->shift === 'malam')
                                <span class="badge bg-info text-dark">Malam</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </span>

                        <!-- Detail Informasi Farmasi (rata tengah semua) -->
                        <div class="mt-4 text-center">
                            <div class="mb-2">
                                <span class="fw-semibold text-muted d-block">NIP</span>
                                <span class="fw-bold text-gray-800">{{ $farmasi->nip ?? '-' }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="fw-semibold text-muted d-block">Pendidikan Terakhir</span>
                                <span class="fw-bold text-gray-800">{{ $farmasi->pendidikan_terakhir ?? '-' }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="fw-semibold text-muted d-block">Status Kepegawaian</span>
                                <span class="fw-bold text-gray-800">{{ $farmasi->status_kepegawaian ?? '-' }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="fw-semibold text-muted d-block">Tanggal Mulai Kerja</span>
                                <span class="fw-bold text-gray-800">{{ $farmasi->tanggal_mulai_kerja ?? '-' }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="fw-semibold text-muted d-block">Status Akun</span>
                                @if ($farmasi->status === 'aktif')
                                    <span class="badge bg-success px-3 py-2">Aktif</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">Nonaktif</span>
                                @endif
                            </div>
                        </div>



                        <!-- Action Button -->
                        <div class="mt-4">
                            <button type="button" class="btn btn-light-warning btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalUpdateFarmasi">
                                Update Profile
                            </button>
                            <a href="#" class="btn btn-light btn-sm">Send Message</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Update Farmasi -->
    <!-- Modal Update Farmasi -->
    <div class="modal fade" id="modalUpdateFarmasi" tabindex="-1" aria-labelledby="modalUpdateLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-3 shadow-lg">

                <!-- Header -->
                <div class="modal-header border-0 pt-4 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('farmasi.update', $farmasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body pt-0">

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $farmasi->person->name ?? '') }}" required>
                        </div>

                        <!-- Tempat Lahir -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tempat Lahir</label>
                            <input type="text" name="pob" class="form-control"
                                value="{{ old('pob', $farmasi->person->pob ?? '') }}" required>
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="dob" class="form-control"
                                value="{{ old('dob', $farmasi->person->dob ?? '') }}" required>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="sex" class="form-select" required>
                                <option value="laki-laki"
                                    {{ ($farmasi->person->sex ?? '') === 'laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="perempuan"
                                    {{ ($farmasi->person->sex ?? '') === 'perempuan' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                        </div>


                        <hr class="my-3">

                        <!-- NIP -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIP</label>
                            <input type="text" name="nip" class="form-control"
                                value="{{ old('nip', $farmasi->nip ?? '') }}">
                        </div>

                        <!-- Pendidikan Terakhir -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_terakhir" class="form-control"
                                value="{{ old('pendidikan_terakhir', $farmasi->pendidikan_terakhir ?? '') }}">
                        </div>

                        <!-- Status Kepegawaian -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Kepegawaian</label>
                            <select class="form-select" name="status_kepegawaian" required>
                                <option value="" disabled
                                    {{ old('status_kepegawaian', $farmasi->status_kepegawaian ?? '') ? '' : 'selected' }}>
                                    Pilih Status</option>
                                <option value="tetap"
                                    {{ old('status_kepegawaian', $farmasi->status_kepegawaian ?? '') == 'tetap' ? 'selected' : '' }}>
                                    Pegawai Tetap</option>
                                <option value="kontrak"
                                    {{ old('status_kepegawaian', $farmasi->status_kepegawaian ?? '') == 'kontrak' ? 'selected' : '' }}>
                                    Pegawai Kontrak</option>
                                <option value="magang"
                                    {{ old('status_kepegawaian', $farmasi->status_kepegawaian ?? '') == 'magang' ? 'selected' : '' }}>
                                    Magang</option>
                            </select>
                        </div>


                        <!-- Tanggal Mulai Kerja -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai Kerja</label>
                            <input type="date" name="tanggal_mulai_kerja" class="form-control"
                                value="{{ old('tanggal_mulai_kerja', $farmasi->tanggal_mulai_kerja ?? '') }}">
                        </div>

                        <!-- Shift -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shift Kerja</label>
                            <select name="shift" class="form-select">
                                <option value="pagi" {{ ($farmasi->shift ?? '') === 'pagi' ? 'selected' : '' }}>Pagi
                                </option>
                                <option value="siang" {{ ($farmasi->shift ?? '') === 'siang' ? 'selected' : '' }}>Siang
                                </option>
                                <option value="malam" {{ ($farmasi->shift ?? '') === 'malam' ? 'selected' : '' }}>Malam
                                </option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Akun</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif" {{ $farmasi->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ $farmasi->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
