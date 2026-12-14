<!-- Inscribe / Edit Tome Modal -->
<div id="book-modal"
     x-data="{
         coverUrl: '',
         localCover: '',
         aura: 'ember',
         intensity: 'medium',
         titlePreview: 'Untitled Tome',
         handleFileUpload(e) {
             const file = e.target.files?.[0];
             if (!file) return;
             const reader = new FileReader();
             reader.onload = (ev) => {
                 this.localCover = ev.target?.result || '';
             };
             reader.readAsDataURL(file);
         }
     }"
     @tome-modal-sync.window="
         coverUrl = $event.detail.coverUrl || '';
         localCover = $event.detail.localCover || '';
         aura = $event.detail.aura || 'ember';
         intensity = $event.detail.intensity || 'medium';
         titlePreview = $event.detail.title || 'Untitled Tome';
     "
     class="archive-modal-backdrop"
     role="dialog"
     aria-modal="true"
     aria-labelledby="book-modal-title">
    <div class="stone-panel w-full max-w-2xl p-6 max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between gap-4">
            <h2 id="book-modal-title" class="font-cinzel text-lg sm:text-xl font-bold text-[#E5C98B] uppercase tracking-wider">
                Inscribe New Tome
            </h2>
            <button type="button" id="book-modal-close-x" class="text-[#9E9484] hover:text-[#E5C98B] text-xl leading-none px-2" aria-label="Close modal">&times;</button>
        </div>

        <div class="gothic-divider">
            <svg class="w-3.5 h-3.5 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
        </div>

        <form id="book-form" class="space-y-4" novalidate>
            <div class="p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-xs" data-form-error hidden></div>
            <input type="hidden" id="book-id-input" name="id">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                <!-- Live Cover & Aura Previewer -->
                <div class="md:col-span-4 stone-panel-inner p-4 flex flex-col items-center text-center">
                    <span class="archive-label !mb-3">Live Aura Preview</span>
                    <div class="tome-cover-frame my-2" :class="`aura-${aura} aura-intensity-${intensity}`">
                        <div class="tome-cover-inner">
                            <template x-if="localCover || coverUrl">
                                <img :src="localCover || coverUrl" alt="Tome cover preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!localCover && !coverUrl">
                                <div class="w-full h-full flex flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#2E2218] via-[#1C150F] to-[#110D09] relative">
                                    <div class="absolute inset-1 border border-[#C8A96E]/30 rounded-[2px] pointer-events-none"></div>
                                    <svg class="w-8 h-8 text-[#C8A96E]/80 mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M12 3v18M7.5 7.5L12 3l4.5 4.5M7.5 16.5L12 21l4.5-4.5M5 12h14"/>
                                    </svg>
                                    <span class="font-cinzel text-[8px] text-[#C8A96E]/80 uppercase tracking-widest line-clamp-2" x-text="titlePreview || 'Untitled Tome'"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="w-full mt-4 space-y-2.5 text-left">
                        <div>
                            <label for="book-aura-input" class="archive-label">Aura Essence</label>
                            <select id="book-aura-input" x-model="aura" class="archive-input !text-xs">
                                <option value="ember">Ember Orange</option>
                                <option value="soul">Soul Blue</option>
                                <option value="abyssal">Abyssal Violet</option>
                                <option value="emerald">Cursed Emerald</option>
                                <option value="radiant">Radiant Gold</option>
                                <option value="none">Unkindled (None)</option>
                            </select>
                        </div>
                        <div>
                            <label for="book-aura-intensity" class="archive-label">Aura Intensity</label>
                            <select id="book-aura-intensity" x-model="intensity" class="archive-input !text-xs">
                                <option value="low">Faint</option>
                                <option value="medium">Kindled</option>
                                <option value="high">Blazing</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="md:col-span-8 space-y-3">
                    <div>
                        <label for="book-title-input" class="archive-label">Tome Title *</label>
                        <input type="text" id="book-title-input" name="title" x-model="titlePreview" class="archive-input" required maxlength="255" placeholder="e.g. The Unwritten Chronicles">
                        <div class="field-error" data-error-for="title"></div>
                    </div>

                    <div>
                        <label for="book-author-input" class="archive-label">Author / Scribe *</label>
                        <input type="text" id="book-author-input" name="author" class="archive-input" required maxlength="255" placeholder="e.g. Archivist Aldous">
                        <div class="field-error" data-error-for="author"></div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="book-pages-input" class="archive-label">Total Pages *</label>
                            <input type="number" id="book-pages-input" name="total_pages" class="archive-input" required min="1" placeholder="320">
                            <div class="field-error" data-error-for="total_pages"></div>
                        </div>

                        <div>
                            <label for="book-status-input" class="archive-label">Reading Status</label>
                            <select id="book-status-input" name="status" class="archive-input">
                                <option value="want_to_read">Want to Read</option>
                                <option value="reading">Reading</option>
                                <option value="completed">Completed</option>
                                <option value="abandoned">Abandoned</option>
                            </select>
                            <div class="field-error" data-error-for="status"></div>
                        </div>
                    </div>

                    <div>
                        <label for="book-cover-input" class="archive-label">Cover Image URL (optional)</label>
                        <input type="url" id="book-cover-input" name="cover_url" x-model="coverUrl" class="archive-input" placeholder="https://example.com/cover.jpg">
                        <div class="field-error" data-error-for="cover_url"></div>
                    </div>

                    <div>
                        <label for="book-cover-file" class="archive-label">Or Upload Local Cover Preview</label>
                        <input type="file" id="book-cover-file" accept="image/*" @change="handleFileUpload" class="archive-input !py-1.5 !text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-sm file:border file:border-[#4A3E28] file:bg-[#1E1C22] file:text-[#E5C98B] file:text-xs">
                        <input type="hidden" id="book-local-cover-data" :value="localCover">
                    </div>

                    <div>
                        <label for="book-description-input" class="archive-label">Lore / Description (optional)</label>
                        <textarea id="book-description-input" name="description" rows="2" class="archive-input" placeholder="Notes on this tome..."></textarea>
                        <div class="field-error" data-error-for="description"></div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#4A3E28]/60">
                <button type="button" id="book-modal-cancel" class="btn-archive">Cancel</button>
                <button type="submit" id="book-form-submit" class="btn-archive btn-archive-gold">Inscribe Tome</button>
            </div>
        </form>
    </div>
</div>
