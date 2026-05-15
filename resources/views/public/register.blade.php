@extends('layouts.app')

@section('title', 'Pendaftaran Anggota')

@section('content')
<style>
    /* === Base Styles === */
    .wizard-body { background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 2.5rem 1rem; }
    .form-container { width: 100%; max-width: 896px; margin: 0 auto; background-color: #fff; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1); overflow: hidden; }
    .form-padding { padding: 2rem; }
    h1 { font-size: 1.5rem; font-weight: 700; color: #1f2937; text-align: center; margin-bottom: 0.5rem; }
    .step-indicator { text-align: center; color: #6b7280; margin-bottom: 2rem; font-size: 0.875rem; }

    /* === Progress Bar === */
    .progress-bar-wrapper { padding: 2rem 2rem 0 2rem; }
    .progress-bar-container { position: relative; }
    .progress-bar-bg { background-color: #e5e7eb; border-radius: 9999px; height: 0.5rem; }
    .progress-bar-fg { position: absolute; top: 0; left: 0; background-color: #2563eb; border-radius: 9999px; height: 0.5rem; transition: width 0.5s ease-out; }
    .progress-labels { display: flex; justify-content: space-between; margin-top: 0.5rem; font-size: 0.75rem; color: #6b7280; }
    .progress-labels .active { color: #2563eb; font-weight: 600; }
    
    /* === Form Elements === */
    .form-grid { display: grid; gap: 1.5rem; }
    label.form-label { font-weight: 600; color: #374151; display: block; padding-bottom: 0.25rem; }
    input[type="text"], input[type="email"], input[type="password"], input[type="tel"], input[type="number"], select, textarea { width: 100%; border: 1px solid #d1d5db; border-radius: 0.5rem; padding: 0.75rem 1rem; transition: border-color 0.2s, box-shadow 0.2s; }
    input:focus, select:focus, textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2); }
    
    /* Style untuk input yang error */
    .input-error { border-color: #ef4444 !important; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2) !important; }

    /* === Custom Radio Card === */
    .radio-card-grid { display: grid; gap: 1rem; }
    .radio-flex-group { display: flex; flex-wrap: wrap; gap: 1rem; }
    .radio-card { padding: 1rem; text-align: center; border-radius: 0.5rem; border: 2px solid #e5e7eb; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .radio-card.selected { border-color: #2563eb; background-color: #eff6ff; color: #1d4ed8; }
    .radio-card-sm { padding: 0.75rem; font-weight: 500;}
    .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border-width: 0; }

    /* === Custom File Upload === */
    .file-dropzone { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; height: 12rem; border: 2px dashed #d1d5db; border-radius: 0.5rem; cursor: pointer; background-color: #f9fafb; }
    .file-dropzone:hover { background-color: #f3f4f6; }

    /* === Navigation === */
    .nav-buttons { margin-top: 2.5rem; display: flex; justify-content: space-between; }
    .nav-buttons button { border: none; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; cursor: pointer; transition: background-color 0.2s; }
    .nav-buttons button:disabled { background-color: #9ca3af; cursor: not-allowed; }
    .btn-prev { background-color: #e5e7eb; color: #374151; }
    .btn-prev:hover { background-color: #d1d5db; }
    .btn-next { background-color: #2563eb; color: #fff; margin-left: auto; }
    .btn-next:hover { background-color: #1d4ed8; }
    .btn-submit { background-color: #16a34a; color: #fff; margin-left: auto; }
    .btn-submit:hover { background-color: #15803d; }
    .text-center { text-align: center; margin-top: 1.5rem; }
    .text-center a { color: #64748b; text-decoration: none; }
    .text-center a:hover { color: #2563eb; text-decoration: underline; }

    /* === Error Message === */
    .error-box { background-color: #fee2e2; border-left: 4px solid #ef4444; color: #b91c1c; padding: 1rem; margin-bottom: 1.5rem; border-radius: 0.5rem; }
    .error-box ul { list-style-position: inside; list-style-type: disc; }

    /* === Responsive === */
    @media (min-width: 640px) { .sm-grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (min-width: 768px) { .md-grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .md-col-span-2 { grid-column: span 2 / span 2; } }
</style>

<div class="wizard-body">
    <div class="form-container" 
        x-data="{ 
            step: 1, 
            totalSteps: 4,
            main_profession: '{{ old('main_profession', '') }}', 
            profession: '{{ old('profession', '') }}',
            documentName: '',
            
            validateAndNext() {
                let currentStepContainer = this.$refs['step' + this.step];
                if (!currentStepContainer) return;
                
                let inputs = currentStepContainer.querySelectorAll('input[required], select[required], textarea[required]');
                let allValid = true;

                this.$el.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));

                inputs.forEach(input => {
                    if (input.offsetParent !== null) { // Check if element is visible
                        if (!input.value.trim()) {
                            allValid = false;
                            input.classList.add('input-error');
                        }
                    }
                });

                if (allValid) {
                    this.step++;
                }
            }
        }">

        <div class="progress-bar-wrapper">
             <div class="progress-bar-container"><div class="progress-bar-bg"></div><div class="progress-bar-fg" :style="'width: ' + ((step - 1) / (totalSteps - 1)) * 100 + '%'"></div></div>
             <div class="progress-labels"><span :class="{ 'active': step >= 1 }">Akun</span><span :class="{ 'active': step >= 2 }">Profil</span><span :class="{ 'active': step >= 3 }">Detail Produksi</span><span :class="{ 'active': step >= 4 }">Dokumen</span></div>
        </div>

        <div class="form-padding">
            <h1>
                <span x-show="step === 1">Buat Akun Anda</span>
                <span x-show="step === 2">Lengkapi Profil Pribadi</span>
                <span x-show="step === 3">Detail Informasi Profesi</span>
                <span x-show="step === 4">Upload Dokumen Pendukung</span>
            </h1>
            <p class="step-indicator">Langkah <span x-text="step"></span> dari <span x-text="totalSteps"></span></p>

            @if ($errors->any())
                <div class="error-box"><strong>Terjadi Kesalahan:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="profession" :value="profession || main_profession">

                <div x-show="step === 1" x-ref="step1">
                    <div class="form-grid md-grid-cols-2">
                        <div><label class="form-label" for="name">Nama Lengkap</label><input type="text" name="name" id="name" value="{{ old('name') }}" required></div>
                        <div><label class="form-label" for="email">Alamat Email</label><input type="email" name="email" id="email" value="{{ old('email') }}" required></div>
                        <div><label class="form-label" for="password">Password</label><input type="password" name="password" id="password" required></div>
                        <div><label class="form-label" for="password_confirmation">Konfirmasi Password</label><input type="password" name="password_confirmation" id="password_confirmation" required></div>
                    </div>
                </div>

                <div x-show="step === 2" x-ref="step2">
                     <div class="form-grid md-grid-cols-2">
                        <div>
                            <label class="form-label" for="regency">Kota / Kabupaten</label>
                            <select name="regency" id="regency" required>
                                <option value="">-- Pilih Kota/Kabupaten --</option>
                                <option value="Kab. Bandung" @if(old('regency') == 'Kab. Bandung') selected @endif>Kab. Bandung</option> <option value="Kab. Bandung Barat" @if(old('regency') == 'Kab. Bandung Barat') selected @endif>Kab. Bandung Barat</option> <option value="Kab. Bekasi" @if(old('regency') == 'Kab. Bekasi') selected @endif>Kab. Bekasi</option> <option value="Kab. Bogor" @if(old('regency') == 'Kab. Bogor') selected @endif>Kab. Bogor</option> <option value="Kab. Ciamis" @if(old('regency') == 'Kab. Ciamis') selected @endif>Kab. Ciamis</option> <option value="Kab. Cianjur" @if(old('regency') == 'Kab. Cianjur') selected @endif>Kab. Cianjur</option> <option value="Kab. Cirebon" @if(old('regency') == 'Kab. Cirebon') selected @endif>Kab. Cirebon</option> <option value="Kab. Garut" @if(old('regency') == 'Kab. Garut') selected @endif>Kab. Garut</option> <option value="Kab. Indramayu" @if(old('regency') == 'Kab. Indramayu') selected @endif>Kab. Indramayu</option> <option value="Kab. Karawang" @if(old('regency') == 'Kab. Karawang') selected @endif>Kab. Karawang</option> <option value="Kab. Kuningan" @if(old('regency') == 'Kab. Kuningan') selected @endif>Kab. Kuningan</option> <option value="Kab. Majalengka" @if(old('regency') == 'Kab. Majalengka') selected @endif>Kab. Majalengka</option> <option value="Kab. Pangandaran" @if(old('regency') == 'Kab. Pangandaran') selected @endif>Kab. Pangandaran</option> <option value="Kab. Purwakarta" @if(old('regency') == 'Kab. Purwakarta') selected @endif>Kab. Purwakarta</option> <option value="Kab. Subang" @if(old('regency') == 'Kab. Subang') selected @endif>Kab. Subang</option> <option value="Kab. Sukabumi" @if(old('regency') == 'Kab. Sukabumi') selected @endif>Kab. Sukabumi</option> <option value="Kab. Sumedang" @if(old('regency') == 'Kab. Sumedang') selected @endif>Kab. Sumedang</option> <option value="Kab. Tasikmalaya" @if(old('regency') == 'Kab. Tasikmalaya') selected @endif>Kab. Tasikmalaya</option> <option value="Kota Bandung" @if(old('regency') == 'Kota Bandung') selected @endif>Kota Bandung</option> <option value="Kota Banjar" @if(old('regency') == 'Kota Banjar') selected @endif>Kota Banjar</option> <option value="Kota Bekasi" @if(old('regency') == 'Kota Bekasi') selected @endif>Kota Bekasi</option> <option value="Kota Bogor" @if(old('regency') == 'Kota Bogor') selected @endif>Kota Bogor</option> <option value="Kota Cimahi" @if(old('regency') == 'Kota Cimahi') selected @endif>Kota Cimahi</option> <option value="Kota Cirebon" @if(old('regency') == 'Kota Cirebon') selected @endif>Kota Cirebon</option> <option value="Kota Depok" @if(old('regency') == 'Kota Depok') selected @endif>Kota Depok</option> <option value="Kota Sukabumi" @if(old('regency') == 'Kota Sukabumi') selected @endif>Kota Sukabumi</option> <option value="Kota Tasikmalaya" @if(old('regency') == 'Kota Tasikmalaya') selected @endif>Kota Tasikmalaya</option>
                            </select>
                        </div>
                        <div><label class="form-label" for="phone">Nomor Telepon / WhatsApp</label><input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required></div>
                        <div class="md-col-span-2"><label class="form-label" for="address">Detail Alamat</label><textarea name="address" id="address" rows="3" required>{{ old('address') }}</textarea></div>
                        <div class="md-col-span-2">
                            <label class="form-label">Kategori Profesi</label>
                            <div class="radio-card-grid sm-grid-cols-3" style="margin-top: 0.5rem;">
                                <label><input type="radio" x-model="main_profession" @change="profession = ''" name="main_profession_radio" value="USAHA" class="sr-only"><div class="radio-card" :class="{'selected': main_profession === 'USAHA'}">Usaha</div></label>
                                <label><input type="radio" x-model="main_profession" @change="profession = ''" name="main_profession_radio" value="AKADEMISI" class="sr-only"><div class="radio-card" :class="{'selected': main_profession === 'AKADEMISI'}">Akademisi</div></label>
                                <label><input type="radio" x-model="main_profession" @change="profession = ''" name="main_profession_radio" value="PENELITI" class="sr-only"><div class="radio-card" :class="{'selected': main_profession === 'PENELITI'}">Peneliti</div></label>
                            </div>
                        </div>
                        <div class="md-col-span-2" x-show="main_profession === 'USAHA' || main_profession === 'AKADEMISI'" x-transition>
                             <label class="form-label">Detail Profesi</label>
                             <div class="radio-flex-group" style="margin-top: 0.5rem;">
                                <template x-if="main_profession === 'USAHA'">
                                    <div class="radio-flex-group">
                                        <label><input type="radio" name="profession_radio" x-model="profession" value="Konsumsi" class="sr-only"><div class="radio-card radio-card-sm" :class="{'selected': profession === 'Konsumsi'}">Konsumsi </div></label>
                                        <label><input type="radio" name="profession_radio" x-model="profession" value="Benih" class="sr-only"><div class="radio-card radio-card-sm" :class="{'selected': profession === 'Benih'}">Benih</div></label>
                                        
                                    </div>
                                </template>
                                <template x-if="main_profession === 'AKADEMISI'">
                                    <div class="radio-flex-group">
                                        <label><input type="radio" name="profession_radio" x-model="profession" value="Guru" class="sr-only"><div class="radio-card radio-card-sm" :class="{'selected': profession === 'Guru'}">Guru</div></label>
                                        <label><input type="radio" name="profession_radio" x-model="profession" value="Dosen" class="sr-only"><div class="radio-card radio-card-sm" :class="{'selected': profession === 'Dosen'}">Dosen</div></label>
                                        <label><input type="radio" name="profession_radio" x-model="profession" value="Mahasiswa" class="sr-only"><div class="radio-card radio-card-sm" :class="{'selected': profession === 'Mahasiswa'}">Mahasiswa</div></label>
                                        <label><input type="radio" name="profession_radio" x-model="profession" value="Penyuluh" class="sr-only"><div class="radio-card radio-card-sm" :class="{'selected': profession === 'Penyuluh'}">Penyuluh</div></label>

                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="step === 3" x-ref="step3">
                    <div x-show="!main_profession" class="text-center text-gray-500">
                        <p>Silakan pilih Kategori Profesi di langkah sebelumnya untuk melanjutkan.</p>
                    </div>
                    <div class="form-grid md-grid-cols-2">
                        <div class="md-col-span-2" x-show="main_profession === 'USAHA'" x-transition>
                             <div class="form-grid md-grid-cols-2">
                                <div><label class="form-label" for="business_name">Nama Usaha</label><input type="text" name="business_name" id="business_name" value="{{ old('business_name') }}"></div>
                                <div><label class="form-label" for="production_capacity">Kapasitas Produksi (Kg / siklus)</label><input type="number" name="production_capacity" id="production_capacity" value="{{ old('production_capacity') }}"></div>
                                <div class="md-col-span-2" x-show="profession === 'Konsumsi'"><label class="form-label" for="species_pengolah">Kategori Produk</label><select name="species_pengolah" id="species_pengolah"><option value="">-- Pilih Spesies --</option>@foreach($species as $spec)<option value="{{ $spec }}" @if(old('species_pengolah') == $spec) selected @endif>{{ $spec }}</option>@endforeach</select></div>
                                <div class="md-col-span-2" x-show="profession === 'Benih'"><label class="form-label" for="species_benih">Kategori Produk</label><select name="species_benih" id="species_benih"><option value="">-- Pilih Jenis Olahan --</option>@foreach($olahans as $olahan)<option value="{{ $olahan }}" @if(old('species_benih') == $olahan) selected @endif>{{ $olahan }}</option>@endforeach</select></div>
                             </div>
                        </div>
                        <div class="md-col-span-2" x-show="main_profession === 'AKADEMISI' || main_profession === 'PENELITI'" x-transition>
                            <label class="form-label" for="institution_name">Asal Lembaga / Instansi / Sekolah</label><input type="text" name="institution_name" id="institution_name" value="{{ old('institution_name') }}">
                        </div>
                    </div>
                </div>
                
                <div x-show="step === 4" x-ref="step4">
                    <label class="form-label">Upload KTP (JPG, PNG, PDF - Max 2MB)</label>
                    <label for="document" class="file-dropzone">
                        <div style="text-align: center;">
                            <svg style="width: 2.5rem; height: 2.5rem; margin: 0 auto 0.75rem auto; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p style="margin-bottom: 0.5rem; font-size: 0.875rem; color: #6b7280;"><span style="font-weight: 600;">Klik untuk upload</span> atau seret file</p>
                            <p x-show="!documentName" style="font-size: 0.75rem; color: #6b7280;">JPG, PNG, PDF (MAX. 2MB)</p>
                            <p x-show="documentName" style="margin-top: 0.5rem; font-size: 0.875rem; color: #16a34a; font-weight: 600;" x-text="documentName"></p>
                        </div>
                        <input id="document" name="document" type="file" class="sr-only" @change="documentName = $event.target.files.length > 0 ? $event.target.files[0].name : ''" required>
                    </label>
                </div>
                
                <div class="nav-buttons">
                    <button type="button" x-show="step > 1" @click.prevent="step--" class="btn-prev">Kembali</button>
                    <button type="button" x-show="step < totalSteps" @click.prevent="validateAndNext()" class="btn-next">Lanjut</button>
                    <button type="submit" x-show="step === totalSteps" class="btn-submit">Daftar Sekarang</button>
                    {{-- <button type="submit"  class="btn-submit">Daftar Sekarang</button> --}}

                </div>
            </form>
        </div>
    </div>
    <div class="text-center">
        <a href="{{ route('home') }}">&larr; Kembali ke Halaman Utama</a>
    </div>
</div>
@endsection