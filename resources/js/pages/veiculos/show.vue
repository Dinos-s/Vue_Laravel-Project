<script setup lang="ts">
    import { Head, Link } from '@inertiajs/vue3';
    import { List, PencilLine } from 'lucide-vue-next';
    import DeleteButton from '@/components/DeleteButton.vue';
    import FlashMessage from '@/components/FlashMessage.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    export interface Veiculos {
        id: number,
        model: string,
        year: string
    }

    const props = defineProps<{ veiculo: Veiculos }>()

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: 'Veículos', href: '/veiculos' },
        { title: 'Show Veículos', href: '#'}
    ]
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Show Veículos" />

        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Detalhes do Veículo</h3>

                <div class="content-box-btn">
                    <Link href="/veiculos" class="btn-info align-icon-btn">
                        <List class="w-4 h-4"/>
                        <span>Listar</span>
                    </Link>

                    <Link :href="`/veiculos/edit/${veiculo.id}`" class="btn-warning align-icon-btn">
                        <PencilLine class="w-4 h-4"/>
                        <span>Editar</span>
                    </Link>

                    <DeleteButton :url="`/veiculos/${veiculo.id}`" :title="`Tem certeza que deseja excluir o usuário ${veiculo.model}?`" :button-text="`Excluir`" />
                </div>
            </div>

            <FlashMessage />

            <div class="detail-box">
                <p><strong class="title-detail-content">ID:</strong> <span class="detail-content">{{ props.veiculo.id }}</span></p>
                <p><strong class="title-detail-content">Modelo:</strong> <span class="detail-content">{{ props.veiculo.model }}</span></p>
                <p><strong class="title-detail-content">Ano:</strong> <span class="detail-content">{{ props.veiculo.year }}</span></p>
            </div>
        </div>
    </AppLayout>
</template>