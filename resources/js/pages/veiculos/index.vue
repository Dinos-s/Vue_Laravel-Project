<script setup lang="ts">
    import { Head, Link, router } from '@inertiajs/vue3';
    import { CirclePlus, Eye, PencilLine, Search, Eraser, FileDown, FileSpreadsheet } from 'lucide-vue-next';
    import { computed, reactive } from 'vue';
    import DeleteButton from '@/components/DeleteButton.vue';
    import FlashMessage from '@/components/FlashMessage.vue';
    import Pagination from '@/components/Pagination.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    export interface Veiculo {
        id: number;
        model: string;
        year: string;
    }

    const props = defineProps<{
        veiculos: {
            data: Veiculo[];
            links: {
                url: string|null;
                label: string,
                active: boolean
            }[];
        }
        model?: string
        year?: string
        data_inicio?: string
        data_fim?: string
    }>();

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Veículos',
            href: '#',
        },
    ]

    const filters = reactive({
        model: props.model || '',
        year: props.year || '',
        data_inicio: props.data_inicio || '',
        data_fim: props.data_fim || '',
    })

    const search = () => {
        router.get('/veiculos', filters, {
            preserveState: true,
            preserveScroll: true
        })
    }

    const clearFilters = () => {
        filters.model = ''
        filters.year = ''
        filters.data_inicio = ''
        filters.data_fim = ''
        router.get('/veiculos')
    }

    const pdfQuery = computed(() => {
        const params = new URLSearchParams();

        if (filters.model) {
            params.append('model', filters.model);
        }

        if (filters.year) {
            params.append('year', filters.year);
        }

        if (filters.data_inicio) {
            params.append('data_inicio', filters.data_inicio);
        }

        if (filters.data_fim) {
            params.append('data_fim', filters.data_fim);
        }

        return params
    })
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Veiculos" />

        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Veículos</h3>

                <div class="content-box-btn">
                    <Link href="/veiculos/create" class="btn-success align-icon-btn">
                        <CirclePlus class="w-4 h-4"/>
                        <span>Cadastrar</span>
                    </Link>

                    <a :href="`/veiculos/gera-pdf/veiculos?${pdfQuery}`" class="btn-warning align-icon-btn" target="_blank">
                        <FileDown class="w-4 h-4"/>
                        <span>PDF</span>
                    </a>

                    <a :href="`/veiculos/gera-csv/veiculos?${pdfQuery}`" class="btn-success align-icon-btn" target="_blank">
                        <FileSpreadsheet class="w-4 h-4"/>
                        <span>CSV</span>
                    </a>
                </div>
            </div>

            <FlashMessage />

            <form @submit.prevent="search" class="form-search">
                <input type="text" v-model="filters.model" class="form-input" placeholder="Digite o modelo">

                <input type="number" v-model="filters.year" class="form-input" placeholder="Digite o ano">

                <input type="datetime-local" v-model="filters.data_inicio" class="form-input">

                <input type="datetime-local" v-model="filters.data_fim" class="form-input">
                
                <div class="flex gap-1">
                    <button type="submit" class="btn-primary align-icon-btn">
                        <Search class="w-4 h-4"/>
                        <span>Buscar</span>
                    </button>

                    <button type="button" @click="clearFilters" class="btn-warning align-icon-btn">
                        <Eraser class="w-4 h-4"/>
                        <span>Limpar</span>
                    </button>
                </div>
            </form>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr class="table-header">
                            <th class="table-row-header">ID</th>
                            <th class="table-row-header">Modelo</th>
                            <th class="table-row-header">Ano</th>
                            <th class="table-row-header">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="veiculo in props.veiculos.data" :key="veiculo.id" class="table-body">
                            <td class="table-row-body">{{ veiculo.id }}</td>
                            <td class="table-row-body">{{ veiculo.model }}</td>
                            <td class="table-row-body">{{ veiculo.year }}</td>
                            <td class="table-actions">
                                <div class="table-actions-align">
                                    <Link :href="`/veiculos/${veiculo.id}`" class="btn-info align-icon-btn">
                                        <Eye class="w-4 h-4"/>
                                        <span>Visualizar</span>
                                    </Link>

                                    <Link :href="`/veiculos/edit/${veiculo.id}`" class="btn-warning align-icon-btn">
                                        <PencilLine class="w-4 h-4"/>
                                        <span>Editar</span>
                                    </Link>

                                    <DeleteButton :url="`/veiculos/${veiculo.id}`" :title="`Tem certeza que deseja excluir o veículo ${veiculo.model}?`" :button-text="`Excluir`" />
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <Pagination :links="props.veiculos.links" />
            </div>
        </div>

    </AppLayout>    
</template>