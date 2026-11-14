// Compact Charts helper for UGF LMS
// IMPORTANT: Each <canvas> must be inside a container with a fixed Tailwind height
// (e.g. h-40, h-48) so maintainAspectRatio: false does NOT cause a resize loop.

function initDashboardCharts() {
    // Helper to read data variables injected by dashboard.php inline scripts
    const getData = (name, fallback) => {
        if (typeof window[name] !== 'undefined') return window[name];
        return fallback;
    };

    // --- 1. Course Completion (Doughnut) ---
    const completionCtx = document.getElementById('completionChart')?.getContext('2d');
    if (completionCtx) {
        new Chart(completionCtx, {
            type: 'doughnut',
            data: getData('completionData', {
                labels: ['Completed', 'In Progress', 'Not Started'],
                datasets: [{
                    data: [45, 30, 25],
                    backgroundColor: ['#27AE60', '#F39C12', '#E74C3C'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            }),
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 100,   // prevents infinite resize loop
                cutout: '65%',      // thinner ring = smaller visual weight
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, boxHeight: 10, padding: 8, font: { size: 11 } }
                    },
                    tooltip: { bodyFont: { size: 12 }, padding: 6, cornerRadius: 4 }
                },
                layout: { padding: 4 }
            }
        });
    }

    // --- 2. Monthly Activity (Line) ---
    const activityCtx = document.getElementById('activityChart')?.getContext('2d');
    if (activityCtx) {
        new Chart(activityCtx, {
            type: 'line',
            data: getData('activityData', {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Courses Completed',
                    data: [12, 19, 15, 27, 24, 30],
                    borderColor: '#EC008C',
                    backgroundColor: 'rgba(236, 0, 140, 0.08)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    borderWidth: 2
                }]
            }),
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 100,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: { boxWidth: 10, font: { size: 11 }, padding: 6 }
                    },
                    tooltip: { padding: 6, titleFont: { size: 12 }, bodyFont: { size: 11 } }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 }, padding: 4 } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: { font: { size: 11 }, padding: 4, maxTicksLimit: 5 }
                    }
                },
                layout: { padding: { top: 2, right: 4, bottom: 0, left: 4 } }
            }
        });
    }

    // --- 3. Quiz Performance (Bar) ---
    const quizCtx = document.getElementById('quizChart')?.getContext('2d');
    if (quizCtx) {
        new Chart(quizCtx, {
            type: 'bar',
            data: {
                labels: ['Child Protection', 'First Aid', 'Safety', 'Compliance', 'HR'],
                datasets: [{
                    label: 'Avg Score (%)',
                    data: [85, 78, 92, 88, 76],
                    backgroundColor: '#EC008C',
                    borderRadius: 4,
                    barThickness: 18,
                    maxBarThickness: 22
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 100,
                plugins: {
                    legend: { display: false },
                    tooltip: { padding: 6, callbacks: { label: (ctx) => `${ctx.raw}%` } }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: { font: { size: 11 }, padding: 4, stepSize: 20 }
                    }
                },
                layout: { padding: 4 }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', initDashboardCharts);