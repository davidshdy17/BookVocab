window.BookVocab = (() => {
    const API_BASE = '/api/v1';

    const STATUS_LABELS = {
        want_to_read: 'Want to Read',
        reading: 'Reading',
        completed: 'Completed',
        abandoned: 'Abandoned',
    };

    const AURA_DEFAULTS = {
        reading: 'ember',
        completed: 'radiant',
        want_to_read: 'soul',
        abandoned: 'none',
    };

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function statusLabel(status) {
        return STATUS_LABELS[status] || status || 'Unknown';
    }

    function statusBadge(status) {
        const label = escapeHtml(statusLabel(status));
        const map = {
            reading: 'border-[#D95B26]/60 bg-[#D95B26]/15 text-[#F6A57F]',
            completed: 'border-[#EAB308]/60 bg-[#EAB308]/15 text-[#FDE047]',
            want_to_read: 'border-[#4A8FE7]/60 bg-[#4A8FE7]/15 text-[#93C5FD]',
            abandoned: 'border-[#6B7280]/50 bg-[#6B7280]/15 text-[#9CA3AF]',
        };
        const cls = map[status] || 'border-[#4A3E28] bg-[#1A181F] text-[#9E9484]';
        return `<span class="inline-flex items-center px-2 py-0.5 text-[10px] font-cinzel uppercase tracking-wider border rounded-sm ${cls}">${label}</span>`;
    }

    function getBookAura(bookId, status = 'want_to_read') {
        try {
            const raw = localStorage.getItem(`archives_tome_prefs_${bookId}`);
            if (raw) {
                const parsed = JSON.parse(raw);
                return {
                    aura: parsed.aura || AURA_DEFAULTS[status] || 'soul',
                    intensity: parsed.intensity || 'medium',
                    localCover: parsed.localCover || null,
                };
            }
        } catch (_) {
            // ignore storage errors
        }
        return {
            aura: AURA_DEFAULTS[status] || 'soul',
            intensity: 'medium',
            localCover: null,
        };
    }

    function setBookAura(bookId, { aura, intensity, localCover }) {
        try {
            const existing = getBookAura(bookId);
            const payload = {
                aura: aura || existing.aura || 'ember',
                intensity: intensity || existing.intensity || 'medium',
                localCover: localCover !== undefined ? localCover : existing.localCover,
            };
            localStorage.setItem(`archives_tome_prefs_${bookId}`, JSON.stringify(payload));
        } catch (_) {
            // ignore quota errors
        }
    }

    function getMasteryMeta(vocab) {
        const result = vocab?.latest_review?.result;
        if (result === 'known') {
            return {
                label: 'Mastered',
                percent: 100,
                colorClass: 'text-[#EAB308]',
                barColor: 'from-[#A16207] to-[#EAB308]',
                icon: `<svg class="w-4 h-4 text-[#EAB308]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>`,
            };
        }
        if (result === 'need_practice') {
            return {
                label: 'Fading',
                percent: 28,
                colorClass: 'text-[#4A8FE7]',
                barColor: 'from-[#1E3A8A] to-[#4A8FE7]',
                icon: `<svg class="w-4 h-4 text-[#4A8FE7]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5C9.2 6.8 6 10.2 6 14.2a6 6 0 0012 0c0-4-3.2-7.4-6-11.7zm0 15.7a3.5 3.5 0 01-3.5-3.5c0-1.9 1.4-4 3.5-6.7 2.1 2.7 3.5 4.8 3.5 6.7a3.5 3.5 0 01-3.5 3.5z"/></svg>`,
            };
        }
        return {
            label: 'Kindled',
            percent: 55,
            colorClass: 'text-[#D95B26]',
            barColor: 'from-[#9A3412] via-[#D95B26] to-[#F59E0B]',
            icon: `<svg class="w-4 h-4 text-[#D95B26]" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 2.5c.3 3.1-1.6 5.2-3.2 6.9-1.1 1.2-2.1 2.4-2.1 4.1a4.8 4.8 0 009.6 0c0-3.4-2.1-6.5-4.3-11z"/></svg>`,
        };
    }

    function renderCoverInnerHtml(coverUrl, title = 'Tome') {
        if (coverUrl) {
            return `<img src="${escapeHtml(coverUrl)}" alt="${escapeHtml(title)} cover" class="w-full h-full object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div style="display:none" class="w-full h-full flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#2B2017] to-[#140F0B]">
                <svg class="w-8 h-8 text-[#C8A96E]/80 mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3v18M7 7l5-4 5 4M7 17l5 4 5-4M4 12h16"/></svg>
                <span class="font-cinzel text-[9px] text-[#C8A96E]/70 uppercase tracking-widest line-clamp-2">${escapeHtml(title)}</span>
            </div>`;
        }
        return `<div class="w-full h-full flex flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#2E2218] via-[#1C150F] to-[#110D09] relative">
            <div class="absolute inset-1 border border-[#C8A96E]/30 rounded-[2px] pointer-events-none"></div>
            <svg class="w-8 h-8 text-[#C8A96E]/80 mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 3v18M7.5 7.5L12 3l4.5 4.5M7.5 16.5L12 21l4.5-4.5M5 12h14"/>
            </svg>
            <span class="font-cinzel text-[8px] text-[#C8A96E]/75 uppercase tracking-widest line-clamp-2 leading-tight">${escapeHtml(title)}</span>
        </div>`;
    }

    async function apiFetch(path, options = {}) {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const headers = {
            Accept: 'application/json',
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...(csrfMeta ? { 'X-CSRF-TOKEN': csrfMeta.getAttribute('content') } : {}),
            ...(options.headers || {}),
        };

        const response = await fetch(`${API_BASE}${path}`, {
            ...options,
            headers,
        });

        let payload = null;
        const contentType = response.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            payload = await response.json();
        }

        if (!response.ok || (payload && payload.success === false)) {
            const error = new Error(payload?.message || `Request failed (${response.status})`);
            error.status = response.status;
            error.errors = payload?.errors || {};
            throw error;
        }

        return payload;
    }

    function clearFormErrors(form) {
        form.querySelectorAll('.field-error').forEach((el) => {
            el.textContent = '';
        });
        const banner = form.querySelector('[data-form-error]');
        if (banner) {
            banner.hidden = true;
            banner.textContent = '';
        }
    }

    function showFormErrors(form, error) {
        clearFormErrors(form);
        const errors = error?.errors || {};
        let hasFieldErrors = false;

        Object.entries(errors).forEach(([field, messages]) => {
            const target = form.querySelector(`[data-error-for="${field}"]`);
            if (target && Array.isArray(messages) && messages.length > 0) {
                target.textContent = messages[0];
                hasFieldErrors = true;
            }
        });

        const banner = form.querySelector('[data-form-error]');
        if (banner && (!hasFieldErrors || error.message)) {
            banner.textContent = error.message || 'Please check the form fields.';
            banner.hidden = false;
        }
    }

    function setButtonPending(button, pending, pendingText = 'Inscribing...') {
        if (!button) return;
        if (pending) {
            button.dataset.originalText = button.textContent;
            button.textContent = pendingText;
            button.disabled = true;
        } else {
            button.textContent = button.dataset.originalText || button.textContent;
            button.disabled = false;
        }
    }

    function toast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const el = document.createElement('div');
        el.className = `archive-toast ${type === 'error' ? 'archive-toast-error' : ''}`;
        el.setAttribute('role', 'status');
        el.textContent = message;
        container.appendChild(el);

        setTimeout(() => {
            el.remove();
        }, 3500);
    }

    function confirmAction({ title = 'Confirm Action', message = 'Are you sure?', confirmText = 'Banish' }) {
        return new Promise((resolve) => {
            const modal = document.getElementById('confirm-modal');
            const titleEl = document.getElementById('confirm-modal-title');
            const msgEl = document.getElementById('confirm-modal-message');
            const confirmBtn = document.getElementById('confirm-modal-ok');
            const cancelBtn = document.getElementById('confirm-modal-cancel');

            if (!modal || !confirmBtn || !cancelBtn) {
                resolve(window.confirm(message));
                return;
            }

            titleEl.textContent = title;
            msgEl.textContent = message;
            confirmBtn.textContent = confirmText;
            modal.classList.add('open');
            confirmBtn.focus();

            const cleanup = (result) => {
                modal.classList.remove('open');
                confirmBtn.removeEventListener('click', onConfirm);
                cancelBtn.removeEventListener('click', onCancel);
                modal.removeEventListener('click', onBackdrop);
                document.removeEventListener('keydown', onEscape);
                resolve(result);
            };

            const onConfirm = () => cleanup(true);
            const onCancel = () => cleanup(false);
            const onBackdrop = (e) => {
                if (e.target === modal) cleanup(false);
            };
            const onEscape = (e) => {
                if (e.key === 'Escape') cleanup(false);
            };

            confirmBtn.addEventListener('click', onConfirm);
            cancelBtn.addEventListener('click', onCancel);
            modal.addEventListener('click', onBackdrop);
            document.addEventListener('keydown', onEscape);
        });
    }

    function formatDate(dateString) {
        if (!dateString) return '—';
        const d = new Date(dateString);
        if (Number.isNaN(d.getTime())) return dateString;
        return d.toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    }

    function spawnEmberBurst(targetEl) {
        const rect = targetEl
            ? targetEl.getBoundingClientRect()
            : { left: window.innerWidth / 2, top: window.innerHeight / 2, width: 0, height: 0 };
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;

        for (let i = 0; i < 22; i++) {
            const p = document.createElement('span');
            p.className = 'burst-ember';
            const size = 4 + Math.random() * 6;
            const angle = Math.random() * Math.PI * 2;
            const dist = 40 + Math.random() * 110;
            const tx = Math.cos(angle) * dist;
            const ty = Math.sin(angle) * dist - 40;
            p.style.width = `${size}px`;
            p.style.height = `${size}px`;
            p.style.left = `${cx}px`;
            p.style.top = `${cy}px`;
            p.style.background = i % 2 === 0 ? '#F59E0B' : '#D95B26';
            p.style.boxShadow = '0 0 10px #D95B26';
            p.style.setProperty('--tx', `${tx}px`);
            p.style.setProperty('--ty', `${ty}px`);
            document.body.appendChild(p);
            setTimeout(() => p.remove(), 950);
        }
    }

    function updateStatusBar({ unlockedCount, focusLabel, level }) {
        const unlockedEl = document.getElementById('statusbar-words-unlocked');
        const focusEl = document.getElementById('statusbar-focus');
        const rankEl = document.getElementById('navbar-rank-level');

        if (unlockedEl && unlockedCount !== undefined) {
            unlockedEl.textContent = unlockedCount;
        }
        if (focusEl && focusLabel) {
            focusEl.textContent = focusLabel;
        }
        if (rankEl && level !== undefined) {
            rankEl.textContent = `LVL ${level}`;
        }
    }

    async function hydrateNavbarStats() {
        try {
            const res = await apiFetch('/dashboard');
            const totalVocab = res?.data?.vocabularies?.total ?? 0;
            const known = res?.data?.reviews?.known ?? 0;
            const level = Math.max(1, 1 + Math.floor((totalVocab + known * 2) / 5));
            updateStatusBar({ unlockedCount: totalVocab, level });
        } catch (_) {
            // silent fallback
        }
    }

    function initAmbientEmbers() {
        const container = document.getElementById('ambient-embers');
        if (!container || container.childElementCount > 0) return;

        for (let i = 0; i < 16; i++) {
            const dot = document.createElement('span');
            dot.className = 'archive-ember-particle';
            const size = 2 + Math.random() * 2.5;
            dot.style.width = `${size}px`;
            dot.style.height = `${size}px`;
            dot.style.left = `${Math.random() * 100}vw`;
            dot.style.animationDuration = `${12 + Math.random() * 16}s`;
            dot.style.animationDelay = `${-Math.random() * 18}s`;
            dot.style.background = i % 3 === 0 ? 'rgba(200, 169, 110, 0.45)' : 'rgba(217, 91, 38, 0.45)';
            dot.style.boxShadow = '0 0 6px rgba(217, 91, 38, 0.4)';
            container.appendChild(dot);
        }
    }

    function initGlobalShortcuts() {
        const quickSearch = document.getElementById('global-quick-search');
        if (quickSearch) {
            quickSearch.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const q = quickSearch.value.trim();
                    window.location.href = q
                        ? `/vocabularies?search=${encodeURIComponent(q)}`
                        : '/vocabularies';
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                quickSearch?.focus();
                quickSearch?.select();
                return;
            }

            const tag = (e.target?.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || tag === 'select' || e.target?.isContentEditable) {
                return;
            }
            if (e.ctrlKey || e.metaKey || e.altKey) return;

            const key = e.key.toLowerCase();
            if (key === 'g') {
                window.location.href = '/vocabularies';
            } else if (key === 's') {
                window.location.href = '/books';
            } else if (key === 't') {
                window.location.href = '/review';
            } else if (key === 'e') {
                const inscribeBtn = document.getElementById('open-add-book-btn')
                    || document.getElementById('open-add-vocab-btn');
                if (inscribeBtn) {
                    e.preventDefault();
                    inscribeBtn.click();
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initAmbientEmbers();
        initGlobalShortcuts();
        hydrateNavbarStats();
    });

    return {
        escapeHtml,
        statusLabel,
        statusBadge,
        getBookAura,
        setBookAura,
        getMasteryMeta,
        renderCoverInnerHtml,
        apiFetch,
        clearFormErrors,
        showFormErrors,
        setButtonPending,
        toast,
        confirmAction,
        formatDate,
        spawnEmberBurst,
        updateStatusBar,
    };
})();
