<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{
            state: $wire.entangle('{{ $getStatePath() }}'),
            isOpen: false,
            search: '',
            selectedCategory: 'All',
            selectedStyle: 'all',
            catalog: {{ \Illuminate\Support\Js::from($getCatalog()) }},
            categories: ['All', 'Fire & Safety', 'Fabrication & Machinery', 'Doors & Access', 'Tanks & Piping', 'Quality & Standards', 'Communication & UI'],
            categoryIcons: {{ \Illuminate\Support\Js::from(\App\Filament\Components\IconPicker::getCategoryIcons()) }},
            categories: ['All', 'Fire & Safety', 'Fabrication & Machinery', 'Doors & Access', 'Tanks & Piping', 'Quality & Standards', 'Global & Logistics', 'Communication & UI'],
            styles: [
                { id: 'all', label: 'All Styles' },
                { id: 'all', label: 'All' },
                { id: 'solid', label: 'Solid' },
                { id: 'regular', label: 'Regular' },
                { id: 'brands', label: 'Brands' }
            ],

            get currentIcon() {
                if (!this.state) return null;
                const match = this.catalog.find(i => i.class === this.state);
                return match || { class: this.state, name: this.state, category: 'Custom', style: 'custom' };
            },

            get filteredIcons() {
                let list = this.catalog;
                if (this.selectedCategory !== 'All') {
                    list = list.filter(i => i.category === this.selectedCategory);
                }
                if (this.selectedStyle !== 'all') {
                    list = list.filter(i => i.style === this.selectedStyle);
                }
                if (this.search && this.search.trim()) {
                    const q = this.search.toLowerCase().trim();
                    list = list.filter(i =>
                        i.name.toLowerCase().includes(q) ||
                        i.class.toLowerCase().includes(q) ||
                        (i.keywords && i.keywords.toLowerCase().includes(q))
                    );
                }
                return list;
            },

            selectIcon(cls) {
                this.state = cls;
                this.isOpen = false;
            },

            clearIcon() {
                this.state = null;
            },

            applyCustomSearch() {
                if (this.search && this.search.trim()) {
                    let val = this.search.trim();
                    if (!val.startsWith('fa-')) {
                        val = 'fa-solid fa-' + val;
                    }
                    this.state = val;
                    this.isOpen = false;
                }
            }
        }"
        class="relative w-full"
    >
        <!-- Selection Trigger Bar -->
        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm transition hover:border-teal-500">
            <!-- Icon Visual Box -->
            <div class="w-12 h-12 rounded-lg flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 text-teal-600 dark:text-teal-400">
                <template x-if="state">
                    <i :class="state" class="text-2xl transition"></i>
                </template>
                <template x-if="!state">
                    <i class="fa-solid fa-icons text-xl text-slate-300 dark:text-slate-600"></i>
                </template>
            </div>
        <!-- ================= TRIGGER BAR ================= -->
        <div
            @click="isOpen = !isOpen"
            class="group relative flex items-center justify-between w-full h-11 px-3 py-1.5 rounded-xl border bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700 shadow-2xs cursor-pointer select-none transition-all duration-150 ease-in-out hover:border-gray-400 dark:hover:border-gray-600 focus-within:ring-2 focus-within:ring-teal-500/20 focus-within:border-teal-500"
            :class="isOpen ? 'border-teal-500 ring-2 ring-teal-500/20' : ''"
        >
            <!-- Left: Icon Box + Details -->
            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                <!-- Squircle Icon Preview Container -->
                <div
                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 border transition-all duration-150"
                    :class="state 
                        ? 'border-teal-500/30 bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 shadow-2xs group-hover:scale-105' 
                        : 'border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-850 text-gray-400 dark:text-gray-500'"
                >
                    <template x-if="state">
                        <i :class="state" class="text-sm"></i>
                    </template>
                    <template x-if="!state">
                        <i class="fa-solid fa-shapes text-xs"></i>
                    </template>
                </div>

            <!-- State Info -->
            <div class="flex-1 min-w-0">
                <template x-if="state">
                    <div>
                        <div class="text-sm font-bold text-slate-900 dark:text-white truncate" x-text="currentIcon ? currentIcon.name : state"></div>
                        <div class="text-xs font-mono text-teal-600 dark:text-teal-400 truncate flex items-center gap-1.5 mt-0.5">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                            <span x-text="state"></span>
                <!-- Text / Selected Label -->
                <div class="flex items-center gap-2 min-w-0 flex-1 truncate">
                    <template x-if="state">
                        <div class="flex items-center gap-2 min-w-0 truncate">
                            <span class="text-xs font-semibold text-gray-900 dark:text-gray-100 truncate" x-text="currentIcon ? currentIcon.name : state"></span>
                            <code class="text-[10px] font-mono font-medium text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded border border-gray-200 dark:border-gray-700/80 truncate shrink-0" x-text="state"></code>
                        </div>
                    </div>
                </template>
                <template x-if="!state">
                    <div>
                        <span class="text-sm text-slate-400 italic">No FontAwesome icon selected</span>
                        <span class="block text-[11px] text-slate-400">Click Browse to choose from the engineering icon library</span>
                    </div>
                </template>
                    </template>
                    <template x-if="!state">
                        <span class="text-xs text-gray-400 dark:text-gray-500 font-normal">Choose FontAwesome icon...</span>
                    </template>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0">
            <!-- Right: Actions -->
            <div class="flex items-center gap-1.5 shrink-0 ml-2">
                @if($isClearable())
                    <button
                        type="button"
                        x-show="state"
                        @click.stop="clearIcon()"
                        title="Clear icon"
                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/50 transition flex items-center gap-1"
                        title="Reset Icon"
                        class="w-6 h-6 rounded-md flex items-center justify-center text-gray-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors"
                    >
                        <i class="fa-solid fa-xmark text-xs"></i>
                        <span>Clear</span>
                    </button>
                @endif

                <button
                    type="button"
                    @click="isOpen = !isOpen"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-teal-600 hover:bg-teal-500 shadow-sm transition flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    <span x-text="isOpen ? 'Close' : (state ? 'Change Icon' : 'Browse Icons')"></span>
                </button>
                <div class="h-3.5 w-px bg-gray-200 dark:bg-gray-800"></div>

                <div class="w-6 h-6 rounded-md flex items-center justify-center text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300">
                    <i
                        class="fa-solid fa-chevron-down text-[11px] transition-transform duration-200 transform"
                        :class="isOpen ? 'rotate-180 text-teal-600 dark:text-teal-400' : ''"
                    ></i>
                </div>
            </div>
        </div>

        <!-- Dropdown Popover Modal -->
        <!-- ================= POPOVER MODAL ================= -->
        <div
            x-show="isOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-start="opacity-0 translate-y-1.5 scale-[0.98]"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
            x-transition:leave-end="opacity-0 translate-y-1.5 scale-[0.98]"
            @click.outside="isOpen = false"
            class="absolute left-0 right-0 top-full mt-2 z-50 p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-2xl space-y-3.5 max-h-[520px] overflow-hidden flex flex-col"
            @keydown.escape.window="isOpen = false"
            class="absolute left-0 right-0 top-full mt-2 z-50 w-full sm:min-w-[560px] md:min-w-[660px] max-w-[720px] bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-2xl ring-1 ring-black/5 dark:ring-white/10 flex flex-col overflow-hidden"
            style="display: none;"
        >
            <!-- Header & Search Bar -->
            <div class="space-y-2 shrink-0">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
            <!-- 1. Top Bar: Title + Style Segmented Control + Close -->
            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800/80 flex items-center justify-between gap-3 bg-gray-50/50 dark:bg-gray-950/40">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-900 dark:text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-shapes text-teal-500"></i>
                        <span>FontAwesome Visual Icon Library</span>
                        <span>Icon Library</span>
                    </span>
                    <button type="button" @click="isOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xs">
                        <i class="fa-solid fa-xmark"></i>
                    <span class="text-[10px] font-mono font-semibold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded-full border border-gray-200/80 dark:border-gray-700/80" x-text="filteredIcons.length + ' icons'"></span>
                </div>

                <!-- Segmented Control for Styles -->
                <div class="flex items-center gap-2">
                    <div class="inline-flex p-0.5 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-200/80 dark:border-gray-700/80 text-[11px]">
                        <template x-for="st in styles" :key="st.id">
                            <button
                                type="button"
                                @click="selectedStyle = st.id"
                                :class="selectedStyle === st.id
                                    ? 'bg-white dark:bg-gray-900 text-teal-600 dark:text-teal-400 font-bold shadow-2xs'
                                    : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 font-medium'"
                                class="px-2.5 py-1 rounded-md transition-all duration-150"
                                x-text="st.label"
                            ></button>
                        </template>
                    </div>

                    <button
                        type="button"
                        @click="isOpen = false"
                        class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                        title="Close popover"
                    >
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>
            </div>

                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
            <!-- 2. Search Toolbar -->
            <div class="p-3 border-b border-gray-100 dark:border-gray-800/80 space-y-2.5">
                <div class="relative flex items-center">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-gray-400 text-xs pointer-events-none"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search by keyword (e.g. fire, valve, door, gear, tank, bolt, check)..."
                        class="w-full pl-10 pr-9 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        placeholder="Search icons by keyword (e.g. fire, door, valve, bolt, gauge, check)..."
                        class="w-full pl-9 pr-9 py-2 text-xs rounded-xl bg-gray-50/80 dark:bg-gray-950/80 border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
                    >
                    <button
                        type="button"
                        x-show="search"
                        @click="search = ''"
                        class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 dark:hover:text-white text-xs"
                        class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xs"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 shrink-0 scrollbar-none text-[11px]">
                <template x-for="cat in categories" :key="cat">
                    <button
                        type="button"
                        @click="selectedCategory = cat"
                        :class="selectedCategory === cat 
                            ? 'bg-teal-600 text-white font-bold' 
                            : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                        class="px-2.5 py-1 rounded-lg shrink-0 transition"
                        x-text="cat"
                    ></button>
                </template>
            </div>

            <!-- Style Selector Pills -->
            <div class="flex items-center justify-between text-[11px] shrink-0 border-b border-slate-200 dark:border-slate-800 pb-2">
                <div class="flex items-center gap-1">
                    <template x-for="st in styles" :key="st.id">
                <!-- Category Horizontal Scroller -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 text-[11px] scrollbar-none">
                    <template x-for="cat in categories" :key="cat">
                        <button
                            type="button"
                            @click="selectedStyle = st.id"
                            :class="selectedStyle === st.id 
                                ? 'text-teal-600 dark:text-teal-400 font-bold border-b-2 border-teal-500' 
                                : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
                            class="px-2 py-0.5 transition"
                            x-text="st.label"
                        ></button>
                            @click="selectedCategory = cat"
                            :class="selectedCategory === cat 
                                ? 'bg-teal-600 text-white font-bold shadow-2xs' 
                                : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-200 font-medium'"
                            class="px-2.5 py-1 rounded-lg shrink-0 transition-all flex items-center gap-1.5"
                        >
                            <i :class="categoryIcons[cat] || 'fa-solid fa-tag'" class="text-[10px]"></i>
                            <span x-text="cat"></span>
                        </button>
                    </template>
                </div>
                <span class="text-[10px] text-slate-400 font-mono" x-text="filteredIcons.length + ' icons'"></span>
            </div>

            <!-- Responsive Icon Grid -->
            <div class="flex-1 overflow-y-auto pr-1">
            <!-- 3. Responsive Icon Grid Body -->
            <div class="p-3.5 flex-1 overflow-y-auto max-h-[300px] scrollbar-thin">
                <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2">
                    <template x-for="icon in filteredIcons" :key="icon.class">
                        <button
                            type="button"
                            @click="selectIcon(icon.class)"
                            :title="icon.name + ' (' + icon.class + ')'"
                            :class="state === icon.class
                                ? 'border-teal-500 bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-300 ring-2 ring-teal-500/30'
                                : 'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 text-slate-700 dark:text-slate-300 hover:border-teal-400 hover:bg-teal-50/50 dark:hover:bg-slate-850'"
                            class="p-2.5 rounded-xl border flex flex-col items-center justify-center gap-1.5 transition text-center group relative cursor-pointer min-h-[70px]"
                                ? 'border-teal-500 bg-teal-50 dark:bg-teal-950/50 text-teal-600 dark:text-teal-400 ring-2 ring-teal-500/30 shadow-2xs font-semibold'
                                : 'border-gray-200/70 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-950/40 text-gray-700 dark:text-gray-300 hover:bg-white dark:hover:bg-gray-800 hover:border-teal-400 dark:hover:border-teal-600 hover:text-gray-900 dark:hover:text-white hover:shadow-2xs'"
                            class="relative flex flex-col items-center justify-center p-2 rounded-xl border transition-all duration-150 group cursor-pointer text-center select-none min-h-[72px]"
                        >
                            <i :class="icon.class" class="text-xl transition group-hover:scale-125"></i>
                            <span class="text-[9px] font-medium leading-tight truncate w-full" x-text="icon.name"></span>
                            <!-- Visual Icon -->
                            <i :class="icon.class" class="text-xl mb-1.5 transition-transform duration-150 group-hover:scale-120"></i>
                            
                            <!-- Selected Indicator Check -->
                            <!-- Truncated Name -->
                            <span class="text-[9.5px] font-medium leading-tight truncate w-full text-center px-0.5" x-text="icon.name"></span>

                            <!-- Active Check Indicator -->
                            <template x-if="state === icon.class">
                                <span class="absolute top-1 right-1 w-3.5 h-3.5 rounded-full bg-teal-500 text-white flex items-center justify-center text-[8px]">
                                <span class="absolute top-1 right-1 w-3.5 h-3.5 rounded-full bg-teal-500 text-white flex items-center justify-center text-[7.5px] shadow-2xs">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                            </template>
                        </button>
                    </template>
                </div>

                <!-- Empty Search Fallback -->
                <template x-if="filteredIcons.length === 0">
                    <div class="py-8 text-center space-y-3">
                        <i class="fa-solid fa-magnifying-glass text-2xl text-slate-300 dark:text-slate-600"></i>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            No matching catalog icons found for "<span class="font-bold text-slate-900 dark:text-white" x-text="search"></span>".
                        </p>
                    <div class="py-12 text-center space-y-3">
                        <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mx-auto text-gray-400">
                            <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                                No icons found matching "<span class="font-bold text-gray-900 dark:text-white" x-text="search"></span>"
                            </p>
                            <p class="text-[11px] text-gray-400">Try adjusting your search terms or filter categories.</p>
                        </div>
                        @if($canAllowCustom())
                            <button
                                type="button"
                                @click="applyCustomSearch()"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold text-teal-700 dark:text-teal-300 bg-teal-50 dark:bg-teal-950/60 border border-teal-500/40 hover:bg-teal-100 transition inline-flex items-center gap-1.5"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-teal-700 dark:text-teal-300 bg-teal-50 dark:bg-teal-950/60 border border-teal-500/40 hover:bg-teal-100 dark:hover:bg-teal-900 transition-all inline-flex items-center gap-1.5 shadow-2xs"
                            >
                                <i class="fa-solid fa-plus text-xs"></i>
                                <span>Use entered class "<span x-text="search"></span>"</span>
                                <span>Use "<span x-text="search"></span>" as custom class</span>
                            </button>
                        @endif
                    </div>
                </template>
            </div>

            <!-- Manual Custom Entry Footer -->
            @if($canAllowCustom())
                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500 shrink-0">
                    <span class="text-[11px] font-mono">Manual class:</span>
                    <div class="flex items-center gap-1.5 w-72">
                        <input
                            type="text"
                            x-model="state"
                            placeholder="fa-solid fa-..."
                            class="w-full px-2.5 py-1 text-xs font-mono rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-teal-500"
                        >
                    </div>
            <!-- 4. Footer Bar: Selected Status + Manual Class + Done -->
            <div class="px-4 py-2.5 bg-gray-50/70 dark:bg-gray-950/60 border-t border-gray-100 dark:border-gray-800/80 flex items-center justify-between gap-3 text-xs">
                <!-- Current Selected Status -->
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-[11px] font-mono uppercase text-gray-400 shrink-0">Selected:</span>
                    <template x-if="state">
                        <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-teal-600 dark:text-teal-400 text-xs font-mono font-semibold truncate">
                            <i :class="state" class="text-xs"></i>
                            <span class="truncate" x-text="state"></span>
                        </div>
                    </template>
                    <template x-if="!state">
                        <span class="text-xs text-gray-400 italic">None</span>
                    </template>
                </div>
            @endif

                <!-- Manual Class Entry + Done Button -->
                <div class="flex items-center gap-2 shrink-0">
                    @if($canAllowCustom())
                        <div class="flex items-center gap-1">
                            <input
                                type="text"
                                x-model="state"
                                placeholder="fa-solid fa-..."
                                class="w-40 px-2.5 py-1 text-xs font-mono rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-teal-500"
                            >
                        </div>
                    @endif

                    <button
                        type="button"
                        @click="isOpen = false"
                        class="px-3.5 py-1 text-xs font-bold text-white bg-teal-600 hover:bg-teal-500 rounded-lg shadow-2xs transition-all"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
