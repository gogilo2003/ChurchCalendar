<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Reading {
    type: string;
    reference: string;
}

interface Season {
    name: string;
    color: string;
    icon: string;
}

interface Event {
    title: string;
    time: string;
    type: string;
}

interface CurrentSeason {
    name: string;
    color: string;
    liturgicalColor: string;
    colorClass: string;
    gradientFrom?: string;
    gradientTo?: string;
    textClass: string;
    borderClass: string;
    description: string;
}

interface LiturgicalDay {
    name: string;
    color: string;
    colorClass: string;
    readings: Reading[];
}

interface Props {
    canLogin?: boolean;
    canRegister?: boolean;
    laravelVersion: string;
    phpVersion: string;
    today?: string;
    currentSeason?: CurrentSeason;
    liturgicalDay?: LiturgicalDay;
    daysUntilEaster?: number | null;
    readingsCount?: number;
    todayEvents?: Event[];
    upcomingEventsCount?: number;
    seasons?: Season[];
}

const props = defineProps<Props>();

const today = props.today ? new Date(props.today) : new Date();

const currentSeason = props.currentSeason ?? {
    name: 'Ordinary Time',
    color: 'green',
    liturgicalColor: 'Green',
    colorClass: 'bg-primary-500',
    gradientFrom: 'from-primary-500',
    gradientTo: 'to-primary-700',
    textClass: 'text-primary-600',
    borderClass: 'border-primary-200',
    description: 'The season between Epiphany and Lent, and after Pentecost',
};

const liturgicalDay = props.liturgicalDay ?? {
    name: 'Sunday of Ordinary Time',
    color: 'green',
    colorClass: 'bg-primary-500',
    readings: [],
};

const upcomingEvents = props.todayEvents ?? [];

const seasons = props.seasons ?? [
    { name: 'Advent', color: 'purple', icon: '🕯️' },
    { name: 'Christmas', color: 'white', icon: '⭐' },
    { name: 'Lent', color: 'purple', icon: '✝️' },
    { name: 'Easter', color: 'gold', icon: '🐰' },
    { name: 'Ordinary Time', color: 'green', icon: '🌿' },
];

const getSeasonColorClass = (color: string) => {
    switch (color) {
        case 'green':
            return 'bg-primary-500';
        case 'purple':
            return 'bg-purple-500';
        case 'gold':
            return 'bg-warning-500';
        case 'danger':
            return 'bg-danger-500';
        default:
            return 'bg-primary-500';
    }
};

// Hero gradient based on current season
const heroGradientClass = computed(() => {
    const season = props.currentSeason;
    if (!season) return 'from-primary-500 to-primary-700';

    const gradients: Record<string, string> = {
        purple: 'from-purple-600 to-purple-800',
        white: 'from-yellow-500 to-yellow-700',
        green: 'from-primary-500 to-primary-700',
        red: 'from-danger-500 to-danger-700',
    };

    return gradients[season.color] || 'from-primary-500 to-primary-700';
});
</script>

