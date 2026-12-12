@php
    $editing = isset($mahasiswa);
@endphp

<div class="form-grid">
    <label>
        <span>Program Studi</span>
        <select name="program_studi_id" required>
            <option value="">Pilih program studi</option>
            @foreach ($programStudis as $prodi)
                <option value="{{ $prodi->id }}"
                    @selected((string) old('program_studi_id', $editing ? $mahasiswa->program_studi_id : '') === (string) $prodi->id)>
                    {{ $prodi->kode }} - {{ $prodi->nama }}
                </option>
            @endforeach
        </select>
    </label>
    <label><span>NIM</span><input name="nim" value="{{ old('nim', $editing ? $mahasiswa->nim : '') }}" required></label>
    <label><span>Nama</span><input name="nama" value="{{ old('nama', $editing ? $mahasiswa->nama : '') }}" required></label>
    <label><span>Email</span><input type="email" name="email" value="{{ old('email', $editing ? $mahasiswa->email : '') }}" required></label>
    <label><span>Angkatan</span><input type="number" name="angkatan" min="2000" max="2100" value="{{ old('angkatan', $editing ? $mahasiswa->angkatan : '2026') }}" required></label>
    <label class="checkbox-label">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $editing ? $mahasiswa->aktif : true))>
        <span>Mahasiswa aktif</span>
    </label>
</div>

<h2 class="form-section-title">Profil Mahasiswa</h2>
<div class="form-grid">
    <label><span>Tempat lahir</span><input name="tempat_lahir" value="{{ old('tempat_lahir', $editing ? $mahasiswa->profil?->tempat_lahir : '') }}"></label>
    <label><span>Tanggal lahir</span><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $editing ? $mahasiswa->profil?->tanggal_lahir?->format('Y-m-d') : '') }}"></label>
    <label><span>Telepon</span><input name="telepon" value="{{ old('telepon', $editing ? $mahasiswa->profil?->telepon : '') }}"></label>
    <label class="full-width"><span>Alamat</span><textarea name="alamat" rows="3">{{ old('alamat', $editing ? $mahasiswa->profil?->alamat : '') }}</textarea></label>
</div>

<h2 class="form-section-title">Pilihan Mata Kuliah (Pivot KRS)</h2>
<div class="form-grid">
    <label><span>Tahun akademik</span><input name="tahun_akademik" value="{{ old('tahun_akademik', '2026/2027') }}" maxlength="9" required></label>
    <label>
        <span>Semester</span>
        <select name="semester" required>
            <option value="ganjil" @selected(old('semester', 'ganjil') === 'ganjil')>Ganjil</option>
            <option value="genap" @selected(old('semester') === 'genap')>Genap</option>
        </select>
    </label>
    <label>
        <span>Status pivot</span>
        <select name="status_pivot" required>
            @foreach (['draft', 'diajukan', 'disetujui'] as $status)
                <option value="{{ $status }}" @selected(old('status_pivot', 'draft') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </label>
</div>

@php
    $selected = old('mata_kuliah_ids', $editing ? ($selectedMataKuliah ?? []) : []);
@endphp
<div class="checkbox-grid">
    @foreach ($mataKuliahs as $mataKuliah)
        <label class="checkbox-card">
            <input type="checkbox" name="mata_kuliah_ids[]" value="{{ $mataKuliah->id }}"
                @checked(in_array($mataKuliah->id, $selected, false))>
            <span>
                <strong>{{ $mataKuliah->kode }} - {{ $mataKuliah->nama }}</strong>
                <small>{{ $mataKuliah->sks }} SKS</small>
            </span>
        </label>
    @endforeach
</div>
