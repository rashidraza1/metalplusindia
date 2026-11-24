<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{
            state: $wire.entangle('{{ $getStatePath() }}'),
            isOpen: false,
            search: '',
            prefix: '{{ $getClassPrefix() }}',
            selectedGroup: 'all',
            groups: {{ \Illuminate\Support\Js::from(\App\Filament\Components\TailwindColorPicker::getColorGroups()) }},
            palette: {{ \Illuminate\Support\Js::from(\App\Filament\Components\TailwindColorPicker::getColorPalette()) }},
            popular: {{ \Illuminate\Support\Js::from(\App\Filament\Components\TailwindColorPicker::getPopularPresets()) }},
            shades: [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950],
            popular: [
                { family: 'teal', shade: 600, label: 'Teal 600 (Brand)' },
                { family: 'red', shade: 600, label: 'Red 600 (Fire)' },
                { family: 'amber', shade: 600, label: 'Amber 600 (Accent)' },
                { family: 'blue', shade: 600, label: 'Blue 600' },
                { family: 'emerald', shade: 600, label: 'Emerald 600' },
                { family: 'rose', shade: 600, label: 'Rose 600' },
                { family: 'yellow', shade: 600, label: 'Yellow 600' },
                { family: 'slate', shade: 800, label: 'Slate 800' }
            ],

            get currentInfo() {
                if (!this.state) return null;
                const match = this.state.match(/(?:bg|text|border)-([a-z]+)-(\d+)/);
                if (match) {
                    const fam = match[1];
                    const sh = parseInt(match[2]);
                    const hex = (this.palette[fam] && this.palette[fam].shades[sh]) ? this.palette[fam].shades[sh] : null;
                    return { family: fam, shade: sh, hex: hex, label: (this.palette[fam] ? this.palette[fam].name : fam) + ' ' + sh };
                    const famName = this.palette[fam] ? this.palette[fam].name.split(' (')[0] : fam;
                    return { family: fam, shade: sh, hex: hex, label: famName + ' ' + sh };
                }
                return { family: 'custom', shade: null, hex: '#0d9488', label: this.state };
            },

            get currentHex() {
                const info = this.currentInfo;
                return info ? info.hex : '#0d9488';
                return (info && info.hex) ? info.hex : '#0d9488';
            },

            get filteredFamilies() {
                const entries = Object.entries(this.palette);
                if (!this.search || !this.search.trim()) return entries;
                const q = this.search.toLowerCase().trim();
                return entries.filter(([key, data]) =>
                    key.includes(q) || data.name.toLowerCase().includes(q)
                );
            get activeFamilies() {
                const groupObj = this.groups[this.selectedGroup];
                let allowed = groupObj ? groupObj.families : Object.keys(this.palette);
                let entries = Object.entries(this.palette).filter(([key]) => allowed.includes(key));

                if (this.search && this.search.trim()) {
                    const q = this.search.toLowerCase().trim();
                    entries = entries.filter(([key, data]) =>
                        key.includes(q) || data.name.toLowerCase().includes(q)
                    );
                }
                return entries;
            },

            selectColor(family, shade) {
                this.state = this.prefix + family + '-' + shade;
                this.isOpen = false;
            },

            clearColor() {
                this.state = null;
            }
        }"
        class="relative w-full"
    >
        <!-- Selection Trigger Bar -->
        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm transition hover:border-teal-500">
            <!-- Swatch Visual Box -->
            <div
                class="w-12 h-12 rounded-lg flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-800 shadow-inner"
                :style="'background-color: ' + (state ? currentHex : '#e2e8f0')"
            >
                <template x-if="state">
                    <i class="fa-solid fa-palette text-white drop-shadow text-base"></i>
                </template>
                <template x-if="!state">
                    <i class="fa-solid fa-droplet-slash text-slate-400 text-sm"></i>
                </template>
            </div>
        <!-- ================= TRIGGER BAR ================= -->
        <div
            @click="isOpen = !isOpen"
            class="group relative flex items-center justify-between w-full h-11 px-3 py-1.5 rounded-xl border bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700 shadow-2xs cursor-pointer select-none transition-all duration-150 ease-in-out hover:border-gray-400 dark:hover:border-gray-600 focus-within:ring-2 focus-within:ring-teal-500/20 focus-within:border-teal-500"
            :class="isOpen ? 'border-teal-500 ring-2 ring-teal-500/20' : ''"
        >
            <!-- Left: Swatch + Label Details -->
            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                <!-- Squircle Swatch Preview -->
                <div
                    class="w-7 h-7 rounded-lg shrink-0 shadow-inner border border-black/10 dark:border-white/20 transition-transform group-hover:scale-105 flex items-center justify-center"
                    :style="'background-color: ' + (state ? currentHex : 'transparent')"
                    :class="!state ? 'bg-gray-100 dark:bg-gray-800' : ''"
                >
                    <template x-if="!state">
                        <i class="fa-solid fa-palette text-xs text-gray-400 dark:text-gray-500"></i>
                    </template>
                </div>

            <!-- State Info -->
            <div class="flex-1 min-w-0">
                <template x-if="state">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <div>
                            <span class="text-xs font-mono font-bold px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700" x-text="state"></span>
                            <span class="text-xs text-slate-500 ml-1.5" x-text="currentInfo ? currentInfo.label : ''"></span>
                        </div>
                <!-- Text Content -->
                <div class="flex items-center gap-2 min-w-0 flex-1 truncate">
                    <template x-if="state">
                        <div class="flex items-center gap-2 min-w-0 truncate">
                            <code class="text-[11px] font-mono font-bold text-gray-900 dark:text-gray-100 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded border border-gray-200 dark:border-gray-700 truncate shrink-0" x-text="state"></code>
                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-300 truncate" x-text="currentInfo ? currentInfo.label : ''"></span>
                            <span class="text-[10px] font-mono text-gray-400 dark:text-gray-500 hidden sm:inline" x-text="currentHex"></span>

                        <!-- Live Badge Preview -->
                        <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                            <span>Badge preview:</span>
                            <!-- Mini Live Badge Preview -->
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[11px] font-bold text-white shadow-sm inline-flex items-center gap-1"
                                class="px-2 py-0.5 rounded-full text-[10px] font-bold text-white shadow-2xs inline-flex items-center gap-1 shrink-0 ml-auto mr-1"
                                :style="'background-color: ' + currentHex"
                            >
                                <span class="w-1.5 h-1.5 rounded-full bg-white/80"></span>
                                <span>Preview</span>
                            </span>
                        </div>
                    </div>
                </template>
                <template x-if="!state">
                    <div>
                        <span class="text-sm text-slate-400 italic">No color selected</span>
                        <span class="block text-[11px] text-slate-400">Click Select Color to pick a Tailwind color and shade</span>
                    </div>
                </template>
                    </template>
                    <template x-if="!state">
                        <span class="text-xs text-gray-400 dark:text-gray-500 font-normal">Choose Tailwind color class...</span>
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
                        @click.stop="clearColor()"
                        title="Clear color"
                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/50 transition flex items-center gap-1"
                        title="Reset Color"
                        class="w-6 h-6 rounded-md flex items-center justify-center text-gray-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors"
                    >
                        <i class="fa-solid fa-xmark text-xs"></i>
                        <span>Clear</span>
                    </button>
                @endif

                <button
                    type="button"
                    @click="isOpen = !isOpen"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-slate-900 dark:bg-slate-800 hover:bg-teal-600 dark:hover:bg-teal-600 shadow-sm transition flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-palette text-xs"></i>
                    <span x-text="isOpen ? 'Close' : (state ? 'Change Color' : 'Select Color')"></span>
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
            class="absolute left-0 right-0 top-full mt-2 z-50 p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-2xl space-y-3.5 max-h-[540px] overflow-hidden flex flex-col"
            @keydown.escape.window="isOpen = false"
            class="absolute left-0 right-0 top-full mt-2 z-50 w-full sm:min-w-[580px] md:min-w-[680px] max-w-[740px] bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-2xl ring-1 ring-black/5 dark:ring-white/10 flex flex-col overflow-hidden"
            style="display: none;"
        >
            <!-- Header & Search -->
            <div class="space-y-2 shrink-0">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-swatchbook text-teal-500"></i>
                        <span>Tailwind CSS Color Palette (Shades 50 – 950)</span>
                    </span>
                    <button type="button" @click="isOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xs">
                        <i class="fa-solid fa-xmark"></i>
            <!-- 1. Top Inspector Hero Card -->
            <div class="p-3.5 bg-gray-50/60 dark:bg-gray-950/50 border-b border-gray-100 dark:border-gray-800/80 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Large Swatch Avatar -->
                    <div
                        class="w-12 h-12 rounded-xl shadow-sm border-2 border-white dark:border-gray-800 ring-1 ring-black/10 dark:ring-white/10 shrink-0 flex items-center justify-center transition-all duration-200"
                        :style="'background-color: ' + (state ? currentHex : '#0d9488')"
                    >
                        <i class="fa-solid fa-check text-white text-base drop-shadow-sm" x-show="state"></i>
                    </div>

                    <!-- Details: Label, Class, HEX -->
                    <div class="space-y-0.5 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-gray-900 dark:text-white truncate" x-text="currentInfo ? currentInfo.label : 'Select a Palette Color'"></span>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <code class="font-mono font-semibold px-2 py-0.5 rounded bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700/80 text-teal-600 dark:text-teal-400" x-text="state || (prefix + 'teal-600')"></code>
                            <span class="font-mono text-gray-500 dark:text-gray-400 text-[11px]" x-text="currentHex"></span>
                        </div>
                    </div>
                </div>

                <!-- Right: Realistic Live Previews & Close -->
                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:flex items-center gap-2">
                        <!-- Solid Badge Preview -->
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold text-white shadow-2xs inline-flex items-center gap-1.5 transition-all"
                            :style="'background-color: ' + currentHex"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            <span>Solid Badge</span>
                        </span>

                        <!-- Soft Tint Preview -->
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold border inline-flex items-center gap-1.5 transition-all"
                            :style="'background-color: ' + currentHex + '18; color: ' + currentHex + '; border-color: ' + currentHex + '40'"
                        >
                            <span>Soft Tint</span>
                        </span>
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

                <!-- Popular Shortcuts Row -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
                    <span class="text-[10px] uppercase font-bold text-slate-400 shrink-0">Quick:</span>
            <!-- 2. Quick Presets Strip -->
            <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800/80 flex items-center gap-2 overflow-x-auto text-xs scrollbar-none bg-white dark:bg-gray-900">
                <span class="text-[10px] font-mono uppercase font-bold text-gray-400 shrink-0">Quick Picks:</span>
                <div class="flex items-center gap-1.5">
                    <template x-for="p in popular" :key="p.family + p.shade">
                        <button
                            type="button"
                            @click="selectColor(p.family, p.shade)"
                            class="px-2.5 py-1 rounded-lg shrink-0 transition text-[11px] font-bold text-white shadow-sm flex items-center gap-1 hover:scale-105"
                            class="px-2.5 py-1 rounded-lg shrink-0 transition-all text-[11px] font-bold text-white shadow-2xs flex items-center gap-1.5 hover:scale-105 active:scale-95"
                            :style="'background-color: ' + palette[p.family].shades[p.shade]"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            <span x-text="p.label"></span>
                            <span x-text="p.name"></span>
                        </button>
                    </template>
                </div>
            </div>

                <!-- Search Filter -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
            <!-- 3. Group Tabs & Search Bar -->
            <div class="px-4 py-2.5 border-b border-gray-100 dark:border-gray-800/80 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
                <!-- Group Segmented Navigation -->
                <div class="inline-flex p-0.5 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-200/80 dark:border-gray-700/80 text-[11px] overflow-x-auto scrollbar-none">
                    <template x-for="[grpKey, grpData] in Object.entries(groups)" :key="grpKey">
                        <button
                            type="button"
                            @click="selectedGroup = grpKey"
                            :class="selectedGroup === grpKey
                                ? 'bg-white dark:bg-gray-900 text-teal-600 dark:text-teal-400 font-bold shadow-2xs'
                                : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 font-medium'"
                            class="px-2.5 py-1 rounded-md transition-all duration-150 whitespace-nowrap"
                            x-text="grpData.name"
                        ></button>
                    </template>
                </div>

                <!-- Instant Search -->
                <div class="relative sm:w-52">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-xs pointer-events-none"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search color family (e.g. teal, red, amber, blue, emerald)..."
                        class="w-full pl-10 pr-9 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        placeholder="Filter palette..."
                        class="w-full pl-8 pr-7 py-1.5 text-xs rounded-lg bg-gray-50 dark:bg-gray-950/80 border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
                    >
                    <button
                        type="button"
                        x-show="search"
                        @click="search = ''"
                        class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 dark:hover:text-white text-xs"
                        class="absolute right-2.5 top-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xs"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                </div>
            </div>

            <!-- Shade Headers Strip -->
            <div class="flex items-center text-[9px] font-mono font-bold text-slate-400 shrink-0 border-b border-slate-200 dark:border-slate-800 pb-1 pl-28 pr-1">
                <template x-for="s in shades" :key="s">
                    <span class="flex-1 text-center" x-text="s"></span>
                </template>
            <!-- 4. Shade Matrix Headers -->
            <div class="px-4 pt-2 pb-1 border-b border-gray-100 dark:border-gray-800/80 flex items-center text-[9.5px] font-mono font-bold text-gray-400 dark:text-gray-500 shrink-0">
                <span class="w-24 shrink-0 text-left uppercase tracking-wider">Family</span>
                <div class="flex-1 grid grid-cols-11 gap-1 text-center">
                    <template x-for="s in shades" :key="s">
                        <span x-text="s"></span>
                    </template>
                </div>
            </div>

            <!-- Scrollable Color Families Matrix -->
            <div class="flex-1 overflow-y-auto space-y-2 pr-1">
                <template x-for="[famKey, famData] in filteredFamilies" :key="famKey">
                    <div class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-850 transition">
                        <!-- Family Label -->
            <!-- 5. Scrollable Color Families & Shades Grid -->
            <div class="flex-1 overflow-y-auto px-4 py-2 space-y-1.5 max-h-[300px] scrollbar-thin">
                <template x-for="[famKey, famData] in activeFamilies" :key="famKey">
                    <div class="flex items-center gap-2 py-1 px-1.5 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <!-- Family Name Column -->
                        <div class="w-24 shrink-0 text-left">
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 capitalize truncate" x-text="famKey"></span>
                            <span class="block text-[9px] text-slate-400 font-mono" x-text="prefix + famKey"></span>
                            <span class="block text-xs font-bold text-gray-800 dark:text-gray-200 capitalize truncate" x-text="famKey"></span>
                            <span class="block text-[9.5px] text-gray-400 font-mono" x-text="prefix + famKey"></span>
                        </div>

                        <!-- 11 Swatches Row -->
                        <div class="flex-1 grid grid-cols-11 gap-1">
                            <template x-for="sh in shades" :key="sh">
                                <button
                                    type="button"
                                    @click="selectColor(famKey, sh)"
                                    :title="prefix + famKey + '-' + sh + ' (' + famData.shades[sh] + ')'"
                                    :style="'background-color: ' + famData.shades[sh]"
                                    :class="(state === prefix + famKey + '-' + sh) 
                                        ? 'ring-2 ring-slate-900 dark:ring-white scale-110 z-10 shadow-md' 
                                        : 'hover:scale-115 hover:z-10 transition'"
                                    class="h-7 rounded-md relative cursor-pointer flex items-center justify-center border border-black/10 transition"
                                        ? 'ring-2 ring-slate-900 dark:ring-white scale-110 z-10 shadow-sm' 
                                        : 'hover:scale-120 hover:z-20 hover:shadow-xs transition-transform duration-100'"
                                    class="h-7 rounded-md relative cursor-pointer flex items-center justify-center border border-black/10 dark:border-white/10"
                                >
                                    <template x-if="state === prefix + famKey + '-' + sh">
                                        <i
                                            class="fa-solid fa-check text-[10px] drop-shadow"
                                            :class="sh > 400 ? 'text-white' : 'text-slate-900'"
                                            class="fa-solid fa-check text-[10px] drop-shadow-sm font-black"
                                            :class="sh > 400 ? 'text-white' : 'text-slate-950'"
                                        ></i>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Empty Filter State -->
                <template x-if="activeFamilies.length === 0">
                    <div class="py-8 text-center text-xs text-gray-400">
                        No color families found matching "<span x-text="search" class="font-bold text-gray-700 dark:text-gray-300"></span>".
                    </div>
                </template>
            </div>

            <!-- Manual Custom Entry Footer -->
            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500 shrink-0">
                <span class="text-[11px] font-mono">Selected Class:</span>
            <!-- 6. Footer Toolbar: Manual Class Input + Clear + Done -->
            <div class="px-4 py-2.5 bg-gray-50/70 dark:bg-gray-950/60 border-t border-gray-100 dark:border-gray-800/80 flex items-center justify-between gap-3 text-xs">
                <!-- Manual Class Input -->
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-mono text-gray-400 uppercase shrink-0">Class:</span>
                    <input
                        type="text"
                        x-model="state"
                        placeholder="bg-teal-600"
                        class="w-44 px-2.5 py-1 text-xs font-mono rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-teal-500"
                        class="w-36 px-2.5 py-1 text-xs font-mono rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-1 focus:ring-teal-500"
                    >
                </div>

                <!-- Done & Clear Actions -->
                <div class="flex items-center gap-2 shrink-0">
                    @if($isClearable())
                        <button
                            type="button"
                            x-show="state"
                            @click="clearColor()"
                            class="px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg border border-rose-200 dark:border-rose-900/50 transition-colors"
                        >
                            Clear
                        </button>
                    @endif

                    <button
                        type="button"
                        @click="isOpen = false"
                        class="px-4 py-1 text-xs font-bold text-white bg-teal-600 hover:bg-teal-500 rounded-lg shadow-2xs transition-all"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
