<script setup lang="ts">
    import { Head, Link, router } from '@inertiajs/vue3';
    import { CirclePlus, Eraser, Eye, FileDown, FileSpreadsheet, PencilLine, Search} from 'lucide-vue-next';
    import { computed, reactive } from 'vue';
    import DeleteButton from '@/components/DeleteButton.vue';
    import FlashMessage from '@/components/FlashMessage.vue';
    import Pagination from '@/components/Pagination.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    export interface User {
        id: number;
        name: string;
        email: string;
    }

    const props = defineProps<{ 
        users: {
            data: User[];
            links: {
                url: string|null;
                label: string,
                active: boolean
            }[];
        }
        name?: string
        email?: string
        data_inicio?: string
        data_fim?: string
    }>();

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Users',
            href: '#',
        },
    ]

    const filters = reactive({
        name: props.name || '',
        email: props.email || '',
        data_inicio: props.data_inicio || '',
        data_fim: props.data_fim || '',
    })

    const search = () => {
        router.get('/users', filters, {
            preserveState: true,
            preserveScroll: true
        });
    }

    const clearFilters = () => {
        filters.name = ''
        filters.email = ''
        filters.data_inicio = ''
        filters.data_fim = ''
        router.get('/users')
    }

    const pdfQuery = computed(() => {
        const params = new URLSearchParams();

        if (filters.name) { 
            params.append('name', filters.name);
        }

        if (filters.email) { 
            params.append('email', filters.email);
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
        <Head title="Users" />

        <div class="content-box">

            <div class="content-box-header">
                <h3 class="content-box-title">Usuários</h3>

                <div class="content-box-btn">
                    <Link href="/users/create" class="btn-success align-icon-btn">
                        <CirclePlus class="w-4 h-4"/>
                        <span>Cadastrar</span>
                    </Link>

                    <a :href="`/users/gera-pdf/users?${pdfQuery}`" class="btn-warning align-icon-btn" target="_blank">
                        <FileDown class="w-4 h-4"/>
                        <span>PDF</span>
                    </a>

                    <a :href="`/users/gera-csv/users?${pdfQuery}`" class="btn-success align-icon-btn" target="_blank">
                        <FileSpreadsheet class="w-4 h-4"/>
                        <span>CSV</span>
                    </a>
                </div>
            </div>

            <FlashMessage />

            <form @submit.prevent="search" class="form-search">
                <input type="text" v-model="filters.name" class="form-input" placeholder="Digite o nome">

                <input type="email" v-model="filters.email" class="form-input" placeholder="Digite o e-mail">

                <input type="date" v-model="filters.data_inicio" class="form-input">
                
                <input type="date" v-model="filters.data_fim" class="form-input">
                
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
                            <th class="table-row-header">Nome</th>
                            <th class="table-row-header">E-mail</th>
                            <th class="table-row-header">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="user in props.users.data" :key="user.id" class="table-body">
                            <td class="table-row-body">{{ user.id }}</td>
                            <td class="table-row-body">{{ user.name }}</td>
                            <td class="table-row-body">{{ user.email }}</td>
                            <td class="table-actions">
                                <div class="table-actions-align">
                                    <Link :href="`/users/${user.id}`" class="btn-primary align-icon-btn">
                                        <Eye class="w-4 h-4" />
                                        <span>Visualizar</span>
                                    </Link>

                                    <Link :href="`/users/edit/${user.id}`" class="btn-warning align-icon-btn">
                                        <PencilLine class="w-4 h-4"/>
                                        <span>Editar</span>
                                    </Link>

                                    <DeleteButton :url="`/users/${user.id}`" :title="`Tem certeza que deseja excluir o usuário ${user.name}?`" />
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- <div class="flex gap-2 justify-center">
                    <Link v-for="link in props.users.links" :key="link.label" :href="link.url ?? '' "
                    class="text-sm my-2 px-3 py-1 border rounded" :class="{
                        'bg-gray-300 dark:bg-background font-bold': link.active,
                        'text-gray-400 pointer-events-none' : !link.url
                    }" v-html="link.label"/>
                </div> -->
                <Pagination :links="props.users.links" />
            </div>
        </div>
    </AppLayout>
</template>