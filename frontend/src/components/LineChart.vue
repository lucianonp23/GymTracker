<script setup>
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS, Title, Tooltip, Legend,
  LineElement, PointElement, CategoryScale, LinearScale, Filler,
} from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, LineElement, PointElement, CategoryScale, LinearScale, Filler)

const props = defineProps({
  labels: { type: Array, default: () => [] },
  datasets: { type: Array, default: () => [] },
})

const chartData = () => ({ labels: props.labels, datasets: props.datasets })

const options = {
  responsive: true,
  maintainAspectRatio: false,
  interaction: { intersect: false, mode: 'index' },
  plugins: {
    legend: { labels: { color: '#94a3b8', boxWidth: 12 } },
  },
  scales: {
    x: { ticks: { color: '#94a3b8', maxRotation: 0 }, grid: { color: 'rgba(148,163,184,.1)' } },
    y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,.1)' } },
  },
}
</script>

<template>
  <div style="height: 260px">
    <Line :data="chartData()" :options="options" />
  </div>
</template>
