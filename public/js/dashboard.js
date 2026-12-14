(() => {
    const { apiFetch, escapeHtml, getMasteryMeta } = window.BookVocab;

    const heroProgressLabel = document.getElementById('hero-progress-label');
    if (!heroProgressLabel) return;

    const heroProgressBar = document.getElementById('hero-progress-bar');
    const heroWordsCount = document.getElementById('hero-words-count');
    const heroBooksCount = document.getElementById('hero-books-count');
    const heroRankText = document.getElementById('hero-rank-text');
    const trialAwaitingCount = document.getElementById('trial-awaiting-count');
    const recentWordsList = document.getElementById('recent-words-list');
    const statKnownWords = document.getElementById('stat-known-words');
    const statTotalVocab = document.getElementById('stat-total-vocab');
    const statWeeklyPages = document.getElementById('stat-weekly-pages');
    const errorEl = document.getElementById('dashboard-error');

    async function loadDashboard() {
        try {
            const [dashRes, vocabRes] = await Promise.all([
                apiFetch('/dashboard'),
                apiFetch('/vocabularies?per_page=5'),
            ]);

            const d = dashRes.data || {};
            const totalBooks = Number(d.books?.total ?? 0);
            const totalVocab = Number(d.vocabularies?.total ?? 0);
            const known = Number(d.reviews?.known ?? 0);
            const totalReviews = Number(d.reviews?.total ?? 0);
            const weeklyPages = Number(d.weekly_reading_summary?.total_pages_read ?? 0);

            const masteryPct = totalReviews > 0
                ? Math.round((known / totalReviews) * 100)
                : (totalVocab > 0 ? 15 : 0);
            const level = Math.max(1, 1 + Math.floor((totalVocab + known * 2) / 5));

            heroProgressLabel.textContent = `${masteryPct}% KINDLED`;
            if (heroProgressBar) heroProgressBar.style.width = `${masteryPct}%`;
            if (heroWordsCount) heroWordsCount.textContent = String(totalVocab);
            if (heroBooksCount) heroBooksCount.textContent = String(totalBooks);
            if (heroRankText) heroRankText.textContent = `Level ${level} Soul Keeper`;

            if (trialAwaitingCount) trialAwaitingCount.textContent = String(totalVocab);
            if (statKnownWords) statKnownWords.textContent = String(known);
            if (statTotalVocab) statTotalVocab.textContent = String(totalVocab);
            if (statWeeklyPages) statWeeklyPages.textContent = String(weeklyPages);

            const recentWords = vocabRes?.data?.items || [];
            if (recentWordsList) {
                if (!recentWords.length) {
                    recentWordsList.innerHTML = `
                        <div class="stone-panel-inner p-4 text-center text-xs text-[#9E9484] italic font-manuscript">
                            No words inscribed yet. Open a tome in The Scriptorium to begin.
                        </div>
                    `;
                } else {
                    recentWordsList.innerHTML = recentWords.map((v) => {
                        const meta = getMasteryMeta(v);
                        return `
                            <a href="/vocabularies?search=${encodeURIComponent(v.word)}" class="grimoire-item-card block">
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0">
                                        <div class="font-cinzel text-xs font-bold text-[#F2E6CE] uppercase tracking-wider truncate">
                                            ${escapeHtml(v.word)}
                                        </div>
                                        <div class="text-[11px] text-[#9E9484] truncate mt-0.5">
                                            ${v.part_of_speech ? `[${escapeHtml(v.part_of_speech)}] ` : ''}${escapeHtml(v.meaning)}
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0 ${meta.colorClass}">
                                        ${meta.icon}
                                        <span class="text-[10px]">${meta.label}</span>
                                    </div>
                                </div>
                                <div class="mt-2 h-1 w-full bg-[#09080B] rounded-full overflow-hidden border border-[#4A3E28]/40">
                                    <div class="h-full bg-gradient-to-r ${meta.barColor}" style="width: ${meta.percent}%"></div>
                                </div>
                            </a>
                        `;
                    }).join('');
                }
            }
        } catch (err) {
            if (errorEl) {
                errorEl.textContent = err.message || 'Failed to load Grand Archives summary.';
                errorEl.hidden = false;
            }
        }
    }

    loadDashboard();
})();