<template>
    <Head title="Church Calendar" />
    <div class="min-h-screen bg-gray-50 dark:bg-zinc-900">
        <!-- Navigation -->
        <nav
            class="border-b border-gray-200 bg-white px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950"
        >
            <div class="mx-auto flex max-w-7xl items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-500 text-white"
                    >
                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <span
                        class="text-xl font-bold text-gray-900 dark:text-white"
                        >Church Calendar</span
                    >
                </div>
                <div v-if="canLogin" class="flex items-center gap-4">
                    <Link
                        :href="route('login')"
                        class="text-sm font-medium text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400"
                    >
                        Log in
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="rounded-lg bg-primary-500 px-4 py-2 text-sm font-medium text-white hover:bg-primary-600"
                    >
                        Register
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div
            class="relative overflow-hidden bg-gradient-to-br py-16 text-white"
            :class="heroGradientClass"
        >
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.05%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-30"
            ></div>
            <div class="relative mx-auto max-w-7xl px-6">
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                    <!-- Today's Info -->
                    <div>
                        <div
                            class="mb-2 inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium"
                        >
                            {{
                                today.toLocaleDateString('en-US', {
                                    weekday: 'long',
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                })
                            }}
                        </div>
                        <h1 class="mb-4 text-4xl font-bold lg:text-5xl">
                            {{ liturgicalDay.name }}
                        </h1>
                        <p class="mb-6 text-lg text-primary-100">
                            {{ currentSeason.description }}
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span
                                :class="[
                                    'inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium',
                                ]"
                            >
                                {{ currentSeason.name }}
                            </span>
                            <span
                                class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium"
                            >
                                Church Year 2025-2026
                            </span>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div
                            class="rounded-xl bg-white/10 p-6 backdrop-blur-sm"
                        >
                            <div class="text-3xl font-bold">
                                {{
                                    liturgicalDay?.name?.includes('Sunday')
                                        ? liturgicalDay.name.replace(
                                              /.*?(\d+(?:st|nd|rd|th) Sunday).*/i,
                                              '$1',
                                          )
                                        : 'Day'
                                }}
                            </div>
                            <div class="text-sm text-primary-200">
                                Liturgical Day
                            </div>
                        </div>
                        <div
                            class="rounded-xl bg-white/10 p-6 backdrop-blur-sm"
                        >
                            <div class="text-3xl font-bold">
                                {{
                                    daysUntilEaster !== null
                                        ? daysUntilEaster
                                        : '—'
                                }}
                            </div>
                            <div class="text-sm text-primary-200">
                                Days until Easter
                            </div>
                        </div>
                        <div
                            class="rounded-xl bg-white/10 p-6 backdrop-blur-sm"
                        >
                            <div class="text-3xl font-bold">
                                {{ readingsCount ?? 0 }}
                            </div>
                            <div class="text-sm text-primary-200">
                                Readings Today
                            </div>
                        </div>
                        <div
                            class="rounded-xl bg-white/10 p-6 backdrop-blur-sm"
                        >
                            <div class="text-3xl font-bold">
                                {{ upcomingEventsCount ?? 0 }}
                            </div>
                            <div class="text-sm text-primary-200">
                                Upcoming Events
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="mx-auto max-w-7xl px-6 py-12">
            <div class="grid gap-8 lg:grid-cols-3">
                <!-- Readings Section -->
                <div class="lg:col-span-2">
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div class="mb-6 flex items-center justify-between">
                            <h2
                                class="text-xl font-semibold text-gray-900 dark:text-white"
                            >
                                Today's Readings
                            </h2>
                            <span
                                :class="[
                                    'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium text-white',
                                    currentSeason.colorClass,
                                ]"
                            >
                                {{ currentSeason.name }}
                            </span>
                        </div>
                        <div class="space-y-4">
                            <template v-if="liturgicalDay?.readings?.length">
                                <div
                                    v-for="(
                                        reading, index
                                    ) in liturgicalDay.readings"
                                    :key="index"
                                    class="flex items-center gap-4 rounded-lg bg-gray-50 p-4 dark:bg-zinc-800"
                                >
                                    <div
                                        :class="[
                                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white',
                                            currentSeason.colorClass,
                                        ]"
                                    >
                                        {{ index + 1 }}
                                    </div>
                                    <div>
                                        <div
                                            class="font-medium text-gray-900 dark:text-white"
                                        >
                                            {{ reading.type }}
                                        </div>
                                        <div
                                            class="text-sm text-gray-500 dark:text-gray-400"
                                        >
                                            {{ reading.reference }}
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <div
                                v-else
                                class="rounded-lg bg-gray-50 p-4 text-center text-gray-500 dark:bg-zinc-800 dark:text-gray-400"
                            >
                                No readings available for today
                            </div>
                        </div>
                        <div class="mt-6">
                            <Link
                                href="#"
                                class="inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400"
                            >
                                View full liturgical calendar
                                <svg
                                    class="h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Upcoming Events -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <h2
                            class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                        >
                            Today's Events
                        </h2>
                        <div class="space-y-4">
                            <template v-if="upcomingEvents?.length">
                                <div
                                    v-for="(event, index) in upcomingEvents"
                                    :key="index"
                                    class="flex items-start gap-3"
                                >
                                    <div
                                        :class="[
                                            'mt-2 h-2 w-2 rounded-full',
                                            event.type === 'secondary'
                                                ? 'bg-secondary-500'
                                                : 'bg-primary-500',
                                        ]"
                                    ></div>
                                    <div>
                                        <div
                                            class="font-medium text-gray-900 dark:text-white"
                                        >
                                            {{ event.title }}
                                        </div>
                                        <div
                                            class="text-sm text-gray-500 dark:text-gray-400"
                                        >
                                            {{ event.time }}
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <div
                                v-else
                                class="text-center text-gray-500 dark:text-gray-400"
                            >
                                No events scheduled for today
                            </div>
                        </div>
                        <div
                            class="mt-4 border-t border-gray-200 pt-4 dark:border-zinc-800"
                        >
                            <Link
                                href="#"
                                class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400"
                            >
                                View all events →
                            </Link>
                        </div>
                    </div>

                    <!-- Seasons Overview -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <h2
                            class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                        >
                            Liturgical Seasons
                        </h2>
                        <div class="space-y-3">
                            <div
                                v-for="season in seasons"
                                :key="season.name"
                                class="flex items-center justify-between"
                            >
                                <div class="flex items-center gap-3">
                                    <span class="text-xl">{{
                                        season.icon
                                    }}</span>
                                    <span
                                        class="text-gray-700 dark:text-gray-300"
                                        >{{ season.name }}</span
                                    >
                                </div>
                                <div
                                    :class="[
                                        'h-3 w-3 rounded-full',
                                        season.color === 'green'
                                            ? 'bg-primary-500'
                                            : season.color === 'purple'
                                              ? 'bg-purple-500'
                                              : season.color === 'gold'
                                                ? 'bg-warning-500'
                                                : season.color === 'danger'
                                                  ? 'bg-danger-500'
                                                  : 'bg-gray-300',
                                    ]"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer
            class="border-t border-gray-200 bg-white py-8 dark:border-zinc-800 dark:bg-zinc-950"
        >
            <div
                class="mx-auto max-w-7xl px-6 text-center text-sm text-gray-500 dark:text-gray-400"
            >
                <p>
                    Church Calendar &copy; {{ new Date().getFullYear() }} —
                    Powered by Laravel & Inertia
                </p>
            </div>
        </footer>
    </div>
</template>
