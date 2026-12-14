@extends('backend.layouts.app')
@section('title', 'Achievements')

@section('content')
    <style>
        .achievement-dropzone{border:2px dashed rgba(245,165,36,.7);border-radius:14px;padding:34px 16px;text-align:center;cursor:pointer;transition:.2s;background:rgba(245,165,36,.05)}
        .achievement-dropzone.over{background:rgba(245,165,36,.18);border-color:#f5a524}
        .achievement-dropzone .big{font-size:2.2rem;line-height:1}
        .achievement-image-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:14px;margin-top:22px}
        .achievement-image-card{position:relative;border:1px solid rgba(120,130,150,.25);border-radius:12px;overflow:hidden;background:var(--bs-card-bg,#fff)}
        .achievement-image-card img{display:block;width:100%;aspect-ratio:1/1;object-fit:contain;background:#f6f7f9;cursor:grab}
        .achievement-image-card img:active{cursor:grabbing}
        .achievement-image-delete{position:absolute;top:6px;right:6px;z-index:1;width:28px;height:28px;border:0;border-radius:50%;background:rgba(0,0,0,.65);color:#fff;line-height:1;font-size:15px;cursor:pointer}
        .achievement-image-delete:hover{background:#e5484d}
        .achievement-image-card.ghost{opacity:.35}
        .achievement-image-card.uploading img{cursor:default}
        .achievement-image-progress{height:5px;background:rgba(120,130,150,.25)}
        .achievement-image-progress i{display:block;height:100%;width:0;background:#f5a524;transition:width .15s}
        .achievement-image-card.failed .achievement-image-progress i{background:#e5484d;width:100%}
        .achievement-image-message{font-size:.72rem;color:#e5484d;padding:6px 8px;overflow-wrap:anywhere}
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-1">Achievement Pictures (<span id="imageCount">{{ $achievements->count() }}</span>)</h5>
                <small class="text-muted">Drag and drop pictures or a folder to upload. Drag pictures below to change their marquee order. JPG, PNG or WEBP, up to 10 MB each.</small>
            </div>
            <div class="card-body">
                <div class="achievement-dropzone" id="achievementDropzone">
                    <div class="big">🏆</div>
                    <p class="mb-1"><b>Drag &amp; drop achievement pictures here</b></p>
                    <p class="mb-3 text-muted">or</p>
                    <button type="button" class="btn btn-primary btn-sm" id="chooseAchievementImages">Choose pictures</button>
                    <button type="button" class="btn btn-label-primary btn-sm" id="chooseAchievementFolder">Choose a folder</button>
                    <div class="mt-3 small text-muted" id="uploadStatus"></div>
                </div>
                <input type="file" id="achievementImageInput" accept="image/jpeg,image/png,image/webp" multiple hidden>
                <input type="file" id="achievementFolderInput" webkitdirectory multiple hidden>

                <div class="achievement-image-grid" id="achievementImageGrid">
                    @foreach ($achievements as $achievement)
                        <div class="achievement-image-card" data-id="{{ $achievement->id }}">
                            <button type="button" class="achievement-image-delete" aria-label="Delete picture">×</button>
                            <img src="{{ $achievement->url }}" alt="Achievement image {{ $loop->iteration }}">
                        </div>
                    @endforeach
                </div>
                <p class="text-center text-muted mt-4 mb-0" id="noAchievementImages"
                    @if ($achievements->isNotEmpty()) style="display:none" @endif>No pictures yet. Add one or more achievement images above.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        (() => {
            const urls = {
                upload: @json(route('admin.achievements.store')),
                reorder: @json(route('admin.achievements.reorder')),
                destroy: @json(route('admin.achievements.destroy', '__ID__'))
            };
            const token = @json(csrf_token());
            const maxBytes = 10 * 1024 * 1024;
            const byId = id => document.getElementById(id);
            const grid = byId('achievementImageGrid');
            const dropzone = byId('achievementDropzone');
            const uploadStatus = byId('uploadStatus');
            const emptyMessage = byId('noAchievementImages');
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
                byId('imageCount').textContent = grid.querySelectorAll('.achievement-image-card[data-id]').length;
                emptyMessage.style.display = grid.children.length ? 'none' : '';
            };
            const saveOrder = () => {
                const ids = [...grid.querySelectorAll('.achievement-image-card[data-id]')].map(card => Number(card.dataset.id));
                if (!ids.length) return;
                api(urls.reorder, 'POST', { ids }).then(response => {
                    if (!response.ok) alert('Could not save the achievement picture order.');
                });
            };
            const updateStatus = () => {
                uploadStatus.textContent = total
                    ? `${uploaded + failed < total ? 'Uploading' : 'Finished'}: ${uploaded} / ${total} uploaded${failed ? `, ${failed} failed` : ''}`
                    : '';
            };
            const placeholder = name => {
                const card = document.createElement('div');
                card.className = 'achievement-image-card uploading';
                card.innerHTML = '<button type="button" class="achievement-image-delete" aria-label="Remove picture">×</button><img alt=""><div class="achievement-image-progress"><i></i></div>';
                card.querySelector('img').alt = name;
                card.querySelector('img').style.display = 'none';
                const filename = document.createElement('div');
                filename.className = 'achievement-image-message';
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
                error.className = 'achievement-image-message';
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
                        card.querySelector('.achievement-image-progress i').style.width = `${event.loaded / event.total * 100}%`;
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
                        card.className = 'achievement-image-card';
                        card.dataset.id = result.id;
                        card.innerHTML = '<button type="button" class="achievement-image-delete" aria-label="Delete picture">×</button><img alt="">';
                        card.querySelector('img').src = result.url;
                        finish(true);
                    } else {
                        card.classList.add('failed');
                        const error = document.createElement('div');
                        error.className = 'achievement-image-message';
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
                    error.className = 'achievement-image-message';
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
                const button = event.target.closest('.achievement-image-delete');
                if (!button) return;
                const card = button.closest('.achievement-image-card');
                if (!card.dataset.id) {
                    card.remove();
                    updateCount();
                    return;
                }
                if (!confirm('Delete this achievement picture permanently?')) return;
                api(urls.destroy.replace('__ID__', card.dataset.id), 'DELETE').then(response => {
                    if (!response.ok) {
                        alert('Could not delete the achievement picture.');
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
                    byId('achievementImageInput').click();
                }
            });
            byId('chooseAchievementImages').onclick = () => byId('achievementImageInput').click();
            byId('chooseAchievementFolder').onclick = () => byId('achievementFolderInput').click();
            ['achievementImageInput', 'achievementFolderInput'].forEach(id => byId(id).addEventListener('change', event => {
                addFiles(event.target.files);
                event.target.value = '';
            }));
            ['dragover', 'drop'].forEach(name => window.addEventListener(name, event => {
                if (!dropzone.contains(event.target)) event.preventDefault();
            }));
        })();
    </script>
@endsection
