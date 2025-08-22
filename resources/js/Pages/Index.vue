<template>
  <!-- Dashboard Content Only -->
  <div class="py-8 px-4 overflow-x-hidden">
    <h1 class="text-2xl font-bold mb-6">Analytics Dashboard</h1>

    <!-- Grid: 1 col on mobile, 2 cols on md+ -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
        <div
          v-for="(chartData, index) in charts"
          :key="index"
          class="bg-white p-4 rounded shadow"
        >
          <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold">{{ chartData.title }}</h2>
          </div>
          <div class="w-full">
            <apexchart
              :type="chartData.type"
              height="300"
              :options="chartData.options"
              :series="chartData.series"
              :ref="el => chartRefs[index] = el"
            />
          </div>
        </div>
      </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import VueApexCharts from 'vue3-apexcharts'

const apexchart = VueApexCharts

const props = defineProps({
  stats: Object,
})

const truncate = (str, max = 15) =>
  str?.length > max ? str.slice(0, max) + '...' : str

const chartRefs = reactive([])

// 📊 Dashboard Charts Config
const charts = reactive([
  {
    title: 'Top 5 Borrowed Categories',
    type: 'bar',
    series: [{ name: 'Borrowed', data: props.stats.topCategories.map(c => c.count) }],
    options: {
      chart: { type: 'bar' },
      xaxis: {
        categories: props.stats.topCategories.map(c => truncate(c.category)),
        labels: { rotate: -25, style: { fontSize: '10px' } },
      },
      tooltip: {
        x: {
          formatter: (val, { dataPointIndex }) =>
            props.stats.topCategories[dataPointIndex]?.category || val,
        },
      },
      responsive: [{ breakpoint: 768, options: { chart: { height: 250 } } }],
    },
  },
  {
    title: 'Borrowings by Item Type',
    type: 'pie',
    series: props.stats.itemTypes.map(t => t.value),
    options: {
      chart: { type: 'pie' },
      labels: props.stats.itemTypes.map(t => t.type),
      tooltip: {
        y: {
          formatter: (val, { dataPointIndex }) =>
            `${props.stats.itemTypes[dataPointIndex]?.type}: ${val}`,
        },
      },
      responsive: [{ breakpoint: 768, options: { legend: { position: 'bottom' } } }],
    },
  },
  {
    title: 'Monthly Borrowings (Last Year)',
    type: 'line',
    series: [{ name: 'Borrowed', data: props.stats.monthlyBorrowings.map(m => m.borrowed) }],
    options: {
      chart: { type: 'line' },
      xaxis: {
        categories: props.stats.monthlyBorrowings.map(m => m.month),
        labels: { rotate: -25, style: { fontSize: '10px' } },
      },
      tooltip: {
        y: { formatter: val => `${val} borrowings` },
      },
    },
  },
  {
    title: 'Borrowing Frequency per Patron',
    type: 'bar',
    series: [{ name: 'Patrons', data: props.stats.borrowingFrequency.map(f => f.count) }],
    options: {
      chart: { type: 'bar' },
      xaxis: {
        categories: props.stats.borrowingFrequency.map(f => f.range),
        labels: { rotate: -15, style: { fontSize: '10px' } },
      },
      tooltip: {
        y: { formatter: val => `${val} patrons` },
      },
    },
  },
])
</script>
