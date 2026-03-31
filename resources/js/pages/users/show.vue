<script setup lang="ts">
    import { Link, Head } from '@inertiajs/vue3';
    import { List, PencilLine} from 'lucide-vue-next';
    import DeleteButton from '@/components/DeleteButton.vue';
    import FlashMessage from '@/components/FlashMessage.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    export interface User {
        id: number;
        name: string;
        email: string;
        created_at: string;
        updated_at: string;
    }

    const props = defineProps<{ user: User }>();

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Users',
            href: '/users',
        },
        {
            title: 'Only User',
            href: '#',
        }
    ]
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        
        <Head title="Only User" />

        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Detalhes do Usuário</h3>

                <div class="content-box-btn">
                    <Link href="/users" class="btn-info align-icon-btn">
                        <List class="w-4 h-4"/>
                        <span>Listar</span>
                    </Link>

                    <Link :href="`/users/edit/${user.id}`" class="btn-warning align-icon-btn">
                        <PencilLine class="w-4 h-4"/>
                        <span>Editar</span>
                    </Link>

                    <Link :href="`/users/pass/${user.id}`" class="btn-warning align-icon-btn">
                        <PencilLine class="w-4 h-4"/>
                        <span>Editar Senha</span>
                    </Link>

                    <DeleteButton :url="`/users/${user.id}`" :title="`Tem certeza que deseja excluir o usuário ${user.name}?`" :button-text="`Excluir`" />
                </div>
            </div>

            <FlashMessage/>
            <div class="detail-box">
                <p><strong class="title-detail-content">ID:</strong> <span class="detail-content">{{ props.user.id }}</span></p>
                <p><strong class="title-detail-content">Nome:</strong> <span class="detail-content">{{ props.user.name }}</span></p>
                <p><strong class="title-detail-content">E-mail:</strong> <span class="detail-content">{{ props.user.email }}</span></p>
                <p><strong class="title-detail-content">Criado em:</strong> <span class="detail-content">{{ new Date(props.user.created_at).toLocaleString() }}</span></p>
                <p><strong class="title-detail-content">Atualizado em:</strong> <span class="detail-content">{{ new Date(props.user.updated_at).toLocaleString() }}</span></p>
            </div>
        </div>
    </AppLayout>
</template>