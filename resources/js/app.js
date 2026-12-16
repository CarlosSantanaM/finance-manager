import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();

const canvas = document.getElementById('evolution-chart');

if (canvas) {
    const { labels, income, expense } = JSON.parse(canvas.dataset.chart);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: canvas.dataset.incomeLabel, data: income, backgroundColor: '#16a34a' },
                { label: canvas.dataset.expenseLabel, data: expense, backgroundColor: '#dc2626' },
            ],
        },
        options: { responsive: true, maintainAspectRatio: false, locale: canvas.dataset.locale },
    });
}
