@extends('layouts.app')

@section('title', 'Edit Gallery - Sekolah Cahaya Rancamaya')

@section('content')
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">
            <i class="fas fa-edit me-2"></i>Edit Gallery
        </h1>
        <div>
            <a href="{{ route('gallery.show', $gallery) }}" class="btn btn-info me-2">
                <i class="fas fa-eye me-1"></i>Lihat
            </a>
            <a href="{{ route('gallery.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>Judul Gallery
                            </label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $gallery->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1"></i>Deskripsi
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description', $gallery->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image me-1"></i>Gambar Baru (Opsional)
                            </label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah gambar. Format yang didukung: JPEG, PNG, JPG, GIF. Maksimal 2MB.</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <!-- Current Image Preview -->
                            <div class="mt-3">
                                <label class="form-label">Gambar Saat Ini:</label>
                                <img src="{{ Storage::url($gallery->image_path) }}" class="img-thumbnail" style="max-width: 300px; max-height: 200px;" alt="Current image">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">
                                <i class="fas fa-tag me-1"></i>Kategori
                            </label>
                            <select class="form-select @error('category') is-invalid @enderror" 
                                    id="category" name="category" required>
                                <option value="">Pilih Kategori</option>
                                <option value="academic" {{ old('category', $gallery->category) == 'academic' ? 'selected' : '' }}>Akademik</option>
                                <option value="sports" {{ old('category', $gallery->category) == 'sports' ? 'selected' : '' }}>Olahraga</option>
                                <option value="events" {{ old('category', $gallery->category) == 'events' ? 'selected' : '' }}>Acara</option>
                                <option value="facilities" {{ old('category', $gallery->category) == 'facilities' ? 'selected' : '' }}>Fasilitas</option>
                                <option value="general" {{ old('category', $gallery->category) == 'general' ? 'selected' : '' }}>Umum</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" 
                                   {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                <i class="fas fa-star me-1"></i>Jadikan Featured Gallery
                            </label>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('gallery.show', $gallery) }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Gallery
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Preview image baru sebelum upload
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Buat preview jika belum ada
                let preview = document.getElementById('new-image-preview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.id = 'new-image-preview';
                    preview.className = 'mt-3 text-center';
                    document.getElementById('image').parentNode.appendChild(preview);
                }
                preview.innerHTML = `
                    <label class="form-label">Preview Gambar Baru:</label>
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 300px; max-height: 200px;" alt="Preview">
                    <p class="mt-2 text-muted">Preview gambar baru</p>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            // Hapus preview jika file dihapus
            const preview = document.getElementById('new-image-preview');
            if (preview) {
                preview.remove();
            }
        }
    });
</script>
@endsection
@endsection
