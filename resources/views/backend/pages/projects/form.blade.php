@extends('backend.layouts.app')
@section('title', $project->exists ? 'Edit Project' : 'New Project')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $project->exists ? 'Project Details' : 'New Project' }}</h5>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-label-secondary btn-sm">← All Projects</a>
            </div>
            <div class="card-body">
                <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
                    method="POST">
                    @csrf
                    @if ($project->exists)
                        @method('PUT')
                    @endif
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="title">Project Title</label>
                            <input id="title" type="text" name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $project->title) }}" maxlength="120" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="products">Products / Equipment supplied</label>
                            <input id="products" type="text" name="products"
                                class="form-control @error('products') is-invalid @enderror"
                                value="{{ old('products', $project->products) }}" maxlength="255"
                                placeholder="e.g. Passenger lifts, escalators">
                            @error('products') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="project_period">Project duration / time</label>
                            <input id="project_period" type="text" name="project_period"
                                class="form-control @error('project_period') is-invalid @enderror"
                                value="{{ old('project_period', $project->project_period) }}" maxlength="120"
                                placeholder="e.g. January 2025 – March 2025">
                            @error('project_period') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="short_description">Short Description</label>
                            <textarea id="short_description" name="short_description" rows="2"
                                class="form-control @error('short_description') is-invalid @enderror" maxlength="500" required>{{ old('short_description', $project->short_description) }}</textarea>
                            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="details">Project Details</label>
                            <textarea id="details" name="details" rows="7"
                                class="form-control @error('details') is-invalid @enderror">{{ old('details', $project->details) }}</textarea>
                            @error('details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-primary">{{ $project->exists ? 'Save Changes' : 'Create Project' }}</button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-label-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        @if ($project->exists)
            <style>
                .project-dropzone{border:2px dashed rgba(245,165,36,.7);border-radius:14px;padding:34px 16px;text-align:center;cursor:pointer;transition:.2s;background:rgba(245,165,36,.05)}
                .project-dropzone.over{background:rgba(245,165,36,.18);border-color:#f5a524}
                .project-dropzone .big{font-size:2.2rem;line-height:1}
                .project-image-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:14px;margin-top:22px}
                .project-image-card{position:relative;border:1px solid rgba(120,130,150,.25);border-radius:12px;overflow:hidden;background:var(--bs-card-bg,#fff)}
                .project-image-card img{display:block;width:100%;aspect-ratio:1/1;object-fit:contain;background:#f6f7f9;cursor:grab}
                .project-image-card img:active{cursor:grabbing}
                .project-image-delete{position:absolute;top:6px;right:6px;width:28px;height:28px;border:0;border-radius:50%;background:rgba(0,0,0,.65);color:#fff;line-height:1;font-size:15px;cursor:pointer}
                .project-image-delete:hover{background:#e5484d}
                .project-image-cover{position:absolute;top:6px;left:6px;background:#f5a524;color:#1a1200;font-size:.7rem;font-weight:700;border-radius:20px;padding:2px 9px;display:none}
                .project-image-card:first-child .project-image-cover{display:block}
                .project-image-card.ghost{opacity:.35}
                .project-image-card.uploading img{display:grid;place-items:center;cursor:default}
                .project-image-progress{height:5px;background:rgba(120,130,150,.25)}
                .project-image-progress i{display:block;height:100%;width:0;background:#f5a524;transition:width .15s}
                .project-image-card.failed .project-image-progress i{background:#e5484d;width:100%}
                .project-image-message{font-size:.72rem;color:#e5484d;padding:6px 8px}
            </style>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-1">Project Pictures (<span id="imageCount">{{ $project->images->count() }}</span>)</h5>
                    <small class="text-muted">Drag pictures to change their order. The first picture is the project thumbnail and appears first in the slideshow. JPG, PNG or WEBP, up to 10 MB each.</small>
                </div>
                <div class="card-body">
                    <div class="project-dropzone" id="projectDropzone">
                        <div class="big">📷</div>
                        <p class="mb-1"><b>Drag &amp; drop pictures here</b></p>
                        <p class="mb-3 text-muted">or</p>
                        <button type="button" class="btn btn-primary btn-sm" id="chooseProjectImages">Choose pictures</button>
                        <button type="button" class="btn btn-label-primary btn-sm" id="chooseProjectFolder">Choose a folder</button>
                        <div class="mt-3 small text-muted" id="uploadStatus"></div>
                    </div>
                    <input type="file" id="projectImageInput" accept="image/jpeg,image/png,image/webp" multiple hidden>
                    <input type="file" id="projectFolderInput" webkitdirectory multiple hidden>

                    <div class="project-image-grid" id="projectImageGrid">
                        @foreach ($project->images as $image)
                            <div class="project-image-card" data-id="{{ $image->id }}">
                                <span class="project-image-cover">THUMBNAIL</span>
                                <button type="button" class="project-image-delete" aria-label="Delete picture">×</button>
                                <img src="{{ $image->url }}" alt="{{ $project->title }} photo {{ $loop->iteration }}">
                            </div>
                        @endforeach
                    </div>
                    <p class="text-center text-muted mt-4 mb-0" id="noProjectImages"
                        @if ($project->images->isNotEmpty()) style="display:none" @endif>No pictures yet. Add one or more images above.</p>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
            <script>
                (() => {
                    const urls = {
                        upload: @json(route('admin.projects.images.store', $project)),
                        reorder: @json(route('admin.projects.images.reorder', $project)),
                        destroy: @json(route('admin.project-images.destroy', '__ID__'))
                    };
                    const token = @json(csrf_token());
                    const maxBytes = 10 * 1024 * 1024;
                    const byId = id => document.getElementById(id);
                    const grid = byId('projectImageGrid');
                    const dropzone = byId('projectDropzone');
                    const uploadStatus = byId('uploadStatus');
                    const emptyMessage = byId('noProjectImages');
                    const queue = [];
                    let active = 0;
                    let total = 0;
                    let uploaded = 0;
                    let failed = 0;

                    const api = (url, method, body) => fetch(url, {
                        method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: body ? JSON.stringify(body) : undefined
                    });
                    const updateCount = () => {
                        byId('imageCount').textContent = grid.querySelectorAll('.project-image-card[data-id]').length;
                        emptyMessage.style.display = grid.children.length ? 'none' : '';
                    };
                    const saveOrder = () => {
                        const ids = [...grid.querySelectorAll('.project-image-card[data-id]')].map(card => Number(card.dataset.id));
                        if (!ids.length) return;
                        api(urls.reorder, 'POST', { ids }).then(response => {
                            if (!response.ok) alert('Could not save the picture order.');
                        });
                    };
                    const updateStatus = () => {
                        uploadStatus.textContent = total
                            ? `${uploaded + failed < total ? 'Uploading' : 'Finished'}: ${uploaded} / ${total} uploaded${failed ? `, ${failed} failed` : ''}`
                            : '';
                    };
                    const placeholder = name => {
                        const card = document.createElement('div');
                        card.className = 'project-image-card uploading';
                        card.innerHTML = '<button type="button" class="project-image-delete" aria-label="Remove picture">×</button><img alt=""><div class="project-image-progress"><i></i></div>';
                        card.querySelector('img').alt = name;
                        card.querySelector('img').style.display = 'none';
                        const filename = document.createElement('div');
                        filename.className = 'project-image-message';
                        filename.style.color = 'inherit';
                        filename.textContent = name;
                        card.appendChild(filename);
                        grid.appendChild(card);
                        return card;
                    };
                    const addError = (name, message) => {
                        const card = placeholder(name);
                        card.classList.add('failed');
                        const error = document.createElement('div');
                        error.className = 'project-image-message';
                        error.textContent = message;
                        card.appendChild(error);
                    };
                    const upload = ({ file, card }) => {
                        active++;
                        const xhr = new XMLHttpRequest();
                        const data = new FormData();
                        data.append('image', file);
                        xhr.open('POST', urls.upload);
                        xhr.setRequestHeader('Accept', 'application/json');
                        xhr.setRequestHeader('X-CSRF-TOKEN', token);
                        xhr.upload.onprogress = event => {
                            if (event.lengthComputable) {
                                card.querySelector('.project-image-progress i').style.width = `${event.loaded / event.total * 100}%`;
                            }
                        };
                        const finish = successful => {
                            active--;
                            successful ? uploaded++ : failed++;
                            updateStatus();
                            updateCount();
                            pump();
                        };
                        xhr.onload = () => {
                            if (xhr.status >= 200 && xhr.status < 300) {
                                const result = JSON.parse(xhr.responseText);
                                card.className = 'project-image-card';
                                card.dataset.id = result.id;
                                card.innerHTML = '<span class="project-image-cover">THUMBNAIL</span><button type="button" class="project-image-delete" aria-label="Delete picture">×</button><img alt="">';
                                card.querySelector('img').src = result.url;
                                finish(true);
                            } else {
                                card.classList.add('failed');
                                const error = document.createElement('div');
                                error.className = 'project-image-message';
                                error.textContent = xhr.status === 413
                                    ? 'File is too large for the server upload limit.'
                                    : `Upload failed (${xhr.status}).`;
                                card.appendChild(error);
                                finish(false);
                            }
                        };
                        xhr.onerror = () => {
                            card.classList.add('failed');
                            const error = document.createElement('div');
                            error.className = 'project-image-message';
                            error.textContent = 'Network error while uploading.';
                            card.appendChild(error);
                            finish(false);
                        };
                        xhr.send(data);
                    };
                    const pump = () => {
                        while (active < 3 && queue.length) upload(queue.shift());
                        if (!active && !queue.length && total) saveOrder();
                    };
                    const addFiles = files => {
                        const accepted = [...files].filter(file => /^image\/(jpeg|png|webp)$/.test(file.type));
                        const skipped = files.length - accepted.length;
                        accepted.sort((a, b) => a.name.localeCompare(b.name, undefined, { numeric: true }));
                        for (const file of accepted) {
                            total++;
                            if (file.size > maxBytes) {
                                failed++;
                                addError(file.name, 'Larger than 10 MB.');
                            } else {
                                queue.push({ file, card: placeholder(file.name) });
                            }
                        }
                        if (skipped) alert(`${skipped} file(s) skipped. Only JPG, PNG or WEBP pictures are allowed.`);
                        updateCount();
                        updateStatus();
                        pump();
                    };
                    const walk = entry => new Promise(resolve => {
                        if (entry.isFile) return entry.file(file => resolve([file]), () => resolve([]));
                        if (!entry.isDirectory) return resolve([]);
                        const reader = entry.createReader();
                        const entries = [];
                        const read = () => reader.readEntries(batch => {
                            if (!batch.length) {
                                Promise.all(entries.map(walk)).then(results => resolve(results.flat()));
                                return;
                            }
                            entries.push(...batch);
                            read();
                        }, () => resolve([]));
                        read();
                    });
                    const filesFromDrop = async transfer => {
                        const entries = [...transfer.items]
                            .map(item => item.webkitGetAsEntry && item.webkitGetAsEntry())
                            .filter(Boolean);
                        return entries.length
                            ? (await Promise.all(entries.map(walk))).flat()
                            : [...transfer.files];
                    };

                    if (typeof Sortable !== 'undefined') {
                        Sortable.create(grid, {
                            animation: 180,
                            ghostClass: 'ghost',
                            handle: 'img',
                            onEnd: saveOrder
                        });
                    }
                    grid.addEventListener('click', event => {
                        const button = event.target.closest('.project-image-delete');
                        if (!button) return;
                        const card = button.closest('.project-image-card');
                        if (!card.dataset.id) {
                            card.remove();
                            updateCount();
                            return;
                        }
                        if (!confirm('Delete this picture permanently?')) return;
                        api(urls.destroy.replace('__ID__', card.dataset.id), 'DELETE').then(response => {
                            if (!response.ok) {
                                alert('Could not delete the picture.');
                                return;
                            }
                            card.remove();
                            updateCount();
                            saveOrder();
                        });
                    });
                    ['dragenter', 'dragover'].forEach(name => dropzone.addEventListener(name, event => {
                        event.preventDefault();
                        dropzone.classList.add('over');
                    }));
                    ['dragleave', 'drop'].forEach(name => dropzone.addEventListener(name, event => {
                        event.preventDefault();
                        dropzone.classList.remove('over');
                    }));
                    dropzone.addEventListener('drop', async event => addFiles(await filesFromDrop(event.dataTransfer)));
                    dropzone.addEventListener('click', event => {
                        if (event.target === dropzone || event.target.classList.contains('big') || event.target.tagName === 'P') {
                            byId('projectImageInput').click();
                        }
                    });
                    byId('chooseProjectImages').onclick = () => byId('projectImageInput').click();
                    byId('chooseProjectFolder').onclick = () => byId('projectFolderInput').click();
                    ['projectImageInput', 'projectFolderInput'].forEach(id => byId(id).addEventListener('change', event => {
                        addFiles(event.target.files);
                        event.target.value = '';
                    }));
                    ['dragover', 'drop'].forEach(name => window.addEventListener(name, event => {
                        if (!dropzone.contains(event.target)) event.preventDefault();
                    }));
                })();
            </script>
        @endif
    </div>
@endsection
