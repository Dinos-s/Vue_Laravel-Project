<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    import { Trash2 } from 'lucide-vue-next';
    import Swal from 'sweetalert2';

    interface Props {
        url: string,
        title?: string,
        text?: string,
        buttonText?: string
    }

    const props = defineProps<Props>();

    const confirmDelete = () => {
        Swal.fire({
            title: props.title ?? "Tem certeza?",
            text: "Esta ação não poderá ser desfeita!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Sim, deletar!",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) { 
                router.delete(props.url);
            }
        });
    }
</script>

<template>
    <button class="btn-danger align-icon-btn" @click="confirmDelete()">
        <Trash2 class="w-4 h-4"/>
        <span>{{ buttonText ?? 'Excluir' }}</span>
    </button>
</template>

<style>
    @reference "../../css/app.css";
</style>