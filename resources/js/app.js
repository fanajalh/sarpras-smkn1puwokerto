window.loadHtml5Qrcode = async () => {
    if (window.Html5Qrcode) {
        return window.Html5Qrcode;
    }

    const mod = await import('html5-qrcode');
    window.Html5Qrcode = mod.Html5Qrcode;

    return window.Html5Qrcode;
};

(function initSimasCustomSelects() {
    const nativeValueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
    let activeMenu = null;
    let activeTrigger = null;

    const closeActiveMenu = () => {
        if (activeMenu) {
            activeMenu.remove();
            activeMenu = null;
        }
        if (activeTrigger) {
            activeTrigger.setAttribute('aria-expanded', 'false');
            activeTrigger = null;
        }
    };

    const getSelectedText = (select) => {
        const option = select.options[select.selectedIndex];
        return option ? option.textContent.trim() : '';
    };

    const enhanceSelect = (select) => {
        if (select.dataset.simasEnhanced === '1') return;
        select.dataset.simasEnhanced = '1';

        const classes = Array.from(select.classList).filter((c) => c !== 'simas-select');
        const isFullWidth = classes.includes('w-full');

        const wrapper = document.createElement('div');
        wrapper.className = isFullWidth ? 'relative w-full' : 'relative inline-block';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.className = ['simas-dropdown-trigger', ...classes].join(' ');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';
        labelSpan.textContent = getSelectedText(select);

        const chevronSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevronSvg.setAttribute('viewBox', '0 0 24 24');
        chevronSvg.setAttribute('fill', 'none');
        chevronSvg.setAttribute('stroke', 'currentColor');
        chevronSvg.setAttribute('stroke-width', '2');
        chevronSvg.setAttribute('stroke-linecap', 'round');
        chevronSvg.setAttribute('stroke-linejoin', 'round');
        chevronSvg.setAttribute('class', 'simas-dropdown-chevron');
        chevronSvg.innerHTML = '<path d="m6 9 6 6 6-6"/>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevronSvg);

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        wrapper.appendChild(trigger);

        // Hide native select cleanly while keeping form submission and validation intact
        select.style.position = 'absolute';
        select.style.opacity = '0';
        select.style.pointerEvents = 'none';
        select.style.width = '1px';
        select.style.height = '1px';
        select.style.margin = '0';
        select.tabIndex = -1;

        const syncLabel = () => {
            labelSpan.textContent = getSelectedText(select);
            trigger.disabled = select.disabled;
            trigger.classList.toggle('opacity-60', select.disabled);
            trigger.classList.toggle('cursor-not-allowed', select.disabled);
        };

        syncLabel();

        // Automatically keep custom dropdown synced when options or disabled state change dynamically
        const observer = new MutationObserver(() => {
            syncLabel();
            if (activeTrigger === trigger) {
                closeActiveMenu();
            }
        });
        observer.observe(select, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['disabled'],
        });

        // Keep label synced when JS programmatically assigns select.value
        if (nativeValueDescriptor && nativeValueDescriptor.set && nativeValueDescriptor.get) {
            Object.defineProperty(select, 'value', {
                configurable: true,
                get() {
                    return nativeValueDescriptor.get.call(this);
                },
                set(val) {
                    nativeValueDescriptor.set.call(this, val);
                    syncLabel();
                },
            });
        }

        select.addEventListener('change', syncLabel);

        const openMenu = () => {
            if (select.disabled) return;
            if (activeTrigger === trigger) {
                closeActiveMenu();
                return;
            }
            closeActiveMenu();

            const menu = document.createElement('div');
            menu.className = 'simas-dropdown-menu';
            menu.setAttribute('role', 'listbox');

            const isSearchable = select.dataset.searchable === 'true' || select.options.length > 5;
            let searchInput = null;
            if (isSearchable) {
                const searchWrap = document.createElement('div');
                searchWrap.className = 'simas-dropdown-search-wrap';
                searchInput = document.createElement('input');
                searchInput.type = 'text';
                searchInput.className = 'simas-dropdown-search';
                searchInput.placeholder = select.dataset.searchPlaceholder || 'Cari pilihan...';
                searchInput.setAttribute('aria-label', searchInput.placeholder);
                searchInput.addEventListener('click', (e) => e.stopPropagation());
                searchWrap.appendChild(searchInput);
                menu.appendChild(searchWrap);
            }

            const optionsListWrap = document.createElement('div');
            menu.appendChild(optionsListWrap);

            const emptyState = document.createElement('div');
            emptyState.className = 'simas-dropdown-empty hidden';
            emptyState.textContent = 'Tidak ditemukan';
            menu.appendChild(emptyState);

            const buildOptionButton = (opt) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'option');
                const isSelected = opt.value === select.value && opt.selected;
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.className = 'simas-dropdown-option' + (isSelected ? ' is-selected' : '');
                btn.dataset.searchText = opt.textContent.trim().toLowerCase();

                const textEl = document.createElement('span');
                textEl.className = 'truncate';
                textEl.textContent = opt.textContent.trim();
                btn.appendChild(textEl);

                if (isSelected) {
                    const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    check.setAttribute('viewBox', '0 0 24 24');
                    check.setAttribute('fill', 'none');
                    check.setAttribute('stroke', 'currentColor');
                    check.setAttribute('stroke-width', '2.5');
                    check.setAttribute('stroke-linecap', 'round');
                    check.setAttribute('stroke-linejoin', 'round');
                    check.setAttribute('class', 'w-3.5 h-3.5 shrink-0');
                    check.innerHTML = '<path d="M20 6 9 17l-5-5"/>';
                    btn.appendChild(check);
                }

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const prevVal = select.value;
                    nativeValueDescriptor.set.call(select, opt.value);
                    syncLabel();
                    closeActiveMenu();
                    if (prevVal !== opt.value) {
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    trigger.focus();
                });

                return btn;
            };

            Array.from(select.children).forEach((child) => {
                if (child.tagName === 'OPTGROUP') {
                    const groupLabel = document.createElement('div');
                    groupLabel.className = 'simas-dropdown-group';
                    groupLabel.textContent = child.label;
                    optionsListWrap.appendChild(groupLabel);
                    Array.from(child.children).forEach((opt) => {
                        if (opt.tagName === 'OPTION') {
                            optionsListWrap.appendChild(buildOptionButton(opt));
                        }
                    });
                } else if (child.tagName === 'OPTION') {
                    optionsListWrap.appendChild(buildOptionButton(child));
                }
            });

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    const q = searchInput.value.trim().toLowerCase();
                    let visibleCount = 0;
                    optionsListWrap.querySelectorAll('.simas-dropdown-option').forEach((btn) => {
                        const match = !q || (btn.dataset.searchText || '').includes(q);
                        btn.style.display = match ? '' : 'none';
                        if (match) visibleCount++;
                    });
                    optionsListWrap.querySelectorAll('.simas-dropdown-group').forEach((grp) => {
                        grp.style.display = q ? 'none' : '';
                    });
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                });
            }

            document.body.appendChild(menu);

            const rect = trigger.getBoundingClientRect();
            const minWidth = Math.max(rect.width, 195);
            menu.style.minWidth = `${minWidth}px`;
            menu.style.maxWidth = `${Math.max(minWidth, 360)}px`;

            const menuHeight = Math.min(menu.scrollHeight, 290);
            const spaceBelow = window.innerHeight - rect.bottom - 10;
            const spaceAbove = rect.top - 10;
            const openUpward = spaceBelow < menuHeight && spaceAbove > spaceBelow;

            const top = openUpward
                ? Math.max(8, rect.top - menuHeight - 6)
                : Math.min(window.innerHeight - menuHeight - 8, rect.bottom + 6);

            let left = rect.left;
            if (left + minWidth > window.innerWidth - 12) {
                left = Math.max(12, window.innerWidth - minWidth - 12);
            }

            menu.style.top = `${top}px`;
            menu.style.left = `${left}px`;

            trigger.setAttribute('aria-expanded', 'true');
            activeMenu = menu;
            activeTrigger = trigger;

            if (searchInput) {
                requestAnimationFrame(() => searchInput.focus());
            } else {
                const selectedEl = menu.querySelector('.is-selected');
                if (selectedEl) {
                    selectedEl.scrollIntoView({ block: 'nearest' });
                }
            }
        };

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            openMenu();
        });

        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openMenu();
            }
        });
    };

    const enhanceAll = () => {
        document.querySelectorAll('select.simas-select').forEach(enhanceSelect);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhanceAll);
    } else {
        enhanceAll();
    }
    document.addEventListener('simas:spa-loaded', () => {
        closeActiveMenu();
        enhanceAll();
    });

    document.addEventListener('click', (e) => {
        if (activeMenu && !activeMenu.contains(e.target) && activeTrigger && !activeTrigger.contains(e.target)) {
            closeActiveMenu();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeActiveMenu();
        }
    });

    window.addEventListener('resize', closeActiveMenu);
    window.addEventListener('scroll', (e) => {
        if (activeMenu && e.target !== activeMenu && !activeMenu.contains(e.target)) {
            closeActiveMenu();
        }
    }, true);
})();

