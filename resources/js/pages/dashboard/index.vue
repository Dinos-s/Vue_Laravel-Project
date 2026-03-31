<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';

    // importa os componentes do gráfico
    import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, LineElement, CategoryScale, LinearScale, PointElement } from 'chart.js'
    import { Bar, Line } from 'vue-chartjs';

    import FlashMessage from '@/components/FlashMessage.vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { BreadcrumbItem } from '@/types';


    ChartJS.register(Title, Tooltip, Legend, BarElement, LineElement, PointElement, CategoryScale, LinearScale)

    defineProps<{
        usersMeses: string[],
        usersData: number[],
        veiculosMeses: string[],
        veiculosData: number[],
    }>()

    const breadcrumbItems:BreadcrumbItem[] = [
        {
            title: 'Dashboard',
            href: '#',
        }
    ]
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Dashboard" />

        <div class="content-box">
            <div class="content-box-header">
                <h3 class="content-box-title">Dashboard</h3>
                <div class="content-box-btn"></div>
            </div>
        </div>

        <FlashMessage />

        <div class="text-sm overflow-hidden sm:rounded-lg bg-white shadow-sm dark:bg-primary-foreground p-3 space-y-4 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-background rounded-2xl shadow p-4">
                <h4 class="font-semibold text-lg mb-3 text-gray-700 dark:text-gray-400">Usuários cadastrados(Barras)</h4>

                <Bar 
                    :data="{ 
                        labels: usersMeses, 
                        datasets: [
                            {
                                label: 'Usuários cadastrados',
                                backgroundColor: 'rgba(54, 44, 251, 0.7)',
                                borderColor: 'rgba(54, 44, 251, 1)',
                                data: usersData,
                            }
                        ] 
                    }" 
                    
                    :options="{ 
                        responsive: true, 
                        plugins: { 
                            legend: { 
                                position: 'bottom' 
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }"
                />
            </div>

            <div class="bg-white dark:bg-background rounded-2xl shadow p-4">
                <h4 class="font-semibold text-lg mb-3 text-gray-700 dark:text-gray-400">Veiculos cadastrados(Linhas)</h4>

                <Line 
                    :data="{ 
                        labels: veiculosMeses, 
                        datasets: [
                            {
                                label: 'Veículos cadastrados',
                                fill: true,
                                backgroundColor: 'rgba(54, 44, 251, 0.7)',
                                borderColor: 'rgba(54, 44, 251, 1)',
                                tension: 0.3,
                                data: veiculosData,
                            }
                        ] 
                    }" 
                    
                    :options="{ 
                        responsive: true, 
                        plugins: { 
                            legend: { 
                                position: 'bottom' 
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }"
                />
            </div>
        </div>
    </AppLayout>
</template>