<script setup lang="ts">
    import { Head, Link, useForm } from '@inertiajs/vue3';
    import { CirclePlus, Eye, List } from 'lucide-vue-next';
    import FlashMessage from '@/components/FlashMessage.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: 'Veículos', href: '/veiculos' },
        { title: 'Edit Veículos', href: '#'}
    ]

    export interface Veiculo {
        id: number;
        model: string;
        year: string;
    }

    const props = defineProps<{ veiculo: Veiculo }>()

    const form = useForm({
        id: props.veiculo.id,
        model: props.veiculo.model,
        year: props.veiculo.year,
    })

    const submit = () => {
        form.put(`/veiculos/edit/${props.veiculo.id}`)
    }
</script>

<template>
    <AppLayout :breadcrumb="breadcrumbItems">
        <Head title="Editar Veículos" />

        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title"></h3>
                <div class="content-box-btn">
                    <Link href="/veiculos" class="btn-info align-icon-btn">
                        <List class="w-4 h-4"/>
                        <span>Listar Veículos</span>
                    </Link>

                    <Link :href="`/veiculos/${veiculo.id}`" class="btn-warning align-icon-btn">
                        <Eye class="w-4 h-4"/>
                        <span>Visualizar</span>
                    </Link>
                </div>
            </div>

            <FlashMessage />

            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label for="modelo" class="form-label">Modelo*</label>
                    <input type="text" v-model="form.model" id="modelo" class="form-input" placeholder="Digite o modelo" required/>
                    <div class="form-error" v-if="form.errors.model">{{ form.errors.model }}</div>
                </div>

                <div class="mb-4">
                    <label for="ano" class="form-label">Ano*</label>
                    <input type="number" v-model="form.year" id="ano" class="form-input" placeholder="Digite o ano" required/>
                    <div class="form-error" v-if="form.errors.year">{{ form.errors.year }}</div>
                </div>

                <div class="mb-4">
                    <span class="required-field">* Campo obrigatorio</span>
                </div>

                <button type="submit" class="btn-success align-icon-btn" :disabled="form.processing">
                    <CirclePlus class="w-4 h-4"/>
                    <span>{{ form.processing ? 'Salvando...' : 'Atualizar' }}</span>
                </button>
            </form>
        </div>
    </AppLayout>
</template>