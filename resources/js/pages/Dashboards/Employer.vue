<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

type JobCounts = {
    published: number;
    pending: number;
    closed: number;
};

type ApplicantCounts = {
    total: number;
    submitted: number;
    shortlisted: number;
    hired: number;
    rejected: number;
};

defineProps<{
    jobCounts: JobCounts;
    applicantCounts: ApplicantCounts;
    hasCompany: boolean;
}>();

const jobCards = [
    {
        title: 'Published Jobs',
        key: 'published' as const,
        description: 'Currently active opportunities',
        color: 'text-green-600',
        background: 'bg-green-50 dark:bg-green-950/40',
    },
    {
        title: 'Pending Jobs',
        key: 'pending' as const,
        description: 'Draft opportunities',
        color: 'text-amber-600',
        background: 'bg-amber-50 dark:bg-amber-950/40',
    },
    {
        title: 'Closed Jobs',
        key: 'closed' as const,
        description: 'Closed opportunities',
        color: 'text-gray-600',
        background: 'bg-gray-100 dark:bg-gray-800',
    },
];

const applicantCards = [
    { title: 'Submitted', key: 'submitted' as const, color: 'bg-blue-500' },
    {
        title: 'Shortlisted',
        key: 'shortlisted' as const,
        color: 'bg-violet-500',
    },
    { title: 'Hired', key: 'hired' as const, color: 'bg-green-500' },
    { title: 'Rejected', key: 'rejected' as const, color: 'bg-red-500' },
];
</script>

<template>
    <Head title="Employer Dashboard" />

    <AppLayout>
        <div class="space-y-8 p-4 sm:p-6 lg:p-8">
            <div>
                <h1
                    class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"
                >
                    Employer Dashboard
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Monitor your job opportunities and candidate applications.
                </p>
            </div>

            <div
                v-if="!hasCompany"
                class="rounded-xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-950/30"
            >
                <h2 class="font-semibold text-amber-900 dark:text-amber-200">
                    Company profile required
                </h2>
                <p class="mt-2 text-sm text-amber-800 dark:text-amber-300">
                    Your employer account is not linked to a company yet.
                    Complete your company profile to manage job opportunities
                    and receive applications.
                </p>
            </div>

            <template v-else>
                <!-- Job statistics -->
                <section>
                    <h2
                        class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                    >
                        Job Overview
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div
                            v-for="card in jobCards"
                            :key="card.key"
                            class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900"
                        >
                            <div class="flex items-center justify-between">
                                <p
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"
                                >
                                    {{ card.title }}
                                </p>
                                <div
                                    class="rounded-lg px-3 py-2 text-xs font-semibold"
                                    :class="[card.background, card.color]"
                                >
                                    Jobs
                                </div>
                            </div>

                            <p
                                class="mt-4 text-3xl font-bold text-gray-900 dark:text-white"
                            >
                                {{ jobCounts[card.key] }}
                            </p>

                            <p
                                class="mt-1 text-xs text-gray-500 dark:text-gray-400"
                            >
                                {{ card.description }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Applicant overview -->
                <section>
                    <h2
                        class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                    >
                        Applicant Overview
                    </h2>

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900"
                    >
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400"
                        >
                            Total Unique Applicants
                        </p>

                        <p
                            class="mt-2 text-4xl font-bold text-gray-900 dark:text-white"
                        >
                            {{ applicantCounts.total }}
                        </p>

                        <div
                            class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4"
                        >
                            <div
                                v-for="card in applicantCards"
                                :key="card.key"
                                class="flex items-center gap-3"
                            >
                                <span
                                    class="h-3 w-3 rounded-full"
                                    :class="card.color"
                                ></span>

                                <div>
                                    <p
                                        class="text-sm text-gray-500 dark:text-gray-400"
                                    >
                                        {{ card.title }}
                                    </p>
                                    <p
                                        class="text-xl font-semibold text-gray-900 dark:text-white"
                                    >
                                        {{ applicantCounts[card.key] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Application status distribution -->
                <section>
                    <h2
                        class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                    >
                        Application Status Distribution
                    </h2>

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900"
                    >
                        <div
                            v-for="card in applicantCards"
                            :key="card.key"
                            class="mb-5 last:mb-0"
                        >
                            <div class="mb-2 flex justify-between text-sm">
                                <span
                                    class="font-medium text-gray-700 dark:text-gray-300"
                                >
                                    {{ card.title }}
                                </span>
                                <span class="text-gray-500 dark:text-gray-400">
                                    {{ applicantCounts[card.key] }}
                                </span>
                            </div>

                            <div
                                class="h-2.5 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800"
                            >
                                <div
                                    class="h-full rounded-full transition-all"
                                    :class="card.color"
                                    :style="{
                                        width: applicantCounts.total
                                            ? `${(applicantCounts[card.key] / applicantCounts.total) * 100}%`
                                            : '0%',
                                    }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </section>
            </template>
        </div>
    </AppLayout>
</template>
