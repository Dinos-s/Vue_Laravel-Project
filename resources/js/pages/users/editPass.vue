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
        password: '',
        password_confirmation: '',
    })

    const submit = () => {
        form.put(`/users/pass/${props.user.id}`)
    }
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Editar usuário" />

        <div class="content-box">

            <div class="content-box-header">
                <h3 class="content-box-title">Editar senha do usuário: {{ props.user.name }}</h3>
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
                    <label for="password" class="form-label">Senha*</label>
                    <input type="password" v-model="form.password" id="password" class="form-input" placeholder="Digite a Senha" required/>
                    <div class="form-error" v-if="form.errors.password">{{ form.errors.password }}</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirmação de Senha*</label>
                    <input type="password" v-model="form.password_confirmation" id="password_confirmation" class="form-input" placeholder="Confirme a senha" required/>
                    <div class="form-error" v-if="form.errors.password_confirmation">{{ form.errors.password_confirmation }}</div>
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