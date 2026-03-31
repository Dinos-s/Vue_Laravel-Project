<script setup lang="ts">
    import { Link, Head, useForm } from '@inertiajs/vue3';
    import { CirclePlus, Eye, List } from 'lucide-vue-next';
    import FlashMessage from '@/components/FlashMessage.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: 'Users', href: '/users' },
        { title: 'Edit User', href: '#'}
    ]

    export interface User {
        id: number;
        name: string;
        email: string;
    }

    const props = defineProps<{ user: User }>();

    const form = useForm({
        id: props.user.id,
        name: props.user.name,
        email: props.user.email,
    })

    const submit = () => {
        form.put(`/users/edit/${props.user.id}`)
    }
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Editar usuário" />

        <div class="content-box">

            <div class="content-box-header">
                <h3 class="content-box-title">Editar usuário</h3>
                <div class="content-box-btn">
                    <Link href="/users" class="btn-info align-icon-btn">
                        <List class="w-4 h-4"/>
                        <span>Listar</span>
                    </Link>

                    <Link :href="`/users/${user.id}`" class="btn-warning align-icon-btn">
                        <Eye class="w-4 h-4"/>
                        <span>Visualizar</span>
                    </Link>
                </div>
            </div>

            <FlashMessage />

            <form @submit.prevent="submit">
                <input type="number" hidden v-model="form.id">
                
                <div class="mb-4">
                    <label for="name" class="form-label">Nome*</label>
                    <input type="text" v-model="form.name" id="name" class="form-input" placeholder="Digite o nome" required/>
                    <div class="form-error" v-if="form.errors.name">{{ form.errors.name }}</div>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">E-mail*</label>
                    <input type="text" v-model="form.email" id="email" class="form-input" placeholder="Digite o e-mail" required/>
                    <div class="form-error" v-if="form.errors.email">{{ form.errors.email }}</div>
                </div>

                <div class="mb-4">
                    <span class="required-field">* Campo obrigatorio</span>
                </div>

                <button type="submit" class="btn-success align-icon-btn" :disabled="form.processing">
                    <CirclePlus class="w-4 h-4"/>
                    <span>{{form.processing ? 'Salvando...' : 'Atualizar'}}</span>
                </button>
            </form>

        </div>
    </AppLayout>
</template>