(function initSimasPhotoUploaders() {
    const setupUploader = (root) => {
        if (root.dataset.uploaderReady === '1') return;
        root.dataset.uploaderReady = '1';

        const maxFiles = Math.max(1, parseInt(root.dataset.max || '3', 10));
        const maxMb = Math.max(1, parseInt(root.dataset.maxMb || '4', 10));
        const maxBytes = maxMb * 1024 * 1024;
        const isCompact = root.dataset.compact === '1';

        const realInput = root.querySelector('[data-photo-real]');
        const addPicker = root.querySelector('[data-photo-add]');
        const replacePicker = root.querySelector('[data-photo-replace]');
        const grid = root.querySelector('[data-photo-grid]');
        const counterEl = root.querySelector('[data-photo-counter]');
        const errorEl = root.querySelector('[data-photo-error]');

        if (!realInput || !addPicker || !replacePicker || !grid) return;

        let selectedFiles = [];
        let replaceIndex = -1;
        root.__simasSelectedFiles = selectedFiles;
        root.__simasFieldName = realInput.getAttribute('name') || 'photos[]';

        const showError = (msg) => {
            if (!errorEl) return;
            if (!msg) {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                return;
            }
            errorEl.textContent = msg;
            errorEl.classList.remove('hidden');
        };

        const syncRealInput = () => {
            root.__simasSelectedFiles = selectedFiles.slice();
            try {
                const dt = new DataTransfer();
                selectedFiles.forEach((f) => dt.items.add(f));
                realInput.files = dt.files;
            } catch {
                // Fallback handled by SPA FormData serializer using root.__simasSelectedFiles
            }
        };

        const ALLOWED_EXT_RE = /\.(jpe?g|jfif|png|webp|gif|bmp)$/i;
        const SERVER_SAFE_MIME = new Set(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

        const isCandidateImage = (file) => {
            if (!file) return false;
            if (file.type && file.type.startsWith('image/')) return true;
            return ALLOWED_EXT_RE.test(file.name || '');
        };

        const loadImageFromFile = (file) => new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            let settled = false;
            const cleanup = () => {
                if (!settled) {
                    settled = true;
                    clearTimeout(timer);
                    URL.revokeObjectURL(url);
                }
            };
            const timer = setTimeout(() => {
                cleanup();
                reject(new Error('decode_timeout'));
            }, 10000);
            img.onload = () => {
                cleanup();
                resolve(img);
            };
            img.onerror = () => {
                cleanup();
                reject(new Error('decode_failed'));
            };
            img.src = url;
        });

        const canvasToBlob = (canvas, type, quality) => new Promise((resolve) => {
            canvas.toBlob((blob) => resolve(blob), type, quality);
        });

        const prepareUploadFile = async (file) => {
            if (!isCandidateImage(file)) {
                throw new Error(`File "${file.name}" bukan gambar yang valid. Gunakan JPG, PNG, atau WebP.`);
            }

            const lowerName = (file.name || '').toLowerCase();
            const isGif = file.type === 'image/gif' || lowerName.endsWith('.gif');
            const isServerSafe = SERVER_SAFE_MIME.has(file.type) && !lowerName.endsWith('.bmp') && !lowerName.endsWith('.heic') && !lowerName.endsWith('.heif') && !lowerName.endsWith('.avif');

            // Keep small, already-compatible images untouched
            if (isGif) {
                if (file.size > maxBytes) {
                    throw new Error(`File "${file.name}" melebihi batas ${maxMb}MB.`);
                }
                return file;
            }

            if (isServerSafe && file.size <= 750 * 1024) {
                return file;
            }

            // Compress/convert large or non-standard images (e.g. phone photos > 1MB, BMP, JFIF, PNG) to compact JPEG
            let img;
            try {
                img = await loadImageFromFile(file);
            } catch {
                if (isServerSafe && file.size <= maxBytes) {
                    return file;
                }
                throw new Error(`Format foto "${file.name}" tidak didukung oleh browser/server. Gunakan foto JPG, PNG, atau WebP.`);
            }

            const baseName = (file.name || 'foto').replace(/\.[^.]+$/, '');
            const targetMaxBytes = Math.min(maxBytes, 900 * 1024);
            const attempts = [
                { maxDim: 1600, quality: 0.82 },
                { maxDim: 1280, quality: 0.72 },
                { maxDim: 1024, quality: 0.62 },
            ];

            let bestBlob = null;
            for (const step of attempts) {
                const scale = Math.min(1, step.maxDim / Math.max(img.naturalWidth || img.width || 1, img.naturalHeight || img.height || 1));
                const w = Math.max(1, Math.round((img.naturalWidth || img.width) * scale));
                const h = Math.max(1, Math.round((img.naturalHeight || img.height) * scale));
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                if (!ctx) break;
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, w, h);
                ctx.drawImage(img, 0, 0, w, h);

                const blob = await canvasToBlob(canvas, 'image/jpeg', step.quality);
                if (blob) {
                    bestBlob = blob;
                    if (blob.size <= targetMaxBytes) {
                        break;
                    }
                }
            }

            if (bestBlob && bestBlob.size <= maxBytes) {
                return new File([bestBlob], `${baseName}.jpg`, {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });
            }

            if (isServerSafe && file.size <= maxBytes) {
                return file;
            }

            throw new Error(`File "${file.name}" melebihi batas ${maxMb}MB setelah dikompresi. Pilih foto yang lebih kecil.`);
        };

        const render = () => {
            grid.innerHTML = '';
            if (counterEl) {
                counterEl.textContent = `${selectedFiles.length} / ${maxFiles} foto`;
            }

            selectedFiles.forEach((file, idx) => {
                const card = document.createElement('div');
                card.className = 'relative rounded-2xl border border-gray-200 bg-[#F8F9FB] overflow-hidden flex flex-col';

                const imgWrap = document.createElement('div');
                imgWrap.className = isCompact ? 'relative h-24 w-full bg-gray-100' : 'relative h-32 w-full bg-gray-100';

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.className = 'h-full w-full object-cover';
                img.onload = () => URL.revokeObjectURL(img.src);
                imgWrap.appendChild(img);

                const infoBar = document.createElement('div');
                infoBar.className = 'p-2 flex items-center justify-between gap-2 bg-white border-t border-gray-100';

                const meta = document.createElement('div');
                meta.className = 'min-w-0';
                const nameLine = document.createElement('div');
                nameLine.className = 'text-[11px] font-medium text-gray-800 truncate';
                nameLine.title = file.name;
                nameLine.textContent = file.name;
                const sizeLine = document.createElement('div');
                sizeLine.className = 'text-[10px] text-gray-400 tabular-nums';
                sizeLine.textContent = `${(file.size / 1024).toFixed(0)} KB`;
                meta.appendChild(nameLine);
                meta.appendChild(sizeLine);

                const actions = document.createElement('div');
                actions.className = 'flex items-center gap-1 shrink-0';

                const btnReplace = document.createElement('button');
                btnReplace.type = 'button';
                btnReplace.className = 'rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[10.5px] font-medium text-gray-700 hover:bg-gray-50';
                btnReplace.textContent = 'Ganti';
                btnReplace.addEventListener('click', () => {
                    replaceIndex = idx;
                    replacePicker.value = '';
                    replacePicker.click();
                });

                const btnDelete = document.createElement('button');
                btnDelete.type = 'button';
                btnDelete.className = 'rounded-full bg-rose-50 px-2.5 py-1 text-[10.5px] font-medium text-rose-600 hover:bg-rose-100';
                btnDelete.textContent = 'Hapus';
                btnDelete.addEventListener('click', () => {
                    selectedFiles.splice(idx, 1);
                    showError('');
                    syncRealInput();
                    render();
                });

                actions.appendChild(btnReplace);
                actions.appendChild(btnDelete);
                infoBar.appendChild(meta);
                infoBar.appendChild(actions);

                card.appendChild(imgWrap);
                card.appendChild(infoBar);
                grid.appendChild(card);
            });

            if (selectedFiles.length < maxFiles) {
                const addBtn = document.createElement('button');
                addBtn.type = 'button';
                addBtn.className = (isCompact ? 'min-h-[88px] py-3 px-2' : 'min-h-[160px] p-4') +
                    ' rounded-2xl border border-dashed border-gray-300 bg-[#F8F9FB] hover:border-[#1A1A1A] hover:bg-white transition flex flex-col items-center justify-center gap-1.5 text-center cursor-pointer';
                addBtn.innerHTML = `
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white border border-gray-200 text-gray-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    <span class="text-[12px] font-semibold text-gray-800">${maxFiles > 1 ? 'Tambah Foto' : 'Pilih Foto'}</span>
                    <span class="text-[10.5px] text-gray-400">${isCompact ? `Maks. ${maxMb}MB • JPG/PNG` : `JPG, PNG, WebP (maks. ${maxMb}MB)`}</span>
                `;
                addBtn.addEventListener('click', () => {
                    addPicker.value = '';
                    addPicker.click();
                });
                grid.appendChild(addBtn);
            }
        };

        addPicker.addEventListener('change', async () => {
            showError('');
            const incoming = Array.from(addPicker.files || []);
            if (!incoming.length) return;
            root.dataset.compressing = '1';
            try {
                for (const file of incoming) {
                    if (selectedFiles.length >= maxFiles) {
                        showError(`Maksimal ${maxFiles} foto yang dapat diunggah.`);
                        break;
                    }
                    try {
                        const readyFile = await prepareUploadFile(file);
                        selectedFiles.push(readyFile);
                    } catch (err) {
                        showError(err?.message || `File "${file.name}" tidak dapat diproses.`);
                    }
                }
                syncRealInput();
                render();
            } finally {
                delete root.dataset.compressing;
            }
        });

        replacePicker.addEventListener('change', async () => {
            showError('');
            const file = replacePicker.files?.[0];
            if (!file || replaceIndex < 0) return;
            root.dataset.compressing = '1';
            try {
                const readyFile = await prepareUploadFile(file);
                selectedFiles[replaceIndex] = readyFile;
                replaceIndex = -1;
                syncRealInput();
                render();
            } catch (err) {
                showError(err?.message || `File "${file.name}" tidak dapat diproses.`);
            } finally {
                delete root.dataset.compressing;
            }
        });

        render();
    };

    const boot = () => {
        document.querySelectorAll('[data-simas-photo-uploader]').forEach(setupUploader);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
    document.addEventListener('simas:spa-loaded', boot);
})();

