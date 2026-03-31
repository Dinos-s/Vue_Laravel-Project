<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { computed } from 'vue';

    const props = defineProps<{
        links: {
            url: string|null;
            label: string,
            active: boolean
        }[];
    }>();

    const paginatedLinks = computed(() => {
        const totalLinks = props.links.length;
        
        const currentIndex = props.links.findIndex(link => link.active);

        if (currentIndex === -1) return props.links;

        const start = Math.max(currentIndex - 2, 1);
        const end = Math.min(currentIndex + 2, totalLinks - 2);

        const previos = props.links[0];
        const next = props.links[totalLinks - 1];

        const middle = props.links.slice(start, end + 1);

        return [previos, ...middle, next];
    })
</script>

<template>
    <div class="pagination-container">
        <Link v-for="link in paginatedLinks" :key="link.label" :href="link.url ?? '' " class="pagination-link" :class="{
            'pagination-link-active': link.active, 'pagination-link-disabled': !link.url,
        }" v-html="link.label"/>
    </div>
</template>

<style scoped>
    @reference "../../css/app.css";

    .pagination-container {
        @apply flex gap-2 justify-center my-2;
    }

    .pagination-link {
        @apply text-sm px-3 py-1 border rounded transition-colors duration-200;
    }

    .pagination-link-active {
        @apply bg-gray-300 dark:bg-background font-bold;
    }

    .pagination-link-disabled {
        @apply text-gray-400 pointer-events-none;
    }
</style>