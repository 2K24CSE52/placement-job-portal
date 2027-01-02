<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

type Application = {
    id: number;
    status: string;
    created_at: string;
    opportunity?: {
        title: string;
    } | null;
};

defineProps<{
    profileCompleteness: number;
    applicationCounts: {
        submitted: number;
        shortlisted: number;
        hired: number;
        rejected: number;
    };
    activeApplications: number;
    recentApplications: Application[];
}>();

const statusClass = (status: string) => {
    switch (status) {
        case 'hired':
            return 'bg-green-100 text-green-800';
        case 'shortlisted':
            return 'bg-blue-100 text-blue-800';
        case 'rejected':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-yellow-100 text-yellow-800';
    }
};
</script>

<template>
    <Head title="Candidate Dashboard" />

    <AppLayout>
        <div class="space-y-6 p-4 md:p-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Candidate Dashboard
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Track your applications and profile progress.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-gray-500">Active Applications</p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ activeApplications }}
                    </p>
                </div>
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-gray-500">Submitted</p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ applicationCounts.submitted }}
                    </p>
                </div>
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-gray-500">Shortlisted</p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ applicationCounts.shortlisted }}
                    </p>
                </div>
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-gray-500">Hired</p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ applicationCounts.hired }}
                    </p>
                </div>
            </div>

            <section class="rounded-xl border p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">Profile Completeness</h2>
                    <span class="font-bold">{{ profileCompleteness }}%</span>
                </div>
                <div class="mt-3 h-3 overflow-hidden rounded-full bg-gray-200">
                    <div
                        class="h-full rounded-full bg-blue-600 transition-all"
                        :style="{ width: `${profileCompleteness}%` }"
                    />
                </div>
                <p class="mt-2 text-sm text-gray-500">
                    Complete your profile to improve your job application
                    chances.
                </p>
            </section>

            <section class="rounded-xl border p-5">
                <h2 class="mb-4 font-semibold">Recent Applications</h2>

                <div v-if="recentApplications.length" class="space-y-3">
                    <div
                        v-for="application in recentApplications"
                        :key="application.id"
                        class="flex flex-wrap items-center justify-between gap-3 rounded-lg border p-4"
                    >
                        <div>
                            <p class="font-medium">
                                {{
                                    application.opportunity?.title ??
                                    'Opportunity'
                                }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                Applied: {{ application.created_at }}
                            </p>
                        </div>
                        <span
                            class="rounded-full px-3 py-1 text-xs font-medium capitalize"
                            :class="statusClass(application.status)"
                        >
                            {{ application.status }}
                        </span>
                    </div>
                </div>

                <p v-else class="text-sm text-gray-500">
                    You haven't submitted any applications yet.
                </p>
            </section>
        </div>
    </AppLayout>
</template>
