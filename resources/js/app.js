import { Html5Qrcode } from 'html5-qrcode';

window.Html5Qrcode = Html5Qrcode;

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
        };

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
            if (activeTrigger === trigger) {
                closeActiveMenu();
                return;
            }
            closeActiveMenu();

            const menu = document.createElement('div');
            menu.className = 'simas-dropdown-menu';
            menu.setAttribute('role', 'listbox');

            const buildOptionButton = (opt) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'option');
                const isSelected = opt.value === select.value && opt.selected;
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.className = 'simas-dropdown-option' + (isSelected ? ' is-selected' : '');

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
                    menu.appendChild(groupLabel);
                    Array.from(child.children).forEach((opt) => {
                        if (opt.tagName === 'OPTION') {
                            menu.appendChild(buildOptionButton(opt));
                        }
                    });
                } else if (child.tagName === 'OPTION') {
                    menu.appendChild(buildOptionButton(child));
                }
            });

            document.body.appendChild(menu);

            const rect = trigger.getBoundingClientRect();
            const minWidth = Math.max(rect.width, 175);
            menu.style.minWidth = `${minWidth}px`;
            menu.style.maxWidth = `${Math.max(minWidth, 340)}px`;

            const menuHeight = Math.min(menu.scrollHeight, 260);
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

            const selectedEl = menu.querySelector('.is-selected');
            if (selectedEl) {
                selectedEl.scrollIntoView({ block: 'nearest' });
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
