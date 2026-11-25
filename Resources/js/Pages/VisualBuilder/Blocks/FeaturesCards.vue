<script setup>
import { computed } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    locale: {
        type: String,
        default: 'sr',
    },
    isSelected: {
        type: Boolean,
        default: false,
    },
});

const getLocalized = (field, fallback = '') => {
    if (!props.data || !props.data[field]) return fallback;
    const val = props.data[field];
    if (typeof val === 'object') {
        return val[props.locale] || val['sr'] || val['en'] || fallback;
    }
    return val || fallback;
};

const sectionTag = computed(() => getLocalized('section_tag', 'Arhitektura'));
const sectionTitle = computed(() => getLocalized('section_title', 'Mogućnosti'));
const sectionDesc = computed(() => getLocalized('section_desc', ''));
const cards = computed(() => props.data?.cards || []);

const getItemLocalized = (item, field) => {
    if (!item || !item[field]) return '';
    const val = item[field];
    if (typeof val === 'object') {
        return val[props.locale] || val['sr'] || val['en'] || '';
    }
    return val || '';
};

const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-7xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-16');
const alignClass = computed(() => style.value.text_align || 'text-center');
const roundedClass = computed(() => style.value.rounded || 'rounded-3xl');
const cardClass = computed(() => style.value.card_style === 'flat' ? 'bg-transparent border-0 shadow-none' : 'bg-surface-container-lowest border border-surface-container-high/70 shadow-sm hover:shadow-md');
</script>

<template>
    <section :class="['px-6 mx-auto w-full transition-all duration-200', widthClass, heightClass, paddingClass]">
        <div :class="['max-w-3xl mx-auto mb-12', alignClass]">
            <span v-if="sectionTag" class="text-xs uppercase tracking-widest font-bold text-primary bg-surface-container px-3 py-1 rounded-full border border-primary/20">
                {{ sectionTag }}
            </span>
            <h2 v-if="sectionTitle" class="text-3xl sm:text-4xl font-extrabold text-on-surface mt-3">
                {{ sectionTitle }}
            </h2>
            <p v-if="sectionDesc" class="text-on-surface-variant mt-2 text-base">
                {{ sectionDesc }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                v-for="(card, idx) in cards"
                :key="idx"
                :class="['p-8 transition-all flex flex-col justify-between', roundedClass, cardClass]"
            >
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-2xl">{{ card.icon || 'widgets' }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">
                        {{ getItemLocalized(card, 'title') || 'Naslov mogućnosti' }}
                    </h3>
                    <p class="text-on-surface-variant text-sm leading-relaxed mb-6">
                        {{ getItemLocalized(card, 'description') || 'Opis mogućnosti...' }}
                    </p>
                </div>

                <div v-if="getItemLocalized(card, 'checklist')" class="pt-4 border-t border-surface-container space-y-2">
                    <div
                        v-for="(line, lineIdx) in getItemLocalized(card, 'checklist').split('\n')"
                        :key="lineIdx"
                        class="flex items-center gap-2 text-xs font-semibold text-on-surface-variant"
                    >
                        <span class="material-symbols-outlined text-sm text-primary">check_circle</span>
                        <span>{{ line }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
