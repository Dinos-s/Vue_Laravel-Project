<script setup lang="ts">
    import { Link, Head, useForm } from '@inertiajs/vue3';
    import { CirclePlus, List } from 'lucide-vue-next';
    import FlashMessage from '@/components/FlashMessage.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: 'Users', href: '/users' },
        { title: 'Create Users', href: '#'}
    ]

    const form = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    })

    const submit = () => {
        form.post('/users/create')
    }
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Cadastro de usuários" />

        <div class="content-box">

            <div class="content-box-header">
                <h3 class="content-box-title">Cadastro de usuários</h3>
                <div class="content-box-btn">
                    <Link href="/users" class="btn-info align-icon-btn">
                        <List class="w-4 h-4"/>
                        <span>Listar Usuários</span>
                    </Link>
                </div>
            </div>

            <FlashMessage />

            <form @submit.prevent="submit">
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
                    <span>{{form.processing ? 'Salvando...' : 'Cadastrar'}}</span>
                </button>
            </form>

        </div>
    </AppLayout>
</template>