(function initSimasRupiahInputs() {
    const nativeInputValue = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');

    const toDigits = (val) => {
        const str = String(val ?? '').trim();
        if (!str) return '';
        const cleaned = str.replace(/[^\d]/g, '');
        return cleaned.replace(/^0+(?=\d)/, '');
    };

    const formatId = (digits) => (digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '');

    const setupRupiah = (input) => {
        if (input.dataset.rupiahReady === '1') return;
        input.dataset.rupiahReady = '1';

        const fieldName = input.getAttribute('name');
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        if (fieldName) {
            hidden.name = fieldName;
            input.removeAttribute('name');
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'relative flex items-center w-full';

        const prefix = document.createElement('span');
        prefix.className = 'pointer-events-none absolute left-3.5 text-[12.5px] font-semibold text-gray-500 select-none';
        prefix.textContent = 'Rp';

        input.type = 'text';
        input.inputMode = 'numeric';
        input.removeAttribute('min');
        input.removeAttribute('step');
        input.classList.add('pl-9', 'tabular-nums');

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(prefix);
        wrapper.appendChild(input);
        wrapper.appendChild(hidden);

        const applyValue = (raw) => {
            const digits = toDigits(raw);
            hidden.value = digits === '' && input.required ? '0' : digits;
            nativeInputValue.set.call(input, formatId(digits));
        };

        if (nativeInputValue && nativeInputValue.set && nativeInputValue.get) {
            Object.defineProperty(input, 'value', {
                configurable: true,
                get() {
                    return nativeInputValue.get.call(this);
                },
                set(val) {
                    applyValue(val);
                },
            });
        }

        // Handle decimal initial values like "40000000.00" cleanly without multiplying by 100
        const initRaw = nativeInputValue ? nativeInputValue.get.call(input) : input.defaultValue;
        const initClean = String(initRaw ?? '').replace(/\.00$/, '');
        applyValue(initClean);

        input.addEventListener('input', () => {
            const rawText = nativeInputValue.get.call(input);
            applyValue(rawText);
        });
    };

    const boot = () => {
        document.querySelectorAll('input[data-rupiah-input]').forEach(setupRupiah);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
    document.addEventListener('simas:spa-loaded', boot);
})();

(function initSimasSpaEngine() {
    if (window.__simasSpaInitialized) return;
    window.__simasSpaInitialized = true;

    let barEl = null;
    let barTimer1 = null;
    let barTimer2 = null;
    let activeController = null;
    let activeSubmitController = null;

    const showProgress = () => {
        clearTimeout(barTimer1);
        clearTimeout(barTimer2);
        if (!barEl) {
            barEl = document.createElement('div');
            barEl.id = 'simasSpaBar';
            barEl.style.cssText = 'position:fixed;top:0;left:0;height:2.5px;width:0;background:#F05A28;z-index:9999;transition:width 180ms ease,opacity 200ms ease;pointer-events:none;';
            document.body.appendChild(barEl);
        }
        barEl.style.opacity = '1';
        barEl.style.width = '35%';
        requestAnimationFrame(() => {
            if (barEl) barEl.style.width = '75%';
        });
    };

    const hideProgress = () => {
        clearTimeout(barTimer1);
        clearTimeout(barTimer2);
        if (!barEl) return;
        barEl.style.width = '100%';
        barTimer1 = setTimeout(() => {
            if (barEl) {
                barEl.style.opacity = '0';
                barTimer2 = setTimeout(() => {
                    if (barEl) barEl.style.width = '0';
                }, 220);
            }
        }, 120);
    };

    const setGlobalBusy = (busy, label = 'Sedang memproses data...') => {
        let pill = document.getElementById('simasBusyPill');
        if (!busy) {
            if (pill) {
                pill.remove();
            }
            return;
        }
        if (!pill) {
            pill = document.createElement('div');
            pill.id = 'simasBusyPill';
            pill.className = 'fixed bottom-5 right-5 z-[10000] items-center gap-2.5 rounded-full bg-[#1A1A1A] px-4 py-2.5 text-[12.5px] font-medium text-white shadow-[0_10px_30px_rgba(0,0,0,0.22)]';
            pill.style.display = 'inline-flex';
            pill.innerHTML = '<svg class="h-4 w-4 animate-spin text-[#F05A28]" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path></svg><span data-busy-text></span>';
            document.body.appendChild(pill);
        }
        const textEl = pill.querySelector('[data-busy-text]');
        if (textEl) textEl.textContent = label;
        pill.style.display = 'inline-flex';
    };

    const isBypassUrl = (urlObj) => {
        if (urlObj.origin !== window.location.origin) return true;
        const p = urlObj.pathname.toLowerCase();
        const q = urlObj.search.toLowerCase();
        if (p === '/logout' || p === '/login' || p === '/register') return true;
        if (p.includes('/export') || p.includes('/pdf') || q.includes('download=pdf') || /\.(pdf|xlsx|xls|csv|zip|png|jpg|jpeg)$/i.test(p)) return true;
        return false;
    };

    const cleanupOrphanedModals = () => {
        window.simasModal?.closeAll?.();
        document.body.classList.remove('overflow-hidden');
        document.querySelectorAll('body > .simas-modal').forEach((el) => {
            if (el.id !== 'simasConfirmModal' && el.id !== 'simasImageLightbox') {
                el.remove();
            }
        });
    };

    const executeScriptsIn = (container) => {
        const scripts = Array.from(container.querySelectorAll('script'));
        scripts.forEach((oldScript) => {
            if (oldScript.dataset.simasShellScript === '1') return;
            try {
                const newScript = document.createElement('script');
                Array.from(oldScript.attributes).forEach((attr) => newScript.setAttribute(attr.name, attr.value));
                newScript.textContent = oldScript.textContent;
                oldScript.parentNode.replaceChild(newScript, oldScript);
            } catch (err) {
                console.error('Simas script execution error:', err);
            }
        });
    };

    const applyHtmlSwap = (htmlText, targetUrl, pushStateMode = 'push') => {
        const doc = new DOMParser().parseFromString(htmlText, 'text/html');
        const nextRoot = doc.getElementById('simasAppRoot');
        const currentRoot = document.getElementById('simasAppRoot');

        setGlobalBusy(false);

        if (!nextRoot || !currentRoot) {
            window.location.href = targetUrl;
            return false;
        }

        cleanupOrphanedModals();
        document.title = doc.title || document.title;
        currentRoot.replaceWith(nextRoot);

        if (pushStateMode === 'push' && targetUrl !== window.location.href) {
            window.history.pushState({ simasSpa: true }, '', targetUrl);
        } else if (pushStateMode === 'replace') {
            window.history.replaceState({ simasSpa: true }, '', targetUrl);
        }

        executeScriptsIn(nextRoot);
        document.dispatchEvent(new CustomEvent('simas:spa-loaded', { detail: { url: targetUrl } }));
        return true;
    };

    const navigateSpa = async (url, { pushState = 'push', scrollTop = true } = {}) => {
        if (!document.getElementById('simasAppRoot')) {
            window.location.href = url;
            return;
        }

        if (activeController) activeController.abort();
        const controller = new AbortController();
        activeController = controller;
        const navTimeout = setTimeout(() => controller.abort('timeout'), 20000);
        setGlobalBusy(false);
        showProgress();

        try {
            const res = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                },
                signal: controller.signal,
            });

            const contentType = res.headers.get('content-type') || '';
            if (!contentType.includes('text/html')) {
                window.location.href = url;
                return;
            }

            const html = await res.text();
            const finalUrl = res.url || url;
            if (applyHtmlSwap(html, finalUrl, pushState) && scrollTop) {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }
        } catch (err) {
            if (err?.name !== 'AbortError' || controller.signal.reason === 'timeout') {
                window.location.href = url;
            }
        } finally {
            clearTimeout(navTimeout);
            if (activeController === controller) {
                activeController = null;
                hideProgress();
            }
        }
    };

    window.simasSpa = { navigate: navigateSpa };

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.hasAttribute('download') || link.dataset.noSpa !== undefined || link.getAttribute('target') === '_blank') return;

        const rawHref = link.getAttribute('href') || '';
        if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) return;

        let urlObj;
        try {
            urlObj = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        if (isBypassUrl(urlObj)) return;
        if (urlObj.pathname === window.location.pathname && urlObj.search === window.location.search && urlObj.hash) return;

        e.preventDefault();
        navigateSpa(urlObj.href, { pushState: 'push', scrollTop: true });
    });

    document.addEventListener('submit', async (e) => {
        if (e.defaultPrevented) return;
        const form = e.target.closest('form');
        if (!form || form.dataset.noSpa !== undefined || form.getAttribute('target') === '_blank') return;
        if (form.dataset.confirm && form.dataset.confirmed !== '1') return;
        if (!document.getElementById('simasAppRoot')) return;

        let actionUrl;
        try {
            actionUrl = new URL(form.getAttribute('action') || window.location.href, window.location.href);
        } catch {
            return;
        }

        if (isBypassUrl(actionUrl)) return;

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        e.preventDefault();

        if (method === 'GET') {
            const params = new URLSearchParams(new FormData(form));
            actionUrl.search = params.toString();
            navigateSpa(actionUrl.href, { pushState: 'push', scrollTop: false });
            return;
        }

        const showFormErrorBanner = (targetForm, message) => {
            let banner = targetForm.querySelector('[data-simas-form-error]');
            if (!banner) {
                banner = document.createElement('div');
                banner.dataset.simasFormError = '1';
                banner.className = 'mb-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-[13px] font-medium text-rose-800';
                targetForm.prepend(banner);
            }
            banner.textContent = message;
            banner.classList.remove('hidden');
            banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
        };

        const existingErrorBanner = form.querySelector('[data-simas-form-error]');
        if (existingErrorBanner) {
            existingErrorBanner.classList.add('hidden');
        }

        const busyUploader = form.querySelector('[data-simas-photo-uploader][data-compressing="1"]');
        if (busyUploader) {
            showFormErrorBanner(form, 'Foto sedang diproses, mohon tunggu sebentar lalu klik kirim lagi.');
            return;
        }

        if (form.dataset.submitting === '1') {
            return;
        }
        form.dataset.submitting = '1';

        const submitBtn = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
        const originalText = submitBtn ? submitBtn.innerHTML : null;
        const isInputSubmit = submitBtn && submitBtn.tagName === 'INPUT';
        const originalInputVal = isInputSubmit ? submitBtn.value : null;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-wait');
            if (isInputSubmit) {
                submitBtn.value = 'Memproses...';
            } else {
                submitBtn.innerHTML = '<span class="inline-flex items-center justify-center gap-1.5"><svg class="h-3.5 w-3.5 animate-spin shrink-0" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path></svg><span>Memproses...</span></span>';
            }
        }

        if (activeSubmitController) activeSubmitController.abort();
        const submitController = new AbortController();
        activeSubmitController = submitController;
        const submitTimeout = setTimeout(() => submitController.abort('timeout'), 45000);

        setGlobalBusy(true, 'Sedang memproses data...');
        showProgress();
        try {
            const formData = new FormData(form);

            // Guarantee selected files from custom photo uploader are attached even if mobile browsers reject DataTransfer assignment
            form.querySelectorAll('[data-simas-photo-uploader]').forEach((uploaderEl) => {
                const files = Array.isArray(uploaderEl.__simasSelectedFiles) ? uploaderEl.__simasSelectedFiles : [];
                const fieldName = uploaderEl.__simasFieldName || 'photos[]';
                const realInput = uploaderEl.querySelector('[data-photo-real]');
                if (files.length > 0 && (!realInput || !realInput.files || realInput.files.length === 0)) {
                    formData.delete(fieldName);
                    files.forEach((f) => formData.append(fieldName, f, f.name));
                }
            });

            const res = await fetch(actionUrl.href, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html, application/json',
                },
                signal: submitController.signal,
            });

            const contentType = res.headers.get('content-type') || '';

            if (contentType.includes('application/json')) {
                const jsonData = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const firstFieldErr = jsonData.errors ? Object.values(jsonData.errors).flat()[0] : null;
                    showFormErrorBanner(form, firstFieldErr || jsonData.message || `Gagal memproses permintaan (HTTP ${res.status}).`);
                    return;
                }
                if (jsonData.redirect) {
                    navigateSpa(jsonData.redirect, { pushState: 'replace', scrollTop: true });
                    return;
                }
                return;
            }

            if (contentType.includes('text/html')) {
                const html = await res.text();
                const parsedDoc = new DOMParser().parseFromString(html, 'text/html');
                const hasAppRoot = Boolean(parsedDoc.getElementById('simasAppRoot'));
                const finalUrl = res.url || actionUrl.href;

                if (hasAppRoot) {
                    applyHtmlSwap(html, finalUrl, 'replace');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return;
                }

                // Follow legitimate redirects to pages outside #simasAppRoot (e.g. /login after session timeout)
                if (res.ok && res.redirected && finalUrl !== actionUrl.href) {
                    window.location.href = finalUrl;
                    return;
                }

                // Never silently reload away error responses (413/419/429/403/500) — keep user input & explain why!
                const statusMsg = res.status === 413
                    ? 'Ukuran foto terlalu besar untuk server. Kurangi jumlah atau ukuran foto, lalu kirim ulang.'
                    : res.status === 419
                        ? 'Sesi formulir telah kedaluwarsa. Muat ulang halaman lalu kirim kembali laporan Anda.'
                        : res.status === 429
                            ? 'Terlalu banyak pengiriman dalam waktu singkat. Tunggu 1 menit lalu coba lagi.'
                            : res.status === 403
                                ? 'Anda tidak memiliki izin untuk melakukan aksi ini.'
                                : `Gagal mengirim data ke server (HTTP ${res.status}). Periksa kembali lampiran foto atau isian Anda.`;
                showFormErrorBanner(form, statusMsg);
                return;
            }

            if (!res.ok) {
                const fallbackMsg = res.status === 413
                    ? 'Ukuran foto terlalu besar untuk server. Kurangi ukuran atau jumlah foto, lalu coba lagi.'
                    : `Gagal mengirim formulir (HTTP ${res.status}). Silakan coba lagi.`;
                showFormErrorBanner(form, fallbackMsg);
                return;
            }

            form.dataset.noSpa = '1';
            form.submit();
        } catch (err) {
            if (err?.name === 'AbortError' && submitController.signal.reason === 'timeout') {
                showFormErrorBanner(form, 'Permintaan melebihi batas waktu (45 detik). Server sedang sibuk atau koneksi terputus — muat ulang halaman untuk memastikan status data.');
            } else if (err?.name !== 'AbortError') {
                showFormErrorBanner(form, 'Gagal terhubung ke server saat mengirim data. Periksa koneksi internet Anda lalu coba lagi.');
            }
        } finally {
            clearTimeout(submitTimeout);
            if (activeSubmitController === submitController) {
                activeSubmitController = null;
            }
            delete form.dataset.submitting;
            delete form.dataset.confirmed;
            setGlobalBusy(false);
            hideProgress();
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-wait');
                if (isInputSubmit && originalInputVal !== null && document.body.contains(submitBtn)) {
                    submitBtn.value = originalInputVal;
                } else if (originalText !== null && document.body.contains(submitBtn)) {
                    submitBtn.innerHTML = originalText;
                }
            }
        }
    });

    window.addEventListener('pageshow', () => {
        setGlobalBusy(false);
        hideProgress();
        document.querySelectorAll('form[data-submitting="1"]').forEach((f) => {
            delete f.dataset.submitting;
            delete f.dataset.confirmed;
        });
    });

    window.addEventListener('popstate', () => {
        setGlobalBusy(false);
        navigateSpa(window.location.href, { pushState: 'none', scrollTop: false });
    });
})();
