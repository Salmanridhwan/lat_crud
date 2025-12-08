@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Tambah Data Nilai (API)</h2>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Input Nilai</h5>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('nilai-api.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="NIM" class="form-label">Mahasiswa <span class="text-danger">*</span></label>
                            <select name="NIM" id="NIM" class="form-select @error('NIM') is-invalid @enderror" required>
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($mahasiswa as $mhs)
                                    <option value="{{ $mhs['NIM'] }}" {{ old('NIM') == $mhs['NIM'] ? 'selected' : '' }}>
                                        {{ $mhs['NIM'] }} - {{ $mhs['nama'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('NIM')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_mk" class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                            <select name="id_mk" id="id_mk" class="form-select @error('id_mk') is-invalid @enderror" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach($matakuliah as $mk)
                                    <option value="{{ $mk['id_mk'] }}" {{ old('id_mk') == $mk['id_mk'] ? 'selected' : '' }}>
                                        {{ $mk['nama_mk'] }} ({{ $mk['sks'] }} SKS)
                                    </option>
                                @endforeach
                            </select>
                            @error('id_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nilai" class="form-label">Nilai <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('nilai') is-invalid @enderror" 
                                   id="nilai" 
                                   name="nilai" 
                                   min="0" 
                                   max="100" 
                                   step="0.01"
                                   value="{{ old('nilai') }}" 
                                   required>
                            @error('nilai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Masukkan nilai antara 0-100</small>
                        </div>

                        <div class="mb-3">
                            <label for="berkas" class="form-label">Berkas (Optional)</label>
                            <input type="file" 
                                   class="form-control @error('berkas') is-invalid @enderror" 
                                   id="berkas" 
                                   name="berkas"
                                   accept=".pdf,.doc,.docx">
                            @error('berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: PDF, DOC, DOCX (Max: 2MB)</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                            <a href="{{ route('nilai-api.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
